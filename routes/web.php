<?php
use App\Mail\ResponseMail;
use App\Http\Controllers\Guest\StageController;
use App\Http\Controllers\Guest\HomepageController;
use App\Http\Controllers\Guest\ComplaintFormController;
use App\Http\Controllers\Guest\BusinessCreditsController;
use App\Http\Controllers\Guest\CreditFormController;

use App\Http\Controllers\Officer\HelpdeskController;
use App\Http\Controllers\Officer\FundingOfficerController;
use App\Http\Controllers\Officer\SuperAdminController;

use App\Http\Controllers\Mail\ComplaintMailController;

// ========== HOMEPAGE ==========
Route::get('/', [HomepageController::class, 'index'])->name('homepage');

// ========== KREDIT ANEKA USAHA ==========
Route::get('/kredit-aneka-usaha', [CreditFormController::class, 'index'])->name('kredit');

// ========== FORMULIR KREDIT PEGAWAI ==========
Route::get('/formulir-kredit', [CreditFormController::class, 'showForm'])->name('kredit.form');
Route::post('/formulir-kredit', [CreditFormController::class, 'store'])->name('kredit.store');
Route::get('/pengajuan-sukses', [CreditFormController::class, 'success'])->name('kredit.success');

// ========== PENGADUAN ==========
Route::get('/portal-pengaduan', [ComplaintFormController::class, 'index'])->name('pengaduan.form');
Route::post('/portal-pengaduan', [ComplaintFormController::class, 'store'])->name('pengaduan.store');

// Check Status Routes
Route::group(['prefix' => 'check-status'], function(){
    Route::get('/', [StageController::class, 'checkStatus'])->name('stage.check');
    Route::post('/', [StageController::class, 'check'])->name('stage.checkStatus');
    Route::get('/status/{resi}', [StageController::class, 'checkResi'])->name('stage.checkResi');
});


// ===== Help desk & Funding Officer
Route::group(['prefix' => 'admin'], function(){

    // ===================================================
    // HELPDESK ROUTES
    // ===================================================
    Route::group(['prefix' => 'helpdesk'], function(){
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
    Route::group(['prefix' => 'funding-officer'], function(){
        Route::get('/', [FundingOfficerController::class, 'index'])->name('fo.dashboard');
        Route::get('/pengajuan', [FundingOfficerController::class, 'application'])->name('fo.application');
        Route::get('/histori', [FundingOfficerController::class, 'history'])->name('fo.history');
        Route::get('/detail/{id}', [FundingOfficerController::class, 'detail'])->name('fo.detail');
        Route::post('/detail/{id}', [FundingOfficerController::class, 'respond'])->name('fo.respond');
        Route::post('/detail/{id}/approve', [FundingOfficerController::class, 'approve'])->name('fo.approve');
        Route::post('/detail/{id}/reject', [FundingOfficerController::class, 'reject'])->name('fo.reject');
        Route::delete('/delete/{id}', [FundingOfficerController::class, 'delete'])->name('fo.delete');
    });

    // ===================================================
    // SUPER ADMIN ROUTES
    // ===================================================
    Route::group(['prefix' => 'super-admin'], function(){

        // Dashboard
        Route::get('/', [SuperAdminController::class, 'index'])->name('admin.dashboard');

        // ===================================================
        // PENGAJUAN KREDIT
        // ===================================================
        Route::group(['prefix' => 'pengajuan'], function(){
            Route::get('/', [SuperAdminController::class, 'application'])->name('admin.application');
            Route::get('/histori', [SuperAdminController::class, 'applicationHistory'])->name('admin.application.history');
            Route::get('/detail/{id}', [SuperAdminController::class, 'applicationDetail'])->name('admin.application.detail');
            Route::delete('/delete/{id}', [SuperAdminController::class, 'applicationDelete'])->name('admin.application.delete');
        });

        // ===================================================
        // PENGADUAN
        // ===================================================
        Route::group(['prefix' => 'pengaduan'], function(){
            Route::get('/', [SuperAdminController::class, 'complaint'])->name('admin.complaint');
            Route::get('/histori', [SuperAdminController::class, 'complaintHistory'])->name('admin.complaint.history');
            Route::get('/detail/{id}', [SuperAdminController::class, 'complaintDetail'])->name('admin.complaint.detail');
            Route::delete('/delete/{id}', [SuperAdminController::class, 'complaintDelete'])->name('admin.complaint.delete');
        });

        // ===================================================
        // AKUN
        // ===================================================
        Route::group(['prefix' => 'akun'], function(){
            Route::get('/', [SuperAdminController::class, 'account'])->name('admin.account');
            Route::get('/tambah', [SuperAdminController::class, 'accountAdd'])->name('admin.account.add');
            Route::post('/tambah', [SuperAdminController::class, 'accountStore'])->name('admin.account.store');
            Route::get('/detail/{id}', [SuperAdminController::class, 'accountDetail'])->name('admin.account.detail');
            Route::get('/edit/{id}', [SuperAdminController::class, 'accountEdit'])->name('admin.account.edit');
            Route::put('/update/{id}', [SuperAdminController::class, 'accountUpdate'])->name('admin.account.update');
            Route::delete('/delete/{id}', [SuperAdminController::class, 'accountDelete'])->name('admin.account.delete');
        });

        // ===================================================
        // KANTOR CABANG
        // ===================================================
        Route::group(['prefix' => 'kantor'], function(){
            Route::get('/', [SuperAdminController::class, 'office'])->name('admin.office');
            Route::get('/kelola/{officeCode}', [SuperAdminController::class, 'officeManagement'])->name('admin.office.manage');
            Route::put('/kelola/update/{officeCode}', [SuperAdminController::class, 'officeUpdate'])->name('admin.office.update');
            Route::post('/kelola/{officeCode}/freeze', [SuperAdminController::class, 'officeFreeze'])->name('admin.office.freeze');
            Route::post('/kelola/{officeCode}/unfreeze', [SuperAdminController::class, 'officeUnFreeze'])->name('admin.office.unfreeze');
        });
    });
});



// ========== ADMIN/OFFICER ROUTES (For Testing) ==========
Route::get('/admintest', function () {
    return view('officer.superAdmin.index');
});

Route::get('/manajemen-cabang', function () {
    return view('officer.superadmin.officemanagement');
});

Route::get('/detail-cabang', function () {
    return view('officer.superadmin.detail');
});

Route::get('/pengaduann', function () {
    return view('officer.superadmin.complain');
});

Route::get('/detail-pengaduann', function () {
    return view('officer.superadmin.complaindetail');
});

Route::get('/riwayat-pengaduann', function () {
    return view('officer.superadmin.complainhistory');
});
Route::get('/tambah-akun', function () {
    return view('officer.superadmin.addaccount');
});
Route::get('/detail-akun', function () {
    return view('officer.superadmin.detailaccount');
});
Route::get('/edit-akun', function () {
    return view('officer.superadmin.editaccount');
});
