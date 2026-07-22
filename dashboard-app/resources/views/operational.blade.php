<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOC Operational View - ZOU Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: #f8fafc; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        /* Custom scrollbar for tables */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #1e293b; }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #64748b; }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col selection:bg-indigo-500/30">
    <!-- Navbar -->
    <nav class="border-b border-slate-800 bg-slate-900/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">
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
                <a href="/" class="text-sm font-medium text-slate-400 hover:text-slate-200 transition-colors pt-6">Executive View</a>
                <a href="/operational" class="text-sm font-medium text-indigo-400 border-b-2 border-indigo-500 pb-5 pt-6">Operational</a>
                <a href="#" class="text-sm font-medium text-slate-400 hover:text-slate-200 transition-colors pt-6">Compliance</a>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <span class="text-sm font-medium text-slate-200 block">T. Kanyama</span>
                    <span class="text-xs text-amber-500 font-mono">SOC L2 Analyst</span>
                </div>
                <img src="https://ui-avatars.com/api/?name=Analyst&background=10b981&color=fff" class="w-10 h-10 rounded-full border border-slate-700 shadow-md">
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full flex gap-6 h-[calc(100vh-4rem)]">
        
        <!-- Left Column: Active Alerts Feed -->
        <div class="w-1/3 flex flex-col bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-2xl shadow-xl overflow-hidden">
            <div class="p-4 border-b border-slate-700/50 bg-slate-800/60 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></div>
                    Live Threat Feed
                </h2>
                <span class="text-xs font-mono bg-rose-500/10 text-rose-400 px-2 py-1 rounded">14 Active</span>
            </div>
            
            <div class="flex-grow overflow-y-auto p-4 space-y-3">
                <!-- Alert Item 1 -->
                <div class="bg-rose-500/10 border border-rose-500/30 rounded-xl p-4 hover:bg-rose-500/20 transition cursor-pointer shadow-[0_0_15px_rgba(244,63,94,0.1)]">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-mono font-bold text-rose-400 bg-rose-500/10 px-2 py-0.5 rounded border border-rose-500/20">CRIT-8892</span>
                        <span class="text-xs text-slate-400 font-mono flex items-center gap-1"><svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> Just now</span>
                    </div>
                    <h3 class="text-base font-semibold text-white">Ransomware Behavior Detected</h3>
                    <p class="text-sm text-slate-300 mt-1 leading-relaxed">Sophos Intercept X detected rapid file encryption on <span class="font-mono text-indigo-300 bg-indigo-500/10 px-1 rounded">FIN-LAP-42</span>.</p>
                    <div class="mt-4 flex gap-2">
                        <button class="text-xs font-semibold bg-rose-500 hover:bg-rose-600 text-white px-3 py-1.5 rounded shadow-lg shadow-rose-500/30 transition w-full">Isolate Host</button>
                        <button class="text-xs font-semibold bg-slate-700 hover:bg-slate-600 text-slate-200 px-3 py-1.5 rounded transition w-full border border-slate-600">Investigate</button>
                    </div>
                </div>

                <!-- Alert Item 2 -->
                <div class="bg-amber-500/5 border border-amber-500/20 rounded-xl p-4 hover:bg-amber-500/10 transition cursor-pointer">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-mono font-bold text-amber-400 bg-amber-500/10 px-2 py-0.5 rounded border border-amber-500/20">HIGH-1024</span>
                        <span class="text-xs text-slate-500 font-mono">12m ago</span>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-200">Impossible Travel (M365)</h3>
                    <p class="text-xs text-slate-400 mt-1 leading-relaxed">User <span class="text-blue-300">dean.science@zou.ac.zw</span> logged in from Harare and Moscow within 2 hours.</p>
                    <div class="mt-3 flex gap-2">
                        <button class="text-xs font-semibold bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded shadow-lg shadow-amber-500/20 transition">Revoke Sessions</button>
                    </div>
                </div>

                <!-- Alert Item 3 -->
                <div class="bg-blue-500/5 border border-blue-500/20 rounded-xl p-4 hover:bg-blue-500/10 transition cursor-pointer">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-mono font-bold text-blue-400 bg-blue-500/10 px-2 py-0.5 rounded border border-blue-500/20">MED-4411</span>
                        <span class="text-xs text-slate-500 font-mono">45m ago</span>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-200">Repeated Authentication Failures</h3>
                    <p class="text-xs text-slate-400 mt-1 leading-relaxed">Wazuh detected 50+ failed SSH logins to <span class="font-mono text-indigo-300">10.0.5.12</span> from <span class="font-mono text-rose-300">194.55.2.1</span>.</p>
                </div>
                 <!-- Alert Item 4 -->
                 <div class="bg-blue-500/5 border border-blue-500/20 rounded-xl p-4 hover:bg-blue-500/10 transition cursor-pointer">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-mono font-bold text-blue-400 bg-blue-500/10 px-2 py-0.5 rounded border border-blue-500/20">MED-4412</span>
                        <span class="text-xs text-slate-500 font-mono">1h 12m ago</span>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-200">Malicious URL Blocked</h3>
                    <p class="text-xs text-slate-400 mt-1 leading-relaxed">Sophos Web Control blocked access to known phishing domain on <span class="font-mono text-indigo-300">LIB-PC-01</span>.</p>
                </div>
            </div>
        </div>

        <!-- Right Column: Detail View & Raw Logs -->
        <div class="w-2/3 flex flex-col gap-6">
            <!-- Top Section: Selected Incident Details -->
            <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-6 shadow-xl relative">
                <div class="flex justify-between items-start">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <span class="bg-rose-500/20 text-rose-400 border border-rose-500/30 px-2 py-0.5 rounded text-xs font-mono font-bold">CRITICAL</span>
                            <span class="text-slate-400 text-sm font-mono">ID: CRIT-8892</span>
                            <span class="text-slate-400 text-sm font-mono flex items-center gap-1"><svg class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg> Sophos Central</span>
                        </div>
                        <h2 class="text-2xl font-bold text-white tracking-tight">Ransomware Behavior Detected</h2>
                    </div>
                    <div class="flex gap-3">
                         <button class="bg-slate-700 hover:bg-slate-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2 border border-slate-600 shadow-md">
                             <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                             Export PCAP
                         </button>
                    </div>
                </div>

                <div class="mt-8 grid grid-cols-3 gap-6 border-t border-slate-700/50 pt-6">
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider mb-2 font-semibold">Target Endpoint</p>
                        <div class="bg-slate-900/50 p-3 rounded-lg border border-slate-700/50">
                            <p class="text-sm font-mono text-indigo-300 font-bold">FIN-LAP-42 <span class="text-slate-500 font-normal">(10.0.12.105)</span></p>
                            <p class="text-xs text-slate-400 mt-1">Windows 11 Enterprise</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider mb-2 font-semibold">Process Hash (SHA256)</p>
                        <div class="bg-slate-900/50 p-3 rounded-lg border border-slate-700/50">
                            <p class="text-xs font-mono text-rose-400 truncate cursor-help" title="e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855">e3b0c44298fc1c149afbf4c8...</p>
                            <a href="#" class="text-[10px] text-blue-400 hover:underline mt-1 inline-flex items-center gap-1"><svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg> Search VirusTotal</a>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider mb-2 font-semibold">Triggered Rules (MITRE ATT&CK)</p>
                        <div class="flex flex-wrap gap-2">
                            <span class="bg-slate-900 border border-slate-700 text-slate-300 px-2 py-1 rounded text-xs font-mono">T1486 <span class="text-slate-500">Data Encrypted</span></span>
                            <span class="bg-slate-900 border border-slate-700 text-slate-300 px-2 py-1 rounded text-xs font-mono">T1059.001 <span class="text-slate-500">PowerShell</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Section: Raw Event Logs Terminal -->
            <div class="flex-grow bg-[#0d1117] border border-slate-700/50 rounded-2xl shadow-xl overflow-hidden flex flex-col font-mono text-sm relative">
                <div class="bg-slate-800 border-b border-slate-700/50 px-4 py-3 flex justify-between items-center text-xs text-slate-400 font-semibold uppercase tracking-wider">
                    <div class="flex gap-6">
                        <span class="text-emerald-400 border-b border-emerald-400 pb-1 -mb-1">wazuh-agent.log</span>
                        <span class="hover:text-white cursor-pointer transition">syslog</span>
                        <span class="hover:text-white cursor-pointer transition">auth.log</span>
                    </div>
                    <div class="flex items-center gap-2 bg-emerald-500/10 text-emerald-400 px-2 py-1 rounded border border-emerald-500/20">
                        <span class="animate-pulse bg-emerald-500 w-2 h-2 rounded-full"></span>
                        Tailing real-time
                    </div>
                </div>
                <div class="p-5 overflow-y-auto flex-grow text-slate-300 space-y-2 text-xs leading-relaxed" id="log-container">
                    <!-- Raw Logs -->
                    <div class="flex hover:bg-slate-800/50 px-2 py-0.5 rounded -mx-2 transition"><span class="text-slate-500 w-36 shrink-0">Jul 22 09:12:01.102</span><span class="text-blue-300 w-24 shrink-0">FIN-LAP-42</span><span class="ml-4 text-slate-400">Security-Auditing: <span class="text-slate-300">4688</span>: A new process has been created. Process Name: C:\Windows\System32\WindowsPowerShell\v1.0\powershell.exe</span></div>
                    <div class="flex hover:bg-slate-800/50 px-2 py-0.5 rounded -mx-2 transition"><span class="text-slate-500 w-36 shrink-0">Jul 22 09:12:03.455</span><span class="text-blue-300 w-24 shrink-0">FIN-LAP-42</span><span class="ml-4 text-slate-400">Sophos-AV: Detection - <span class="text-rose-400 font-bold">Mal/Generic-S</span> in file C:\Users\public\Downloads\invoice_q3.exe</span></div>
                    <div class="flex hover:bg-slate-800/50 px-2 py-0.5 rounded -mx-2 transition"><span class="text-slate-500 w-36 shrink-0">Jul 22 09:12:05.890</span><span class="text-blue-300 w-24 shrink-0">FIN-LAP-42</span><span class="ml-4 text-amber-400">Wazuh-Syscheck: File modified: C:\Users\FinanceManager\Documents\Ledger.xlsx (Permissions changed)</span></div>
                    <div class="flex hover:bg-slate-800/50 px-2 py-0.5 rounded -mx-2 transition"><span class="text-slate-500 w-36 shrink-0">Jul 22 09:12:05.912</span><span class="text-blue-300 w-24 shrink-0">FIN-LAP-42</span><span class="ml-4 text-rose-400 font-bold">Wazuh-Syscheck: Multiple file modifications detected in rapid succession. Threshold exceeded.</span></div>
                    <div class="flex bg-rose-500/10 px-2 py-1.5 rounded -mx-2 border-l-2 border-rose-500"><span class="text-slate-500 w-36 shrink-0 mt-0.5">Jul 22 09:12:06.015</span><span class="text-blue-300 w-24 shrink-0 mt-0.5">FIN-LAP-42</span><span class="ml-4 text-rose-300">Sophos-InterceptX: <span class="font-bold text-rose-400">Ransomware behavior detected (CryptoGuard).</span> Process PID 8942 terminated to prevent further encryption.</span></div>
                    <div class="flex hover:bg-slate-800/50 px-2 py-0.5 rounded -mx-2 transition mt-2"><span class="text-slate-500 w-36 shrink-0">Jul 22 09:12:07.332</span><span class="text-blue-300 w-24 shrink-0">FIN-LAP-42</span><span class="ml-4 text-emerald-400">Wazuh-Active-Response: Network isolation executed via firewall rule block_all_outbound. Host contained.</span></div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Auto-scroll logs to bottom to simulate real-time tailing
        const logContainer = document.getElementById('log-container');
        logContainer.scrollTop = logContainer.scrollHeight;
    </script>
</body>
</html>
