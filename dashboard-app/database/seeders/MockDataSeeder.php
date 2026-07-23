<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MockDataSeeder extends Seeder
{
    public function run()
    {
        DB::table('alerts')->insert([
            [
                'alert_id' => 'wazuh-101',
                'source' => 'wazuh',
                'title' => 'Multiple authentication failures',
                'description' => '50+ failed SSH logins detected.',
                'severity' => 'medium',
                'endpoint_name' => '10.0.5.12',
                'status' => 'open',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'alert_id' => 'sophos-202',
                'source' => 'sophos',
                'title' => 'Ransomware Behavior Detected',
                'description' => 'Sophos Intercept X detected rapid file encryption.',
                'severity' => 'critical',
                'endpoint_name' => 'FIN-LAP-42',
                'status' => 'open',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        DB::table('endpoints')->insert([
            [
                'hostname' => 'FIN-LAP-42',
                'ip_address' => '10.0.12.105',
                'os_version' => 'Windows 11',
                'av_status' => 'enabled',
                'edr_status' => 'connected',
                'status' => 'unprotected',
                'last_seen' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);

        DB::table('daily_kpi_snapshots')->insert([
            [
                'date' => Carbon::now()->toDateString(),
                'overall_score' => 88,
                'risk_level' => 'High',
                'open_incidents' => 2,
                'compliance_status' => '92%',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        ]);
    }
}
