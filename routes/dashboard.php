<?php

use Illuminate\Support\Facades\Route;
use Codianselme\LaraSygmef\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Dashboard e-MECeF Routes
|--------------------------------------------------------------------------
*/

Route::prefix('emecf')->name('emecf.dashboard.')->middleware(['web', 'auth', 'verified'])->group(function () {
    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('index');
    
    // Gestion des factures
    Route::get('/invoices', [DashboardController::class, 'invoices'])->name('invoices');
    Route::get('/invoices/create', [DashboardController::class, 'create'])->name('create');
    
    Route::post('/invoices', [DashboardController::class, 'store'])
        ->name('store');
    
    Route::get('/invoices/{id}', [DashboardController::class, 'show'])
        ->where('id', '[0-9]+')
        ->name('show');
    
    // Actions sur les factures
    Route::post('/invoices/{id}/confirm', [DashboardController::class, 'confirm'])
        ->where('id', '[0-9]+')
        ->name('confirm');
        
    // Route spéciale pour le mode Démo (Confirmation par UID sans ID local)
    Route::post('/invoices/confirm-by-uid', [DashboardController::class, 'confirmByUid'])
        ->name('confirm_by_uid');
        
    Route::post('/invoices/{id}/cancel', [DashboardController::class, 'cancel'])
        ->where('id', '[0-9]+')
        ->name('cancel');
});
