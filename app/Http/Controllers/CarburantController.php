<?php

namespace App\Http\Controllers;

use App\Models\Carburant;
use Illuminate\Http\Request;

class CarburantController extends Controller
{
    public function index()
    {
        return response()->json(Carburant::with('vehicule')->get(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'station' => 'required|string',
            'emplacement' => 'required|string',
            'produit' => 'required|string',
            'quantite' => 'required|numeric',
            'prix_total' => 'required|numeric',
            'date_achat' => 'required|date',
            'scan_recu' => 'nullable|string',
            'vehicule_id' => 'required|exists:vehicules,id_vehicule',
        ]);

        $carburant = Carburant::create($validated);

        return response()->json($carburant, 201);
    }

    public function show($id_carburant)
    {
        $carburant = Carburant::with('vehicule')->findOrFail($id_carburant);
        return response()->json($carburant, 200);
    }

    public function update(Request $request, $id_carburant)
    {
        $carburant = Carburant::findOrFail($id_carburant);

        $validated = $request->validate([
            'station' => 'required|string',
            'emplacement' => 'required|string',
            'produit' => 'required|string',
            'quantite' => 'required|numeric',
            'prix_total' => 'required|numeric',
            'date_achat' => 'required|date',
            'scan_recu' => 'nullable|string',
            'vehicule_id' => 'required|exists:vehicules,id_vehicule',
        ]);

        $carburant->update($validated);

        return response()->json($carburant, 200);
    }

    public function destroy($id_carburant)
    {
        $carburant = Carburant::findOrFail($id_carburant);
        $carburant->delete();

        return response()->json(['message' => 'Carburant supprimé'], 200);
    }
}
