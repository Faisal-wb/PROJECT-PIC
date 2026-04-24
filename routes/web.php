<?php

use App\Http\Controllers\FaisalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/faisal', function () {
    return view('welcome');
});

route::get('/about/{baik}', function ($baik) {
    return 'nama saya b '.$baik;
});

route::get('/icall', [FaisalController::class, 'index']);
