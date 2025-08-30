<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController; // <-- VÉRIFIEZ BIEN CETTE LIGNE

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route publique pour la connexion
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées par l'authentification
Route::middleware('auth:sanctum')->group(function () {
    // Route pour la déconnexion
    Route::post('/logout', [AuthController::class, 'logout']);

    // Route de test pour voir si on est bien connecté
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});