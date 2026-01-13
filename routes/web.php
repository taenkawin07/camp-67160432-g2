<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('html101');
});
Route::get('/views2', function () {
    return view('myviews2');
});

Route::get('/result', function () {
    return view('result');
});

use Illuminate\Http\Request;

Route::post('/result', function (Request $request) {

    $photo = null;

    if ($request->hasFile('photo')) {
        $photo = $request->file('photo')->store('photos', 'public');
    }

    return view('result', compact('photo'));
});

Route::get('/mycontroller', [App\Http\Controllers\MyController::class, 'index']);
Route::post('/mycontroller', [App\Http\Controllers\MyController::class, 'process']);



Route::namespace('App\Http\Controllers')->group(function(){
Route::get('/flight','FlightController@index' );
});

