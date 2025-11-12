<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    /**
     * ✅ Lister tous les utilisateurs
     */
    public function index()
    {
        return response()->json(Utilisateur::all(), 200);
    }

    /**
     * ✅ Ajouter un nouvel utilisateur
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_utilisateur' => 'required|string|max:100',
            'email_utilisateur' => 'required|email|unique:utilisateurs,email_utilisateur',
            'password_utilisateur' => 'required|min:6',
        ]);

        // Hachage du mot de passe
        $validated['password_utilisateur'] = Hash::make($validated['password_utilisateur']);

        $utilisateur = Utilisateur::create($validated);

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'data' => $utilisateur
        ], 201);
    }

    /**
     * ✅ Afficher un utilisateur spécifique
     */
    public function show($id_utilisateur)
    {
        $utilisateur = Utilisateur::where('id_utilisateur', $id_utilisateur)->first();

        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        return response()->json($utilisateur);
    }

    /**
     * ✅ Modifier un utilisateur
     */
    public function update(Request $request, $id_utilisateur)
    {
        $utilisateur = Utilisateur::where('id_utilisateur', $id_utilisateur)->first();

        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        $validated = $request->validate([
            'nom_utilisateur' => 'sometimes|string|max:100',
            'email_utilisateur' => 'sometimes|email|unique:utilisateurs,email_utilisateur,' . $id_utilisateur . ',id_utilisateur',
            'password_utilisateur' => 'nullable|min:6',
        ]);

        // Si le mot de passe est fourni, on le hache
        if (!empty($validated['password_utilisateur'])) {
            $validated['password_utilisateur'] = Hash::make($validated['password_utilisateur']);
        } else {
            unset($validated['password_utilisateur']);
        }

        $utilisateur->update($validated);

        return response()->json([
            'message' => 'Utilisateur mis à jour avec succès',
            'data' => $utilisateur
        ]);
    }

    /**
     * ✅ Supprimer un utilisateur
     */
    public function destroy($id_utilisateur)
    {
        $utilisateur = Utilisateur::where('id_utilisateur', $id_utilisateur)->first();

        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        $utilisateur->delete();

        return response()->json(['message' => 'Utilisateur supprimé avec succès']);
    }
}
