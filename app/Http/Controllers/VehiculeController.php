<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicule;
use Illuminate\Support\Facades\Log;

class VehiculeController extends Controller
{
    public function index()
    {
        try {
            $vehicules = Vehicule::all();
            return response()->json($vehicules);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la récupération des véhicules: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur serveur'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'immatriculation' => 'required|string|unique:vehicules',
                'marque' => 'required|string|max:255',
                'modele' => 'required|string|max:255',
                'annee' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            ]);

            $vehicule = Vehicule::create($validated);
            return response()->json($vehicule, 201);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Erreur de validation',
                'details' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erreur création véhicule: ' . $e->getMessage());
            return response()->json([
                'error' => 'Erreur lors de la création du véhicule'
            ], 500);
        }
    }

    public function update(Request $request, $id_vehicule)
    {
        try {
            $vehicule = Vehicule::where('id_vehicule', $id_vehicule)->firstOrFail();

            $validated = $request->validate([
                'immatriculation' => 'required|string|unique:vehicules,immatriculation,' . $id_vehicule . ',id_vehicule',
                'marque' => 'required|string|max:255',
                'modele' => 'required|string|max:255',
                'annee' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            ]);

            $vehicule->update($validated);
            return response()->json($vehicule);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Erreur de validation',
                'details' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erreur modification véhicule: ' . $e->getMessage());
            return response()->json([
                'error' => 'Erreur lors de la modification du véhicule'
            ], 500);
        }
    }

    public function destroy($id_vehicule)
    {
        try {
            $vehicule = Vehicule::where('id_vehicule', $id_vehicule)->firstOrFail();
            $vehicule->delete();
            
            return response()->json(['message' => 'Véhicule supprimé avec succès']);
        } catch (\Exception $e) {
            Log::error('Erreur suppression véhicule: ' . $e->getMessage());
            return response()->json([
                'error' => 'Erreur lors de la suppression du véhicule'
            ], 500);
        }
    }
}