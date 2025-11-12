<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\ChauffeurController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\EntretienController;
use App\Http\Controllers\CarburantController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\AuthController;





/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/test', function () {
    return response()->json(['message' => 'API Laravel fonctionne !']);
});

// ----------------------- Véhicules -----------------------
Route::get('/vehicules', [VehiculeController::class, 'index']);
Route::post('/vehicules', [VehiculeController::class, 'store']);
Route::get('/vehicules/{id_vehicule}', [VehiculeController::class, 'show']);
Route::put('/vehicules/{id_vehicule}', [VehiculeController::class, 'update']);
Route::delete('/vehicules/{id_vehicule}', [VehiculeController::class, 'destroy']);

// ----------------------- Chauffeurs -----------------------
Route::get('/chauffeurs', [ChauffeurController::class, 'index']);
Route::post('/chauffeurs', [ChauffeurController::class, 'store']);
Route::get('/chauffeurs/{id_chauffeur}', [ChauffeurController::class, 'show']);
Route::put('/chauffeurs/{id_chauffeur}', [ChauffeurController::class, 'update']);
Route::delete('/chauffeurs/{id_chauffeur}', [ChauffeurController::class, 'destroy']);

// ----------------------- Missions -----------------------
Route::get('/missions', [MissionController::class, 'index']);
Route::post('/missions', [MissionController::class, 'store']);
Route::get('/missions/{id_mission}', [MissionController::class, 'show']);
Route::put('/missions/{id_mission}', [MissionController::class, 'update']);
Route::delete('/missions/{id_mission}', [MissionController::class, 'destroy']);

// ----------------------- Entretiens -----------------------
Route::get('/entretiens', [EntretienController::class, 'index']);
Route::post('/entretiens', [EntretienController::class, 'store']);
Route::get('/entretiens/{id_entretien}', [EntretienController::class, 'show']);
Route::put('/entretiens/{id_entretien}', [EntretienController::class, 'update']);
Route::delete('/entretiens/{id_entretien}', [EntretienController::class, 'destroy']);

// ----------------------- Carburants -----------------------
Route::get('/carburants', [CarburantController::class, 'index']);
Route::post('/carburants', [CarburantController::class, 'store']);
Route::get('/carburants/{id_carburant}', [CarburantController::class, 'show']);
Route::put('/carburants/{id_carburant}', [CarburantController::class, 'update']);
Route::delete('/carburants/{id_carburant}', [CarburantController::class, 'destroy']);

Route::post('/rapport/cout-par-vehicule', [RapportController::class, 'coutParVehicule']);
// Rapport coût total par véhicule entre deux dates

// Top 10 des entretiens les plus coûteux
Route::get('/rapport/top-entretiens', [RapportController::class, 'topEntretiens']);

Route::post('/rapport/consommation-carburant', [RapportController::class, 'consommationCarburant'])
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);



// routes/api.php
Route::post('/admin/login', [AdminAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/admin/logout', [AdminAuthController::class, 'logout']);
    Route::get('/admin/me', [AdminAuthController::class, 'me']);
});



// ----------------------- Utilisateurs -----------------------
Route::get('/utilisateurs', [UtilisateurController::class, 'index']);
Route::post('/utilisateurs', [UtilisateurController::class, 'store']);
Route::get('/utilisateurs/{id_utilisateur}', [UtilisateurController::class, 'show']);
Route::put('/utilisateurs/{id_utilisateur}', [UtilisateurController::class, 'update']);
Route::delete('/utilisateurs/{id_utilisateur}', [UtilisateurController::class, 'destroy']);



Route::post('/login', [AuthController::class, 'login']);





