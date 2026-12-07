<?php

use App\Http\Controllers\CampaignController;
use App\Http\Controllers\JuntaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CampaignController::class, 'show'])->name('campaign.show');
Route::post('/opinion', [CampaignController::class, 'store'])
    ->middleware('throttle:12,1')->name('campaign.store');

Route::get('/junta/acceso', [JuntaController::class, 'loginForm'])->middleware('guest')->name('login');
Route::post('/junta/acceso', [JuntaController::class, 'login'])
    ->middleware(['guest', 'throttle:5,1'])->name('junta.login');
Route::middleware(['auth', 'cache.headers:private;no_store'])->group(function () {
    Route::get('/junta', [JuntaController::class, 'index'])->name('junta.index');
    Route::post('/junta/salir', [JuntaController::class, 'logout'])->name('junta.logout');
});
