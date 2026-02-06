<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CreationController;
use App\Http\Controllers\APIController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::controller(APIController::class)->group(function () {
    Route::get('/council-member', 'index');
    Route::get('/council-members/{id}', 'show');

    Route::get('/documents', 'document');
    Route::get('/documents/{id}', 'docu');

    Route::get('/meetings', 'meeting');
    Route::get('/meetings/{id}', 'meet');
});

Route::middleware('api')->group(function () {
    Route::post('/documents/upload', [ReportController::class, 'uploadDocument']);
    Route::get('/documents', [ReportController::class, 'getDocuments']);
    Route::get('/documents/{id}/summary', [ReportController::class, 'getSummary']);
    Route::delete('/documents/{id}', [ReportController::class, 'deleteDocument']);
    Route::post('/documents/{id}/retry', [ReportController::class, 'retryProcessing']);
    Route::get('/documents/{id}/download', [ReportController::class, 'downloadDocument']);
    
    // Debug endpoints
    Route::get('/debug/process/{id}', [ReportController::class, 'debugProcess']);
    Route::get('/test/gemini', [ReportController::class, 'testGeminiAPI']);
});