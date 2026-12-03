<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::homepage')->name('homepage');
Route::livewire('/faculties', 'pages::faculties')->name('faculties');
