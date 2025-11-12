<?php

namespace App\Http\Controllers;

use App\Models\Entretien;
use Illuminate\Http\Request;

class EntretienController extends Controller
{
    /**
     * Lister tous les entretiens
     */
    public function index()
    {
        // Charger les entretiens avec le véhicule associé
        $entretiens = Entretien::with('vehicule')->get();
        return response()->json($entretiens, 200);
    }

    /**
     * Ajouter un entretien
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_entretien' => 'required|date',
            'description' => 'required|string',
            'cout' => 'required|numeric',
            'garage' => 'required|string',
            'vehicule_id' => 'required|exists:vehicules,id_vehicule',
        ]);

        $entretien = Entretien::create($validated);

        return response()->json($entretien, 201);
    }

    /**
     * Afficher un entretien
     */
    public function show($id_entretien)
    {
        $entretien = Entretien::with('vehicule')->find($id_entretien);

        if (!$entretien) {
            return response()->json(['message' => 'Entretien non trouvé'], 404);
        }

        return response()->json($entretien, 200);
    }

    /**
     * Modifier un entretien
     */
    public function update(Request $request, $id_entretien)
    {
        $entretien = Entretien::find($id_entretien);

        if (!$entretien) {
            return response()->json(['message' => 'Entretien non trouvé'], 404);
        }

        $validated = $request->validate([
            'date_entretien' => 'required|date',
            'description' => 'required|string',
            'cout' => 'required|numeric',
            'garage' => 'required|string',
            'vehicule_id' => 'required|exists:vehicules,id_vehicule',
        ]);

        $entretien->update($validated);

        return response()->json($entretien, 200);
    }

    /**
     * Supprimer un entretien
     */
    public function destroy($id_entretien)
    {
        $entretien = Entretien::find($id_entretien);

        if (!$entretien) {
            return response()->json(['message' => 'Entretien non trouvé'], 404);
        }

        $entretien->delete();

        return response()->json(['message' => 'Entretien supprimé'], 200);
    }
}
