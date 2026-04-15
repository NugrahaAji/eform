<?php

use App\Models\User;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\Guest\StageController;
use App\Http\Controllers\Guest\BoardingController;
use App\Http\Controllers\Guest\CreditFormController;
use App\Http\Controllers\Officer\HelpdeskController;
use App\Http\Controllers\Officer\SuperAdminController;
use App\Http\Controllers\Guest\ComplaintFormController;
use App\Http\Controllers\Officer\FundingOfficerController;

// ========== PUBLIC ROUTES (GUEST) ==========

// Homepage
Route::get('/', [BoardingController::class, 'home'])->name('homepage');

// Kredit Aneka Usaha
Route::get('/kredit', [BoardingController::class, 'kredit'])->name('kredit');

// Formulir Kredit Pegawai
// Route::apiResource('formulir-kredit', CreditFormController::class);
Route::get('/formulir-kredit', [CreditFormController::class, 'showForm'])->name('kredit.form');
Route::post('/formulir-kredit', [CreditFormController::class, 'store'])->name('kredit.store');
Route::get('/pengajuan-sukses', [CreditFormController::class, 'success'])->name('kredit.success');

// Pengaduan
Route::get('/portal-pengaduan', [ComplaintFormController::class, 'index'])->name('pengaduan.form');
Route::post('/portal-pengaduan', [ComplaintFormController::class, 'store'])->name('pengaduan.store');

// Check Status Routes
Route::prefix('check-status')->group(function() {
    Route::get('/', [StageController::class, 'checkStatus'])->name('stage.checkStatus');
    Route::post('/', [StageController::class, 'check'])->name('stage.check');
    Route::get('/status/{resi}', [StageController::class, 'checkResi'])->name('stage.checkResi');
});

// ========== AUTHENTICATION ROUTES ==========

Route::middleware(['guest'])->group(function () {
    Route::get('/admin/login', [AuthController::class, 'loginPage'])->name('loginPage');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ========== AUTHENTICATED ROUTES ==========

Route::middleware(['auth'])->prefix('admin')->group(function () {

    // ===================================================
    // HELPDESK ROUTES
    // ===================================================
    Route::middleware(['role:' . User::ROLE_HELPDESK])
        ->prefix('helpdesk')
        ->group(function () {
            Route::get('/', [HelpdeskController::class, 'index'])->name('helpdesk.dashboard');
            Route::get('/pengaduan', [HelpdeskController::class, 'complaint'])->name('helpdesk.complaint');
            Route::get('/histori', [HelpdeskController::class, 'history'])->name('helpdesk.history');
            Route::get('/detail/{id}', [HelpdeskController::class, 'detail'])->name('helpdesk.detail');
            Route::post('/detail/{id}', [HelpdeskController::class, 'respond'])->name('helpdesk.respond');
            Route::delete('/delete/{id}', [HelpdeskController::class, 'delete'])->name('helpdesk.delete');
        });

    // ===================================================
    // FUNDING OFFICER ROUTES
    // ===================================================
    Route::middleware(['role:' . User::ROLE_FO])
        ->prefix('funding-officer')
        ->group(function () {
            Route::get('/', [FundingOfficerController::class, 'index'])->name('fo.dashboard');
            Route::get('/pengajuan', [FundingOfficerController::class, 'application'])->name('fo.application');
            Route::get('/histori', [FundingOfficerController::class, 'history'])->name('fo.history');
            Route::get('/detail/{id}', [FundingOfficerController::class, 'detail'])->name('fo.detail');
            Route::post('/detail/{id}/approve', [FundingOfficerController::class, 'approve'])->name('fo.approve');
            Route::post('/detail/{id}/reject', [FundingOfficerController::class, 'reject'])->name('fo.reject');
            Route::delete('/delete/{id}', [FundingOfficerController::class, 'delete'])->name('fo.delete');
        });

    // ===================================================
    // SUPER ADMIN ROUTES
    // ===================================================
    Route::middleware(['role:' . User::ROLE_SUPER_ADMIN])
        ->prefix('super-admin')
        ->group(function () {

            // Dashboard
            Route::get('/', [SuperAdminController::class, 'index'])->name('admin.dashboard');

            // Pengajuan Kredit
            Route::prefix('pengajuan')->group(function () {
                Route::get('/', [SuperAdminController::class, 'application'])->name('admin.application');
                Route::get('/histori', [SuperAdminController::class, 'applicationHistory'])->name('admin.application.history');
                Route::get('/detail/{id}', [SuperAdminController::class, 'applicationDetail'])->name('admin.application.detail');
                Route::delete('/delete/{id}', [SuperAdminController::class, 'applicationDelete'])->name('admin.application.delete');
            });

            // Pengaduan
            Route::prefix('pengaduan')->group(function () {
                Route::get('/', [SuperAdminController::class, 'complaint'])->name('admin.complaint');
                Route::get('/histori', [SuperAdminController::class, 'complaintHistory'])->name('admin.complaint.history');
                Route::get('/detail/{id}', [SuperAdminController::class, 'complaintDetail'])->name('admin.complaint.detail');
                Route::delete('/delete/{id}', [SuperAdminController::class, 'complaintDelete'])->name('admin.complaint.delete');
            });

            // Akun
            Route::prefix('akun')->group(function () {
                Route::get('/', [SuperAdminController::class, 'account'])->name('admin.account');
                Route::get('/tambah', [SuperAdminController::class, 'accountAdd'])->name('admin.account.add');
                Route::post('/tambah', [SuperAdminController::class, 'accountStore'])->name('admin.account.store');
                Route::get('/detail/{id}', [SuperAdminController::class, 'accountDetail'])->name('admin.account.detail');
                Route::get('/edit/{id}', [SuperAdminController::class, 'accountEdit'])->name('admin.account.edit');
                Route::put('/update/{id}', [SuperAdminController::class, 'accountUpdate'])->name('admin.account.update');
                Route::delete('/delete/{id}', [SuperAdminController::class, 'accountDelete'])->name('admin.account.delete');
            });

            // Kantor Cabang
            Route::prefix('kantor')->group(function () {
                Route::get('/', [SuperAdminController::class, 'office'])->name('admin.office');
                Route::get('/kelola/{officeCode}', [SuperAdminController::class, 'officeManagement'])->name('admin.office.manage');
                Route::put('/kelola/update/{officeCode}', [SuperAdminController::class, 'officeUpdate'])->name('admin.office.update');
                Route::post('/kelola/{officeCode}/freeze', [SuperAdminController::class, 'officeFreeze'])->name('admin.office.freeze');
                Route::post('/kelola/{officeCode}/unfreeze', [SuperAdminController::class, 'officeUnFreeze'])->name('admin.office.unfreeze');
            });
        });
});

Route::prefix('locations')->group(function () {
    Route::get('/provinces', [LocationController::class, 'getProvinces']);
    Route::get('/cities/{provinceId}', [LocationController::class, 'getCities']);
    Route::get('/districts/{cityId}', [LocationController::class, 'getDistricts']);
});
