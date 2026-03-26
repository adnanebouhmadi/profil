<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    return view('index');
});
Route::get('/contact', function (Request $request) {
    return view('contact');
});
Route::get('/shop', function (Request $request) {
    return view('shop');
});
Route::get('/about', function (Request $request) {
    return view('about');
});
Route::get('/welcome2/{nom}', function ($nom) {
    return view('welcome2', [
        'nom' => $nom
    ]);
});
