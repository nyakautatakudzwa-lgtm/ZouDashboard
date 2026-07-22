<?php

namespace App\Services;

use App\Models\DailyKpiSnapshot;
use App\Models\Endpoint;
use App\Models\Alert;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    /**
     * Get high-level KPI data for the Executive View.
     * Caches the result to ensure <1s load times.
     */
    public function getExecutiveSummary()
    {
        // Cache for 60 seconds as defined in architecture
        return Cache::remember('executive_summary', 60, function () {
            $openIncidents = Alert::where('status', 'open')->count();
            $unprotectedEndpoints = Endpoint::where('status', 'unprotected')->count();
            
            // Retrieve latest daily KPI snapshot
            $latestKpi = DailyKpiSnapshot::latest('date')->first();

            return [
                'overall_score' => $latestKpi ? $latestKpi->overall_score : 85,
                'risk_level' => $latestKpi ? $latestKpi->risk_level : 'Medium',
                'open_incidents' => $openIncidents,
                'unprotected_endpoints' => $unprotectedEndpoints,
                'compliance_status' => $latestKpi ? $latestKpi->compliance_status : '92%',
                'last_updated' => now()->toDateTimeString(),
            ];
        });
    }

    /**
     * Get detailed data for the Operational Views (SOC Analysts).
     */
    public function getOperationalMetrics()
    {
        return [
            'recent_alerts' => Alert::orderBy('created_at', 'desc')->take(10)->get(),
            'vulnerable_endpoints' => Endpoint::where('av_status', 'disabled')->orWhere('edr_status', 'disconnected')->get(),
        ];
    }
}
