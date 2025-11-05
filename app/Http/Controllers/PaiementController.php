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
        Stripe::setApiKey(config('stripe.secret'));
    }

    public function processPayment(Request $request, $type, $provider)
    {
        if ($provider == 'stripe') {
            return $this->processStripePayment($request, $type);
        } elseif ($provider == 'paypal') {
            return $this->processPayPalPayment($request, $type);
        }

        return back()->with('error', 'Fournisseur de paiement non pris en charge.');
    }

    private function processStripePayment(Request $request, $type)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
        $charge = Charge::create([
            'prix' => $this->getAmountBasedOnType($request,$type),
            'currency' => 'eur',
            'source' => $request->stripeToken,
            'description' => 'Payment for ' . $type,
        ]);

        return redirect()->route('payment.success')->with([
            'type' => $type,
            'provider' => 'stripe',
            'prix' => $charge->prix,
            'currency' => $charge->currency,
        ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function generateInvoiceNumber()
    {
        return 'FacTS-' . time() . '-' . uniqid();
    }

    private function getAmountBasedOnType(Request $request ,$type)
    {
        // Déterminez le montant à payer en fonction du type (premium ou formation)
        if ($type == 'premium') {
            return 25; 
        } elseif ($type == 'formation') {
            return $request->prix; 
        }

        return 0;
    }

    private function processPayPalPayment(Request $request, $type)
    {
        $provider = new \Srmklive\PayPal\Services\PayPal;
    
        // Configurez les informations d'identification de l'API PayPal
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();
    
        // Créer une commande PayPal
        $order = $provider->createOrder([
            "intent" => "CAPTURE",
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "EUR", 
                        "value" => $this->getAmountBasedOnType($request, $type),
                    ],
                ],
            ],
            "application_context" => [
                "cancel_url" => route('payment.cancel'),
                "return_url" => route('payment.success'),
            ],
        ]);
    
        // Vérifiez si la réponse contient des erreurs
        if (isset($order['error'])) {
            return redirect()->route('payment.cancel')->with('error', 'Une erreur est survenue : ' . $order['error']['message']);
        }
    
        // Vérifiez si les liens existent dans la réponse
        if (isset($order['links']) && is_array($order['links'])) {
            foreach ($order['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return redirect($link['href']);
                }
            }
        }
    
        return redirect()->route('payment.cancel')->with('error', 'Une erreur est survenue, veuillez réessayer.');
    }

    public function success(Request $request,)
    {
        // Traitement du paiement réussi
        $provider = $request->input('provider');
        $transaction = new Paiement();
        // Enregistrer la transaction dans la base de données
        $transaction->paddle_id = Auth::id();
        $transaction->provider = $provider; 
        $transaction->status = 'Complété';
        $transaction->user_id = Auth::id();
        $transaction->invoice_number = $this->generateInvoiceNumber();
        $transaction->prix =$request->prix;
        $transaction->currency = $request->currency;
        $transaction->billed_at = now();

        if ($request->type == 'premium') {

            $user = Auth::user();

            // Mettre à jour le statut premium de l'utilisateur
            $user->is_premium = true;
            $user->save();

            $transaction->formation_id = null;

            Souscription::create([
                'trial_ends_at' => now()->addDays(30),
                'trial_starts_at' => now(),
                'user_id' => Auth::id(),
                'transaction_id' =>$this. $transaction->id,
            ]);

            
        } elseif ($request->type == 'formation') {
            $transaction->formation_id = $request->formation_id;
            SystemeNotification::create([
                'user_id' => Auth::id(),
                'formation_id'=> $request->formation_id,
                'message' => 'Vous avez une nouvelle inscription à la formation ' .$request->formation->Titre  . ' Le contact de l\'intéréssé est : ' . Auth::user()->email .'Veuilez le contacter dans les 48h !!!',

            ]);
        }

        $transaction->save();

        

        // Envoyer la notification
        UserNotification::create([
            'user_id' => Auth::id(),
            'message' => $request->type == 'premium' ? 'Votre abonnement premium est actif pour 30 jours à compter du :'.now() : 
                'Votre inscription à la formation' . $request->formation->Titre . 'a été enrégistrée . Vous serez contactez dans les prochaines 48 heures pour la planification .Veillez rester joignable ,MERCI',
        ]);


        return redirect()->route('userview')->with('success', 'Paiement effectué avec succès.');
    }

    public function cancel()
    {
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