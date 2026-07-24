<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\OverviewController;
use App\Http\Controllers\Api\V1\ThreatController;
use App\Http\Controllers\Api\V1\IncidentController;
use App\Http\Controllers\Api\V1\VulnerabilityController;
use App\Http\Controllers\Api\V1\PatchController;
use App\Http\Controllers\Api\V1\EndpointController;
use App\Http\Controllers\Api\V1\NetworkController;
use App\Http\Controllers\Api\V1\IamController;
use App\Http\Controllers\Api\V1\RiskRegisterController;
use App\Http\Controllers\Api\V1\BcdrController;
use App\Http\Controllers\Api\V1\AwarenessController;
use App\Http\Controllers\Api\V1\ComplianceController;
use App\Http\Controllers\Api\V1\AssetController;
use App\Http\Controllers\Api\V1\EmailSecurityController;
use App\Http\Controllers\Api\V1\SocMetricsController;
use App\Http\Controllers\Api\V1\ExecutiveSummaryController;

/*
|--------------------------------------------------------------------------
| API Routes - University Cybersecurity Dashboard Backend (V1)
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // 1. Security Posture Overview
    Route::get('/overview', [OverviewController::class, 'index']);

    // 2. Threat Monitoring & Trends
    Route::get('/threats', [ThreatController::class, 'index']);
    Route::get('/threats/trend', [ThreatController::class, 'trend']);

    // 3. Security Incidents
    Route::get('/incidents', [IncidentController::class, 'index']);

    // 4. Vulnerability Management
    Route::get('/vulnerabilities', [VulnerabilityController::class, 'index']);

    // 5. Patch Management
    Route::get('/patch-management', [PatchController::class, 'index']);

    // 6. Endpoint Security
    Route::get('/endpoints', [EndpointController::class, 'index']);

    // 7. Network Security
    Route::get('/network', [NetworkController::class, 'index']);

    // 8. Identity & Access Management (Azure AD)
    Route::get('/iam', [IamController::class, 'index']);

    // 9. Risk Register (CRUD)
    Route::get('/risk-register', [RiskRegisterController::class, 'index']);
    Route::post('/risk-register', [RiskRegisterController::class, 'store']);
    Route::put('/risk-register/{id}', [RiskRegisterController::class, 'update']);
    Route::delete('/risk-register/{id}', [RiskRegisterController::class, 'destroy']);

    // 10. Business Continuity & DR
    Route::get('/bcdr', [BcdrController::class, 'index']);

    // 11. Security Awareness
    Route::get('/awareness', [AwarenessController::class, 'index']);

    // 12. Compliance Framework Mappings
    Route::get('/compliance', [ComplianceController::class, 'index']);

    // 13. Asset Inventory
    Route::get('/assets', [AssetController::class, 'index']);

    // 14. Email Security (M365)
    Route::get('/email-security', [EmailSecurityController::class, 'index']);

    // 15. SOC Metrics
    Route::get('/soc-metrics', [SocMetricsController::class, 'index']);

    // 16. Executive KPI Summary
    Route::get('/executive-summary', [ExecutiveSummaryController::class, 'index']);

});
