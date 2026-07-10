<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\ManifestController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\WhatsAppSimulatorController;
use App\Http\Controllers\MasterResiController;
use App\Http\Controllers\CustomerController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Webhook simulation (exempt from middleware for simulation convenience, but works with csrf inside forms)
Route::post('/simulator/webhook', [WhatsAppSimulatorController::class, 'webhook'])->name('simulator.webhook');

// Protected Dashboard and Logistics Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });
    
    Route::get('/dashboard', [PaketController::class, 'index'])->name('dashboard');
    Route::post('/pakets', [PaketController::class, 'store'])->name('pakets.store');
    Route::get('/barcode/{no_resi}', [PaketController::class, 'barcode'])->name('barcode.generate');

    // Customer Autocomplete
    Route::get('/customers/search', [CustomerController::class, 'search'])->name('customers.search');

    // Master Resi
    Route::get('/master-resi', [MasterResiController::class, 'index'])->name('master-resi.index');
    Route::post('/master-resi', [MasterResiController::class, 'store'])->name('master-resi.store');

    // Manifests
    Route::get('/manifests', [ManifestController::class, 'index'])->name('manifests.index');
    Route::get('/manifests/create', [ManifestController::class, 'create'])->name('manifests.create');
    Route::post('/manifests', [ManifestController::class, 'store'])->name('manifests.store');
    Route::get('/manifests/{manifest}', [ManifestController::class, 'show'])->name('manifests.show');
    Route::post('/manifests/{manifest}/start', [ManifestController::class, 'startDelivery'])->name('manifests.start');
    Route::post('/manifests/{manifest}/complete', [ManifestController::class, 'completeDelivery'])->name('manifests.complete');

    // Returs
    Route::get('/returs', [ReturController::class, 'index'])->name('returs.index');
    Route::get('/returs/{retur}/print', [ReturController::class, 'printLabel'])->name('returs.print');
    Route::post('/returs/{retur}/status', [ReturController::class, 'updateStatus'])->name('returs.update-status');

    // Simulator
    Route::get('/simulator', [WhatsAppSimulatorController::class, 'index'])->name('simulator.index');
    Route::post('/simulator/trigger-reminder/{paket}', [WhatsAppSimulatorController::class, 'triggerReminder'])->name('simulator.trigger-reminder');
});
