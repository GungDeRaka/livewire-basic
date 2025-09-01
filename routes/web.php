<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Todos;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/todos',Todos::class);
