<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chauffeur;

class ChauffeurController extends Controller
{
    /**
     * ✅ Afficher tous les chauffeurs
     */
    public function index()
    {
        return response()->json(Chauffeur::all());
    }

    /**
     * ✅ Ajouter un chauffeur
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'telephone' => 'required|string|max:20|unique:chauffeurs',
        ]);

        // statut automatique = true
        $chauffeur = Chauffeur::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'telephone' => $validated['telephone'],
            'statut' => true,
        ]);

        return response()->json($chauffeur, 201);
    }

    /**
     * ✅ Afficher un chauffeur par ID
     */
    public function show($id)
    {
        $chauffeur = Chauffeur::findOrFail($id);
        return response()->json($chauffeur);
    }

    /**
     * ✅ Modifier un chauffeur
     */
    public function update(Request $request, $id)
    {
        $chauffeur = Chauffeur::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'telephone' => 'required|string|max:20|unique:chauffeurs,telephone,' . $id . ',id_chauffeur',
        ]);

        $chauffeur->update($validated);

        return response()->json($chauffeur);
    }

    /**
     * ✅ Supprimer un chauffeur
     */
    public function destroy($id)
    {
        $chauffeur = Chauffeur::findOrFail($id);
        $chauffeur->delete();

        return response()->json(['message' => 'Chauffeur supprimé avec succès']);
    }
}
