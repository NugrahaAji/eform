<?php
use App\Http\Controllers\Guest\HomepageController;
use App\Http\Controllers\Guest\BusinessCreditsController;
use App\Http\Controllers\Guest\ComplaintFormController;
use App\Http\Controllers\Guest\StageController;

use App\Http\Controllers\Officer\HelpdeskController;

// ========== HOMEPAGE ==========
Route::get('/', [HomepageController::class, 'index'])->name('homepage');

// ========== KREDIT ANEKA USAHA ==========
Route::get('/kredit-aneka-usaha', [BusinessCreditsController::class, 'index'])->name('kredit');
Route::get('/kredit-aneka-usaha/form/{type}', function ($type) {
    return view('guest.businessCredits.individual' . $type, compact('type'));
})->name('kredit.form');

// ========== PENGADUAN ==========
Route::get('/portal-pengaduan', [ComplaintFormController::class, 'index'])->name('pengaduan.form');
Route::post('/portal-pengaduan', [ComplaintFormController::class, 'store'])->name('pengaduan.store');

Route::post('/check-status', [StageController::class, 'checkStatus'])->name('stage.checkStatus');
Route::get('/review/{resi}', [StageController::class, 'review'])->name('stage.review');
Route::get('/completed/{resi}', [StageController::class, 'completed'])->name('stage.completed');

Route::get('/proses-peninjauan', function () {
    return view('guest.businessCredits.review');
});

Route::get('/formulir-perorangan', function () {
    return view('guest.businessCredits.individual');
});

Route::get('/peninjauan-sukses', function () {
    return view('guest.businessCredits.applysuccess');
});
// ===== Help desk
Route::get('/admin/helpdesk/', [HelpdeskController::class, 'index'])->name('helpdesk.dashboard');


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
