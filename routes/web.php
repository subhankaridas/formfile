<?php

use App\Http\Controllers\MultiFormController;
    Route::get('step1', [MultiFormController::class, 'step1'])->name('step1');
    Route::post('step1', [MultiFormController::class, 'step1Post'])->name('step1.post');

    Route::get('step2', [MultiFormController::class, 'step2'])->name('step2');
    Route::post('step2', [MultiFormController::class, 'step2Post'])->name('step2.post');    

    Route::get('step3', [MultiFormController::class, 'step3'])->name('step3');
    Route::post('submit', [MultiFormController::class, 'submit'])->name('submit');

    Route::get('/students', [MultiFormController::class, 'students'])->name('students');

//subject to change the routes name and controller name as per my requirement.

    Route::get('/', function () {
        return view('welcome');
    });
    Route::get('/home', function () {
        return view('welcome');
    });
    Route::get('/about', function (){
        return view ("welcome");
    });