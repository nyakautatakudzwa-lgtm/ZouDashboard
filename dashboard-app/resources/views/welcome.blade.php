<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZOU Cybersecurity Dashboard</title>
    <!-- Tailwind CSS for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- ApexCharts for modern charts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: #f8fafc; }
        @keyframes shimmer { 100% { transform: translateX(100%); } }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col selection:bg-indigo-500/30">
    <!-- Navbar -->
    <nav class="border-b border-slate-800 bg-slate-900/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full border border-blue-500 bg-gradient-to-br from-blue-700 to-blue-900 flex items-center justify-center shadow-lg shadow-blue-500/30 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-tr from-green-400/20 to-transparent"></div>
                    <span class="text-yellow-400 font-bold text-2xl font-serif leading-none tracking-tighter relative z-10" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.8);">Z</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-bold text-white leading-tight">Zimbabwe Open University</span>
                    <span class="text-[10px] font-medium text-blue-400 leading-tight tracking-wider uppercase">Cybersecurity Dashboard</span>
                </div>
            </div>
            <div class="flex space-x-6">
                <a href="/" class="text-sm font-medium text-indigo-400 border-b-2 border-indigo-500 pb-5 pt-6">Executive View</a>
                <a href="/operational" class="text-sm font-medium text-slate-400 hover:text-slate-200 transition-colors pt-6">Operational</a>
                <a href="#" class="text-sm font-medium text-slate-400 hover:text-slate-200 transition-colors pt-6">Compliance</a>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <span class="text-sm font-medium text-slate-200 block">Tadiwa Hlerima</span>
                    <span class="text-xs text-slate-500">Chief Info Security Officer</span>
                </div>
                <img src="https://ui-avatars.com/api/?name=Tadiwa+Hlerima&background=4f46e5&color=fff" class="w-10 h-10 rounded-full border border-slate-700 shadow-md">
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        <!-- Dashboard Header -->
        <div class="mb-8 flex justify-between items-end">
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">ZOU Security Posture</h1>
                <p class="text-slate-400 mt-1">Consolidated view powering <span class="text-slate-200 font-medium italic">"Empowerment Through Open Learning"</span> via <span class="text-blue-400 font-medium">Wazuh</span>, <span class="text-blue-400 font-medium">Sophos</span>, and <span class="text-blue-400 font-medium">Microsoft 365</span>.</p>
            </div>
            <div class="text-sm text-slate-400 flex items-center gap-3 bg-slate-800/60 px-4 py-2 rounded-full border border-slate-700/50 shadow-inner">
                <span class="relative flex h-2.5 w-2.5">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                Live Sync Active (Refreshed Just Now)
            </div>
        </div>

        <?php
            // Simulated DashboardService aggregated data
            $metrics = [
                'overall_score' => 82,
                'risk_level' => 'Medium',
                'open_incidents' => 14,
                'unprotected_endpoints' => 5,
                'compliance_status' => '94%',
                'missing_patches' => 128
            ];
        ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Score Card -->
            <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-6 shadow-xl transition hover:-translate-y-1 duration-300">
                <div class="flex justify-between items-start">
                    <p class="text-slate-400 font-medium text-sm uppercase tracking-wider">Overall Security Score</p>
                    <div class="p-2 bg-emerald-500/10 rounded-lg text-emerald-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <h2 class="text-4xl font-bold text-white"><?= $metrics['overall_score'] ?>/100</h2>
                </div>
                <div class="mt-4 w-full bg-slate-700/50 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-gradient-to-r from-emerald-400 to-emerald-500 h-1.5 rounded-full relative" style="width: <?= $metrics['overall_score'] ?>%">
                        <div class="absolute top-0 right-0 bottom-0 left-0 bg-[linear-gradient(45deg,transparent_25%,rgba(255,255,255,0.2)_50%,transparent_75%,transparent_100%)] bg-[length:20px_20px] animate-[shimmer_2s_infinite_linear]"></div>
                    </div>
                </div>
            </div>

            <!-- Risk Level Card -->
            <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-6 shadow-xl transition hover:-translate-y-1 duration-300 relative overflow-hidden group">
                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-amber-500/10 blur-2xl group-hover:bg-amber-500/20 transition-all"></div>
                <div class="flex justify-between items-start relative z-10">
                    <p class="text-slate-400 font-medium text-sm uppercase tracking-wider">Current Risk Level</p>
                    <div class="p-2 bg-amber-500/10 rounded-lg text-amber-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2 relative z-10">
                    <h2 class="text-4xl font-bold text-amber-400"><?= $metrics['risk_level'] ?></h2>
                </div>
                <p class="text-sm text-slate-400 mt-2 relative z-10">Elevated due to recent phishing attempts.</p>
            </div>

            <!-- Open Incidents Card -->
            <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-6 shadow-xl transition hover:-translate-y-1 duration-300">
                <div class="flex justify-between items-start">
                    <p class="text-slate-400 font-medium text-sm uppercase tracking-wider">Active Incidents</p>
                    <div class="p-2 bg-rose-500/10 rounded-lg text-rose-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2">
                    <h2 class="text-4xl font-bold text-white"><?= $metrics['open_incidents'] ?></h2>
                    <span class="text-sm text-rose-400 flex items-center bg-rose-500/10 px-2 py-0.5 rounded text-xs font-semibold">+ 2 new</span>
                </div>
                 <p class="text-sm text-slate-400 mt-2">MTTR: 4h 12m (Trend: <span class="text-emerald-400">Improving</span>)</p>
            </div>

            <!-- Compliance Card -->
            <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-6 shadow-xl transition hover:-translate-y-1 duration-300 relative overflow-hidden group">
                 <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-32 h-32 rounded-full bg-blue-500/10 blur-2xl group-hover:bg-blue-500/20 transition-all"></div>
                <div class="flex justify-between items-start relative z-10">
                    <p class="text-slate-400 font-medium text-sm uppercase tracking-wider">Compliance</p>
                    <div class="p-2 bg-blue-500/10 rounded-lg text-blue-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                    </div>
                </div>
                <div class="mt-4 flex items-baseline gap-2 relative z-10">
                    <h2 class="text-4xl font-bold text-white"><?= $metrics['compliance_status'] ?></h2>
                </div>
                 <p class="text-sm text-slate-400 mt-2 relative z-10">ISO 27001 & NIST CSF mapped</p>
            </div>
        </div>
        
        <!-- Second Row: Trends & Threat Vectors -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="col-span-2 bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-6 shadow-xl relative">
                 <h3 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                    Security Trend (30 Days)
                 </h3>
                 <div id="trendChart" class="w-full h-72"></div>
            </div>
            
            <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-6 shadow-xl flex flex-col">
                 <h3 class="text-lg font-semibold text-white mb-4">Threat Vectors Distribution</h3>
                 <div class="space-y-6 flex-grow flex flex-col justify-center">
                     <div>
                        <div class="flex justify-between text-sm text-slate-300 mb-2"><span>Phishing (M365)</span><span class="font-bold text-rose-400">45%</span></div>
                        <div class="w-full bg-slate-700/50 rounded-full h-2"><div class="bg-rose-500 h-2 rounded-full shadow-[0_0_10px_rgba(244,63,94,0.5)]" style="width: 45%"></div></div>
                     </div>
                     <div>
                        <div class="flex justify-between text-sm text-slate-300 mb-2"><span>Malware (Sophos)</span><span class="font-bold text-amber-400">25%</span></div>
                        <div class="w-full bg-slate-700/50 rounded-full h-2"><div class="bg-amber-500 h-2 rounded-full shadow-[0_0_10px_rgba(245,158,11,0.5)]" style="width: 25%"></div></div>
                     </div>
                     <div>
                        <div class="flex justify-between text-sm text-slate-300 mb-2"><span>Brute Force (Wazuh)</span><span class="font-bold text-orange-400">20%</span></div>
                        <div class="w-full bg-slate-700/50 rounded-full h-2"><div class="bg-orange-500 h-2 rounded-full shadow-[0_0_10px_rgba(249,115,22,0.5)]" style="width: 20%"></div></div>
                     </div>
                     <div>
                        <div class="flex justify-between text-sm text-slate-300 mb-2"><span>Insider Threat</span><span class="font-bold text-blue-400">10%</span></div>
                        <div class="w-full bg-slate-700/50 rounded-full h-2"><div class="bg-blue-500 h-2 rounded-full shadow-[0_0_10px_rgba(59,130,246,0.5)]" style="width: 10%"></div></div>
                     </div>
                 </div>
            </div>
        </div>

        <!-- Third Row: Tables & Lists -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-6 shadow-xl">
                 <h3 class="text-lg font-semibold text-white mb-4">Critical Vulnerabilities & Patches</h3>
                 <div class="overflow-x-auto rounded-lg border border-slate-700/50">
                    <table class="min-w-full text-left text-sm whitespace-nowrap text-slate-300">
                        <thead class="uppercase tracking-wider border-b border-slate-700/50 text-slate-400 bg-slate-800/80">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-medium">System</th>
                                <th scope="col" class="px-4 py-3 font-medium">CVE</th>
                                <th scope="col" class="px-4 py-3 font-medium">Severity</th>
                                <th scope="col" class="px-4 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50 bg-slate-800/20">
                            <tr class="hover:bg-slate-700/30 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-200">WIN-SRV-01</td>
                                <td class="px-4 py-3 font-mono text-indigo-400">CVE-2023-1234</td>
                                <td class="px-4 py-3"><span class="bg-rose-500/10 border border-rose-500/20 text-rose-400 px-2 py-1 rounded text-xs font-semibold">Critical</span></td>
                                <td class="px-4 py-3 text-slate-400">Awaiting Patch</td>
                            </tr>
                            <tr class="hover:bg-slate-700/30 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-200">EXCHANGE-01</td>
                                <td class="px-4 py-3 font-mono text-indigo-400">CVE-2023-5678</td>
                                <td class="px-4 py-3"><span class="bg-amber-500/10 border border-amber-500/20 text-amber-400 px-2 py-1 rounded text-xs font-semibold">High</span></td>
                                <td class="px-4 py-3 text-slate-400">In Progress</td>
                            </tr>
                            <tr class="hover:bg-slate-700/30 transition-colors">
                                <td class="px-4 py-3 font-medium text-slate-200">DB-CLUSTER-A</td>
                                <td class="px-4 py-3 font-mono text-indigo-400">CVE-2022-9999</td>
                                <td class="px-4 py-3"><span class="bg-blue-500/10 border border-blue-500/20 text-blue-400 px-2 py-1 rounded text-xs font-semibold">Medium</span></td>
                                <td class="px-4 py-3 text-slate-400">Scheduled</td>
                            </tr>
                        </tbody>
                    </table>
                 </div>
            </div>

            <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-6 shadow-xl">
                 <h3 class="text-lg font-semibold text-white mb-4">Recent Security Incidents</h3>
                 <div class="space-y-3">
                    <div class="flex gap-4 items-start p-4 rounded-xl bg-slate-800/30 hover:bg-slate-700/40 transition-colors border border-slate-700/50 hover:border-slate-600">
                        <div class="mt-1 p-2 bg-rose-500/10 rounded-lg text-rose-400 shrink-0 shadow-[0_0_15px_rgba(244,63,94,0.15)]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-slate-200 font-medium leading-tight">Multiple Failed Logins Detected (M365)</h4>
                            <p class="text-sm text-slate-400 mt-1.5 leading-relaxed">15 failed attempts on user <span class="text-indigo-300">jsmith@university.edu</span> from IP <span class="font-mono text-xs">192.168.1.50</span>.</p>
                            <span class="text-xs text-slate-500 mt-2 flex items-center gap-1 font-medium"><svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> 10 mins ago &bull; <span class="text-amber-400">Status: Investigating</span></span>
                        </div>
                    </div>
                    <div class="flex gap-4 items-start p-4 rounded-xl bg-slate-800/30 hover:bg-slate-700/40 transition-colors border border-slate-700/50 hover:border-slate-600">
                        <div class="mt-1 p-2 bg-amber-500/10 rounded-lg text-amber-400 shrink-0 shadow-[0_0_15px_rgba(245,158,11,0.15)]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-slate-200 font-medium leading-tight">Suspicious Powershell Execution (Sophos)</h4>
                            <p class="text-sm text-slate-400 mt-1.5 leading-relaxed">Endpoint <span class="text-indigo-300 font-mono text-xs">LAB-PC-05</span> attempted to run encoded powershell script.</p>
                            <span class="text-xs text-slate-500 mt-2 flex items-center gap-1 font-medium"><svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> 1 hour ago &bull; <span class="text-emerald-400">Status: Blocked</span></span>
                        </div>
                    </div>
                 </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-slate-800/50 pt-6 pb-6 text-center">
        <p class="text-slate-500 text-sm font-medium">&copy; Copyright 2026 by ZOU</p>
    </footer>
    <script>
        // Initialize ApexCharts for stunning visualization
        var options = {
          series: [{
            name: 'Incidents',
            data: [15, 22, 18, 30, 25, 45, 38]
          }, {
            name: 'Blocked Threats',
            data: [40, 55, 45, 60, 48, 85, 65]
          }],
          chart: {
            height: '100%',
            type: 'area',
            fontFamily: 'Inter, sans-serif',
            toolbar: { show: false },
            background: 'transparent',
            animations: {
              enabled: true,
              easing: 'easeinout',
              speed: 800,
            }
          },
          theme: { mode: 'dark' },
          colors: ['#f43f5e', '#6366f1'], // Rose & Indigo
          dataLabels: { enabled: false },
          stroke: { curve: 'smooth', width: 3 },
          xaxis: {
            categories: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { style: { colors: '#94a3b8' } }
          },
          yaxis: { 
            labels: { style: { colors: '#94a3b8' } },
            show: true 
          },
          grid: {
            borderColor: 'rgba(255,255,255,0.05)',
            strokeDashArray: 4,
            xaxis: { lines: { show: true } },
            yaxis: { lines: { show: true } },
          },
          fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.4,
                opacityTo: 0.05,
                stops: [0, 100]
            }
          },
          legend: { 
            position: 'top', 
            horizontalAlign: 'right',
            labels: { colors: '#cbd5e1' }
          },
          tooltip: { theme: 'dark' }
        };

        var chart = new ApexCharts(document.querySelector("#trendChart"), options);
        chart.render();
    </script>
</body>
</html>
