<?php

use App\Http\Controllers\Doctor\LabsController;

Route::prefix('lab')->middleware(['auth', 'role:lab'])->group(function () {

    Route::prefix('lab')->name('lab.')->group(function () {

        Route::get('/prescription/view', [LabsController::class, 'labUserView'])->name('prescription.view');

        Route::get('/report/view/{id}', [LabsController::class, 'reportView'])->name('report.view');

        Route::post('/lab-report/attachment-save', [LabsController::class, 'saveAttachment'])->name('attachment.save');

        Route::get('/prescription/delete/{id}', [LabsController::class, 'delete'])->name('prescription.delete');
    });


});
