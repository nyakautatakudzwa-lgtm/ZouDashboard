<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;

class EmailSecurityController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * GET /api/v1/email-security
     * M365 email security intel: Spam, Malware attachments, Phishing, BEC attempts.
     */
    public function index(): JsonResponse
    {
        $data = $this->dashboardService->getEmailSecurity();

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
