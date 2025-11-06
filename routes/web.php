<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\GreetingController;
use App\Http\Controllers\BookController;


Route::get('/', [BlogController::class, 'index']);

Route::get('/Laravel Menyenangkan', [BlogController::class, 'detail']);

Route::get('/hello', function(){
    return 'Hello World';
});

Route::get('/greet/{name}', function($name){
    return "Hello, $name!";
});

Route::get('/sum/{a}/{b}', function($a,$b){
    return "The sum of $a and $b is ".($a+$b);
});

//Greet section
Route::get('/hello', [GreetingController::class,'hello']);
Route::get('/greet/{name}', [GreetingController::class,'greet']);
Route::get('/um/{a}/{b}',[GreetingController::class,'sum']);

// Book section
Route::get('/books', [BookController::class,'index'])->name('books.index');
Route::get('/books/{id}', [BookController::class,'show'])->name('books.show');
Route::get('/create', [BookController::class,'create'])->name('books.create');

//CRUD - Create, Read, Update, Delete -BOOK SECTION
Route::post('/add', [BookController::class,'add'])->name('books.add');
Route::get('/edit/{id}', [BookController::class,'edit'])->name('books.edit');
Route::put('/edit/{id}', [BookController::class,'update'])->name('books.update');
Route::delete('/books/{id}/delete', [BookController::class,'delete'])->name('books.delete');
