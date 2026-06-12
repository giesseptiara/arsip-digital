<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\PimpinanController;


Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('auth.login');
});


Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard/superadmin', [SuperAdminController::class, 'dashboard'])->name('dashboard.superadmin');

    Route::get('/dashboard/admin', [AdminController::class, 'dashboard'])->name('dashboard.admin');;

    Route::get('/dashboard/create-admin', [SuperAdminController::class, 'createAdmin'])->name('dashboard.create-admin');

    Route::get('/dashboard/user', [App\Http\Controllers\UserController::class, 'dashboard'])->name('dashboard.user');
    Route::post('/dashboard/user/surat/store', [App\Http\Controllers\UserController::class, 'storeSurat'])->name('user.surat.store');

    Route::get('/dashboard/create-user', [SuperAdminController::class, 'createUser'])->name('dashboard.create-user');

    
    Route::post('/dashboard/user-store', [SuperAdminController::class, 'storeUser'])->name('dashboard.user-store');

    Route::post('/dashboard/admin-store', [SuperAdminController::class, 'storeAdmin'])->name('dashboard.admin-store');

    Route::post('/dashboard/admin/update/{id}', [SuperAdminController::class, 'editAdmin'])->name('dashboard.admin-update');
    Route::delete('/dashboard/admin/delete/{id}', [SuperAdminController::class, 'deleteAdmin'])->name('dashboard.admin-delete');

    Route::get('/dashboard/create-user', [SuperAdminController::class, 'createUser'])->name('dashboard.create-user');
    Route::post('/dashboard/user-store', [SuperAdminController::class, 'storeUser'])->name('dashboard.user-store');
    Route::post('/dashboard/user/update/{id}', [SuperAdminController::class, 'updateUser'])->name('dashboard.user-update');
    Route::delete('/dashboard/user/delete/{id}', [SuperAdminController::class, 'deleteUser'])->name('dashboard.user-delete');

    Route::get('/dashboard/admin/arsip', [ArsipController::class, 'index'])->name('admin.arsip.index');

    Route::get('/dashboard/admin/surat/create', [SuratController::class, 'create'])->name('admin.surat.create');
    Route::post('/dashboard/admin/surat/store', [SuratController::class, 'store'])->name('admin.surat.store');
    Route::get('/dashboard/admin/surat/masuk', [SuratController::class, 'masuk'])->name('admin.surat.masuk');
    Route::get('/dashboard/admin/surat/keluar', [SuratController::class, 'keluar'])->name('admin.surat.keluar');

    Route::delete('/dashboard/admin/surat/{surat}', [SuratController::class, 'destroy'])->name('admin.surat.destroy');
    Route::get('/dashboard/admin/bank-arsip', [SuratController::class, 'bankArsip'])->name('admin.bankarsip');

    Route::get('/dashboard/pimpinan', [PimpinanController::class, 'dashboard'])
    ->name('dashboard.pimpinan');
    Route::get('/dashboard/create-pimpinan', [SuperAdminController::class, 'createPimpinan'])
    ->name('dashboard.create-pimpinan');
    Route::get('/pimpinan/approval-akun',
        [PimpinanController::class,'approvalAkun'])
        ->name('pimpinan.approval');

    Route::patch('/pimpinan/approval/{id}/approve',
        [PimpinanController::class,'approve'])
        ->name('pimpinan.approve');

    Route::patch('/pimpinan/approval/{id}/reject',
        [PimpinanController::class,'reject'])
        ->name('pimpinan.reject');

    Route::post('/dashboard/pimpinan-store', [SuperAdminController::class, 'storePimpinan'])
        ->name('dashboard.pimpinan-store');
    
    Route::post('/dashboard/pimpinan/update/{id}', [SuperAdminController::class, 'updatePimpinan'])
        ->name('dashboard.pimpinan-update');

    Route::delete('/dashboard/pimpinan/delete/{id}', [SuperAdminController::class, 'deletePimpinan'])
        ->name('dashboard.pimpinan-delete');

    Route::get('/admin/surat/{surat}', [AdminController::class, 'show'])
        ->name('admin.surat.show');

    Route::get('/admin/arsip/create', [AdminController::class, 'create'])
        ->name('admin.arsip.create');

    Route::post('/dashboard/admin/ajukan-edit/{id}',
    [SuperAdminController::class,'ajukanEditAdmin']);

Route::post('/dashboard/admin/ajukan-hapus/{id}',
    [SuperAdminController::class,'ajukanHapusAdmin']);

     Route::post('/akun/{id}/approve',
        [PimpinanController::class, 'approve'])
        ->name('pimpinan.akun.approve');

    Route::post('/akun/{id}/reject',
        [PimpinanController::class, 'rejectAccount'])
        ->name('pimpinan.akun.reject');

    Route::get('/akun/{id}/detail',
    [PimpinanController::class, 'detailAccountRequest'])
    ->name('pimpinan.akun.detail');

    Route::post('/pimpinan/update-password', 
    [App\Http\Controllers\PimpinanController::class, 'updatePassword']
)->name('pimpinan.updatePassword');


    Route::post('/user/update-password',
    [App\Http\Controllers\UserController::class, 'updatePassword']
)->name('user.updatePassword');

    Route::post('/admin/update-password',
    [App\Http\Controllers\AdminController::class, 'updatePassword']
)->name('admin.updatePassword');


    Route::post('/admin/arsip', [AdminController::class, 'store'])
        ->name('admin.arsip.store');
        
    Route::get('/arsip', [SuratController::class, 'index'])->name('arsip.index');

    Route::get('/arsip/create', [SuratController::class, 'create'])->name('arsip.create');
    Route::get('/arsip/{id}', [SuratController::class, 'show'])->name('arsip.show');

    Route::post('/arsip/store', [SuratController::class, 'store'])->name('arsip.store');
    Route::patch('/arsip/{id}/accept', [SuratController::class, 'accept'])->name('arsip.accept');
    
    Route::post('/arsip/{id}/request-edit', [SuratController::class, 'requestEdit'])->name('arsip.requestEdit');
    Route::post('/arsip/{id}/request-delete', [SuratController::class, 'requestDelete'])->name('arsip.requestDelete');

    Route::post('/arsip/{id}/balas', [ArsipController::class, 'balas'])
        ->name('arsip.balas');

    Route::post('/arsip/{id}/ajukan-hapus', [SuratController::class, 'ajukanHapus'])
    ->name('arsip.ajukanHapus');

    Route::post('/dashboard/pimpinan/pengajuan/{id}/setujui', 
    [PimpinanController::class, 'setujuiPengajuan']
    )->name('pimpinan.pengajuan.setujui');

    Route::post('/dashboard/pimpinan/pengajuan/{id}/tolak', 
        [PimpinanController::class, 'tolakPengajuan']
    )->name('pimpinan.pengajuan.tolak');

    Route::get('/dashboard/pimpinan/surat/{surat}',
    [PimpinanController::class, 'showSurat'])
    ->name('pimpinan.surat.show');


});

