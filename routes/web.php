<?php

use App\Http\Controllers\MahasiswaController;
use App\Models\Bookshelf;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// route untuk menampilkan data langsung dari model Bookshelf
Route::get('/bookshelves', function(){
    $bookshelves = Bookshelf::all();
    return view('bookshelves.index', compact('bookshelves'));
});