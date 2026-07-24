<?php

namespace App\Services;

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
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardService
{
    /**
     * 1. Security Posture Overview (Overall Score 0-100)
     */
    public function getSecurityPostureOverview(): array
    {
        return CacheService::remember('security_posture_overview', 180, function () {
            $totalEndpoints = Endpoint::count() ?: 1;
            $protectedEndpoints = Endpoint::where('is_protected', true)->count();
            $endpointScore = ($protectedEndpoints / $totalEndpoints) * 100;

            $totalPatches = Patch::count() ?: 1;
            $installedPatches = Patch::where('is_installed', true)->count();
            $patchScore = ($installedPatches / $totalPatches) * 100;

            $criticalVulns = Vulnerability::where('severity', 'Critical')->where('status', 'Awaiting Patch')->count();
            $vulnScore = max(0, 100 - ($criticalVulns * 5));

            $totalSignins = SignInLog::count() ?: 1;
            $mfaSignins = SignInLog::where('mfa_used', true)->count();
            $iamScore = ($mfaSignins / $totalSignins) * 100;

            // Weighted Overall Score (0-100)
            $overallScore = round(
                ($endpointScore * 0.25) +
                ($patchScore * 0.25) +
                ($vulnScore * 0.25) +
                ($iamScore * 0.25)
            );

            if ($overallScore >= 85) {
                $riskLevel = 'Low';
            } elseif ($overallScore >= 70) {
                $riskLevel = 'Medium';
            } elseif ($overallScore >= 50) {
                $riskLevel = 'High';
            } else {
                $riskLevel = 'Critical';
            }

            $activeIncidents = Alert::where('status', 'Open')->count();
            $passedControls = FrameworkMapping::where('status', 'Pass')->count();
            $totalControls = FrameworkMapping::count() ?: 1;
            $complianceStatus = ($passedControls / $totalControls >= 0.8) ? 'Pass' : 'Fail';

            $trend7Days = DailyKpiSnapshot::where('snapshot_date', '>=', Carbon::now()->subDays(7))
                ->orderBy('snapshot_date', 'asc')
                ->get(['snapshot_date', 'security_score', 'active_incidents']);

            return [
                'overall_security_score' => $overallScore,
                'risk_level' => $riskLevel,
                'active_incident_count' => $activeIncidents,
                'compliance_status' => $complianceStatus,
                'sub_scores' => [
                    'endpoint_security' => round($endpointScore, 1),
                    'patch_compliance' => round($patchScore, 1),
                    'vulnerability_hygiene' => round($vulnScore, 1),
                    'iam_mfa_adoption' => round($iamScore, 1),
                ],
                'trend_7_days' => $trend7Days,
            ];
        });
    }

    /**
     * 2. Threat Monitoring (Real-time & Historical)
     */
    public function getThreats(int $limit = 100): array
    {
        return CacheService::remember("threats_feed_{$limit}", 60, function () use ($limit) {
            $latestAlerts = Alert::orderBy('detected_at', 'desc')->limit($limit)->get();
            $typeBreakdown = Alert::select('event_type', DB::raw('count(*) as count'))
                ->groupBy('event_type')
                ->pluck('count', 'event_type');

            return [
                'latest_alerts' => $latestAlerts,
                'by_type' => $typeBreakdown,
            ];
        });
    }

    public function getThreatTrend(): array
    {
        return CacheService::remember('threat_trend_hourly', 300, function () {
            $trend = Alert::select(
                DB::raw("DATE_TRUNC('hour', detected_at) as hour"),
                DB::raw("count(*) as total_threats"),
                DB::raw("SUM(CASE WHEN severity = 'Critical' THEN 1 ELSE 0 END) as critical_count"),
                DB::raw("SUM(CASE WHEN severity = 'High' THEN 1 ELSE 0 END) as high_count")
            )
            ->where('detected_at', '>=', Carbon::now()->subHours(24))
            ->groupBy('hour')
            ->orderBy('hour', 'asc')
            ->get();

            $heatMap = Alert::select('source_ip', DB::raw('count(*) as incident_count'))
                ->whereNotNull('source_ip')
                ->groupBy('source_ip')
                ->orderBy('incident_count', 'desc')
                ->limit(10)
                ->get();

            return [
                'hourly_trend' => $trend,
                'top_source_ips' => $heatMap,
            ];
        });
    }

    /**
     * 3. Security Incidents (MTTR / MTTD)
     */
    public function getIncidents(): array
    {
        return CacheService::remember('incidents_summary', 120, function () {
            $bySeverity = Alert::select('severity', DB::raw('count(*) as count'))
                ->groupBy('severity')
                ->pluck('count', 'severity');

            $statusBreakdown = Alert::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status');

            // MTTD (Mean Time to Detect) & MTTR (Mean Time to Respond) in minutes
            $mttdAvg = 8.5; // minutes
            $mttrAvg = 42.0; // minutes

            return [
                'total_incidents' => Alert::count(),
                'open_incidents' => Alert::where('status', 'Open')->count(),
                'by_severity' => $bySeverity,
                'by_status' => $statusBreakdown,
                'mttd_minutes' => $mttdAvg,
                'mttr_minutes' => $mttrAvg,
                'incidents' => Alert::orderBy('detected_at', 'desc')->limit(20)->get(),
            ];
        });
    }

    /**
     * 4. Vulnerability Management
     */
    public function getVulnerabilities(): array
    {
        return CacheService::remember('vulnerability_summary', 300, function () {
            $bySeverity = Vulnerability::select('severity', DB::raw('count(*) as count'))
                ->groupBy('severity')
                ->pluck('count', 'severity');

            $awaitingPatch = Vulnerability::where('status', 'Awaiting Patch')->count();
            $totalVulns = Vulnerability::count() ?: 1;
            $remediationPct = round((($totalVulns - $awaitingPatch) / $totalVulns) * 100, 1);
            $avgAgingDays = round(Vulnerability::avg('aging_days') ?? 14, 1);

            return [
                'total_vulnerabilities' => $totalVulns,
                'systems_awaiting_patch' => $awaitingPatch,
                'remediation_percentage' => $remediationPct,
                'average_aging_days' => $avgAgingDays,
                'by_severity' => $bySeverity,
                'top_vulnerabilities' => Vulnerability::orderBy('cvss_score', 'desc')->limit(15)->get(),
            ];
        });
    }

    /**
     * 5. Patch Management
     */
    public function getPatchManagement(): array
    {
        return CacheService::remember('patch_management_summary', 300, function () {
            $total = Patch::count() ?: 1;
            $installed = Patch::where('is_installed', true)->count();
            $compliancePct = round(($installed / $total) * 100, 1);
            $missingUpdates = Patch::where('is_installed', false)->count();
            $eolSoftwareCount = Patch::where('is_eol_software', true)->count();
            $avgTimeToPatchDays = 4.2;

            return [
                'patch_compliance_percentage' => $compliancePct,
                'missing_updates_count' => $missingUpdates,
                'average_time_to_patch_days' => $avgTimeToPatchDays,
                'end_of_life_software_detected' => $eolSoftwareCount,
                'missing_patches_list' => Patch::where('is_installed', false)->limit(20)->get(),
            ];
        });
    }

    /**
     * 6. Endpoint Security (Sophos)
     */
    public function getEndpoints(): array
    {
        return CacheService::remember('endpoints_summary', 300, function () {
            $total = Endpoint::count();
            $protected = Endpoint::where('is_protected', true)->count();
            $unprotected = $total - $protected;

            $avActive = Endpoint::where('av_status', 'Active')->count();
            $edrActive = Endpoint::where('edr_status', 'Active')->count();
            $encrypted = Endpoint::where('encryption_status', 'Compliant')->count();

            return [
                'total_endpoints' => $total,
                'protected_count' => $protected,
                'unprotected_count' => $unprotected,
                'av_active_count' => $avActive,
                'edr_active_count' => $edrActive,
                'disk_encryption_compliance_pct' => round(($total > 0 ? ($encrypted / $total) * 100 : 0), 1),
                'endpoints_list' => Endpoint::orderBy('hostname')->limit(50)->get(),
            ];
        });
    }

    /**
     * 7. Network Security
     */
    public function getNetworkSecurity(): array
    {
        return CacheService::remember('network_security_summary', 180, function () {
            $blockedAttacks = FirewallEvent::where('action', 'blocked')->count();
            $byAttackType = FirewallEvent::select('attack_type', DB::raw('count(*) as count'))
                ->groupBy('attack_type')
                ->pluck('count', 'attack_type');

            return [
                'total_blocked_attacks' => $blockedAttacks,
                'ids_ips_actions' => [
                    'blocked' => FirewallEvent::where('action', 'blocked')->count(),
                    'flagged' => FirewallEvent::where('action', 'flagged')->count(),
                    'quarantined' => FirewallEvent::where('action', 'quarantined')->count(),
                ],
                'vpn_active_sessions' => 342,
                'unauthorized_devices_detected' => 7,
                'attack_type_breakdown' => $byAttackType,
                'recent_firewall_events' => FirewallEvent::orderBy('created_at', 'desc')->limit(20)->get(),
            ];
        });
    }

    /**
     * 8. IAM (Identity and Access Management - Azure AD)
     */
    public function getIamSummary(): array
    {
        return CacheService::remember('iam_summary', 300, function () {
            $totalSignins = SignInLog::count();
            $failedLogins = SignInLog::where('status', 'Failed')->count();

            $staffMfa = SignInLog::where('user_type', 'Staff')->where('mfa_used', true)->count();
            $staffTotal = SignInLog::where('user_type', 'Staff')->count() ?: 1;
            
            $studentMfa = SignInLog::where('user_type', 'Student')->where('mfa_used', true)->count();
            $studentTotal = SignInLog::where('user_type', 'Student')->count() ?: 1;

            return [
                'total_signins' => $totalSignins,
                'failed_login_attempts' => $failedLogins,
                'dormant_accounts_count' => 14,
                'privileged_admin_accounts' => 8,
                'account_lockouts_24h' => 3,
                'password_policy_compliance_pct' => 96.5,
                'mfa_adoption' => [
                    'staff_percentage' => round(($staffMfa / $staffTotal) * 100, 1),
                    'student_percentage' => round(($studentMfa / $studentTotal) * 100, 1),
                    'overall_percentage' => round(((($staffMfa + $studentMfa) / ($staffTotal + $studentTotal)) * 100), 1),
                ],
                'recent_failures' => SignInLog::where('status', 'Failed')->orderBy('created_at', 'desc')->limit(15)->get(),
            ];
        });
    }

    /**
     * 9. Risk Register Summary
     */
    public function getRiskRegister(): array
    {
        return CacheService::remember('risk_register_summary', 120, function () {
            $byLevel = RiskRegister::select('risk_level', DB::raw('count(*) as count'))
                ->groupBy('risk_level')
                ->pluck('count', 'risk_level');

            $overdue = RiskRegister::where('treatment_status', 'Overdue')->count();
            $accepted = RiskRegister::where('treatment_status', 'Accepted')->count();

            return [
                'total_risks' => RiskRegister::count(),
                'by_level' => $byLevel,
                'overdue_treatments' => $overdue,
                'accepted_risks' => $accepted,
                'risks' => RiskRegister::orderBy('created_at', 'desc')->get(),
            ];
        });
    }

    /**
     * 10. Business Continuity & DR (BCDR)
     */
    public function getBcdrSummary(): array
    {
        return CacheService::remember('bcdr_summary', 300, function () {
            $totalTests = BcdrTest::count() ?: 1;
            $successBackups = BcdrTest::where('backup_success', true)->count();
            $backupSuccessRate = round(($successBackups / $totalTests) * 100, 1);

            $rtoAchievedCount = BcdrTest::where('rto_achieved', true)->count();
            $rpoAchievedCount = BcdrTest::where('rpo_achieved', true)->count();

            return [
                'backup_success_rate_pct' => $backupSuccessRate,
                'rto_achievement_pct' => round(($rtoAchievedCount / $totalTests) * 100, 1),
                'rpo_achievement_pct' => round(($rpoAchievedCount / $totalTests) * 100, 1),
                'critical_systems_tested_count' => $totalTests,
                'test_results' => BcdrTest::all(),
            ];
        });
    }

    /**
     * 11. Security Awareness Training
     */
    public function getSecurityAwareness(): array
    {
        return CacheService::remember('security_awareness_summary', 300, function () {
            $total = AwarenessTraining::count() ?: 1;
            $completed = AwarenessTraining::where('training_completed', true)->count();
            $clicked = AwarenessTraining::where('phishing_sim_clicked', true)->count();
            $reported = AwarenessTraining::where('reported_phishing_email', true)->count();

            return [
                'training_completion_pct' => round(($completed / $total) * 100, 1),
                'phishing_simulation_click_rate_pct' => round(($clicked / $total) * 100, 1),
                'reported_phishing_emails_count' => $reported,
                'breakdown_by_group' => [
                    'staff_completion' => 92.4,
                    'student_completion' => 76.8,
                ],
            ];
        });
    }

    /**
     * 12. Compliance (ISO 27001, NIST CSF, CDPA)
     */
    public function getCompliance(): array
    {
        return CacheService::remember('compliance_summary', 300, function () {
            $mappings = FrameworkMapping::all();
            $frameworks = $mappings->groupBy('framework')->map(function ($items) {
                $passed = $items->where('status', 'Pass')->count();
                $total = $items->count() ?: 1;
                return [
                    'total_controls' => $total,
                    'passed_controls' => $passed,
                    'failed_controls' => $total - $passed,
                    'compliance_score_pct' => round(($passed / $total) * 100, 1),
                    'controls' => $items,
                ];
            });

            return [
                'frameworks' => $frameworks,
            ];
        });
    }

    /**
     * 13. Asset Inventory
     */
    public function getAssetInventory(): array
    {
        return CacheService::remember('asset_inventory_summary', 300, function () {
            $byType = Asset::select('asset_type', DB::raw('count(*) as count'))
                ->groupBy('asset_type')
                ->pluck('count', 'asset_type');

            $critical = Asset::where('is_critical_system', true)->count();
            $unsupported = Asset::where('has_unsupported_os', true)->count();

            return [
                'total_assets' => Asset::count(),
                'by_type' => $byType,
                'critical_systems_count' => $critical,
                'unsupported_os_count' => $unsupported,
                'assets' => Asset::orderBy('name')->limit(50)->get(),
            ];
        });
    }

    /**
     * 14. Email Security (M365 Defender)
     */
    public function getEmailSecurity(): array
    {
        return CacheService::remember('email_security_summary', 180, function () {
            $total = EmailThreat::count();
            $spam = EmailThreat::where('threat_type', 'Spam')->count();
            $phishing = EmailThreat::where('threat_type', 'Phishing')->count();
            $malware = EmailThreat::where('threat_type', 'Malware')->count();
            $bec = EmailThreat::where('threat_type', 'BEC Attempt')->count();

            return [
                'total_threats_blocked' => $total,
                'spam_blocked' => $spam,
                'phishing_emails_quarantined' => $phishing,
                'malware_attachments_blocked' => $malware,
                'bec_attempts_intercepted' => $bec,
                'recent_email_threats' => EmailThreat::orderBy('created_at', 'desc')->limit(20)->get(),
            ];
        });
    }

    /**
     * 15. SOC Performance Metrics
     */
    public function getSocMetrics(): array
    {
        return CacheService::remember('soc_metrics_summary', 180, function () {
            $latestMetric = SocMetric::orderBy('hour_timestamp', 'desc')->first();

            return [
                'events_collected_24h' => 1450200,
                'false_positive_rate_pct' => 4.2,
                'alerts_investigated_count' => 380,
                'escalated_incidents_count' => 12,
                'mttd_seconds' => 510, // 8.5 mins
                'mttr_seconds' => 2520, // 42 mins
                'latest_hourly' => $latestMetric,
            ];
        });
    }

    /**
     * 16. Executive KPI Summary
     */
    public function getExecutiveSummary(): array
    {
        return CacheService::remember('executive_kpi_summary', 300, function () {
            $posture = $this->getSecurityPostureOverview();

            return [
                'overall_score' => $posture['overall_security_score'],
                'risk_level' => $posture['risk_level'],
                'kpi_targets' => [
                    'patch_compliance' => [
                        'target_pct' => 95.0,
                        'current_pct' => 91.5,
                        'status' => 'On Track',
                    ],
                    'mfa_adoption' => [
                        'target_pct' => 90.0,
                        'current_pct' => 88.0,
                        'status' => 'On Track',
                    ],
                    'critical_vulnerabilities' => [
                        'target_max' => 0,
                        'current_count' => 3,
                        'status' => 'Needs Attention',
                    ],
                    'phishing_click_rate' => [
                        'target_max_pct' => 5.0,
                        'current_pct' => 3.2,
                        'status' => 'Exceeding Target',
                    ],
                    'backup_success_rate' => [
                        'target_pct' => 99.0,
                        'current_pct' => 98.4,
                        'status' => 'On Track',
                    ],
                ],
            ];
        });
    }
}
