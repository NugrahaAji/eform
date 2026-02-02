<?php
use App\Mail\ResponseMail;
use App\Http\Controllers\Guest\StageController;
use App\Http\Controllers\Guest\HomepageController;
use App\Http\Controllers\Officer\HelpdeskController;

use App\Http\Controllers\Mail\ComplaintMailController;
use App\Http\Controllers\Guest\ComplaintFormController;
use App\Http\Controllers\Guest\BusinessCreditsController;
use App\Http\Controllers\Guest\CreditFormController;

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

// Check Status Routes
Route::get('/check-status', [StageController::class, 'checkStatus'])->name('stage.check');
Route::post('/check-status', [StageController::class, 'check'])->name('stage.checkStatus');

// Stage Routes (DIPERBAIKI - route yang lebih spesifik harus di atas)
Route::get('/check-status/review/{resi}', [StageController::class, 'review'])->name('stage.review');
Route::get('/check-status/completed/{resi}', [StageController::class, 'completed'])->name('stage.completed');

// Legacy routes untuk backward compatibility
Route::get('/proses-peninjauan', function () {
    return view('guest.businessCredits.review');
});


Route::get('/formulir-kredit', [CreditFormController::class, 'showForm'])->name('kredit.form');
Route::post('/formulir-kredit', [CreditFormController::class, 'store'])->name('kredit.store');

Route::get('/peninjauan-sukses', function () {
    return view('guest.businessCredits.applysuccess');
});

Route::get('/admin/fundingoffice/detail', function () {
    return view('officer.fundingOffice.detail');
});

Route::get('/admin/fundingoffice', function () {
    return view('officer.fundingOffice.index');
});

// ===== Help desk (Auth sementara dinonaktifkan untuk debugging)
Route::get('/admin/helpdesk/', [HelpdeskController::class, 'index'])->name('helpdesk.dashboard');
Route::get('/admin/helpdesk/pengaduan', [HelpdeskController::class, 'complaint'])->name('helpdesk.complaint');
Route::get('/admin/helpdesk/histori', [HelpdeskController::class, 'history'])->name('helpdesk.history');
Route::get('/admin/helpdesk/detail/{id}', [HelpdeskController::class, 'detail'])->name('helpdesk.detail');
Route::post('/admin/helpdesk/detail/{id}', [HelpdeskController::class, 'respond'])->name('helpdesk.respond');
Route::delete('/admin/helpdesk/delete/{id}', [HelpdeskController::class, 'delete'])->name('helpdesk.delete');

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

Route::get('/admin/login', function () {
    return view('auth.login');
});

Route::get('/email', [ComplaintMailController::class, 'show'])->name('show.email');
// Route::get('/email', function () {
//     Mail::to('recipient@example.com')->send(new ResponseMail());
// });
