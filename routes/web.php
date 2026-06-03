<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Laravel OK';
});

Route::get('/dashboard', function () {
    return 'Dashboard OK';
});