<?php

use App\Http\Controllers as C;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('connexion', [C\AuthController::class, 'form'])->name('login');
    Route::post('connexion', [C\AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware(['auth', 'actif'])->group(function () {
    Route::post('deconnexion', [C\AuthController::class, 'logout'])->name('logout');
    Route::get('/', C\DashboardController::class)->name('dashboard');

    Route::get('profil', [C\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profil', [C\ProfileController::class, 'update'])->name('profile.update');
    Route::put('profil/mot-de-passe', [C\ProfileController::class, 'password'])->name('profile.password');

    // Patients ({patient} : la route "create" est déclarée avant "show").
    Route::controller(C\PatientController::class)->prefix('patients')->name('patients.')->group(function () {
        Route::get('/', 'index')->name('index')->middleware('can:patients.view');
        Route::get('creer', 'create')->name('create')->middleware('can:patients.create');
        Route::post('/', 'store')->name('store')->middleware('can:patients.create');
        Route::get('{patient}', 'show')->name('show')->middleware('can:patients.view');
        Route::get('{patient}/modifier', 'edit')->name('edit')->middleware('can:patients.update');
        Route::put('{patient}', 'update')->name('update')->middleware('can:patients.update');
        Route::delete('{patient}', 'destroy')->name('destroy')->middleware('can:patients.delete');
    });

    Route::controller(C\MedicalRecordController::class)->prefix('dossiers')->name('records.')->group(function () {
        Route::get('/', 'index')->name('index')->middleware('can:records.view');
        Route::get('creer', 'create')->name('create')->middleware('can:records.manage');
        Route::post('/', 'store')->name('store')->middleware('can:records.manage');
        Route::get('{record}', 'show')->name('show')->middleware('can:records.view');
        Route::get('{record}/modifier', 'edit')->name('edit')->middleware('can:records.manage');
        Route::put('{record}', 'update')->name('update')->middleware('can:records.manage');
    });

    Route::controller(C\DoctorController::class)->prefix('medecins')->name('doctors.')->group(function () {
        Route::get('/', 'index')->name('index')->middleware('can:doctors.view');
        Route::get('creer', 'create')->name('create')->middleware('can:doctors.manage');
        Route::post('/', 'store')->name('store')->middleware('can:doctors.manage');
        Route::get('{doctor}', 'show')->name('show')->middleware('can:doctors.view');
        Route::get('{doctor}/modifier', 'edit')->name('edit')->middleware('can:doctors.manage');
        Route::put('{doctor}', 'update')->name('update')->middleware('can:doctors.manage');
        Route::delete('{doctor}', 'destroy')->name('destroy')->middleware('can:doctors.manage');
    });

    Route::controller(C\ConsultationController::class)->prefix('consultations')->name('consultations.')->group(function () {
        Route::get('/', 'index')->name('index')->middleware('can:consultations.view');
        Route::get('creer', 'create')->name('create')->middleware('can:consultations.schedule');
        Route::post('/', 'store')->name('store')->middleware('can:consultations.schedule');
        Route::get('{consultation}', 'show')->name('show')->middleware('can:consultations.view');
        Route::get('{consultation}/modifier', 'edit')->name('edit')->middleware('can:consultations.schedule');
        Route::put('{consultation}', 'update')->name('update')->middleware('can:consultations.schedule');
    });

    Route::controller(C\PrescriptionController::class)->prefix('prescriptions')->name('prescriptions.')->group(function () {
        Route::get('/', 'index')->name('index')->middleware('can:prescriptions.view');
        Route::get('creer', 'create')->name('create')->middleware('can:prescriptions.manage');
        Route::post('/', 'store')->name('store')->middleware('can:prescriptions.manage');
        Route::get('{prescription}', 'show')->name('show')->middleware('can:prescriptions.view');
        Route::get('{prescription}/modifier', 'edit')->name('edit')->middleware('can:prescriptions.manage');
        Route::put('{prescription}', 'update')->name('update')->middleware('can:prescriptions.manage');
        Route::get('{prescription}/imprimer', 'print')->name('print')->middleware('can:prescriptions.view');
    });

    Route::resourceVerbs(['create' => 'creer', 'edit' => 'modifier']);
    Route::resource('utilisateurs', C\UserController::class)->names('users')
        ->parameters(['utilisateurs' => 'user'])->except('show')->middleware('can:users.manage');

    Route::get('recherche', C\SearchController::class)->name('search');
    Route::get('rapports', C\ReportController::class)->name('reports.index')->middleware('can:reports.view');

    Route::middleware('can:settings.manage')->group(function () {
        Route::get('parametres', [C\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('parametres', [C\SettingController::class, 'update'])->name('settings.update');
        Route::put('parametres/permissions', [C\SettingController::class, 'permissions'])->name('settings.permissions');
    });
});
