<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Role-specific dashboard routes
    Route::get('/dashboard/monteur', [DashboardController::class, 'monteur'])
        ->name('dashboard.monteur');
    
    // Vehicle creation routes
    Route::get('/dashboard/monteur/vehicle/create', [DashboardController::class, 'createVehicle'])
        ->name('dashboard.monteur.vehicle.create');
    Route::post('/dashboard/monteur/vehicle', [DashboardController::class, 'storeVehicle'])
        ->name('dashboard.monteur.vehicle.store');
    
    Route::get('/dashboard/monteur/vehicle/{vehicle}', [DashboardController::class, 'showVehicle'])
        ->name('dashboard.monteur.vehicle');
    
    Route::get('/dashboard/planner', [DashboardController::class, 'planner'])
        ->name('dashboard.planner');
    
    Route::get('/dashboard/klant', [DashboardController::class, 'klant'])
        ->name('dashboard.klant');
    
    Route::get('/dashboard/inkoper', [DashboardController::class, 'inkoper'])
        ->name('dashboard.inkoper');

    // Module creation routes
    Route::get('/dashboard/inkoper/module/create', [DashboardController::class, 'createModule'])
        ->name('dashboard.inkoper.module.create');
    Route::post('/dashboard/inkoper/module', [DashboardController::class, 'storeModule'])
        ->name('dashboard.inkoper.module.store');
    
    // Module edit routes
    Route::get('/dashboard/inkoper/module/{module}/edit', [DashboardController::class, 'editModule'])
        ->name('dashboard.inkoper.module.edit');
    Route::put('/dashboard/inkoper/module/{module}', [DashboardController::class, 'updateModule'])
        ->name('dashboard.inkoper.module.update');

    // Fallback dashboard route
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user && $user->role) {
            return redirect("/dashboard/{$user->role}");
        }
        return redirect()->route('dashboard.klant');
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Planner routes
    Route::get('/planner', [App\Http\Controllers\DashboardController::class, 'planner'])->name('planner.index');
    Route::post('/planner/timeslot', [App\Http\Controllers\DashboardController::class, 'bookTimeslot'])->name('planner.timeslot.book');
});

require __DIR__.'/auth.php';