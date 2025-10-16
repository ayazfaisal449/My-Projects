<?php

Route::prefix('doctor_nurse')
    ->name('doctor_nurse.')
    ->group(function () {
        Route::view('/dashboard', 'doctor.dashboard.index')
             ->name('dashboard');
});

Route::prefix('hospital_nurse')
    ->name('hospital_nurse.')
    ->group(function () {
        Route::view('/dashboard', 'hospital.dashboard.index')
             ->name('dashboard');
});
