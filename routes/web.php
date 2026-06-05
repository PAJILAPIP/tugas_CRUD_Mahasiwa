<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function(){
    return "Hello World";
});

Route::get('/dashboard', function () {
    return 'Halaman Dashboard';
})->name('dashboard');


Route::get('/students', [StudentController::class, 'index']);

Route::get('/students/lingkaran/{jariJari}', [StudentController::class, 'lingkaran']);

use App\Http\Controllers\ProductController;
Route:: get('/products', [ProductController::class, 'index']);

use App\Http\Controllers\MahasiswaController;
Route::resource('mahasiswa', MahasiswaController::class);