<?php

use App\Http\Controllers\Api\ExamAPIController;
use App\Http\Controllers\Api\SubjectAPIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('subject',SubjectAPIController::class)->names('subject');
Route::apiResource('exam',ExamAPIController::class)->names('exam');
