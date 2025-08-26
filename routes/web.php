<?php

use App\Http\Controllers\FotografController;
use App\Http\Controllers\YönetimController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProjeController;
use App\Http\Controllers\HakkimdaController;


Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

require __DIR__.'/auth.php';

// Route::get("/adminform", [AdminController::class,"girisform"])->name('giris.form');

//Admin paneline giriş için kullanılıyor.
Route::post('/admingiris', [AdminController::class,'giris'])->name('admin');

Route::get("/admingiris", [AdminController::class,"girisform"])->name('adminform');

// Route::get('/adminpanel', [AdminController::class,'gorus'])->middleware('auth')->name('n');



//Veritabanına ekleme işlemleri

Route::post('/adminpanel', [ProjeController::class,'storeproje'])->name('store.proje');//proje ekler

Route::post('/admin', [HakkimdaController::class,'store'])->name('store');//hakkımda ekler

Route::post('/iletisim' ,[ProjeController::class,'iletisim'])->name('iletisim');//iletisimi ekler

// Route::get('/iletisimpanel', [ProjeController::class,'index'])->name('iletisimpanel');

Route::post('/fotoğraf', [FotografController::class,'store'])->name('resim.store');//foto ekler

Route::post('/hakkimda', [ProjeController::class,'store'])->name('store.iletisimkutusu');//iletisimkutucuk ekler.

// Route::get('/seçenekler', function () {return view ('yönetimpaneli');})->name('sacenekler');


//yönetim panelindeki butonlar 

Route::get('/proje',function(){return view('projebuton');})->name('projebuton');//proje ekle

Route::get('/hakkimda',function(){return view('hakkimda');})->name('hakkimda');//hakkımda ekle

Route::get('/fotoğraf',function () {return view('fotoğraf');})->name('fotograf');//fotoğraf ekle

Route::get("/iletisimkutusu", function(){return view('iletisimkutusu');})->name('iletisimkutusu');//iletisim açıklama ekler.

 Route::get('/mesajlar',[FotografController::class,'mesaj'])->name('mesajlar');//mesaj kutusuna gönderir.



//veritabanından alınan bilgileri efront kırmına gönderir.
Route::get("/home", [HakkimdaController::class,"index"])->name('home'); 



Route::get('/adminpanel',function(){return view('yönetimpaneli');});//geçici

//veritabanından çekilecek tüm veriler.
Route::get('/projeex',function(){return view('projeex');})->name('projeex');
Route::get('/hakkimdaex',function(){return view('hakkimdaex');})->name('hakkimdaex');
Route::get('/fotografex',function(){return view('fotografex');})->name('fotografex');
Route::get('/iletisimkutusuex',function(){return view('iletisimkutusuex');})->name('iletisimkutusuex');


//yönetim paneli silme güncelleme.
Route::delete('/hakkimda{id}',[HakkimdaController::class,'destroy'])->name('hakkimda.sil');
Route::get('/hakkimda/{id}/duzenle', [HakkimdaController::class, 'edit'])->name('hakkimda.edit');
Route::put('/hakkimda/{id}', [HakkimdaController::class, 'update'])->name('hakkimda.update');



Route::delete('/fotograf{id}',[FotografController::class,'destroy'])->name('fotograf.sil');



Route::delete('/mesajlar{id}',[FotografController::class,'destroymesaj'])->name('mesaj.sil');




Route::delete('/projeler/{id}', [ProjeController::class, 'destroy'])->name('proje.sil');
Route::get('/projeler/{id}/duzenle', [ProjeController::class, 'edit'])->name('proje.edit');
Route::put('/projeler/{id}', [ProjeController::class, 'update'])->name('proje.update');



  
Route::delete('/iletisimler{id}',[ProjeController::class, 'destroyil'])->name('iletisim.sil');
Route::get('/iletisimler/{id}/duzenle', [FotografController::class, 'edit'])->name('iletisim.edit');
Route::put('/iletisimler/{id}', [FotografController::class, 'update'])->name('iletisim.update');



