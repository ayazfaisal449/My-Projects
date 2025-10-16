<?php

use App\Http\Controllers\Hospital\AppointmentsController;
use App\Http\Controllers\Hospital\Billing\AccountingController;
use App\Http\Controllers\Hospital\Billing\BillingController;
use App\Http\Controllers\Hospital\Billing\EobController;
use App\Http\Controllers\Hospital\CommunicationController;
use App\Http\Controllers\Hospital\DashboardController;
use App\Http\Controllers\Hospital\DoctorController;
use App\Http\Controllers\Hospital\FrequentlyAskedQuestionController;
use App\Http\Controllers\Hospital\LabsController;
use App\Http\Controllers\Hospital\PatientsController;
use App\Http\Controllers\Hospital\PharmaciesController;
use App\Http\Controllers\Hospital\ProfileController;
use App\Http\Controllers\Hospital\ReportsController;
use Illuminate\Support\Facades\Route;

Route::prefix('hospital')
    ->middleware(['auth', 'role:hospital|hospital nurse|hospital user'])
    ->name('hospital.')
    ->group(function () {
        Route::middleware('subscription:hospital')->group(function () {

            // ========================
            // Dashboard Module
            // ========================
            Route::prefix('dashboard')->group(function () {
                Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
                Route::get('/calendar-events', [DashboardController::class, 'getCalendarEvents'])->name('calendar.events');
                Route::post('/add-to-google-calendar', [DashboardController::class, 'addToGoogleCalendar']);
                Route::post('/remove-from-google-calendar', [DashboardController::class, 'removeFromGoogleCalendar']);
            });

            // ========================
            // Profile Module
            // ========================
            Route::prefix('profile')->name('profile.')->group(function () {
                // Main Profile
                Route::get('/', [ProfileController::class, 'view'])
                    ->name('view'); // "hospital.profile.view"
                Route::post('/update', [ProfileController::class, 'updateProfile'])
                    ->name('update'); // "hospital.profile.update"
                Route::post('/update/image', [ProfileController::class, 'profileImageUpdate'])
                    ->name('update.image'); // "hospital.profile.update.image"
                Route::post('/change/password', [ProfileController::class, 'profileChangePassword'])
                    ->name('change.password'); // "hospital.profile.change.password"

                // Nurse Submodule
                Route::prefix('nurse')->name('nurse.')->group(function () {
                    Route::post('/store', [ProfileController::class, 'storeNurse'])
                        ->name('store'); // "hospital.profile.nurse.store"
                    Route::get('/view/{id}', [ProfileController::class, 'viewNurse'])
                        ->name('view'); // "hospital.profile.nurse.view"
                    Route::delete('/delete/{id}', [ProfileController::class, 'destroyNurse'])
                        ->name('delete'); // "hospital.profile.nurse.delete"
                });

                // Vaccine Submodule
                Route::prefix('vaccine')->name('vaccine.')->group(function () {
                    Route::post('/store', [ProfileController::class, 'storeVaccine'])
                        ->name('store'); // "hospital.profile.vaccine.store"
                    Route::post('/update/{id}', [ProfileController::class, 'updateVaccine'])
                        ->name('update'); // "hospital.profile.vaccine.update"
                });

                // Role/Permission Submodule
                Route::prefix('role')->name('role.')->group(function () {
                    Route::post('/store', [ProfileController::class, 'storeRolesAndPermissions'])
                        ->name('store'); // "hospital.profile.role.store"
                    Route::get('/edit/{id}', [ProfileController::class, 'editRolesAndPermissions'])
                        ->name('edit'); // "hospital.profile.role.edit"
                    Route::post('/update/{id}', [ProfileController::class, 'updateRolesAndPermissions'])
                        ->name('update'); // "hospital.profile.role.update"
                });
            });

            Route::prefix('doctors')->name('doctors.')->group(function () {
                Route::get('/', [DoctorController::class, 'index'])
                    ->name('index');
                Route::get('/create', [DoctorController::class, 'create'])
                    ->name('create');
                Route::post('/store', [DoctorController::class, 'store'])
                    ->name('store');
                Route::get('/view/{id}', [DoctorController::class, 'view'])
                    ->name('view');
                // Route::post('/update/{id}', [DoctorController::class, 'update'])
                //     ->name('update');
                Route::delete('/delete/{id}', [DoctorController::class, 'destroy'])
                    ->name('delete');

            });

            Route::prefix('appointments')->name('appointments.')->group(function () {
                Route::match(['get', 'post'], '/', [AppointmentsController::class, 'index'])
                    ->name('index');
                Route::get('/create/{id}', [AppointmentsController::class, 'create'])
                    ->name('create');
                Route::post('/store', [AppointmentsController::class, 'store'])
                    ->name('store');
                Route::get('/view/{id}', [AppointmentsController::class, 'view'])
                    ->name('view');

                Route::post('/{encryptedId}/approve', [AppointmentsController::class, 'approve'])
                    ->name('approve');

                Route::post('/{encryptedId}/reject', [AppointmentsController::class, 'reject'])
                    ->name('reject');

                Route::post('/reschedule', [AppointmentsController::class, 'reschedule'])
                    ->name('reschedule');

                Route::get('/details/{id}', [AppointmentsController::class, 'getAppointmentDetails'])
                    ->name('details');
                // Route::post('/filter', [AppointmentsController::class, 'filter'])->name('filter');

            });

            Route::prefix('pharmacies')->name('pharmacies.')->group(function () {
                Route::get('/', [PharmaciesController::class, 'index'])->name('index');
                Route::post('/', [PharmaciesController::class, 'index'])->name('search');
                Route::post('/store', [PharmaciesController::class, 'store'])->name('store');
                Route::put('/affiliations/{id}', [PharmaciesController::class, 'updateAffiliation'])
                    ->name('update-affiliation');
                Route::put('/affiliations/{id}', [PharmaciesController::class, 'updateAffiliation'])
                    ->name('update-affiliation');
                Route::put('/{id}/status', [PharmaciesController::class, 'updateStatus'])
                    ->name('update-status');

                Route::get('{pharmacy}/prescriptions', [PharmaciesController::class, 'prescriptionIndex'])->name('prescription.index');
                Route::get('/prescriptions/{prescription}', [PharmaciesController::class, 'viewPrescription'])->name('prescription.view');
                Route::delete('/prescriptions/{prescription}', [PharmaciesController::class, 'deletePrescription'])->name('prescription.delete');
            });

            Route::prefix('labs')->name('labs.')->group(function () {

                Route::get('/index', [LabsController::class, 'index'])->name('index');

                Route::post('/store', [LabsController::class, 'store'])->name('store');

                Route::post('/update/{id}', [LabsController::class, 'updateStatus'])->name('update');

                Route::get('/prescription/view/{id}', [LabsController::class, 'prescriptionlisting'])->name('prescription.view');

                Route::get('/report/view/{id}', [LabsController::class, 'reportView'])->name('report.view');

                Route::post('/report/attachment-save', [LabsController::class, 'saveAttachment'])->name('attachment.save');

                Route::get('/prescription/delete/{id}', [LabsController::class, 'delete'])->name('prescription.delete');

                Route::get('/test_report/listing', [LabsController::class, 'delete'])->name('test_report.listing'); //

                Route::post('/download-report/{filename}', [LabsController::class, 'download'])->name('report.download');
            });

            Route::prefix('patients')->name('patients.')->group(function () {
                Route::get('/', [PatientsController::class, 'index'])
                    ->name('index');
                Route::get('/create', [PatientsController::class, 'create'])
                    ->name('create');
                Route::post('/store', [PatientsController::class, 'store'])
                    ->name('store');
                Route::get('/view/{id}', [PatientsController::class, 'view'])
                    ->name('view');
                Route::post('/update/{id}', [PatientsController::class, 'update'])
                    ->name('update');
                Route::delete('/delete/{id}', [PatientsController::class, 'destroy'])
                    ->name('delete');
            });
            // Faqs
            Route::prefix('faqs')->name('faqs.')->group(function () {
                Route::match(['get', 'post'], '/', [FrequentlyAskedQuestionController::class, 'index'])
                    ->name('index');
                Route::post('/store', [FrequentlyAskedQuestionController::class, 'store'])
                    ->name('store');
            });

            Route::prefix('communication')->name('communication.')->group(function () {

                Route::get('/', [CommunicationController::class, 'index'])->name('index');

                Route::post('/{conversation}', [CommunicationController::class, 'reply'])->name('reply');

                Route::get('/attachment/{id}', [CommunicationController::class, 'download'])->name('download');

                Route::get('/initiate/{id}', [CommunicationController::class, 'initializeChat'])->name('initiate');

                Route::put('/initiate-new-chat', [CommunicationController::class, 'initializeChat'])->name('initiate-new-chat');
            });

            Route::prefix('billing')->name('billing.')->group(function () {
                Route::get('/', [BillingController::class, 'index'])->name('index');
                Route::get('/manual_claim_1500', [BillingController::class, 'ManualClaim1500'])->name('manual_claim_1500.view');
                Route::get('/manual_claim_ub04', [BillingController::class, 'ManualClaimUb04'])->name('manual_claim_ub04.view');
                Route::get('/invoice', [BillingController::class, 'BillingInvoice'])->name('invoice.view');
                Route::post('/billing_invoice/store', [BillingController::class, 'storeBillingInvoice'])->name('invoice.store');
                Route::post('/billing_invoice/print', [BillingController::class, 'printInvoice'])->name('invoice.print');

                Route::post('/claims/print', [BillingController::class, 'preparePrint'])->name('claims.print');
                Route::get('/claims/print-view/{token}', [BillingController::class, 'printView'])->name('claims.print-view');

                Route::post('/manual_claim_ub04/store', [BillingController::class, 'storeUb04Claim'])->name('ub04.store');
                Route::get('/patients/{id}', [BillingController::class, 'getPatientData']);
                Route::get('/insurance-providers/{id}', [BillingController::class, 'getInsuranceProviderData']);
                // For creating new claims
                Route::post('/billing/claim1500/store', [BillingController::class, 'storeClaim1500'])->name('claim1500.store');

                Route::get('/download/{type}/{claim}', [BillingController::class, 'downloadClaim'])
                    ->name('download');

                Route::prefix('accounting')->name('accounting.')->group(function () {
                    Route::match(['get', 'post'], '/', [AccountingController::class, 'index'])
                        ->name('index');
                });

                Route::get('/invoice/show/{claim}', [BillingController::class, 'showInvoice'])->name('invoice.show');
                Route::get('/manual_claim_1500/show/{claim}', [BillingController::class, 'showClaim1500'])->name('manual_claim_1500.show');
                Route::get('/manual_claim_ub04/show/{claim}', [BillingController::class, 'showClaimUb04'])->name('manual_claim_ub04.show');

                Route::prefix('eobs')->name('eobs.')->group(function () {
                    Route::get('/', [EobController::class, 'index'])->name('index');
                    Route::post('/', [EobController::class, 'store'])->name('store');
                    Route::get('/{eob}', [EobController::class, 'show'])->name('show');
                    Route::put('/{eob}', [EobController::class, 'update'])->name('update');
                    Route::delete('/{eob}', [EobController::class, 'destroy'])->name('destroy');
                    Route::get('/{eob}/download', [EobController::class, 'download'])->name('download');
                    Route::get('/patient/eobs', [EobController::class, 'getPatientEobs'])->name('patient.eobs');
                });

            });

            Route::prefix('reports')->name('reports.')->group(function () {

                Route::match(['get', 'post'], '/', [ReportsController::class, 'index'])->name('index');

            });

            $resources = [
                // 'doctors'       => 'doctors',
                // 'appointments'  => 'appointments',
                'billing' => 'billing',
                // 'communication' => 'communication',
                // 'faqs'          => 'faqs',
                // 'labs'          => 'labs',
                // 'patients'      => 'patients',
                // 'pharmacies'    => 'pharmacies',
                // 'reports' => 'reports',
            ];

            foreach ($resources as $module => $folder) {

                // ========================
                // Main Module Routes
                // ========================
                Route::prefix($module)
                    ->name("{$module}.")
                    ->group(function () use ($module, $folder) {

                        // Listing and
                        if ($module != 'billing') {
                            Route::view('/', "hospital.{$folder}.index")
                                ->name('listing');
                        }

                        Route::view('/view', "hospital.{$folder}.view")
                            ->name('view');

                        // Conditional Create Routes
                        if (in_array($folder, ['patients', 'reports', 'doctors', 'appointments'])) {
                            Route::view('/create', "hospital.{$folder}.create")
                                ->name('create');
                        }

                        // ========================
                        // Special Submodules
                        // ========================
                        // Billing Submodules
                        if ($module === 'billing') {
                            // Route::view('/accounting', "hospital.billing.accounting.index")
                            //     ->name('accounting');
                            // // Route::view('/claims/manual1500', "hospital.billing.claims.manual1500")
                            // //     ->name('claims.manual1500');
                            // Route::view('/claims/manualUB04', "hospital.billing.claims.manualUB04")
                            //     ->name('claims.manualUB04');
                            // Route::view('/eob', "hospital.billing.eob.index")
                            //     ->name('eob');
                            // Route::view('/invoice/create', "hospital.billing.invoice.create")
                            //     ->name('invoice.create');
                        }

                        // Pharmacy Prescriptions
                        // if ($module === 'pharmacies') {
                        //     Route::prefix('prescription')
                        //         ->name('prescription.')
                        //         ->group(function () {
                        //             Route::view('/', "hospital.pharmacies.prescription.index")
                        //                 ->name('listing');
                        //             Route::view('/view', "hospital.pharmacies.prescription.view")
                        //                 ->name('view');
                        //         });
                        // }

                        // Lab Test Reports
                        if ($module === 'labs') {
                            Route::prefix('test-report')
                                ->name('test-report.')
                                ->group(function () {
                                    Route::view('/', "hospital.labs.test_report.index")
                                        ->name('listing');
                                    Route::view('/view', "hospital.labs.test_report.view")
                                        ->name('view');
                                });
                        }
                    }); // Closing the module group
            }
        });
    });
Route::prefix('hospital-user')
    ->name('hospital_user.')
    ->group(function () {
        Route::view('/dashboard', 'hospital.dashboard.index')
            ->name('dashboard');
    });
