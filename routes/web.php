<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard/monteur', [DashboardController::class, 'monteur'])->name('dashboard.monteur');
    Route::get('/dashboard/klant', [DashboardController::class, 'klant'])->name('dashboard.klant');
    Route::get('/dashboard/inkoper', [DashboardController::class, 'inkoper'])->name('dashboard.inkoper');
    Route::get('/dashboard/planner', [DashboardController::class, 'planner'])->name('dashboard.planner');

    Route::get('/dashboard/monteur/vehicle/{vehicle}', [DashboardController::class, 'showVehicle'])->name('dashboard.monteur.vehicle');
    Route::get('/dashboard/monteur/create-vehicle', [DashboardController::class, 'createVehicle'])->name('dashboard.monteur.create-vehicle');
    Route::post('/dashboard/monteur/store-vehicle', [DashboardController::class, 'storeVehicle'])->name('dashboard.monteur.store-vehicle');

    Route::get('/dashboard/inkoper/create-module', [DashboardController::class, 'createModule'])->name('dashboard.inkoper.create-module');
    Route::post('/dashboard/inkoper/store-module', [DashboardController::class, 'storeModule'])->name('dashboard.inkoper.store-module');
    Route::get('/dashboard/inkoper/edit-module/{module}', [DashboardController::class, 'editModule'])->name('dashboard.inkoper.edit-module');
    Route::put('/dashboard/inkoper/update-module/{module}', [DashboardController::class, 'updateModule'])->name('dashboard.inkoper.update-module');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/dashboard/planner/book-timeslot', [DashboardController::class, 'bookTimeslot'])->name('dashboard.planner.book-timeslot');
});

require __DIR__.'/auth.php';