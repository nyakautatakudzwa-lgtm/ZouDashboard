<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ThreatController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * GET /api/v1/threats
     * Real-time and recent threat alert feed with limit/pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $limit = (int) $request->query('limit', 100);
        $data = $this->dashboardService->getThreats($limit);

        return response()->json([
            'status' => 'success',
            'data' => $data,
            'meta' => [
                'timestamp' => now()->toIso8601String(),
                'version' => 'v1',
            ],
        ]);
    }

    /**
     * GET /api/v1/threats/trend
     * Hourly threat trend and top attacking IP heatmap data.
     */
    public function trend(): JsonResponse
    {
        $data = $this->dashboardService->getThreatTrend();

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
