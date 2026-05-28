<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function ()
{
    return redirect('/login');
});

Route::middleware(['auth'])->group(function ()
{
    /**
     * Dashboard
     */

    Route::get('/dashboard',
        [ProfileController::class, 'dashboard'])
        ->name('dashboard');

    /**
     * Create Profile
     */

    Route::get('/profile/create',
        [ProfileController::class, 'create'])
        ->name('profile.create');

    /**
     * Store Profile
     */

    Route::post('/profile/store',
        [ProfileController::class, 'store'])
        ->name('profile.store');

    /**
     * View Profile
     */

    Route::get('/profile/view/{id}',
        [ProfileController::class, 'view'])
        ->name('profile.view');

    /**
     * Edit Profile
     */

    Route::get('/profile/edit/{id}',
        [ProfileController::class, 'edit'])
        ->name('profile.edit');

    /**
     * Update Profile
     */

  Route::put('/profile/update/{id}',
        [ProfileController::class, 'update'])
        ->name('profile.update');
    /**
     * Delete Profile
     */

    Route::delete('/profile/delete/{id}',
        [ProfileController::class, 'destroy'])
        ->name('profile.delete');
});

require __DIR__.'/auth.php';