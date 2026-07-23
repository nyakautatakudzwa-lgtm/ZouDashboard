<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        // Seed the database so the views have data to render
        $this->seed(\Database\Seeders\MockDataSeeder::class);
    }

    public function test_executive_view_renders_successfully()
    {
        $response = $this->get('/');
        if (isset($response->exception) && $response->exception) {
            throw $response->exception;
        }
        $response->assertStatus(200);
        $response->assertSee('Overall Security Score');
    }

    public function test_operational_view_renders_successfully()
    {
        $response = $this->get('/operational');
        if (isset($response->exception) && $response->exception) {
            throw $response->exception;
        }
        $response->assertStatus(200);
        $response->assertSee('Live Threat Feed');
        $response->assertSee('wazuh-101');
    }

    public function test_compliance_view_renders_successfully()
    {
        $response = $this->get('/compliance');
        if (isset($response->exception) && $response->exception) {
            throw $response->exception;
        }
        $response->assertStatus(200);
        $response->assertSee('Zimbabwe CDPA');
    }
}
