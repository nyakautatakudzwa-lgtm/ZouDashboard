<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class IncidentController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * GET /api/v1/incidents
     * Incident breakdown by severity, MTTR/MTTD, and correlated status.
     */
    public function index(): JsonResponse
    {
        $data = $this->dashboardService->getIncidents();

        return response()->json([
            'status' => 'success',
            'data' => $data,
            'meta' => [
                'timestamp' => now()->toIso8601String(),
                'version' => 'v1',
            ],
        ]);
    }
}
