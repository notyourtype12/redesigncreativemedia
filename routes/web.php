<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\admin\HomepageController;
use App\Http\Controllers\admin\StudyController;
use App\Http\Controllers\admin\TeamsController;
use App\Http\Controllers\admin\KaryaSiswaController;
use App\Http\Controllers\admin\ServicesController;
use App\Http\Controllers\admin\ArtikelController;
use App\Http\Controllers\admin\TestimoniController;
use App\Http\Controllers\admin\ContactController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\landingpage\LandingController;
use App\Http\Controllers\landingpage\BerandaController;

Route::get('/', [BerandaController::class, 'index']);

// LOGIN
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login-proses', [LoginController::class, 'prosesLogin'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/bidang/{slug}', [BerandaController::class,'bidangDetail'])
->name('bidang.detail');

Route::get('/layanan/{slug}', [BerandaController::class,'layananDetail'])
->name('layanan.detail');

Route::get('/karya-siswa', [BerandaController::class, 'karyasiswa'])->name('karya');

Route::get('/artikel', [BerandaController::class, 'artikel'])->name('artikell');
Route::get('/artikel/{id}', [BerandaController::class, 'detailArtikel'])->name('artikel.detail');

Route::get('/contact', [BerandaController::class,'contact']);

Route::get('/testimoni',[BerandaController::class,'testimoni']);
Route::post('/testimoni/store',[BerandaController::class,'addtestimoni'])->name('testimoni.store');

// ADMIN AREA
Route::prefix('admin')->group(function () {

    Route::get('/homepage',[HomepageController::class,'index'])->name('homepage.index');

    Route::put('/homepage/update',[HomepageController::class,'update'])->name('homepage.update');

    Route::post('/homepage/upload',[HomepageController::class,'upload'])->name('homepage.upload');

    Route::delete('/homepage/image/{id}',[HomepageController::class,'deleteImage'])->name('homepage.deleteImage');


    // TEAMS
    Route::get('/teams', [TeamsController::class, 'index'])
        ->name('admin.teams');

    Route::post('/teams/store', [TeamsController::class, 'store'])
        ->name('teams.store');

    Route::put('/teams/{id}', [TeamsController::class, 'update'])
        ->name('teams.update');

    Route::delete('/teams/{id}', [TeamsController::class, 'destroy'])
        ->name('teams.destroy');


    // Bidang Studi
    Route::get('/bidangstudi',[StudyController::class,'index'])
        ->name('admin.bidangstudi');

    Route::get('/bidangstudi/create',[StudyController::class,'create'])
        ->name('bidangstudi.create');

    Route::post('/bidangstudi/store',[StudyController::class,'store'])
        ->name('bidangstudi.store');

    Route::get('/bidangstudi/edit/{id}',[StudyController::class,'edit'])
        ->name('bidangstudi.edit');

    Route::put('/bidangstudi/update/{id}',[StudyController::class,'update'])
        ->name('bidangstudi.update');

    Route::delete('/bidangstudi/delete/{id}',[StudyController::class,'destroy'])
        ->name('bidangstudi.destroy');

    Route::post('/uploadgambar', [StudyController::class, 'uploadImage'])
        ->name('uploadgambar');


    // Karya Siswa
    Route::get('/karyasiswa', [KaryasiswaController::class, 'index'])
        ->name('admin.karyasiswa');

    Route::post('/karyasiswa/store', [KaryasiswaController::class, 'store'])
        ->name('karyasiswa.store');

    Route::put('/karyasiswa/{id}', [KaryasiswaController::class, 'update'])
        ->name('karyasiswa.update');

    Route::delete('/karyasiswa/{id}', [KaryasiswaController::class, 'destroy'])
        ->name('karyasiswa.destroy');


      // Layanan Jasa
    Route::get('/layananjasa',[ServicesController::class,'index'])
        ->name('admin.layananjasa');

    Route::get('/layananjasa/create',[ServicesController::class,'create'])
        ->name('layananjasa.create');

    Route::post('/layananjasa/store',[ServicesController::class,'store'])
        ->name('layananjasa.store');

    Route::get('/layananjasa/edit/{id}',[ServicesController::class,'edit'])
        ->name('layananjasa.edit');

    Route::put('/layananjasa/update/{id}',[ServicesController::class,'update'])
        ->name('layananjasa.update');

    Route::delete('/layananjasa/delete/{id}',[ServicesController::class,'destroy'])
        ->name('layananjasa.destroy');

    Route::post('/upload-image', [ServicesController::class, 'uploadImage'])
        ->name('upload.image');


    // Artikel
    Route::get('/artikel',[ArtikelController::class,'index'])
        ->name('admin.artikell');

    Route::get('/artikel/create',[ArtikelController::class,'create'])
        ->name('artikell.create');

    Route::post('/artikel/store',[ArtikelController::class,'store'])
        ->name('artikell.store');

    Route::get('/artikel/edit/{id}',[ArtikelController::class,'edit'])
        ->name('artikell.edit');

    Route::put('/artikel/update/{id}',[ArtikelController::class,'update'])
        ->name('artikell.update');

    Route::delete('/artikel/delete/{id}',[ArtikelController::class,'destroy'])
        ->name('artikell.destroy');
    
    Route::post('/uploadimage', [ArtikelController::class, 'uploadImage'])
        ->name('uploadimage');


    // Testimoni
    Route::get('/testimoni', [TestimoniController::class, 'index'])
        ->name('admin.testimoni');

    Route::post('/testimoni/store', [TestimoniController::class, 'store'])
        ->name('testimoni.store');

    Route::put('/testimoni/{id}', [TestimoniController::class, 'update'])
        ->name('testimoni.update');

    Route::delete('/testimoni/{id}', [TestimoniController::class, 'destroy'])
        ->name('testimoni.destroy');

    
    // Partner
    Route::get('/partner', [PartnerController::class, 'index'])
        ->name('admin.partner');

    Route::post('/partner/store', [PartnerController::class, 'store'])
        ->name('partner.store');

    Route::put('/partner/{id}', [PartnerController::class, 'update'])
        ->name('partner.update');

    Route::delete('/partner/{id}', [PartnerController::class, 'destroy'])
        ->name('partner.destroy');


    // Contact
    Route::get('/contact', [ContactController::class, 'index'])
        ->name('admin.contact');

    Route::post('/contact/store', [ContactController::class, 'store'])
        ->name('contact.store');

    Route::put('/contact/{id}', [ContactController::class, 'update'])
        ->name('contact.update');

    Route::delete('/contact/{id}', [ContactController::class, 'destroy'])
        ->name('contact.destroy');

});