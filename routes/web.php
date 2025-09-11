<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Todos;
use App\Livewire\Counter;
use App\Livewire\ShowPost;

Route::get('/', Todos::class);
Route::get('/posts', ShowPost::class);
// Route::get('/todos',Todos::class);
Route::get('/counter', Counter::class);

Route::get('/komik', \App\Livewire\KomikController::class);
