<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Souscription;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GraphController extends Controller
{
    public function getSubscriptionData()
    {
        // Obtenir les abonnements groupés par mois
        $subscriptions = Souscription::selectRaw('COUNT(*) as count, MONTH(created_at) as month')
            ->groupBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        // Assurez-vous que chaque mois est représenté, même s'il n'y a pas d'abonnements
        $subscriptionData = array_fill(1, 12, 0);
        foreach ($subscriptions as $month => $count) {
            $subscriptionData[$month] = $count;
        }

        return response()->json($subscriptionData);
    }

    public function getTransactionData()
    {
        // Obtenir les transactions groupées par type (premium vs formation)
        $premiumCount = Paiement::where('type', 'premium')->sum('prix');
        $formationCount = Paiement::where('type', 'formation')->sum('prix');

        return response()->json([
            'premium' => $premiumCount,
            'formation' => $formationCount,
        ]);
    }
}