<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\JuriController;
use App\Http\Middleware\RoleMiddleware;
// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [LandingPageController::class, 'index'])->name('index');


Route::middleware(['auth', RoleMiddleware::class . ':Super Admin,Admin'])->group(function () {
    Route::get('/dashboard/{id}', [AdminController::class, 'show'])->name('dashboard.show');
    Route::get('/event-create', [AdminController::class, 'IndexEvent'])->name('event-create.IndexEvent');
    Route::post('/event-create', [AdminController::class, 'StoreEvent'])->name('event-create.StoreEvent');Route::get('/register-role', [AdminController::class, 'index'])->name('role-user.index');
    Route::post('/register-role', [AdminController::class, 'store'])->name('register-role.store');
    Route::get('/event-edit/{id}', [AdminController::class, 'edit'])->name('event-edit.edit');
    Route::put('/event-edit/{id}', [AdminController::class, 'update'])->name('event-edit.update');
    Route::get('/dashboard/{id_event}/lomba/create', [AdminController::class, 'CreateLomba'])->name('lomba.create');
    Route::post('/dashboard/{id_event}/lomba/store', [AdminController::class, 'StoreLomba'])->name('lomba.store');
    Route::get('/lomba/{id_event}/{id_lomba}/read', [AdminController::class, 'ReadLomba'])->name('lomba.read');
    Route::delete('/lomba/{id_event}/{id_lomba}', [AdminController::class, 'destroy'])->name('lomba.destroy');
    Route::get('/lomba/{id_event}/{id_lomba}/edit', [AdminController::class, 'EditLomba'])->name('lomba.edit');
    Route::put('/lomba/{id_event}/{id_lomba}/update', [AdminController::class, 'UpdateLomba'])->name('lomba.update');
    Route::get('/babak-selanjutnya/{id_event}/{id_lomba}', [AdminController::class, 'IndexBabak'])->name('babak-selanjutnya.index');
    Route::post('/babak-selanjutnya/{id_lomba}', [AdminController::class, 'StoreBabak'])->name('babak-selanjutnya.store');
    Route::post('/lomba/update-status/{id}/{type}', [AdminController::class, 'updateStatusLomba'])->name('lomba.update-status');
    Route::post('/pendaftaran/update-status/{id}', [AdminController::class, 'updateStatusPendaftaran'])->name('pendaftaran.update-status');
    Route::post('/pengumpulan/update-status/{id}', [AdminController::class, 'updateStatusPengumpulan'])->name('pengumpulan.update-status');
    Route::delete('/role-user/{id}', [AdminController::class, 'destroyUser'])->name('role-user.destroy');
    Route::put('/role-user/{id}', [AdminController::class, 'updateUser'])->name('role-user.update');
    Route::delete('/event-lomba/{id}', [AdminController::class, 'destroyEvent'])->name('event-lomba.destroy');
    Route::put('/event-lomba/{id}', [AdminController::class, 'updateEvent'])->name('event-lomba.update');
    Route::put('/event/{id}/update-status', [AdminController::class, 'updateStatusEvent'])->name('event.updateStatus');

    
    Route::get('/lomba/{id_event}/{id_lomba}/kriiteria/index', [AdminController::class, 'IndexKriteria'])->name('admin.kriteria-crud');
    Route::post('/lomba/{id_event}/{id_lomba}/kriteria', [AdminController::class, 'StoreKriteria'])->name('lomba.kriteria');

    Route::get('/lomba/{id_event}/{id_lomba}/edit-kriteria/{id_kriteria}', [AdminController::class, 'showUpdateKriteria'])->name('lomba.edit-kriteria');
    Route::get('/lomba/{id_event}/{id_lomba}/kriteria', [AdminController::class, 'showKriteria'])->name('lomba.kriteria');
    Route::put('/lomba/{id_event}/{id_lomba}/update-kriteria/{id_kriteria}', [AdminController::class, 'updateKriteria'])
        ->name('lomba.update-kriteria');
    Route::delete('/lomba/{id_event}/{id_lomba}/kriteria/{id_kriteria}', [AdminController::class, 'DestroyKriteria'])->name('lomba.destroy-kriteria');

    Route::get('/admin/ahp/{id_lomba}/{id_event}', [AdminController::class, 'ahpIndex'])->name('admin.ahp.index');
    Route::post('/admin/ahp/criteria', [AdminController::class, 'storeCriteria'])->name('admin.ahp.criteria.store');
    Route::post('/admin/ahp/comparison', [AdminController::class, 'storeComparison'])->name('admin.ahp.comparison.store');
    Route::put('/admin/{id_event}/{id_lomba}/criteria/{id_kriteria}/update', [AdminController::class, 'updateCriteria'])->name('admin.update-criteria');


Route::get('/maut/show/{id_event}/{id_lomba}', [JuriController::class, 'showDetailMaut'])->name('maut.show');
// ini juga di cek, erorr
Route::get('/ahp/show/{id_lomba}/{id_event}', [JuriController::class, 'showDetailAHP'])->name('ahp.show');
});

Route::middleware(['auth', RoleMiddleware::class . ':Super Admin,Peserta'])->group(function () {
    Route::get('/peserta/{id_event}/{id_lomba}/read', [PesertaController::class, 'DashboardPeserta'])->name('dashboard.peserta');
    Route::get('/daftar-lomba/{id}', [PesertaController::class, 'DaftarLomba'])->name('daftar-lomba/DaftarLomba');
    Route::get('/peserta/daftar-lomba', [PesertaController::class, 'DaftarLomba'])->name('DaftarLomba');
    Route::get('/peserta/pendaftaran-peserta', [PesertaController::class, 'Pendaftaran'])->name('Pendaftaran');
    Route::get('/peserta/upload-berkas', [PesertaController::class, 'UploadBerkas'])->name('UploadBerkas');
    Route::get('/pendaftaran/{id_event}/{id_lomba}', [PesertaController::class, 'createPendaftaran'])->name('peserta.pendaftaran-peserta');
    Route::post('/pendaftaran/store', [PesertaController::class, 'storePendaftaran'])->name('pendaftaran.store');
    Route::get('/pengumpulan/{id_event}/{id_lomba}', [PesertaController::class, 'CreatePengumpulan'])->name('peserta.upload-berkas');
    Route::post('/pengumpulan/store', [PesertaController::class, 'StorePengumpulan'])->name('pengumpulan.store');
});

Route::middleware(['auth', RoleMiddleware::class . ':Super Admin,Juri,Admin'])->group(function () {
    Route::get('/index-juri/{id}', [JuriController::class, 'IndexJuri'])->name('index-juri.IndexJuri');
    Route::get('/list/{id_event}/{id_lomba}/peserta', [JuriController::class, 'ListPeserta'])->name('peserta.list');
    Route::get('/dashboard/{id_event}/{id_lomba}/{id_pengumpulan}/nilai/create', [JuriController::class, 'CreateNilai'])->name('nilai.create');
    Route::post('/dashboard/{id_event}/{id_lomba}/{id_pengumpulan}/nilai/store', [JuriController::class, 'StoreNilai'])->name('nilai.store');
    Route::get('/dashboard/{id_event}/{id_lomba}/{id_pengumpulan}/nilai/edit', [JuriController::class, 'EditNilai'])->name('nilai.edit');
    Route::post('/dashboard/{id_event}/{id_lomba}/{id_pengumpulan}/nilai/update', [JuriController::class, 'UpdateNilai'])->name('nilai.update');
    Route::put('/dashboard/{id_event}/{id_lomba}/{id_pengumpulan}/nilai/update', [JuriController::class, 'UpdateNilai'])->name('nilai.update');
    Route::get('/juri/kriteria-juri/{id_event}/{id_lomba}', [JuriController::class, 'IndexKriteriaJuri'])->name('juri.index');
    Route::post('/juri/kriteria-juri/{id_event}/{id_lomba}/create', [JuriController::class, 'CreateKriteriaJuri'])->name('juri.create');
    Route::delete('/juri/kriteria-juri/{id}', [JuriController::class, 'DeleteKriteriaJuri'])->name('juri.delete');
    //draft
    Route::post('/juri/{id_event}/{id_lomba}/store-multiple', [JuriController::class, 'storeMultipleKriteriaJuri'])->name('juri.storeMultiple');

});

Route::middleware(['auth'])->group(function () {
    // Semua role yang login bisa mengakses
    Route::get('/admin/main-menu', [AdminController::class, 'MainMenu'])->name('MainMenu');
    Route::get('/admin/dashboard', [AdminController::class, 'Dashboard'])->name('Dashboard');

 
Route::get('/hasil-index/{id}', [PesertaController::class, 'IndexHasil'])->name('index-hasil.IndexHasil');
Route::get('/hasil/{id_event}/{id_lomba}/lomba', [PesertaController::class, 'HasilLomba'])->name('hasil.lomba');


Route::get('/admin/generate-berkas/{id_event}/{id_lomba}', [PesertaController::class, 'generatePengumpulanBerkas'])->name('generate.berkas');
Route::get('/hasil-lomba/{id_event}/{id_lomba}', [PesertaController::class, 'showHasilLomba'])->name('hasil-lomba.show');
Route::get('/hasil-lomba/pdf', [PesertaController::class, 'cetakPDF'])->name('hasil-lomba.pdf');


Route::get('/berita-acara/{id_event}/{id_lomba}', [JuriController::class, 'showBeritaAcara'])->name('berita-acara.show');
Route::get('/berita-acara/{id_event}/{id_lomba}/pdf', [JuriController::class, 'cetakPDF'])->name('berita-acara.pdf');
Route::get('/berita-acara/{id_event}/{id_lomba}/download', [JuriController::class, 'downloadPDF'])->name('berita-acara.download');
Route::post('/berita-acara/pdf', [JuriController::class, 'cetakPDF'])->name('berita-acara.pdf');
});



// Route::get('/header', [AdminController::class, 'Header'])->name('header');



// Route::get('/admin/event-create', [AdminController::class, 'CreateEvent'])->name('CreateEvent');
// Route::get('/admin/event-edit', [AdminController::class, 'EditEvent'])->name('EditEvent');
// Route::get('/admin/lomba-create', [AdminController::class, 'CreateLomba'])->name('CreateLomba');
// Route::get('/admin/lomba-edit', [AdminController::class, 'EditLomba'])->name('EditLomba');
// Route::get('/admin/lomba-read', [AdminController::class, 'ReadLomba'])->name('ReadLomba');
// Route::get('/register-role', [AdminController::class, 'index'])->name('role-user.index');
// Route::post('/register-role', [AdminController::class, 'store'])->name('register-role.store');
// Route::get('/event-create', [AdminController::class, 'IndexEvent'])->name('event-create.IndexEvent');
// Route::post('/event-create', [AdminController::class, 'StoreEvent'])->name('event-create.StoreEvent');

// Route::get('/event-edit/{id}', [AdminController::class, 'edit'])->name('event-edit.edit');
// Route::put('/event-edit/{id}', [AdminController::class, 'update'])->name('event-edit.update');
// Route::get('/dashboard/{id}', [AdminController::class, 'show'])->name('dashboard.show');

// Route::get('/lomba/{id_event}/{id_lomba}/kriiteria/index', [AdminController::class, 'IndexKriteria'])->name('admin.kriteria-crud');
// Route::post('/lomba/{id_event}/{id_lomba}/kriteria', [AdminController::class, 'StoreKriteria'])->name('lomba.kriteria');

// Route::get('/lomba/{id_event}/{id_lomba}/edit-kriteria/{id_kriteria}', [AdminController::class, 'showUpdateKriteria'])->name('lomba.edit-kriteria');
// Route::get('/lomba/{id_event}/{id_lomba}/kriteria', [AdminController::class, 'showKriteria'])->name('lomba.kriteria');
// Route::put('/lomba/{id_event}/{id_lomba}/update-kriteria/{id_kriteria}', [AdminController::class, 'updateKriteria'])
//     ->name('lomba.update-kriteria');
// Route::delete('/lomba/{id_event}/{id_lomba}/kriteria/{id_kriteria}', [AdminController::class, 'DestroyKriteria'])->name('lomba.destroy-kriteria');



//ini nanti benerin error
// Route::get('/admin/ahp/{id_lomba}/{id_event}', [AdminController::class, 'ahpIndex'])->name('admin.ahp.index');
// Route::post('/admin/ahp/criteria', [AdminController::class, 'storeCriteria'])->name('admin.ahp.criteria.store');
// Route::post('/admin/ahp/comparison', [AdminController::class, 'storeComparison'])->name('admin.ahp.comparison.store');
// Route::put('/admin/{id_event}/{id_lomba}/criteria/{id_kriteria}/update', [AdminController::class, 'updateCriteria'])->name('admin.update-criteria');




// Route::get('/peserta/{id_event}/{id_lomba}/read', [PesertaController::class, 'DashboardPeserta'])->name('dashboard.peserta');
// Route::get('/daftar-lomba/{id}', [PesertaController::class, 'DaftarLomba'])->name('daftar-lomba/DaftarLomba');
// Route::get('/peserta/daftar-lomba', [PesertaController::class, 'DaftarLomba'])->name('DaftarLomba');
// Route::get('/peserta/pendaftaran-peserta', [PesertaController::class, 'Pendaftaran'])->name('Pendaftaran');
// Route::get('/peserta/upload-berkas', [PesertaController::class, 'UploadBerkas'])->name('UploadBerkas');

// Route::get('/pendaftaran/{id_event}/{id_lomba}', [PesertaController::class, 'createPendaftaran'])->name('peserta.pendaftaran-peserta');
// Route::post('/pendaftaran/store', [PesertaController::class, 'storePendaftaran'])->name('pendaftaran.store');

// Route::get('/pengumpulan/{id_event}/{id_lomba}', [PesertaController::class, 'CreatePengumpulan'])->name('peserta.upload-berkas');
// Route::post('/pengumpulan/store', [PesertaController::class, 'StorePengumpulan'])->name('pengumpulan.store');



// Route::post('/pengumpulan/copy/{id_event}/{id_lomba}', [PesertaController::class, 'CopyFromPendaftaran'])->name('copy-from-pendaftaran');
// Route::post('/trigger-pengumpulan/{id_event}/{id_lomba}', [PesertaController::class, 'triggerFromPendaftaran'])->name('trigger.pengumpulan');
// Route::get('/admin/generate-berkas/{id_event}/{id_lomba}', [PesertaController::class, 'generatePengumpulanBerkas'])->name('generate.berkas');
// Route::get('/hasil-lomba/{id_event}/{id_lomba}', [PesertaController::class, 'showHasilLomba'])->name('hasil-lomba.show');
// Route::get('/hasil-lomba/pdf', [PesertaController::class, 'cetakPDF'])->name('hasil-lomba.pdf');



// Route::get('/hasil-index/{id}', [PesertaController::class, 'IndexHasil'])->name('index-hasil.IndexHasil');
// Route::get('/hasil/{id_event}/{id_lomba}/lomba', [PesertaController::class, 'HasilLomba'])->name('hasil.lomba');



// Route::get('/maut/show/{id_event}/{id_lomba}', [JuriController::class, 'showDetailMaut'])->name('maut.show');
// // ini juga di cek, erorr
// Route::get('/ahp/show/{id_lomba}/{id_event}', [JuriController::class, 'showDetailAHP'])->name('ahp.show');
// Route::get('/ahp/show/{id_event}/{id_lomba}', [JuriController::class, 'ProsesAHP'])->name('ahp.show');



// Route::get('/index-juri/{id}', [JuriController::class, 'IndexJuri'])->name('index-juri.IndexJuri');
// Route::get('/list/{id_event}/{id_lomba}/peserta', [JuriController::class, 'ListPeserta'])->name('peserta.list');
// Route::get('/dashboard/{id_event}/{id_lomba}/{id_pengumpulan}/nilai/create', [JuriController::class, 'CreateNilai'])->name('nilai.create');
// Route::post('/dashboard/{id_event}/{id_lomba}/{id_pengumpulan}/nilai/store', [JuriController::class, 'StoreNilai'])->name('nilai.store');
// Route::get('/dashboard/{id_event}/{id_lomba}/{id_pengumpulan}/nilai/edit', [JuriController::class, 'EditNilai'])->name('nilai.edit');
// Route::post('/dashboard/{id_event}/{id_lomba}/{id_pengumpulan}/nilai/update', [JuriController::class, 'UpdateNilai'])->name('nilai.update');
// Route::put('/dashboard/{id_event}/{id_lomba}/{id_pengumpulan}/nilai/update', [JuriController::class, 'UpdateNilai'])->name('nilai.update');

// Route::get('/berita-acara/{id_event}/{id_lomba}', [JuriController::class, 'showBeritaAcara'])->name('berita-acara.show');
// Route::get('/berita-acara/{id_event}/{id_lomba}/pdf', [JuriController::class, 'cetakPDF'])->name('berita-acara.pdf');
// Route::get('/berita-acara/{id_event}/{id_lomba}/download', [JuriController::class, 'downloadPDF'])->name('berita-acara.download');
// Route::post('/berita-acara/pdf', [JuriController::class, 'cetakPDF'])->name('berita-acara.pdf');

// Route::post('/berita-acara/pdf', [JuriController::class, 'cetakPDF'])->name('berita-acara.pdf');




Route::get('/landing_page/login', function () {
    return view('/landing_page/login');
})->name('login');

Route::post('/landing_page/login', [UserController::class, 'login']);
Route::post('/register', [UserController::class, 'register'])->name('register');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');


Route::get('/check-username/{username}', function($username) {
    return response()->json(['exists' => \App\Models\User::where('username', $username)->exists()]);
});

Route::get('/check-email/{email}', function($email) {
    return response()->json(['exists' => \App\Models\User::where('email', $email)->exists()]);
});