<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use Illuminate\Http\Request;

class MissionController extends Controller
{
    // ✅ Lister toutes les missions avec relations
    public function index()
    {
        $missions = Mission::with(['vehicule', 'chauffeur'])->get();
        return response()->json($missions, 200);
    }

    // ✅ Ajouter une mission
   // ✅ Ajouter une mission
public function store(Request $request)
{
    $validated = $request->validate([
        'objet' => 'required|string|max:255',
        'client' => 'required|string|max:255',
        'lieu_depart' => 'required|string|max:255',
        'lieu_arrivee' => 'required|string|max:255',
        'date_depart' => 'required|date',
        'date_retour' => 'nullable|date|after_or_equal:date_depart',
        'kilometrage' => 'nullable|integer|min:0',
        'remarque' => 'nullable|string',
        'vehicule_id' => 'required|exists:vehicules,id_vehicule',
        'chauffeur_id' => 'required|exists:chauffeurs,id_chauffeur',
    ]);

    // Vérifier chevauchement
    $conflict = Mission::where('vehicule_id', $validated['vehicule_id'])
        ->where(function($query) use ($validated) {
            $query->whereBetween('date_depart', [$validated['date_depart'], $validated['date_retour']])
                  ->orWhereBetween('date_retour', [$validated['date_depart'], $validated['date_retour']])
                  ->orWhere(function($q) use ($validated) {
                      $q->where('date_depart', '<=', $validated['date_depart'])
                        ->where('date_retour', '>=', $validated['date_retour']);
                  });
        })
        ->exists();

    if ($conflict) {
        return response()->json(['message' => 'Ce véhicule est déjà assigné à une mission pour cette période.'], 422);
    }

    $mission = Mission::create($validated);
    return response()->json($mission, 201);
}


    // ✅ Afficher une mission spécifique
    public function show($id)
    {
        $mission = Mission::with(['vehicule', 'chauffeur'])->findOrFail($id);
        return response()->json($mission, 200);
    }

    // ✅ Modifier une mission
    // ✅ Modifier une mission
public function update(Request $request, $id)
{
    $mission = Mission::findOrFail($id);

    $validated = $request->validate([
        'objet' => 'required|string|max:255',
        'client' => 'required|string|max:255',
        'lieu_depart' => 'required|string|max:255',
        'lieu_arrivee' => 'required|string|max:255',
        'date_depart' => 'required|date',
        'date_retour' => 'nullable|date|after_or_equal:date_depart',
        'kilometrage' => 'nullable|integer|min:0',
        'remarque' => 'nullable|string',
        'vehicule_id' => 'required|exists:vehicules,id_vehicule',
        'chauffeur_id' => 'required|exists:chauffeurs,id_chauffeur',
    ]);

    // Vérifier chevauchement, exclure mission actuelle
    $conflict = Mission::where('vehicule_id', $validated['vehicule_id'])
        ->where('id_mission', '<>', $id)
        ->where(function($query) use ($validated) {
            $query->whereBetween('date_depart', [$validated['date_depart'], $validated['date_retour']])
                  ->orWhereBetween('date_retour', [$validated['date_depart'], $validated['date_retour']])
                  ->orWhere(function($q) use ($validated) {
                      $q->where('date_depart', '<=', $validated['date_depart'])
                        ->where('date_retour', '>=', $validated['date_retour']);
                  });
        })
        ->exists();

    if ($conflict) {
        return response()->json(['message' => 'Ce véhicule est déjà assigné à une mission pour cette période.'], 422);
    }

    $mission->update($validated);
    return response()->json($mission, 200);
}


    // ✅ Supprimer une mission
    public function destroy($id)
    {
        $mission = Mission::findOrFail($id);
        $mission->delete();
        return response()->json(['message' => 'Mission supprimée avec succès'], 200);
    }
}