<?php

use Illuminate\Support\Facades\Route;
use App\Services\DashboardService;

Route::get('/', function (DashboardService $dashboardService) {
    return view('welcome', $dashboardService->getExecutiveSummary());
});

Route::get('/operational', function (DashboardService $dashboardService) {
    return view('operational', $dashboardService->getOperationalMetrics());
});

Route::get('/compliance', function () {
    return view('compliance');
});
