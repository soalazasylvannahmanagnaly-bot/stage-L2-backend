<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // déjà importé si besoin
use App\Models\Admin;

class AdminAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        // ✅ Vérifie avec MD5
        if (!$admin || md5($request->password) !== $admin->password) {
            return response()->json([
                'success' => false,
                'message' => 'Email ou mot de passe invalide'
            ], 401);
        }

        // Supprime les anciens tokens (optionnel)
        $admin->tokens()->delete();

        // Génère un nouveau token
        $token = $admin->createToken('adminToken')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie',
            'token' => $token,
            'admin' => [
                'id' => $admin->id_admin,
                'email' => $admin->email
            ]
        ], 200);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie'
        ], 200);
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'admin' => $request->user()
        ]);
    }
}