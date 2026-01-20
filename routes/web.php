<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Route::livewire('/users', \App\Livewire\Users\ListUsers::class);
Route::get('/users', \App\Livewire\Users\ListUsers::class);