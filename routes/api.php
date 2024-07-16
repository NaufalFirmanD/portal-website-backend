<?php

use App\Http\Controllers\AdminBeritaController;
use App\Http\Controllers\Api\AuthCheckController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\BeritaController;
use App\Http\Controllers\Api\FooterController;
use App\Http\Controllers\Api\IklanController;
use App\Http\Controllers\Api\KategoriBeritaController;
use App\Http\Controllers\Api\OpiniController;
use App\Http\Controllers\Api\VideoController;
use App\Http\Controllers\Api\PenulisController;
use App\Http\Controllers\Api\SorotController;
use App\Http\Controllers\Api\LivereportController;
use App\Http\Controllers\Api\PertanyaanController;
use App\Http\Controllers\Api\TipeTulisanController;
use App\Http\Controllers\FootbarController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
    /* ---------------- API GUEST USER ---------------------------- */
    //1. Navbar
    Route::prefix('navbar')->controller(KategoriBeritaController::class)->group(function () {
        Route::get('kategori', 'index');
        Route::get('rubrik', 'rubrikAktif');
    });

    //2. News
    Route::prefix('news')->controller(BeritaController::class)->group(function () {
        Route::get('headline/{id}', 'beritaHeadline');
        Route::get('terbaru/{id}', 'beritaTerbaru');
        Route::get('pilihan/{id}', 'beritaPilihan');
        Route::get('populer/{id}', 'beritaPopuler');
        Route::get('breaking/{id}', 'beritaBreaking');
        Route::get('terbaik', 'beritaTerbaik');
        Route::get('detail/{id}', 'detailBerita');

        Route::get('kategori/{id}', 'kategori');
        Route::get('kanal/{id}', 'kanal');
        Route::get('search/{id}', 'search');
        Route::get('tag/{id}', 'tag');   
        Route::get('author/{id}', 'author');  
        Route::post('search', 'searchBerita');  
       

        Route::post('index-berita', 'indexBerita');  
        Route::get('list-author', 'listAuthor');

    });

    //3. Sorot
    Route::prefix('sorot')->controller(SorotController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}', 'detailSorot');
    });

    // 4. Tulisan/Opini
    Route::prefix('tulisan')->controller(OpiniController::class)->group(function () {
        Route::get('/{id}', 'index');
        Route::get('/{id}/{id2}','konsultasikategori');
       
    });

    Route::prefix('tulisan-tag')->group(function () {
        Route::get('/{id}', [OpiniController::class, 'tagOpini']);
    });

    Route::prefix('tulisan-detail')->group(function () {
        Route::get('/{detail}', [OpiniController::class, 'detailkonsultasikategori']);
    });

    Route::prefix('tulisan-author')->group(function () {
        Route::get('/{id}', [OpiniController::class, 'konsultasiauthor']);
    });

    Route::get('/tulisan-list-author', [OpiniController::class, 'tulisanListAuthor']);

    //5. Video
    Route::prefix('video')->controller(VideoController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/{id}', 'detailVideo');
    });

    //6. Live
    Route::get('/livestream', [LivereportController::class, 'index']);

    //7. Footer
    Route::get('/socialmedia', [FooterController::class, 'index']);

    //8. Hit
    Route::post('/hit', [BeritaController::class, 'hit_counter']);

    //9. Iklan
    Route::get('/iklan', [IklanController::class, 'index']);

    //10. Footbar (Page)
    Route::prefix('page')->controller(FootbarController::class)->group(function () {
        Route::get('/{id}', 'pageStatic');
    });

    // 11. Info Grafis => Belum jadi    
    Route::get('/infografis/data', [IklanController::class, 'index']); 
    
    // 11. Tipe Tulisan => 
    Route::get('/tipe-tulisan', [TipeTulisanController::class, 'index']); 


    

    /* -------------------------END API GUEST USER---------------------------- */

    /* ---------------- API ADMIN FRONT END USER ---------------------------- */
    //1. Penulis 
    Route::post('/auth/sign-up', [AuthCheckController::class, 'signup']);
    Route::post('/auth/sign-in', [AuthCheckController::class, 'index']);
    Route::get('/akun/profile', [AuthCheckController::class, 'akunProfil']);
    Route::post('/akun/update', [AuthCheckController::class, 'penulisUpdateProfile']);
    Route::post('/auth/firebase', [AuthCheckController::class, 'firebase']);

    //2. Menu Tulisan Penulis
    Route::post('/akun/tulisan/submit', [AuthCheckController::class, 'tulisanSubmit']);
    Route::post('/akun/tulisan/update/{opini}', [AuthCheckController::class, 'tulisanUpdate']);
    Route::delete('/akun/tulisan/delete/{opini}', [AuthCheckController::class, 'tulisanDestroy']);
    Route::get('/akun/tulisan/list', [AuthCheckController::class, 'tulisanList']);

    Route::get('/akun/list-pertanyaan/{id}', [PertanyaanController::class, 'akunTanyaList']);

    //3. Pertanyaan
    Route::prefix('pertanyaan')->controller(PertanyaanController::class)->group(function () {
        Route::get('/list', 'listTanya');
        Route::post('/submit', 'submitTanya');                                 
    });

    /* -------------------------END API ADMIN FRONT END USER---------------------------- */


    /* ----------------------------- LAIN-LAIN -------------------------------- */
    Route::prefix('tag')->controller(TagController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/whitelist', 'WhitelistTags')->name('whitelist.tag');
    });

    Route::post('/fetch-submenu', [AdminBeritaController::class, 'fetchSubmenu']);
    Route::post('/fetch-kategori', [AdminBeritaController::class, 'fetchKategori']);
    Route::post('/fetch-subkategori', [AdminBeritaController::class, 'fetchSubKategori']);
    Route::post('/fetch-subkategoriNew', [AdminBeritaController::class, 'fetchSubKategoriNew']);
   
    Route::post('/fetch-user', [UserController::class, 'fetchUser']);
    Route::get('/warga', [OpiniController::class, 'jurnalismeWarga']);
    Route::get('/penulis', [PenulisController::class, 'index']);

    Route::post('/auth/reset-password', [AuthCheckController::class, 'resetPassword']);   

    Route::prefix('page')->group(function () {
        Route::get('kontak', [OpiniController::class, 'kontak']);
        Route::get('pedoman', [OpiniController::class, 'pedoman']);
        Route::get('redaksi', [OpiniController::class, 'redaksi']);
        Route::get('tentang', [OpiniController::class, 'tentang']);
        Route::get('kebijakan', [OpiniController::class, 'kebijakan']);
      
    });