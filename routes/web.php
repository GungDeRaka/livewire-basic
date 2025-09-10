<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Todos;
use App\Livewire\Counter;

Route::get('/', Todos::class)->name('todos');

// Route::get('/todos',Todos::class);
Route::get('/counter', Counter::class)->name('counter');

Route::get('/komik', \App\Livewire\KomikController::class);
