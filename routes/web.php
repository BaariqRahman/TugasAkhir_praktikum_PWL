<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function(){
    return 'Hello World';
})->name('testing');

Route::get('/coba', function(){
    return 'Test';
});

Route::redirect('/coba', '/test');

// Route::view('/mhs','mahasiswa');

Route::get('/mhs/{name?}', function($name = 'jhon doe'){
    return view('mahasiswa', ['name' => $name]);
});

Route::get('/info', [MahasiswaController::class, 'tampilData']);