<?php

use Illuminate\Support\Facades\Route;

Route::get('/comics', function () {
    return view('comics');
})->name('comics');

Route::get('/comicdetails/{index}', function ( $index ){
    $comics = config('comics');
     if (!isset($comics[$index])) {
        abort(404);
    }

    $comic = $comics[$index];

    return view ('comicdetails', compact('comic'));
})->name('comicdetails');
