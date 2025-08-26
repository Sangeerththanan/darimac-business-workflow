<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuditController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public API routes for Flutter app
Route::prefix('v1')->group(function () {
    // Get submission details by ID (for QR scanning)
    Route::get('/submissions/{id}', [AuditController::class, 'getSubmission']);
    
    // Log QR code scan
    Route::post('/audit-log', [AuditController::class, 'logScan']);
    
    // Get audit logs for a submission
    Route::get('/submissions/{submissionId}/audit-logs', [AuditController::class, 'getAuditLogs']);
});
