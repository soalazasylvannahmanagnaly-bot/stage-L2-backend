<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicule;
use App\Models\Carburant;
use App\Models\Entretien;

class RapportController extends Controller
{
    /**
     * Calculer le coût total (carburant + entretien) par véhicule entre deux dates
     */
    public function coutParVehicule(Request $request)
    {
        $validated = $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $dateDebut = $validated['date_debut'];
        $dateFin = $validated['date_fin'];

        $vehicules = Vehicule::with(['carburants', 'entretiens'])->get();

        $rapport = $vehicules->map(function ($vehicule) use ($dateDebut, $dateFin) {
            $totalCarburant = $vehicule->carburants()
                ->whereBetween('date_achat', [$dateDebut, $dateFin])
                ->sum('prix_total');

            $totalEntretien = $vehicule->entretiens()
                ->whereBetween('date_entretien', [$dateDebut, $dateFin])
                ->sum('cout');

            return [
                'vehicule' => $vehicule->immatriculation,
                'marque' => $vehicule->marque,
                'modele' => $vehicule->modele,
                'total_carburant' => $totalCarburant,
                'total_entretien' => $totalEntretien,
                'total_general' => $totalCarburant + $totalEntretien,
            ];
        });

        return response()->json($rapport, 200);
    }

    /**
     * 🔝 Retourne les 5 entretiens les plus coûteux
     */
    public function topEntretiens()
    {
        $entretiens = Entretien::with('vehicule')
            ->orderByDesc('cout')
            ->take(5)
            ->get();

        return response()->json($entretiens, 200);
    }

    /**
     * Consommation carburant par véhicule entre deux dates
     * Prix unitaire = prix_total / quantite
     * Coût total = somme(prix_total)
     */
    public function consommationCarburant(Request $request)
{
    // Vérifier si les dates arrivent bien
    // Log::info($request->all());

    $validated = $request->validate([
        'date_debut' => 'required|date',
        'date_fin' => 'required|date|after_or_equal:date_debut',
    ]);


        $dateDebut = $validated['date_debut'];
        $dateFin = $validated['date_fin'];

        $vehicules = Vehicule::with(['carburants' => function($q) use ($dateDebut, $dateFin) {
            $q->whereBetween('date_achat', [$dateDebut, $dateFin]);
        }])->get();

        $rapport = $vehicules->map(function ($vehicule) {
            $carburants = $vehicule->carburants;

            $totalQuantite = $carburants->sum('quantite');
            $totalCarburant = $carburants->sum('prix_total');

            // Calcul du prix unitaire moyen : totalCarburant / totalQuantite
            $prixUnitaire = $totalQuantite > 0 ? $totalCarburant / $totalQuantite : 0;

            return [
                'vehicule' => $vehicule->immatriculation,
                'marque' => $vehicule->marque,
                'modele' => $vehicule->modele,
                'total_quantite' => round($totalQuantite, 2),
                'prix_unitaire' => round($prixUnitaire, 2),
                'total_carburant' => round($totalCarburant, 2), // somme(prix_total)
            ];
        });

        return response()->json($rapport, 200);
    }
}
