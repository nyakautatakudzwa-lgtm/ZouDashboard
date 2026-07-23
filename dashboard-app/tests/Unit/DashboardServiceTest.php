<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\DashboardService;
use App\Models\Alert;
use App\Models\Endpoint;
use App\Models\DailyKpiSnapshot;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DashboardServiceTest extends TestCase
{
    use RefreshDatabase;

    protected DashboardService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DashboardService();
        \Illuminate\Support\Facades\Cache::flush();
    }

    public function test_get_executive_summary_returns_correct_metrics()
    {
        DailyKpiSnapshot::create([
            'date' => now()->toDateString(),
            'overall_score' => 95,
            'risk_level' => 'Low',
            'compliance_status' => '99%',
            'open_incidents' => 0
        ]);

        Alert::create([
            'alert_id' => 'test-1',
            'source' => 'test',
            'title' => 'test alert',
            'description' => 'test',
            'severity' => 'low',
            'status' => 'open'
        ]);
        
        Endpoint::create([
            'hostname' => 'test-pc-1',
            'status' => 'unprotected'
        ]);

        $metrics = $this->service->getExecutiveSummary();

        $this->assertEquals(95, $metrics['overall_score']);
        $this->assertEquals('Low', $metrics['risk_level']);
        $this->assertEquals(1, $metrics['open_incidents']);
        $this->assertEquals(1, $metrics['unprotected_endpoints']);
        $this->assertEquals('99%', $metrics['compliance_status']);
    }

    public function test_get_operational_metrics_returns_recent_alerts()
    {
        Alert::create([
            'alert_id' => 'test-2',
            'source' => 'test',
            'title' => 'test operational',
            'description' => 'test',
            'severity' => 'low',
            'status' => 'open'
        ]);

        $metrics = $this->service->getOperationalMetrics();

        $this->assertCount(1, $metrics['recent_alerts']);
    }
}
