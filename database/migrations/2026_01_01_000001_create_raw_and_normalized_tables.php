<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ----------------------------------------------------
        // RAW AUDIT TABLES (90-day retention)
        // ----------------------------------------------------
        Schema::create('raw_wazuh_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->nullable()->index();
            $table->json('payload');
            $table->timestamp('ingested_at')->useCurrent();
        });

        Schema::create('raw_sophos_events', function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->nullable()->index();
            $table->json('payload');
            $table->timestamp('ingested_at')->useCurrent();
        });

        Schema::create('raw_graph_logs', function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->nullable()->index();
            $table->json('payload');
            $table->timestamp('ingested_at')->useCurrent();
        });

        // ----------------------------------------------------
        // NORMALIZED SECURITY TABLES
        // ----------------------------------------------------
        
        // 1. Alerts & Security Incidents (Wazuh, Sophos, Graph)
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->string('source_system')->index(); // Wazuh, Sophos, Graph
            $table->string('external_id')->nullable()->index();
            $table->string('title');
            $table->enum('event_type', ['Malware', 'Phishing', 'Brute-Force', 'Ransomware', 'Web Attack', 'Unauthorized Access', 'Vulnerability', 'Integrity Alert'])->default('Malware')->index();
            $table->enum('severity', ['Critical', 'High', 'Medium', 'Low'])->default('Medium')->index();
            $table->enum('status', ['Open', 'In Progress', 'Resolved', 'Closed'])->default('Open')->index();
            $table->string('source_ip')->nullable();
            $table->string('destination_ip')->nullable();
            $table->string('affected_hostname')->nullable();
            $table->text('description')->nullable();
            $table->timestamp('detected_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->json('raw_payload')->nullable();
            $table->timestamps();
        });

        // 2. Endpoints (Sophos & Wazuh)
        Schema::create('endpoints', function (Blueprint $table) {
            $table->id();
            $table->string('hostname')->unique();
            $table->string('ip_address')->nullable();
            $table->string('os_name')->nullable();
            $table->string('os_version')->nullable();
            $table->enum('agent_status', ['active', 'disconnected', 'warning', 'never_connected'])->default('active');
            $table->boolean('is_protected')->default(true);
            $table->string('av_status')->default('Active'); // Active, Disabled, Outdated
            $table->string('edr_status')->default('Active'); // Active, Inactive
            $table->string('encryption_status')->default('Compliant'); // Compliant, Non-Compliant
            $table->string('source_system')->default('Sophos');
            $table->timestamp('last_seen')->nullable();
            $table->timestamps();
        });

        // 3. Network & Firewall Events (Sophos FW, Wazuh FW)
        Schema::create('firewall_events', function (Blueprint $table) {
            $table->id();
            $table->string('source_system')->default('Sophos Firewall');
            $table->string('external_id')->nullable();
            $table->string('attack_type')->index(); // Port Scan, SQLi, DDoS, Tor Exit
            $table->string('action')->default('blocked'); // blocked, flagged, quarantined
            $table->string('source_ip')->nullable();
            $table->string('destination_ip')->nullable();
            $table->integer('destination_port')->nullable();
            $table->bigInteger('bytes')->default(0);
            $table->timestamp('created_at')->useCurrent();
        });

        // 4. Identity & Access Management - Sign-in Logs (Azure AD / Graph)
        Schema::create('signin_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user_upn')->index();
            $table->enum('user_type', ['Staff', 'Student', 'Admin'])->default('Staff')->index();
            $table->string('app_name')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('location')->nullable();
            $table->enum('status', ['Success', 'Failed', 'Blocked'])->default('Success')->index();
            $table->text('failure_reason')->nullable();
            $table->boolean('mfa_used')->default(false);
            $table->string('conditional_access')->default('applied');
            $table->timestamp('created_at')->useCurrent();
        });

        // 5. Email Security (M365 Defender / Graph)
        Schema::create('email_threats', function (Blueprint $table) {
            $table->id();
            $table->string('sender')->nullable();
            $table->string('recipient')->index();
            $table->string('subject')->nullable();
            $table->enum('threat_type', ['Malware', 'Phishing', 'Spam', 'BEC Attempt', 'Suspicious Link'])->default('Phishing')->index();
            $table->string('action_taken')->default('Quarantined');
            $table->boolean('has_attachment')->default(false);
            $table->string('attachment_name')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // 6. Vulnerabilities (Wazuh Vulnerability Detector)
        Schema::create('vulnerabilities', function (Blueprint $table) {
            $table->id();
            $table->string('cve_id')->index();
            $table->string('title');
            $table->enum('severity', ['Critical', 'High', 'Medium', 'Low'])->default('Medium')->index();
            $table->float('cvss_score')->default(5.0);
            $table->string('affected_system')->nullable();
            $table->string('package_name')->nullable();
            $table->string('package_version')->nullable();
            $table->enum('status', ['Awaiting Patch', 'Patched', 'Ignored'])->default('Awaiting Patch')->index();
            $table->integer('aging_days')->default(0);
            $table->timestamp('detected_at')->useCurrent();
            $table->timestamps();
        });

        // 7. Patch Management (OS & Vendors)
        Schema::create('patches', function (Blueprint $table) {
            $table->id();
            $table->string('hostname')->index();
            $table->string('os_name');
            $table->string('missing_patch_id');
            $table->enum('patch_severity', ['Critical', 'Important', 'Moderate', 'Low'])->default('Important');
            $table->boolean('is_installed')->default(false);
            $table->boolean('is_eol_software')->default(false);
            $table->integer('days_overdue')->default(0);
            $table->timestamps();
        });

        // 8. Asset Inventory (Wazuh, Sophos, Graph Unified)
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->enum('asset_type', ['Server', 'Workstation', 'Cloud', 'Network']).default('Workstation')->index();
            $table->string('ip_address')->nullable();
            $table->string('mac_address')->nullable();
            $table->boolean('is_critical_system')->default(false)->index();
            $table->boolean('has_unsupported_os')->default(false);
            $table->string('owner_department')->nullable();
            $table->timestamps();
        });

        // 9. Risk Register
        Schema::create('risk_registers', function (Blueprint $table) {
            $table->id();
            $table->string('risk_id')->unique();
            $table->string('title');
            $table->enum('risk_level', ['Critical', 'High', 'Medium', 'Low'])->default('Medium')->index();
            $table->string('category')->default('Cybersecurity');
            $table->string('owner');
            $table->enum('treatment_status', ['In Progress', 'Accepted', 'Overdue', 'Mitigated'])->default('In Progress');
            $table->date('treatment_due_date')->nullable();
            $table->text('mitigation_plan')->nullable();
            $table->timestamps();
        });

        // 10. Business Continuity & DR (BCDR)
        Schema::create('bcdr_tests', function (Blueprint $table) {
            $table->id();
            $table->string('system_name');
            $table->string('backup_type')->default('Full Daily Snapshot');
            $table->boolean('backup_success')->default(true);
            $table->integer('rto_hours')->default(4); // Recovery Time Objective
            $table->integer('rpo_hours')->default(1); // Recovery Point Objective
            $table->boolean('rto_achieved')->default(true);
            $table->boolean('rpo_achieved')->default(true);
            $table->date('last_dr_test_date')->nullable();
            $table->timestamps();
        });

        // 11. Security Awareness Training
        Schema::create('awareness_trainings', function (Blueprint $table) {
            $table->id();
            $table->string('user_upn');
            $table->enum('user_group', ['Staff', 'Student', 'Faculty'])->default('Staff')->index();
            $table->boolean('training_completed')->default(false);
            $table->boolean('phishing_sim_clicked')->default(false);
            $table->boolean('reported_phishing_email')->default(false);
            $table->date('last_training_date')->nullable();
            $table->timestamps();
        });

        // 12. Compliance Framework Mappings
        Schema::create('framework_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('framework'); // ISO 27001, NIST CSF, CDPA
            $table->string('control_id'); // e.g. A.12.6.1, PR.AC-1
            $table->string('control_name');
            $table->enum('status', ['Pass', 'Fail', 'Partial'])->default('Pass')->index();
            $table->float('coverage_percentage')->default(100.0);
            $table->string('mapped_metric');
            $table->timestamps();
        });

        // ----------------------------------------------------
        // AGGREGATED METRICS TABLES (For instant dashboard queries)
        // ----------------------------------------------------
        Schema::create('daily_kpi_snapshots', function (Blueprint $table) {
            $table->id();
            $table->date('snapshot_date')->unique();
            $table->integer('security_score')->default(85);
            $table->integer('active_incidents')->default(0);
            $table->integer('critical_vulnerabilities')->default(0);
            $table->float('patch_compliance_pct')->default(90.0);
            $table->float('mfa_adoption_pct')->default(88.0);
            $table->float('phishing_click_pct')->default(3.2);
            $table->timestamps();
        });

        Schema::create('soc_metrics_hourly', function (Blueprint $table) {
            $table->id();
            $table->timestamp('hour_timestamp')->unique();
            $table->integer('events_collected')->default(0);
            $table->integer('alerts_investigated')->default(0);
            $table->integer('escalated_incidents')->default(0);
            $table->float('false_positive_rate')->default(0.05);
            $table->integer('avg_mttd_seconds')->default(300);
            $table->integer('avg_mttr_seconds')->default(1800);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soc_metrics_hourly');
        Schema::dropIfExists('daily_kpi_snapshots');
        Schema::dropIfExists('framework_mappings');
        Schema::dropIfExists('awareness_trainings');
        Schema::dropIfExists('bcdr_tests');
        Schema::dropIfExists('risk_registers');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('patches');
        Schema::dropIfExists('vulnerabilities');
        Schema::dropIfExists('email_threats');
        Schema::dropIfExists('signin_logs');
        Schema::dropIfExists('firewall_events');
        Schema::dropIfExists('endpoints');
        Schema::dropIfExists('alerts');
        Schema::dropIfExists('raw_graph_logs');
        Schema::dropIfExists('raw_sophos_events');
        Schema::dropIfExists('raw_wazuh_alerts');
    }
};
