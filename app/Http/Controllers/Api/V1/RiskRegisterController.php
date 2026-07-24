<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\RiskRegister;
use App\Services\DashboardService;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RiskRegisterController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * GET /api/v1/risk-register
     * Summary of risk entries by level, overdue treatments, and accepted risks.
     */
    public function index(): JsonResponse
    {
        $data = $this->dashboardService->getRiskRegister();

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
     * POST /api/v1/risk-register
     * Create a new risk register entry.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'risk_id' => 'required|string|unique:risk_registers,risk_id',
            'title' => 'required|string|max:255',
            'risk_level' => 'required|in:Critical,High,Medium,Low',
            'category' => 'required|string',
            'owner' => 'required|string',
            'treatment_status' => 'required|in:In Progress,Accepted,Overdue,Mitigated',
            'treatment_due_date' => 'nullable|date',
            'mitigation_plan' => 'nullable|string',
        ]);

        $risk = RiskRegister::create($validated);
        CacheService::forget('risk_register_summary');

        return response()->json([
            'status' => 'success',
            'data' => $risk,
            'message' => 'Risk entry created successfully',
        ], 201);
    }

    /**
     * PUT /api/v1/risk-register/{id}
     * Update an existing risk register entry.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $risk = RiskRegister::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'risk_level' => 'sometimes|in:Critical,High,Medium,Low',
            'treatment_status' => 'sometimes|in:In Progress,Accepted,Overdue,Mitigated',
            'treatment_due_date' => 'nullable|date',
            'mitigation_plan' => 'nullable|string',
        ]);

        $risk->update($validated);
        CacheService::forget('risk_register_summary');

        return response()->json([
            'status' => 'success',
            'data' => $risk,
            'message' => 'Risk entry updated successfully',
        ]);
    }

    /**
     * DELETE /api/v1/risk-register/{id}
     * Delete a risk entry.
     */
    public function destroy(int $id): JsonResponse
    {
        $risk = RiskRegister::findOrFail($id);
        $risk->delete();
        CacheService::forget('risk_register_summary');

        return response()->json([
            'status' => 'success',
            'message' => 'Risk entry deleted successfully',
        ]);
    }
}
