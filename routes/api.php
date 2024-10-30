<?php

use App\Http\Controllers\Api\AuthAPIController;
use App\Http\Controllers\Api\ExamAPIController;
use App\Http\Controllers\Api\OptionAPIController;
use App\Http\Controllers\Api\QuestionAPIController;
use App\Http\Controllers\Api\ResultAPIController;
use App\Http\Controllers\Api\SubjectAPIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('register',[AuthAPIController::class,'register']);
Route::post('login',[AuthAPIController::class,'login']);

Route::middleware(['auth:sanctum'])->group(function (){
    Route::apiResource('subject',SubjectAPIController::class)->names('subject');
    Route::apiResource('exam',ExamAPIController::class)->names('exam');
    Route::apiResource('question',QuestionAPIController::class)->names('question');
    Route::apiResource('options',OptionAPIController::class)->names('options');
    Route::apiResource('result',ResultAPIController::class)->names('result');
    Route::post('logout',[AuthAPIController::class,'logout']);
});

