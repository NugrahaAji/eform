<?php

use App\Http\Controllers\AccountOfficerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Kredit2Controller;
use App\Http\Controllers\KreditController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\SetorController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\FormKreditController;
use App\Http\Controllers\FormSetorController;
use App\Http\Controllers\FormTarikController;
use App\Http\Controllers\FormPengaduanController;
use App\Http\Controllers\TarikTunaiController;
use App\Http\Controllers\TentangKamiController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HelpdeskController;
use App\Http\Controllers\CSController;
use App\Http\Controllers\TellerController;
use App\Http\Controllers\AccountController;
use Mews\Captcha\Facades\Captcha;

use App\Http\Controllers\TestController;


// Web Routes
Route::get('/test', [TestController::class, 'index']);

// API Routes
Route::prefix('api')->group(function () {
    Route::get('/provinces', [TestController::class, 'apiIndex']);
    Route::get('/provinces/search', [TestController::class, 'apiSearch']);
    Route::get('/provinces/{id}', [TestController::class, 'apiShow']);
    Route::get('/provinces/{id}/cities', [TestController::class, 'apiCities']);
    Route::get('/provinces/{id}/districts', [TestController::class, 'apiAllDistricts']);
    Route::get('/provinces/{province_id}/cities/{city_id}', [TestController::class, 'apiCity']);
    Route::get('/provinces/{province_id}/cities/{city_id}/districts', [TestController::class, 'apiDistricts']);
});

Route::get('/', HomeController::class);

Route::get('/info', function () {
    return view('info');
});
Route::get('/form1', function () {
    return view('form');
});
Route::get('/form2', function () {
    return view('form2');
});
Route::get('/form3', function () {
    return view('form3');
});
Route::get('/kredit3', function () {
    return view('kredit.3');
});
Route::get('/h2', function () {
    return view('home2');
});

Route::resource('/test', TestController::class);
Route::resource('/mahasiswa',MahasiswaController::class);

//Kredit
Route::get('/kredit', [KreditController::class,'index']);
Route::get('/form-kredit', [FormKreditController::class, 'create'])->name('kredit.create');
Route::post('/form-kredit/store', [FormKreditController::class, 'store'])->name('kredit.store');
Route::post('/form-kredit/validation', [FormKreditController::class, 'validation'])->name('kredit.validation');
Route::get('/download-pdf/kredit/{uniqueResi}', [FormKreditController::class, 'downloadPDF'])->name('kredit.pdf');

//Setor Tunai
Route::get('/setortunai',[SetorController::class, 'index']);
Route::get('/form-setor-tunai', [FormSetorController::class, 'create'])->name('setor.create');
Route::post('/form-setor-tunai/store', [FormSetorController::class, 'store'])->name('setor.store');
Route::post('/form-setor-tunai/validation', [FormSetorController::class, 'validation'])->name('setor.validation');
Route::get('/download-pdf/setor/{queueNumber}', [FormSetorController::class, 'downloadPDF'])->name('setor.pdf');

//Tarik Tunai
Route::get('/tariktunai',[TarikTunaiController::class, 'index']);
Route::get('/form-tarik-tunai', [FormTarikController::class, 'create'])->name('tarik.create');
Route::post('/form-tarik-tunai/store', [FormTarikController::class, 'store'])->name('tarik.store');
Route::post('/form-tarik-tunai/validation', [FormTarikController::class, 'validation'])->name('tarik.validation');
Route::get('/download-pdf/tarik/{queueNumber}', [FormTarikController::class, 'downloadPDF'])->name('tarik.pdf');

//Pengaduan
Route::get('/pengaduan',[PengaduanController::class, 'index']);
Route::post('/pengaduan/store', [PengaduanController::class, 'store'])->name('pengaduan.store');
Route::post('/pengaduan/validation', [PengaduanController::class, 'validation'])->name('pengaduan.validation');

// Status
Route::get('/generate-captcha', function () {
    return Captcha::create('default');
});
Route::get('/refresh-captcha', [StatusController::class, 'refreshCaptcha'])->name('refresh.captcha');
Route::get('/status/check', [StatusController::class, 'showCheckForm'])->name('status.check.form');
Route::post('/status/check', [StatusController::class, 'check'])->name('status.check');
Route::get('/status/view/{type}/{id}', [StatusController::class, 'viewStatus'])->name('status.view');

// Tentang Kami
Route::get('/tentang-kami', TentangKamiController::class);



// Login Account officer
Route::get('/login-admin', [LoginController::class, 'index'])->name('login');
Route::post('/login-admin', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/update-password', [LoginController::class, 'updatePassword'])->name('update.password');
Route::post('/update-photo-image', [LoginController::class, 'updatePhoto'])->name('profile.update.photo');


// Middleware untuk memastikan hanya pengguna yang sudah login yang dapat mengakses halaman sesuai role
Route::middleware(['auth', 'role:adminsuper'])->group(function () {
    Route::get('/admin', [AccountOfficerController::class, 'index'])->name('adminsuper.index');


    Route::get('/admin/manage-accounts', [AccountController::class, 'index'])->name('manage-accounts');  // Menambahkan name route
    Route::get('/admin/add-account', [AccountController::class, 'create'])->name('add-account');  // Menambahkan name route
    Route::post('/admin/add-account', [AccountController::class, 'store']);
    Route::get('/admin/edit-account/{id}', [AccountController::class, 'edit'])->name('edit-account');  // Menambahkan name route
    Route::post('/admin/edit-account/{id}', [AccountController::class, 'update']);
    Route::delete('/admin/delete-account/{id}', [AccountController::class, 'destroy'])->name('delete-account');  // Menambahkan name route
});





Route::middleware(['auth', 'role:csbl,adminsuper'])->group(function () {
    Route::get('/cs', function () {
        return view('accountofficer.cs.dashboard_cs');
    })->name('cs.dashboard');
    Route::get('/cs', [CSController::class, 'index'])->name('cs.dashboard');
    Route::get('/cs/{id}', [CSController::class, 'show'])->name('applicant.detail');
    Route::post('/cs/{id}/update-status', [CSController::class, 'updateStatus'])->name('applicant.update_status');
    Route::get('/history-kredit', [CSController::class, 'history'])->name('history');
    Route::get('/history-kredit/{id}/{from_history?}', [CSController::class, 'show'])->name('history.detail');
    Route::get('/history-kredit-accepted', [CSController::class, 'historyAccepted'])->name('history.accepted');
    Route::get('/history-kredit-rejected', [CSController::class, 'historyRejected'])->name('history.rejected');
});






Route::middleware(['auth', 'role:helpdeskbl,adminsuper'])->group(function () {
    Route::get('/helpdesk', function () {
        return view('accountofficer.helpdesk.dashboard_helpdesk');
    })->name('helpdesk.dashboard');
    // Route Dashboard Helpdesk
    Route::get('/helpdesk', [HelpdeskController::class, 'index'])->name('helpdesk.dashboard');
    Route::get('/helpdesk/show-more', [HelpdeskController::class, 'showMoreComplaint'])->name('helpdesk.showMore');
    // Route Pengaduan
    Route::get('/helpdesk/complaint/{id}', [HelpdeskController::class, 'show'])->name('complaint.detail');
    Route::get('/helpdesk/respond/{id}', [HelpdeskController::class, 'showResponseForm'])->name('helpdesk.respond');
    Route::post('/helpdesk/respond/{id}', [HelpdeskController::class, 'respond'])->name('helpdesk.storeResponse');
    // Route Riwayat Pengaduan
    Route::get('/helpdesk/history', [HelpdeskController::class, 'history'])->name('history.complaint');
    Route::get('/helpdesk/history/show-more', [HelpdeskController::class, 'showMoreHistory'])->name('history.complaint.showMore');
    Route::get('/helpdesk/history/{id}', [HelpdeskController::class, 'showHistoryDetail'])->name('detail.history.complaint');

});



Route::middleware(['auth', 'role:tellerbl,adminsuper'])->group(function () {
    Route::get('/teller', function () {
        return view('accountofficer.teller.dashboard_teller');
    })->name('teller.dashboard');
    Route::get('/teller', [TellerController::class, 'index'])->name('teller.dashboard');
    Route::get('/teller/withdraw', [TellerController::class, 'withdraw'])->name('withdraw.dashboard');

    Route::get('/teller/withdraw/search', [WithdrawController::class, 'index'])->name('withdraw.search');

    Route::get('/teller/withdraw/{id}', [TellerController::class, 'show'])->name('withdraw.detail');
    Route::post('/teller/withdraw/{id}/update-status', [TellerController::class, 'updateStatus'])->name('withdraw.update_status');
    Route::get('/teller/deposit', [TellerController::class, 'deposit'])->name('deposit.dashboard');
    Route::get('/teller/deposit/{id}', [TellerController::class, 'showDeposit'])->name('deposit.detail');
    Route::post('/teller/deposit/{id}/update-status', [TellerController::class, 'updateStatusDeposit'])->name('deposit.update_status');
    Route::get('/teller/history', [TellerController::class, 'history'])->name('history');
    Route::get('/teller/history/withdraw', [TellerController::class, 'historyWithdraw'])->name('history.withdraw');
    Route::get('/teller/history/deposit', [TellerController::class, 'historyDeposit'])->name('history.deposit');
    Route::get('/teller/history/withdraw/{id}/{from_history?}', [TellerController::class, 'show'])->name('history.withdraw.detail');
    Route::get('/teller/history/deposit/{id}/{from_history?}', [TellerController::class, 'showDeposit'])->name('history.deposit.detail');

});
