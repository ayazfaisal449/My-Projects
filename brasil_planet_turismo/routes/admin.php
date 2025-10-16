<?php

use App\Http\Controllers\Admin\Booking\RoomCategoryController;
use App\Http\Controllers\Admin\Booking\RoomTypeController;
use App\Http\Controllers\Admin\Services\CarTypeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;
use App\Http\Controllers\Admin\Staff\StaffController;
use App\Http\Controllers\Admin\Hotels\HotelsController;
use App\Http\Controllers\Admin\Booking\BookingController;
use App\Http\Controllers\Admin\Holiday\HolidayController;
use App\Http\Controllers\Admin\Profile\ProfileController;
use App\Http\Controllers\Admin\Reports\ReportsController;
use App\Http\Controllers\Admin\Payments\PaymentsController;
use App\Http\Controllers\Admin\Services\ServicesController;
use App\Http\Controllers\Admin\Services\ServicesAgendaController;
use App\Http\Controllers\Admin\Template\TemplateController;
use App\Http\Controllers\Admin\Suppliers\SupplierController;
use App\Http\Controllers\Admin\Settings\ItineraryController;
use App\Http\Controllers\Admin\Settings\HowKnowAboutUsController;
use App\Http\Controllers\Admin\Dashboard\DashboardController;
use App\Http\Controllers\Admin\Statistics\StatisticsController;
use App\Http\Controllers\Admin\RandomPayments\RandomPaymentsController;

Route::group(['prefix' => 'admin', 'middleware' => ['admin']], function () {
    Route::group(['prefix' => 'dashboard'], function () {
        Route::get('/', [DashboardController::class, 'dashboard'])->name('admin.dashboard');

        /*---- Services Not Confirmed ----*/
        Route::group(['prefix' => 'services/not/confirmed'], function () {
            Route::get('/', [ServicesController::class, 'servicesNotConfirmed'])->name('admin.dashboard.services.not.confirmed');
        });

        /*---- Hotels Not Confirmed ----*/
        Route::group(['prefix' => 'hotels/not/confirmed'], function () {
            Route::get('/', [HotelsController::class, 'hotelsNotConfirmed'])->name('admin.dashboard.hotels.not.confirmed');
        });

        /*---- Upcoming Payments ----*/
        Route::group(['prefix' => 'upcoming/payments'], function () {
            Route::get('/', [PaymentsController::class, 'upcomingPayments'])->name('admin.dashboard.upcoming.payments');
        });

        /*---- Upcoming Holiday ----*/
        Route::group(['prefix' => 'upcoming/holiday'], function () {
            Route::get('/', [HolidayController::class, 'upcomingHoliday'])->name('admin.dashboard.upcoming.holiday');
            Route::post('/store', [HolidayController::class, 'store'])->name('admin.dashboard.upcoming.holiday.store');
        });
    });

    /*---- Booking Routes ----*/
    Route::group(['prefix' => 'bookings'], function () {
        Route::get('/', [BookingController::class, 'index'])->name('admin.bookings.index');
        // Step 5 routes will be implemented from scratch
        Route::get('create', [BookingController::class, 'create'])->name('admin.bookings.create');
        Route::post('store', [BookingController::class, 'store'])->name('admin.bookings.store');
        Route::get('edit/{id}', [BookingController::class, 'edit'])->name('admin.bookings.edit');
        Route::get('details', [BookingController::class, 'details'])->name('admin.bookings.details');
        Route::get('total', [BookingController::class, 'totalBookings'])->name('admin.bookings.total');
        Route::get('active', [BookingController::class, 'activeBookings'])->name('admin.bookings.active');
        Route::get('pending', [BookingController::class, 'pendingBookings'])->name('admin.bookings.pending');
        Route::get('detail-info', [BookingController::class, 'bookingDetailInfo']);
        Route::post('filter', [BookingController::class, 'filterBookings'])->name('admin.bookings.filter');
        Route::get('filter-options', [BookingController::class, 'getFilterOptions'])->name('admin.bookings.filter.options');
        // Step 5 Auto-Assignment API Routes
        Route::get('/saved-rooming-list', [BookingController::class, 'getSavedRoomingList'])->name('admin.bookings.saved.rooming.list');
        Route::get('/hotel-room-info', [BookingController::class, 'getHotelRoomInfo'])->name('admin.bookings.hotel.room.info');
        Route::post('/hotel-room-verify', [BookingController::class, 'verifyHotelRoom'])->name('admin.bookings.hotel.room.verify');
        Route::get('/auto-assignment-matches', [BookingController::class, 'getAutoAssignmentMatches'])->name('admin.bookings.auto.assignment.matches');
        
        // Step 6 API Routes
        Route::get('/api/suppliers/{supplierId}/services', [BookingController::class, 'getServicesForSupplier'])->name('admin.bookings.api.supplier.services');
        Route::get('/api/suppliers/{supplierId}/services/{serviceId}/price', [BookingController::class, 'getServicePriceAndTime'])->name('admin.bookings.api.service.price');
        Route::get('/api/services/{serviceId}/capacity', [BookingController::class, 'getServiceCapacity'])->name('admin.bookings.api.service.capacity');
        Route::post('/api/room/price', [BookingController::class, 'getRoomPrice'])->name('admin.bookings.api.room.price');
        Route::post('/api/hotel/status', [BookingController::class, 'updateHotelStatus'])->name('admin.bookings.api.hotel.status');
        Route::post('/api/service/status', [BookingController::class, 'updateServiceStatus'])->name('admin.bookings.api.service.status');
        Route::get('/api/hotel/email/data', [BookingController::class, 'getHotelEmailData'])->name('admin.bookings.api.hotel.email.data');
        Route::get('/api/service/email/data', [BookingController::class, 'getServiceEmailData'])->name('admin.bookings.api.service.email.data');
        Route::post('/api/hotel/email/send', [BookingController::class, 'sendHotelEmail'])->name('admin.bookings.api.hotel.email.send');
        Route::post('/api/service/email/send', [BookingController::class, 'sendServiceEmail'])->name('admin.bookings.api.service.email.send');
        Route::post('/api/email/status', [BookingController::class, 'checkEmailStatus'])->name('admin.bookings.api.email.status');
        Route::post('/api/hotel/email/resend', [BookingController::class, 'resendHotelEmail'])->name('admin.bookings.api.hotel.email.resend');
        Route::post('/api/service/email/resend', [BookingController::class, 'resendServiceEmail'])->name('admin.bookings.api.service.email.resend');
        Route::post('/api/hotel/email/resend/selected', [BookingController::class, 'resendHotelEmailSelected'])->name('admin.bookings.api.hotel.email.resend.selected');
        Route::post('/api/service/email/resend/selected', [BookingController::class, 'resendServiceEmailSelected'])->name('admin.bookings.api.service.email.resend.selected');
        
        // Step Save Route
        Route::post('/save-step/{step}', [BookingController::class, 'saveStep'])->name('admin.bookings.save-step');
        
        Route::delete('/draft/delete/{id}', [BookingController::class, 'deleteDraft'])->name('admin.bookings.draft.delete');
        Route::delete('/delete/{id}', [BookingController::class, 'delete'])->name('admin.bookings.delete');
        Route::get('/persons/{id}', [BookingController::class, 'getPersons'])->name('admin.bookings.persons');

        /*---- Service Routes ----*/
        Route::group(['prefix' => 'service'], function () {
            Route::get('/details', [BookingController::class, 'serviceDetails'])->name('admin.bookings.service.details');
        });

        /*---- Voucher Routes ----*/
        Route::group(['prefix' => 'voucher'], function () {
            Route::get('/', [BookingController::class, 'voucher'])->name('admin.bookings.voucher.index');
            Route::get('/add', [BookingController::class, 'addVoucher'])->name('admin.bookings.voucher.add');
            Route::get('/edit', [BookingController::class, 'editVoucher'])->name('admin.bookings.voucher.edit');
        });
    });

    /*---- Reports Routes ----*/
    Route::group(['prefix' => 'reports'], function () {
        Route::get('/', function () {
            return view('admin.reports.index');
        })->name('admin.reports.index');
        Route::get('/customer', [ReportsController::class, 'customerReports'])->name('admin.reports.customer');
        Route::get('/supplier', [ReportsController::class, 'supplierReports'])->name('admin.reports.supplier');
        Route::get('/hotel', [ReportsController::class, 'hotelReports'])->name('admin.reports.hotel');
    });

    /*---- Template Routes ----*/
    Route::group(['prefix' => 'template'], function () {
        Route::get('/', [TemplateController::class, 'template'])->name('admin.template');
        Route::post('/store', [TemplateController::class, 'store'])->name('admin.template.store');
        Route::get('/download/{id}', [TemplateController::class, 'download'])->name('admin.template.download');
    });

    /*---- Hotel Routes ----*/
    Route::group(['prefix' => 'hotels'], function () {
        Route::get('/', [HotelsController::class, 'index'])->name('admin.hotels.index');
        Route::get('/create', [HotelsController::class, 'create'])->name('admin.hotels.create');

        Route::group(['prefix' => 'room/categories'], function () {
            Route::get('/', [RoomCategoryController::class, 'index'])->name('admin.room.category.index');
            Route::post('/store', [RoomCategoryController::class, 'store'])->name('admin.room.category.store');
            Route::put('/update/{id}', [RoomCategoryController::class, 'update'])->name('admin.room.category.update');
            Route::delete('/delete/{id}', [RoomCategoryController::class, 'delete'])->name('admin.room.category.delete');
        });

        Route::group(['prefix' => 'room/types'], function () {
            Route::get('/', [RoomTypeController::class, 'index'])->name('admin.room.type.index');
            Route::post('/store', [RoomTypeController::class, 'store'])->name('admin.room.type.store');
            Route::post('/update/{id}', [RoomTypeController::class, 'update'])->name('admin.room.type.update');
            Route::delete('/delete/{id}', [RoomTypeController::class, 'delete'])->name('admin.room.type.delete');
            Route::get('/translations/{id}', [RoomTypeController::class, 'translations'])->name('admin.room.type.translations');
        });
    });

    /*---- Supplier Routes ----*/
    Route::group(['prefix' => 'suppliers'], function () {
        Route::get('/', [SupplierController::class, 'index'])->name('admin.suppliers.index');
        Route::get('/create', [SupplierController::class, 'create'])->name('admin.suppliers.create');
        Route::post('/store', [SupplierController::class, 'store'])->name('admin.suppliers.store');
        Route::get('/details/{id}', [SupplierController::class, 'details'])->name('admin.suppliers.details');
        Route::get('/edit/{id}', [SupplierController::class, 'edit'])->name('admin.suppliers.edit');
        Route::put('/update/{id}', [SupplierController::class, 'update'])->name('admin.suppliers.update');
    });

    /*---- Services Routes ----*/
    Route::group(['prefix' => 'services'], function () {
        Route::get('/', [ServicesController::class, 'index'])->name('admin.services.index');
        Route::get('/create', [ServicesController::class, 'create'])->name('admin.services.create');
        Route::post('/store', [ServicesController::class, 'store'])->name('admin.services.store');
        Route::get('/details/{id}', [ServicesController::class, 'details'])->name('admin.services.details');
        Route::get('/edit/{id}', [ServicesController::class, 'edit'])->name('admin.services.edit');
        Route::put('/update/{id}', [ServicesController::class, 'update'])->name('admin.services.update');
        Route::post('/update-status', [ServicesController::class, 'updateStatus'])->name('admin.services.update-status');
        Route::post('/check-internal-id', [ServicesController::class, 'checkInternalId'])->name('check.internal.id');

        Route::group(['prefix' => 'agenda'], function () {
            Route::get('/', [ServicesAgendaController::class, 'index'])->name('admin.services.agenda.index');
            Route::post('/store', [ServicesAgendaController::class, 'store'])->name('admin.services.agenda.store');
            Route::put('/update/{id}', [ServicesAgendaController::class, 'update'])->name('admin.services.agenda.update');
            Route::delete('/delete/{id}', [ServicesAgendaController::class, 'delete'])->name('admin.services.agenda.delete');
        });

        Route::group(['prefix' => 'car/type'], function () {
            Route::get('/', [CarTypeController::class, 'index'])->name('admin.services.car.type.index');
            Route::get('/edit/{id}', [CarTypeController::class, 'edit'])->name('admin.services.car.type.edit');
            Route::post('/store', [CarTypeController::class, 'store'])->name('admin.services.car.type.store');
            Route::put('/update/{id}', [CarTypeController::class, 'update'])->name('admin.services.car.type.update');
            Route::delete('/delete/{id}', [CarTypeController::class, 'delete'])->name('admin.services.car.type.delete');
        });
    });

    /*---- Hotels Routes ----*/
    Route::group(['prefix' => 'hotels'], function () {
        Route::get('/', [HotelsController::class, 'index'])->name('admin.hotels.index');
        Route::get('/create', [HotelsController::class, 'create'])->name('admin.hotels.create');
        Route::post('/store', [HotelsController::class, 'store'])->name('admin.hotels.store');
        Route::get('/details/{id}', [HotelsController::class, 'details'])->name('admin.hotels.details');
        Route::get('/edit/{id}', [HotelsController::class, 'edit'])->name('admin.hotels.edit');
        Route::get('/rates/{id}', [HotelsController::class, 'rates'])->name('admin.hotels.rates');
        Route::get('/bookings/{id}', [HotelsController::class, 'bookings'])->name('admin.hotels.bookings');
        Route::get('/bookings/{id}/search', [HotelsController::class, 'searchBookings'])->name('admin.hotels.bookings.search');
        Route::get('/all-agenda', [HotelsController::class, 'allHotelsAgenda'])->name('admin.hotels.all-agenda');
        Route::get('/all-agenda/search', [HotelsController::class, 'searchAllHotelsBookings'])->name('admin.hotels.all-agenda.search');
        Route::put('/update/{id}', [HotelsController::class, 'update'])->name('admin.hotels.update');
        Route::put('/update/{id}/save-rates', [HotelsController::class, 'update'])->name('admin.hotels.update.save.rates');
        Route::delete('/delete/{id}', [HotelsController::class, 'delete'])->name('admin.hotels.delete');
        Route::post('/toggle-status', [HotelsController::class, 'toggleStatus'])->name('admin.hotels.toggle-status');
    });

    /*---- Payments Routes ----*/
    Route::group(['prefix' => 'payments'], function () {
        Route::get('/', [PaymentsController::class, 'index'])->name('admin.payments.index');
        Route::get('/details/{id}', [PaymentsController::class, 'detail'])->name('admin.payments.detail');
        Route::post('/confirm-payemnt', [PaymentsController::class, 'confirmPayment'])->name('admin.payments.confirm.payment');
        Route::post('/add-new-payment', [PaymentsController::class, 'addNewPayment'])->name('admin.payments.new.store');
        Route::post('/add-schedule-payment', [PaymentsController::class, 'addSchedulePayment'])->name('admin.payments.schedule.store');
    });

    /*---- Random Payments Routes ----*/
    Route::group(['prefix' => 'random-payments'], function () {
        Route::get('/', [RandomPaymentsController::class, 'index'])->name('admin.random.payments.index');
        Route::post('/store', [RandomPaymentsController::class, 'store'])->name('admin.random.payments.store');
    });

    /*---- Statistics Routes ----*/
    Route::group(['prefix' => 'statistics'], function () {
        Route::get('/', [StatisticsController::class, 'index'])->name('admin.statistics.index');
        Route::get('/filter', [StatisticsController::class, 'filterStatistics'])->name('admin.statistics.filter');
    });

    /*---- Admin Setting Routes ----*/
    Route::group(['prefix' => 'settings'], function () {
        Route::group(['prefix' => 'profile'], function () {
            Route::get('view', [ProfileController::class, 'profile'])->name('admin.profile.view');
            Route::get('edit', [ProfileController::class, 'profileEdit'])->name('admin.profile.edit');
            Route::post('update', [ProfileController::class, 'profileUpdate'])->name('admin.profile.update');
            Route::post('image/update', [ProfileController::class, 'profileImageUpdate'])->name('admin.setting.update.profile.image');
            Route::post('change/password', [ProfileController::class, 'profileChangePassword'])->name('admin.profile.change.password.udpate');
        });

        /*---- Itinerary Routes ----*/
        Route::get('itineraries/create', [ItineraryController::class, 'create'])->name('admin.settings.itineraries.create');
        Route::post('itineraries', [ItineraryController::class, 'store'])->name('admin.settings.itineraries.store');
        Route::get('itineraries/{id}/edit', [ItineraryController::class, 'edit'])->name('admin.settings.itineraries.edit');
        Route::put('itineraries/{id}', [ItineraryController::class, 'update'])->name('admin.settings.itineraries.update');
        Route::delete('itineraries/{id}', [ItineraryController::class, 'destroy'])->name('admin.settings.itineraries.destroy');

        /*---- How Know About Us Routes ----*/
        Route::get('how-know-about-us/create', [HowKnowAboutUsController::class, 'create'])->name('admin.settings.how-know-about-us.create');
        Route::post('how-know-about-us', [HowKnowAboutUsController::class, 'store'])->name('admin.settings.how-know-about-us.store');
        Route::get('how-know-about-us/{id}/edit', [HowKnowAboutUsController::class, 'edit'])->name('admin.settings.how-know-about-us.edit');
        Route::put('how-know-about-us/{id}', [HowKnowAboutUsController::class, 'update'])->name('admin.settings.how-know-about-us.update');
        Route::delete('how-know-about-us/{id}', [HowKnowAboutUsController::class, 'destroy'])->name('admin.settings.how-know-about-us.destroy');
    });

    /*---- Admin Staff Routes ----*/
    Route::group(['prefix' => 'staff'], function () {
        Route::post('/', [StaffController::class, 'store'])->name('admin.staff.store');
        Route::put('/update{id}', [StaffController::class, 'update'])->name('admin.staff.update');
        Route::post('/update-status/{id}', [StaffController::class, 'updateStatus'])->name('admin.staff.update.status');
        Route::delete('delete/{id}', [StaffController::class, 'delete'])->name('admin.staff.delete');
    });
});
