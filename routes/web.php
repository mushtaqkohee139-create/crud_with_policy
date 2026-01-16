<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;

Route::get('/', [UserController::class,'loginPage'])->name('loginPage');
Route::post('/login', [UserController::class,'login'])->name('login');
Route::get('/logout', [UserController::class,'logout'])->name('logout');

Route::middleware('auth')->group(function(){

    Route::get('/dashboard', [UserController::class,'dashboardPage'])->name('dashboard');

    // Book CRUD
    Route::get('/books/create', [BookController::class,'create'])->name('books.create'); // view: bookcreate.blade.php
    Route::post('/books', [BookController::class,'store'])->name('books.store');
    Route::get('/books/{book}', [BookController::class,'show'])->name('books.show'); // view: bookshow.blade.php
    Route::get('/books/{book}/edit', [BookController::class,'edit'])->name('books.edit'); // view: bookedite.blade.php
    Route::put('/books/{book}', [BookController::class,'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class,'destroy'])->name('books.destroy');
});
