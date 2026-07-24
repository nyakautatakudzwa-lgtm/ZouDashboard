<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alert;
use App\Models\Endpoint;
use App\Models\FirewallEvent;
use App\Models\SignInLog;
use App\Models\EmailThreat;
use App\Models\Vulnerability;
use App\Models\Patch;
use App\Models\Asset;
use App\Models\RiskRegister;
use App\Models\BcdrTest;
use App\Models\AwarenessTraining;
use App\Models\FrameworkMapping;
use App\Models\DailyKpiSnapshot;
use App\Models\SocMetric;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Security Alerts / Incidents
        $eventTypes = ['Malware', 'Phishing', 'Brute-Force', 'Ransomware', 'Web Attack', 'Unauthorized Access', 'Vulnerability', 'Integrity Alert'];
        $severities = ['Critical', 'High', 'Medium', 'Low'];
        $statuses = ['Open', 'In Progress', 'Resolved', 'Closed'];
        $sources = ['Wazuh', 'Sophos', 'Graph'];

        for ($i = 1; $i <= 50; $i++) {
            $detectedAt = Carbon::now()->subMinutes(rand(10, 10000));
            $resolvedAt = (rand(0, 1) === 1) ? (clone $detectedAt)->addMinutes(rand(15, 300)) : null;

            Alert::create([
                'source_system' => $sources[array_rand($sources)],
                'external_id' => 'ALT-' . rand(10000, 99999),
                'title' => 'Security Alert #' . $i . ': ' . $eventTypes[array_rand($eventTypes)] . ' detected on host node',
                'event_type' => $eventTypes[array_rand($eventTypes)],
                'severity' => $severities[array_rand($severities)],
                'status' => $resolvedAt ? 'Resolved' : $statuses[array_rand($statuses)],
                'source_ip' => '198.51.100.' . rand(1, 254),
                'destination_ip' => '10.150.' . rand(1, 50) . '.' . rand(1, 254),
                'affected_hostname' => 'univ-node-' . rand(100, 999) . '.univ.edu',
                'description' => 'Automated SIEM alert triggered by anomalous system call behavior.',
                'detected_at' => $detectedAt,
                'resolved_at' => $resolvedAt,
            ]);
        }

        // 2. Seed Endpoints (Sophos & Wazuh)
        for ($i = 1; $i <= 40; $i++) {
            $isGood = rand(1, 10) > 2;
            Endpoint::create([
                'hostname' => 'host-workstation-' . sprintf('%03d', $i) . '.univ.edu',
                'ip_address' => '10.150.30.' . $i,
                'os_name' => ($i % 3 == 0) ? 'macOS Sonoma 14.2' : (($i % 2 == 0) ? 'Windows Server 2022' : 'Windows 11 Enterprise'),
                'os_version' => 'Build 22H2',
                'agent_status' => $isGood ? 'active' : 'warning',
                'is_protected' => $isGood,
                'av_status' => $isGood ? 'Active' : 'Outdated',
                'edr_status' => $isGood ? 'Active' : 'Inactive',
                'encryption_status' => $isGood ? 'Compliant' : 'Non-Compliant',
                'source_system' => ($i % 2 == 0) ? 'Sophos' : 'Wazuh',
                'last_seen' => Carbon::now()->subMinutes(rand(1, 360)),
            ]);
        }

        // 3. Seed Firewall Events
        $attacks = ['Port Scan', 'SQL Injection', 'DDoS Flood', 'Malicious Outbound', 'Tor Exit Node Traffic'];
        for ($i = 1; $i <= 60; $i++) {
            FirewallEvent::create([
                'source_system' => 'Sophos Firewall',
                'external_id' => 'FW-EVT-' . rand(100000, 999999),
                'attack_type' => $attacks[array_rand($attacks)],
                'action' => (rand(1, 10) > 2) ? 'blocked' : 'flagged',
                'source_ip' => '185.220.' . rand(1, 250) . '.' . rand(1, 254),
                'destination_ip' => '10.150.1.50',
                'destination_port' => [80, 443, 22, 3389, 8443][array_rand([80, 443, 22, 3389, 8443])],
                'bytes' => rand(1000, 500000),
                'created_at' => Carbon::now()->subMinutes(rand(1, 1440)),
            ]);
        }

        // 4. Seed Azure AD Sign-in Logs
        $apps = ['Office 365 Exchange Online', 'Azure Portal', 'Canvas LMS', 'VPN Gateway'];
        for ($i = 1; $i <= 80; $i++) {
            $isSuccess = rand(1, 10) > 3;
            $userType = ($i % 4 == 0) ? 'Admin' : (($i % 2 == 0) ? 'Staff' : 'Student');
            SignInLog::create([
                'user_upn' => 'user_' . $i . '@univ.ac.zw',
                'user_type' => $userType,
                'app_name' => $apps[array_rand($apps)],
                'ip_address' => '197.221.' . rand(1, 254) . '.' . rand(1, 254),
                'location' => ['Harare, ZW', 'Pretoria, ZA', 'London, UK'][array_rand(['Harare, ZW', 'Pretoria, ZA', 'London, UK'])],
                'status' => $isSuccess ? 'Success' : 'Failed',
                'failure_reason' => $isSuccess ? null : 'Invalid credentials / MFA challenge failed',
                'mfa_used' => $isSuccess && rand(1, 10) > 2,
                'conditional_access' => $isSuccess ? 'applied' : 'blocked',
                'created_at' => Carbon::now()->subMinutes(rand(1, 2880)),
            ]);
        }

        // 5. Seed M365 Email Threats
        $emailThreats = ['Malware', 'Phishing', 'Spam', 'BEC Attempt'];
        for ($i = 1; $i <= 35; $i++) {
            $type = $emailThreats[array_rand($emailThreats)];
            EmailThreat::create([
                'sender' => 'phish_sender_' . rand(10, 99) . '@suspicious-domain.com',
                'recipient' => 'faculty_' . rand(100, 500) . '@univ.ac.zw',
                'subject' => 'URGENT: Account verification required #' . rand(1000, 9999),
                'threat_type' => $type,
                'action_taken' => ($type == 'Spam') ? 'Blocked' : 'Quarantined',
                'has_attachment' => $type == 'Malware',
                'attachment_name' => ($type == 'Malware') ? 'Payroll_Update.iso' : null,
                'created_at' => Carbon::now()->subMinutes(rand(5, 4320)),
            ]);
        }

        // 6. Seed Vulnerabilities
        $cves = [
            ['cve' => 'CVE-2024-3094', 'title' => 'XZ Utils Backdoor', 'cvss' => 10.0, 'sev' => 'Critical'],
            ['cve' => 'CVE-2023-38606', 'title' => 'Kernel Memory Corruption', 'cvss' => 7.8, 'sev' => 'High'],
            ['cve' => 'CVE-2024-21626', 'title' => 'runc Container Breakout', 'cvss' => 8.6, 'sev' => 'High'],
            ['cve' => 'CVE-2023-4863', 'title' => 'libwebp Buffer Overflow', 'cvss' => 8.8, 'sev' => 'High'],
            ['cve' => 'CVE-2024-0057', 'title' => 'OpenSSL Certificate Validation Issue', 'cvss' => 5.3, 'sev' => 'Medium'],
        ];

        foreach ($cves as $index => $cve) {
            Vulnerability::create([
                'cve_id' => $cve['cve'],
                'title' => $cve['title'],
                'severity' => $cve['sev'],
                'cvss_score' => $cve['cvss'],
                'affected_system' => 'host-node-' . ($index + 1) . '.univ.edu',
                'package_name' => 'openssl',
                'package_version' => '1.1.1t-1',
                'status' => ($index == 0) ? 'Awaiting Patch' : 'Patched',
                'aging_days' => rand(5, 30),
                'detected_at' => Carbon::now()->subDays(rand(5, 30)),
            ]);
        }

        // 7. Seed Patch Management
        for ($i = 1; $i <= 25; $i++) {
            Patch::create([
                'hostname' => 'host-workstation-' . sprintf('%03d', $i) . '.univ.edu',
                'os_name' => 'Windows 11 Enterprise',
                'missing_patch_id' => 'KB5034441',
                'patch_severity' => ($i % 5 == 0) ? 'Critical' : 'Important',
                'is_installed' => rand(1, 10) > 2,
                'is_eol_software' => $i == 1,
                'days_overdue' => rand(1, 14),
            ]);
        }

        // 8. Seed Assets
        $types = ['Server', 'Workstation', 'Cloud', 'Network'];
        for ($i = 1; $i <= 30; $i++) {
            Asset::create([
                'name' => 'UNIV-ASSET-' . sprintf('%03d', $i),
                'asset_type' => $types[array_rand($types)],
                'ip_address' => '10.150.10.' . $i,
                'mac_address' => '00:1A:2B:3C:4D:' . sprintf('%02X', $i),
                'is_critical_system' => $i <= 5,
                'has_unsupported_os' => $i == 12,
                'owner_department' => ['ICT Services', 'Library', 'Computer Science', 'Finance'][array_rand(['ICT Services', 'Library', 'Computer Science', 'Finance'])],
            ]);
        }

        // 9. Seed Risk Register
        $risks = [
            ['id' => 'RSK-001', 'title' => 'Unpatched Legacy Database Server', 'level' => 'High', 'cat' => 'Infrastructure', 'owner' => 'IT Admin'],
            ['id' => 'RSK-002', 'title' => 'Lack of MFA on Student Moodle Portal', 'level' => 'Critical', 'cat' => 'Identity', 'owner' => 'CISO'],
            ['id' => 'RSK-003', 'title' => 'Third-Party Vendor API Key Leak Risk', 'level' => 'Medium', 'cat' => 'Supply Chain', 'owner' => 'Procurement'],
        ];

        foreach ($risks as $r) {
            RiskRegister::create([
                'risk_id' => $r['id'],
                'title' => $r['title'],
                'risk_level' => $r['level'],
                'category' => $r['cat'],
                'owner' => $r['owner'],
                'treatment_status' => 'In Progress',
                'treatment_due_date' => Carbon::now()->addDays(30),
                'mitigation_plan' => 'Implement strict ACLs, mandate MFA roll-out by end of Q3.',
            ]);
        }

        // 10. Seed BCDR Tests
        $systems = ['Student Record DB', 'Moodle LMS', 'Staff Payroll', 'Library Portal'];
        foreach ($systems as $sys) {
            BcdrTest::create([
                'system_name' => $sys,
                'backup_type' => 'Full Daily Snapshot',
                'backup_success' => true,
                'rto_hours' => 4,
                'rpo_hours' => 1,
                'rto_achieved' => true,
                'rpo_achieved' => true,
                'last_dr_test_date' => Carbon::now()->subDays(15),
            ]);
        }

        // 11. Seed Security Awareness Training
        for ($i = 1; $i <= 50; $i++) {
            AwarenessTraining::create([
                'user_upn' => 'awareness_user_' . $i . '@univ.ac.zw',
                'user_group' => ($i % 3 == 0) ? 'Student' : 'Staff',
                'training_completed' => rand(1, 10) > 2,
                'phishing_sim_clicked' => rand(1, 20) == 1,
                'reported_phishing_email' => rand(1, 5) == 1,
                'last_training_date' => Carbon::now()->subDays(rand(10, 120)),
            ]);
        }

        // 12. Seed Framework Mappings
        $controls = [
            ['fw' => 'ISO 27001', 'id' => 'A.9.1.1', 'name' => 'Access Control Policy', 'status' => 'Pass', 'cov' => 100.0],
            ['fw' => 'ISO 27001', 'id' => 'A.12.6.1', 'name' => 'Management of Technical Vulnerabilities', 'status' => 'Pass', 'cov' => 95.0],
            ['fw' => 'NIST CSF', 'id' => 'PR.AC-1', 'name' => 'Identities and credentials are managed', 'status' => 'Pass', 'cov' => 90.0],
            ['fw' => 'NIST CSF', 'id' => 'DE.CM-1', 'name' => 'The network is monitored to detect cyber events', 'status' => 'Pass', 'cov' => 98.0],
            ['fw' => 'CDPA', 'id' => 'SEC-04', 'name' => 'Data Protection & Encryption at Rest', 'status' => 'Pass', 'cov' => 100.0],
        ];

        foreach ($controls as $c) {
            FrameworkMapping::create([
                'framework' => $c['fw'],
                'control_id' => $c['id'],
                'control_name' => $c['name'],
                'status' => $c['status'],
                'coverage_percentage' => $c['cov'],
                'mapped_metric' => 'Security Posture Index',
            ]);
        }

        // 13. Seed Daily KPI Snapshots (last 14 days)
        for ($day = 14; $day >= 0; $day--) {
            DailyKpiSnapshot::create([
                'snapshot_date' => Carbon::now()->subDays($day)->toDateString(),
                'security_score' => rand(82, 89),
                'active_incidents' => rand(3, 12),
                'critical_vulnerabilities' => rand(1, 5),
                'patch_compliance_pct' => rand(88, 94) + 0.5,
                'mfa_adoption_pct' => rand(85, 91) + 0.2,
                'phishing_click_pct' => rand(2, 5) + 0.1,
            ]);
        }

        // 14. Seed SOC Metrics (Hourly)
        for ($hr = 24; $hr >= 0; $hr--) {
            SocMetric::create([
                'hour_timestamp' => Carbon::now()->subHours($hr)->startOfHour(),
                'events_collected' => rand(40000, 75000),
                'alerts_investigated' => rand(10, 30),
                'escalated_incidents' => rand(0, 3),
                'false_positive_rate' => 0.04,
                'avg_mttd_seconds' => rand(400, 600),
                'avg_mttr_seconds' => rand(2000, 3000),
            ]);
        }
    }
}
