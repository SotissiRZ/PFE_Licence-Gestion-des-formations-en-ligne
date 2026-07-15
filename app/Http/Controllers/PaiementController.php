<?php
namespace App\Http\Controllers;
use Stripe\Charge;
use Stripe\Stripe;
use App\Models\Paiement;
use App\Models\Souscription;
use Illuminate\Http\Request;
use App\Models\UserNotification;
use App\Models\SystemeNotification;
use App\Http\Controllers\Controller;
use App\Models\FormationInteractive;
use Illuminate\Support\Facades\Auth;
use Srmklive\PayPal\Services\PayPal;

class PaiementController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret', env('STRIPE_SECRET')));
    }

    public function processPayment(Request $request, $type, $provider)
    {
        if (!in_array($type, ['premium', 'formation'], true)) {
            return back()->with('error', 'Type de paiement invalide.');
        }

        if (!in_array($provider, ['stripe', 'paypal'], true)) {
            return back()->with('error', 'Fournisseur de paiement non pris en charge.');
        }

        $amount = $this->getAmountBasedOnType($request, $type);

        if ($amount === null || $amount <= 0) {
            return back()->with('error', 'Montant invalide pour ce paiement.');
        }

        if ($provider === 'stripe') {
            return $this->processStripePayment($request, $type, $amount);
        }

        return $this->processPayPalPayment($request, $type, $amount);
    }

    private function processStripePayment(Request $request, $type, $amount)
    {
        try {
            $charge = Charge::create([
                // L'API Stripe attend un montant en centimes sous la clé "amount", pas "prix".
                'amount' => (int) round($amount * 100),
                'currency' => 'eur',
                'source' => $request->stripeToken,
                'description' => 'Payment for ' . $type,
            ]);

            if ($charge->status !== 'succeeded') {
                return redirect()->route('payment.cancel')->with('error', "Le paiement n'a pas abouti.");
            }

            $paiement = $this->recordPaiement($type, $request->formation_id, $amount, 'stripe', $charge->id);
            $this->applyPaymentEffects($paiement);

            return redirect()->route('payment.success')->with('success', 'Paiement effectué avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    private function processPayPalPayment(Request $request, $type, $amount)
    {
        $provider = new PayPal;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $order = $provider->createOrder([
            "intent" => "CAPTURE",
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "EUR",
                        "value" => number_format($amount, 2, '.', ''),
                    ],
                ],
            ],
            "application_context" => [
                "cancel_url" => route('payment.cancel'),
                "return_url" => route('payment.success'),
            ],
        ]);

        if (isset($order['error'])) {
            return redirect()->route('payment.cancel')->with('error', 'Une erreur est survenue : ' . $order['error']['message']);
        }

        // On mémorise en session ce qu'il faudra appliquer une fois le paiement confirmé par PayPal.
        // On ne fait JAMAIS confiance aux paramètres de la requête de retour pour décider du montant/type.
        session([
            'pending_payment' => [
                'type' => $type,
                'formation_id' => $request->formation_id,
                'amount' => $amount,
                'provider' => 'paypal',
            ],
        ]);

        if (isset($order['links']) && is_array($order['links'])) {
            foreach ($order['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return redirect($link['href']);
                }
            }
        }

        return redirect()->route('payment.cancel')->with('error', 'Une erreur est survenue, veuillez réessayer.');
    }

    public function generateInvoiceNumber()
    {
        return 'FacTS-' . time() . '-' . uniqid();
    }

    private function getAmountBasedOnType(Request $request, $type)
    {
        if ($type === 'premium') {
            return 25.00;
        }

        if ($type === 'formation') {
            // Le prix vient toujours de la base de données, jamais de l'entrée utilisateur.
            $formation = FormationInteractive::find($request->formation_id);
            return $formation?->Prix;
        }

        return null;
    }

    /**
     * Enregistre une transaction déjà vérifiée auprès du fournisseur de paiement.
     */
    private function recordPaiement(string $type, $formationId, float $amount, string $provider, string $reference): Paiement
    {
        return Paiement::create([
            'user_id' => Auth::id(),
            'formation_id' => $type === 'formation' ? $formationId : null,
            'provider' => $provider,
            'type' => $type,
            'paddle_id' => $reference, // identifiant unique de la transaction chez le fournisseur
            'invoice_number' => $this->generateInvoiceNumber(),
            'status' => 'Complété',
            'prix' => $amount,
            'currency' => 'eur',
            'billed_at' => now(),
        ]);
    }

    /**
     * Applique les effets métier (statut premium, notifications) une fois le paiement confirmé.
     */
    private function applyPaymentEffects(Paiement $paiement): void
    {
        $user = Auth::user();

        if ($paiement->type === 'premium') {
            $user->is_premium = true;
            $user->save();

            Souscription::create([
                'trial_ends_at' => now()->addDays(30),
                'trial_starts_at' => now(),
                'user_id' => $user->id,
                'transaction_id' => $paiement->id,
            ]);

            UserNotification::create([
                'user_id' => $user->id,
                'message' => 'Votre abonnement premium est actif pour 30 jours à compter du ' . now()->format('d/m/Y'),
            ]);

            return;
        }

        if ($paiement->type === 'formation') {
            $formation = FormationInteractive::find($paiement->formation_id);
            $titre = $formation->Titre ?? 'la formation';

            SystemeNotification::create([
                'user_id' => $user->id,
                'formation_id' => $paiement->formation_id,
                'message' => 'Vous avez une nouvelle inscription à la formation ' . $titre . '. Le contact de l\'intéressé est : ' . $user->email . '. Veuillez le contacter dans les 48h !!!',
            ]);

            UserNotification::create([
                'user_id' => $user->id,
                'message' => 'Votre inscription à la formation ' . $titre . ' a été enregistrée. Vous serez contacté dans les prochaines 48 heures pour la planification. Veuillez rester joignable, MERCI',
            ]);
        }
    }

    public function success(Request $request)
    {
        // Retour PayPal : la commande doit être capturée et son statut vérifié côté serveur
        // avant d'accorder quoi que ce soit. On ne fait jamais confiance aux query params.
        if ($request->has('token')) {
            $pending = session('pending_payment');

            if (!$pending || $pending['provider'] !== 'paypal') {
                return redirect()->route('userview')->with('error', 'Paiement introuvable ou déjà traité.');
            }

            $provider = new PayPal;
            $provider->setApiCredentials(config('paypal'));
            $provider->getAccessToken();

            $capture = $provider->capturePaymentOrder($request->query('token'));

            if (($capture['status'] ?? null) !== 'COMPLETED') {
                session()->forget('pending_payment');
                return redirect()->route('payment.cancel')->with('error', "Le paiement PayPal n'a pas été confirmé.");
            }

            $paiement = $this->recordPaiement(
                $pending['type'],
                $pending['formation_id'] ?? null,
                (float) $pending['amount'],
                'paypal',
                $capture['id'] ?? $request->query('token')
            );

            $this->applyPaymentEffects($paiement);

            session()->forget('pending_payment');

            return redirect()->route('userview')->with('success', 'Paiement effectué avec succès.');
        }

        // Retour Stripe : le paiement a déjà été vérifié et enregistré dans processStripePayment().
        return redirect()->route('userview')->with('success', 'Paiement effectué avec succès.');
    }

    public function cancel()
    {
        session()->forget('pending_payment');
        return redirect()->back()->with('error', 'Paiement annulé.');
    }

    public function showFormationForm($id)
    {
        $formation = FormationInteractive::find($id);

        if (!$formation) {
            return redirect()->back()->with('error', 'Formation non trouvée');
        }

        return view('partials.paiementFormation', compact('formation'));
    }
}
