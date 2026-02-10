<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::get('/student', function () {
    return view('student');  
});

Route::get('/sample', function () {
    return view('sample');  
});