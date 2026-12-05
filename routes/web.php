<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::view('/players/{id?}', 'welcome')->whereNumber('id');
