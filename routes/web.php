<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/notes', function () {
    return view('notes');
});

Route::get('/collections', function () {
    return view('collections');
});

Route::get('/collections/egypt', function () {
    return view('egypt-collection.egypt');
});

Route::get('/collections/egypt/kyphi', function () {
    return view('egypt-collection.kyphi'); 
});

Route::get('/collections/uk', function () {
    return view('uk-collection.uk');
});

Route::get('/collections/uk/mary', function () {
    return view('uk-collection.mary'); 
});

Route::get('/collections/uk/mary2', function () {
    return view('uk-collection.mary2'); 
});