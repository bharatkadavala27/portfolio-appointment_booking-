<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckUserIdIsZero;
use App\Http\Controllers\admin\UserController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\admin\PatientController;
use App\Http\Controllers\admin\HospitalController;
use App\Http\Controllers\admin\MedicineController;
use App\Http\Middleware\EnsureUserIsAuthenticated;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Middleware\EnsureUserIsNotAuthenticated;
use App\Http\Controllers\admin\AppointmentsController;
use App\Http\Controllers\admin\PrescriptionController;
use App\Http\Controllers\admin\MedicineFieldController;
use App\Http\Controllers\admin\MedicineCategoryController;
use App\Http\Controllers\admin\MedicineSuggestionController;
// routes/web.php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;



// Route::get('/temp',[AppointmentsController::class, 'searchPatients']);

Route::middleware(EnsureUserIsNotAuthenticated::class)->group(function () {

    Route::get('/', function () {
        return view('auth.login');
    });


    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
});


Route::prefix('admin')->middleware(EnsureUserIsAuthenticated::class)->group(function () {


    Route::get('/patients/search', [AppointmentsController::class, 'searchPatients'])
        ->name('admin.patients.search');


    Route::get('/medicines/search', [PrescriptionController::class, 'searchMedicine'])->name('medicines.search')->middleware(CheckUserIdIsZero::class);

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/ongoing-appointment', [DashboardController::class, 'getOngoingAppointment']);


    Route::post('/logout', [LoginController::class, 'logout']);

    Route::controller(PatientController::class)->group(function () {
        Route::get('patients/index', 'index');
        Route::post('patients/store', 'store');
        Route::get('patients/{id}', 'edit');
        Route::put('patients/update/{id}', 'update');
        Route::delete('patients/{id}/delete', 'destroy');
        Route::get('make-prescription/{id}', 'makePrescription');
    });

    Route::controller(AppointmentsController::class)->group(function () {
        Route::get('appointments/index2', 'filter');
    Route::get('appointments/index', 'index')->name('appointments.index');
        Route::post('appointments/store', 'store');
        // Save appointment and print (stores appointment and triggers server-side print)
        Route::post('save-print', 'storeAndPrint');
        Route::get('appointments/{id}', 'edit');
        Route::put('appointments/update/{id}', 'update');
        Route::delete('appointments/{id}/delete', 'destroy');
        Route::get('doctors/search', 'searchDoctors');
        Route::get('appointments/{id}/letterhead', 'letterhead');
    });



    Route::controller(UserController::class)->middleware(CheckUserIdIsZero::class)->group(function () {
        Route::get('users/index', 'index');
        Route::post('users/store', 'store');
        Route::get('users/{id}', 'edit');
        Route::put('users/update/{id}', 'update');
        Route::delete('users/{id}/delete', 'destroy');
    });



    Route::controller(MedicineCategoryController::class)->middleware(CheckUserIdIsZero::class)->group(function () {
        Route::get('medicine-categories/index', 'index');
        Route::post('medicine-categories/store', 'store');
        Route::get('medicine-categories/{id}', 'edit');
        Route::put('medicine-categories/update/{id}', 'update');
        Route::delete('medicine-categories/{id}/delete', 'destroy');
    });

    Route::controller(MedicineController::class)->middleware(CheckUserIdIsZero::class)->group(function () {
        Route::get('medicines/index', 'index');
        Route::post('medicines/store', 'store');
        Route::get('medicines/{id}', 'edit');
        Route::put('medicines/update/{id}', 'update');
        Route::delete('medicines/{id}/delete', 'destroy');
    });

    Route::controller(PrescriptionController::class)->middleware(CheckUserIdIsZero::class)->group(function () {
        // Route::get('prescriptions/{id}','index');
        Route::post('prescriptions/store', 'store');
        Route::get('prescriptions/create/{id?}', 'create');
        Route::get('prescriptions/create-wa', 'createWA');
        Route::post('prescriptions/store-wa', 'storeWA');
        Route::get('prescriptions/show/{id}', 'show')->name('admin.prescriptions.show');
        Route::get('prescriptions/sendWhatsapp/{id}', 'sendWhatsapp');
        // Route::get('/prescriptions/{id}/attachments', [PrescriptionController::class, 'getAttachments']);

        Route::get('/prescriptions/{id}/attachments', [PrescriptionController::class, 'attachments']);
    Route::delete('/prescriptions/{id}/attachments/{index}', [PrescriptionController::class, 'deleteAttachment']);

        // Route::get('medicines/{id}','edit');
        // Route::put('medicines/update/{id}','update');
        // Route::delete('medicines/{id}/delete','destroy');
    });

    Route::get('/medicine-suggestions', [MedicineSuggestionController::class, 'suggestions'])->name('medicine.suggestions');
    Route::get('/medicine-field-suggestions', [MedicineFieldController::class, 'suggestions'])->name('medicine.field.suggestions');
    Route::get('/dosage-suggestions', [PrescriptionController::class, 'dosageSuggestions']);

    Route::controller(HospitalController::class)
        ->middleware(CheckUserIdIsZero::class)
        ->group(function () {
            // Show hospital details form (add/edit same page)
            Route::get('hospital', 'edit')->name('admin.hospital.edit');

            // Save/update hospital details
            Route::post('hospital', 'update')->name('admin.hospital.update');
        });
    Route::post('/admin/hospital/remove-logo', [HospitalController::class, 'removeLogo'])
     ->name('admin.hospital.removeLogo');

});



Route::get('/certs/digital-certificate.txt', function () {
    return response()->file(public_path('certs/digital-certificate.txt'));
});



Route::post('/qz/sign', function (Request $request) {
    $toSign = $request->input('request');
    $privateKey = file_get_contents(storage_path('app/private/certs/private-key.pem'));

    openssl_sign($toSign, $signature, $privateKey, OPENSSL_ALGO_SHA256);

    return base64_encode($signature);
});
