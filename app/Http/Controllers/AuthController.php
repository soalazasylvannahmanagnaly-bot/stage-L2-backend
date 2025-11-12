<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email_utilisateur' => 'required|email',
            'password_utilisateur' => 'required',
        ]);

        $user = Utilisateur::where('email_utilisateur', $request->email_utilisateur)->first();

        if (!$user || !Hash::check($request->password_utilisateur, $user->password_utilisateur)) {
            return response()->json(['message' => 'Identifiants incorrects'], 401);
        }

        // Retourner l'utilisateur sans token
        return response()->json([
            'message' => 'Connexion réussie',
            'user' => $user
        ]);
    }
}
