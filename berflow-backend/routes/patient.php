<?php

use App\Http\Controllers\Patient\AppointmentController;
use App\Http\Controllers\Patient\CommunicationController;
use App\Http\Controllers\Patient\DashboardController;
use App\Http\Controllers\Patient\FrequentlyAskedQuestionController;
use App\Http\Controllers\Patient\PatientAllergyController;
use App\Http\Controllers\Patient\PatientDataController;
use App\Http\Controllers\Patient\PatientDoctorNoteController;
use App\Http\Controllers\Patient\PatientSurgeryController;
use App\Http\Controllers\Patient\PatientVaccineController;
use App\Http\Controllers\Patient\PrescriptionController;
use App\Http\Controllers\Patient\ProfileController;
use App\Http\Controllers\Patient\TestReportsController;
use App\Services\TwilioVideoService;

Route::prefix('patient')
    ->middleware(['auth', 'role:patient'])
    ->group(function () {

        Route::prefix('dashboard')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('patient.dashboard');
            Route::get('/calendar-events', [DashboardController::class, 'getCalendarEvents'])->name('patient.calendar.events');
            Route::post('/add-to-google-calendar', [DashboardController::class, 'addToGoogleCalendar']);
            Route::post('/remove-from-google-calendar', [DashboardController::class, 'removeFromGoogleCalendar']);
        });

        // Route::view('/dashboard', 'patient.dashboard.index')->name('patient.dashboard');

        // Route::middleware('auth')->post('/video/token', [VideoController::class, 'generateToken']);

        Route::middleware(['auth'])->group(function () {
            Route::get('/video/token', [TwilioVideoService::class, 'generateToken']);
        });

        $resources = [
            // 'appointments'  => 'appointments',
            // 'communication' => 'communication',
            // 'faqs'          => 'faqs',
            'test-reports' => 'test_reports',
            // 'prescription'  => 'prescriptions',
        ];

        foreach ($resources as $key => $folder) {

            Route::view("/{$key}-listing", "patient.{$folder}.listing")->name("patient.{$key}.listing");
        }

        Route::prefix('communication')->name('patient.communication.')->group(function () {
            Route::get('/', [CommunicationController::class, 'index'])->name('index');
            Route::post('/{conversation}', [CommunicationController::class, 'reply'])->name('reply');
            Route::get('/attachment/{id}', [CommunicationController::class, 'download'])->name('download');
            Route::get('/initiate/{id}', [CommunicationController::class, 'initializeChat'])->name('initiate');

            Route::put('/initiate-new-chat', [CommunicationController::class, 'initializeChat'])->name('initiate-new-chat');
        });

        Route::get('/appointments-listing', [AppointmentController::class, 'index'])->name('patient.appointments.index');

        Route::get('/appointments-listing', [AppointmentController::class, 'index'])
            ->name('patient.appointments.index');

        Route::get('/appointments/view/{id}', [AppointmentController::class, 'view'])
            ->name('patient.appointments.view');
        Route::match(['GET', 'POST'], 'faqs', [FrequentlyAskedQuestionController::class, 'index'])->name('patient.faqs.index');

        Route::post('/faqs/store', [FrequentlyAskedQuestionController::class, 'store'])->name('patient.faqs.store');

        Route::match(['GET', 'POST'], 'appointments-create', [AppointmentController::class, 'create'])->name('appointments.create');

        Route::match(['GET', 'POST'], 'appointments-create', [AppointmentController::class, 'create'])
            ->name('appointments.create');

        Route::get('/get-doctors-by-hospital/{id}', [AppointmentController::class, 'getDoctorsByHospital'])->name('get.doctors.by.hospital'); //ajax route

        Route::get('/get-all-doctors', [AppointmentController::class, 'getAllDoctors'])->name('get.all.doctors'); //ajax route

        Route::post('/appointments/store', [AppointmentController::class, 'store'])->name('appointments.store');

        Route::get('/profile', [ProfileController::class, 'view'])->name('patient.profile.view');

        Route::get('/profile-create', [ProfileController::class, 'create'])->name('patient.profile.create');

        Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('patient.profile.update');

        Route::post('/profile/store', [ProfileController::class, 'store'])->name('patient.profile.store');

        Route::post('/profile/update/image', [ProfileController::class, 'profileImageUpdate'])->name('patient.profile.update.image');

        Route::post('/profile/change/password', [ProfileController::class, 'profileChangePassword'])->name('patient.profile.change.password');

        Route::get('/patient-data', [PatientDataController::class, 'view'])->name('patient.patient-data.view');

        Route::post('/update-patient-profile-data', [PatientDataController::class, 'updateProfileData'])->name('update.patient.profile-data');

        Route::get('/view-patient-visit-details/{id}', [PatientDataController::class, 'viewVisitDetail'])->name('patient.visits-details');

        Route::resource('patient-vaccines', PatientVaccineController::class);

        Route::resource('patient-allergies', PatientAllergyController::class);

        Route::resource('patient-surgery', PatientSurgeryController::class);

        Route::resource('patient-doctor-note', PatientDoctorNoteController::class);

        Route::get('/prescription-listing', [PrescriptionController::class, 'index'])->name('patient.prescription.listing');

        Route::get('/prescription-view/{appointment}', [PrescriptionController::class, 'view'])->name('patient.prescription.view');

        Route::get('/prescription-create', [PrescriptionController::class, 'create'])->name('patient.prescription.create');

        Route::post('/prescription-update', [PrescriptionController::class, 'update'])->name('patient.prescription.update');

        Route::prefix('patient')->name('patient.')->group(function () {

            Route::get('/test-report', [TestReportsController::class, 'index'])->name('test.reports');

        });

    });
