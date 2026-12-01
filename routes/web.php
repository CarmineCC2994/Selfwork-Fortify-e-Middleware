<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TredController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProductController;

// Pagine pubbliche
Route::get('/', [PublicController::class, 'homepage'])->name('homepage');
Route::get('/chi-siamo', [PublicController::class, 'aboutUs'])->name('aboutUs');
Route::get('/chi-siamo/{name}', [PublicController::class, 'aboutUsDetail'])->name('aboutUsDetail');

Route::get('/contatti', [PublicController::class, 'contacts'])->name('contacts');
Route::post('/contatti/invia', [PublicController::class, 'submitContact'])->name('contacts.submit');

// Post (Catalogo statico / oggetti stampati in 3D in TredController)
Route::get('/post', [TredController::class, 'index'])->name('posts.index');
Route::get('/post/detail/{id}', [TredController::class, 'show'])->name('posts.show');

// Post (Lettura pubblica dal database)
Route::get('/posts/index', [PostController::class, 'posts_index'])->name('posts_index');

// Articoli (Lettura pubblica)
Route::get('/tutti/articoli', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/dettaglio/articolo/{article}', [ArticleController::class, 'show'])->name('articles.show');

// Prodotti (Lettura pubblica)
Route::get('/products/index', [ProductController::class, 'index'])->name('products_index');
Route::get('/product/show/{product}', [ProductController::class, 'show'])->name('product_show');

// Rotte protette da autenticazione
Route::middleware('auth')->group(function () {
    // Post
    Route::get('/post/create', [PostController::class, 'post_create'])->name('post_create');
    Route::post('/post/save', [PostController::class, 'post_save'])->name('post_save');

    // Articoli
    Route::get('/crea/articolo', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/salva/articolo', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/modifica/articolo/{article}', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/aggiorna/articolo/{article}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/elimina/articolo/{article}', [ArticleController::class, 'destroy'])->name('articles.delete');

    // Prodotti
    Route::get('/product/create', [ProductController::class, 'create'])->name('product_create');
    Route::post('/product/store', [ProductController::class, 'store'])->name('product_store');
    Route::get('/product/edit/{product}', [ProductController::class, 'edit'])->name('product_edit');
    Route::put('/product/update/{product}', [ProductController::class, 'update'])->name('product_update');
    Route::delete('/product/destroy/{product}', [ProductController::class, 'destroy'])->name('product_destroy');

    // Profilo utente
    Route::get('/profilo', [PublicController::class, 'userPanel'])->name('userPanel');
});