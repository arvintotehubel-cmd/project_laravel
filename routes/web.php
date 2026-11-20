<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SapaController;
use App\Http\Controllers\ProductController;

Route::get('/sapa', [SapaController::class, 'index']);

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'=> 'Arvin Z. Tehubyuluw',
        'kelas'=> 'TRM-04',
        'nim' => '707082400017',
    ]);
});


Route::get ('/hello',function (){
    return view ('pages.hello');

});

Route::get ('/profile',function (){
    return view ('pages.profile');

});


Route::get ('home',function (){
    return view ('pages.home');

});


Route::get('/', function () {
    return view('pages.beranda');
});


//modul 6.7
Route::get('/about', function () {
    return view('pages.about', [
        'nama'=> 'Arvin Z. Tehubyuluw',
        'kelas'=> 'TRM-48',
        'nim' => '707082400017',
    ]);
});

Route::view('/contact', 'pages.contact');
Route::view('/product', 'pages.product');


Route::get('/product', function () {
    $matakuliah = [
        ['Laptop', 10, 750000],
        ['Mouse', 25, 10000],
        ['Keyboard', 10, 12000],
        ['Monitor', 8, 12000],
    ];
    return view('pages.product',
     ['matakuliah' => $matakuliah]);
});

Route::get('/product', [ProductController::class, 'index']); //untuk menampilkan data 
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
Route::post('/product', [ProductController::class, 'store']);
