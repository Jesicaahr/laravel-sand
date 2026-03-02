<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('events/create', \App\Livewire\EventCreate::class)->name('events.create');

Route::get('/homepage', function () {
    return view('homepage');
});
