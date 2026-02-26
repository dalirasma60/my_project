<?php

use App\Http\Controllers\Api\EducationalHistory\EducationHistoryController;
use App\Http\Controllers\Api\EducationalRecord\EducationalRecordController;
use App\Http\Controllers\Api\PersonalResume\PersonalResumeController;
use App\Http\Controllers\Api\TeachingRecord\TeachingRecordController;
use App\Http\Controllers\Api\TranslationType\TranslationTypeController;
use Illuminate\Support\Facades\Route;

Route::prefix('resume')->group(function () {

    // Personal Resume
    Route::prefix('personal-resume')->controller(PersonalResumeController::class)->group(function () {
        Route::get('/', 'index');                       
        Route::post('/', 'store');                      
        Route::get('/show/{personalResume}', 'show');       
        Route::put('/update/{personalResume}', 'update');     
        Route::delete('/destroy/{personalResume}', 'destroy'); 
    });

    // Education History (child of Personal Resume)
    Route::prefix('/{personalResume}/education-history')->controller(EducationHistoryController::class)->group(function () {
        Route::get('/', 'index');                       
        Route::post('/', 'store');                      
        Route::get('/show/{educationHistory}', 'show');       
        Route::put('/update/{educationHistory}', 'update');     
        Route::delete('/destroy/{educationHistory}', 'destroy'); 
    });

    // Education Record (child of Personal Resume)
    Route::prefix('/{personalResume}/education-record')->controller(EducationalRecordController::class)->group(function () {
        Route::get('/', 'index');                       
        Route::post('/', 'store');                      
        Route::get('/show/{educationRecord}', 'show');       
        Route::put('/update/{educationRecord}', 'update');     
        Route::delete('/destroy/{educationRecord}', 'destroy'); 
    });

    // Teaching Record (child of Personal Resume)
    Route::prefix('/{personalResume}/teaching-record')->controller(TeachingRecordController::class)->group(function () {
        Route::get('/', 'index');                       
        Route::post('/', 'store');                      
        Route::get('/show/{teachingRecord}', 'show');       
        Route::put('/update/{teachingRecord}', 'update');     
        Route::delete('/destroy/{teachingRecord}', 'destroy'); 
    });

    // Translation Type (child of Personal Resume)
    Route::prefix('/{personalResume}/translation-type')->controller(TranslationTypeController::class)->group(function () {
        Route::get('/', 'index');                       
        Route::post('/', 'store');                      
        Route::get('/show/{translationType}', 'show');       
        Route::put('/update/{translationType}', 'update');     
        Route::delete('/destroy/{translationType}', 'destroy'); 
    });
});