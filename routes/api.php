<?php

use App\Domains\Settings\ManageUsers\Api\Controllers\UserController;
use App\Domains\Vault\ManageVault\Api\Controllers\VaultController;
use Illuminate\Support\Facades\Route;
use App\Domains\Contact\ManageContact\Api\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the bootstrap/app.php file and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->name('api.')->group(function () {
    // users
    Route::get('user', [UserController::class, 'user']);
    Route::apiResource('users', UserController::class)->only(['index', 'show']);

    // vaults
    Route::apiResource('vaults', VaultController::class);

    Route::get('contacts', [ContactController::class, 'index']);
    Route::get('contacts/stats', [ContactController::class, 'stats']);
    Route::get('contacts/favorites', [ContactController::class, 'favorites']);

    Route::get('contacts/{contactId}', [ContactController::class, 'show']);
    Route::post('contacts/{contactId}/favorite', [ContactController::class, 'favorite']);
    Route::delete('contacts/{contactId}/favorite', [ContactController::class, 'unfavorite']);
    Route::patch('contacts/{contactId}/favorite', [ContactController::class, 'toggleFavorite']);
    Route::put('contacts/{contactId}/note', [ContactController::class, 'updateNote']);
});
