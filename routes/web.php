<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\Welcome\Index::class)->name('welcome.index');
Route::get('/angebote', \App\Livewire\Angebote\Index::class)->name('angebote.index');
Route::get('/rezepte', \App\Livewire\Rezepte\Index::class)->name('rezepte.index');
Route::get('/uebermich', \App\Livewire\Uebermich\Index::class)->name('uebermich.index');
Route::get('/preise', \App\Livewire\Preise\Index::class)->name('preise.index');
Route::get('/contact', \App\Livewire\Kontakt\Index::class)->name('kontakt.index');
Route::get('/shop', \App\Livewire\Shop\Index::class)->name('shop.index');
Route::get('/shop/checkout', \App\Livewire\Shop\Checkout::class)->name('shop.checkout');
Route::get('/shop/{product:slug}', \App\Livewire\Shop\Show::class)->name('shop.show');

Route::get('/manage/products', \App\Livewire\Product\Index::class)->name('products.index');
Route::get('/manage/products/show/{product}', \App\Livewire\Product\Show::class)->name('products.show');
Route::get('/manage/products/edit/{product}', \App\Livewire\Product\Edit::class)->name('products.edit');
Route::get('/manage/products/create', \App\Livewire\Product\Create::class)->name('products.create');

Route::get('/manage/categories', \App\Livewire\Category\Index::class)->name('categories.index');

Route::get('/manage/descriptions/create/{product}', \App\Livewire\Description\Create::class)->name('descriptions.create');
Route::get('/manage/descriptions/edit/{description}', \App\Livewire\Description\Edit::class)->name('descriptions.edit');



Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
