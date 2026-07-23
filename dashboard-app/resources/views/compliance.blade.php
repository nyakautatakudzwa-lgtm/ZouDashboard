<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compliance Reporting - ZOU Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: #f8fafc; }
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
                <a href="/" class="text-sm font-medium text-slate-400 hover:text-slate-200 transition-colors pt-6">Executive View</a>
                <a href="/operational" class="text-sm font-medium text-slate-400 hover:text-slate-200 transition-colors pt-6">Operational</a>
                <a href="/compliance" class="text-sm font-medium text-indigo-400 border-b-2 border-indigo-500 pb-5 pt-6">Compliance</a>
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
        <div class="flex justify-between items-end mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white tracking-tight">Compliance & Auditing</h1>
                <p class="text-slate-400 mt-1">Real-time mapping to <span class="text-blue-400 font-medium">ISO/IEC 27001</span> and <span class="text-blue-400 font-medium">Zimbabwe CDPA</span>.</p>
            </div>
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-lg shadow-indigo-500/20 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export Audit Report (PDF)
            </button>
        </div>

        <div class="grid grid-cols-3 gap-6 mb-8">
            <!-- Overall Score -->
            <div class="bg-slate-800/40 border border-slate-700/50 rounded-2xl p-6 relative overflow-hidden shadow-lg">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl"></div>
                <h3 class="text-sm font-medium text-slate-400 mb-2">Overall Compliance Score</h3>
                <div class="flex items-end gap-3">
                    <span class="text-4xl font-bold text-white">92%</span>
                    <span class="text-sm text-emerald-400 font-medium mb-1">+2% from last month</span>
                </div>
                <div class="w-full bg-slate-700 rounded-full h-1.5 mt-4">
                    <div class="bg-emerald-500 h-1.5 rounded-full" style="width: 92%"></div>
                </div>
            </div>

            <!-- ISO 27001 -->
            <div class="bg-slate-800/40 border border-slate-700/50 rounded-2xl p-6 shadow-lg">
                <h3 class="text-sm font-medium text-slate-400 mb-2">ISO/IEC 27001:2022</h3>
                <div class="flex items-end gap-3">
                    <span class="text-3xl font-bold text-emerald-400">Passing</span>
                </div>
                <p class="text-xs text-slate-500 mt-3">114/114 Annex A Controls Assessed</p>
            </div>

            <!-- Zimbabwe CDPA -->
            <div class="bg-slate-800/40 border border-slate-700/50 rounded-2xl p-6 border-l-4 border-l-amber-500 shadow-lg">
                <h3 class="text-sm font-medium text-slate-400 mb-2">Zimbabwe CDPA</h3>
                <div class="flex items-end gap-3">
                    <span class="text-3xl font-bold text-amber-400">Needs Review</span>
                </div>
                <p class="text-xs text-slate-500 mt-3">Data Retention Policies (Section 13) pending update.</p>
            </div>
        </div>

        <!-- Compliance Mapping Table -->
        <div class="bg-slate-800/40 border border-slate-700/50 rounded-2xl overflow-hidden shadow-xl">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-800/80 border-b border-slate-700/50 text-slate-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-medium">Framework</th>
                        <th class="px-6 py-4 font-medium">Control ID</th>
                        <th class="px-6 py-4 font-medium">Description</th>
                        <th class="px-6 py-4 font-medium">Evidence Source</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50 text-slate-300">
                    <tr class="hover:bg-slate-800/60 transition">
                        <td class="px-6 py-4 font-medium">ISO 27001</td>
                        <td class="px-6 py-4 font-mono text-xs text-blue-400">A.12.2.1</td>
                        <td class="px-6 py-4">Controls against malware</td>
                        <td class="px-6 py-4">Sophos Central API</td>
                        <td class="px-6 py-4"><span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2 py-1 rounded text-xs font-medium">Compliant</span></td>
                    </tr>
                    <tr class="hover:bg-slate-800/60 transition">
                        <td class="px-6 py-4 font-medium">ISO 27001</td>
                        <td class="px-6 py-4 font-mono text-xs text-blue-400">A.9.4.2</td>
                        <td class="px-6 py-4">Secure log-on procedures</td>
                        <td class="px-6 py-4">M365 Graph (MFA Logs)</td>
                        <td class="px-6 py-4"><span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2 py-1 rounded text-xs font-medium">Compliant</span></td>
                    </tr>
                    <tr class="hover:bg-slate-800/60 transition bg-amber-500/5">
                        <td class="px-6 py-4 font-medium">ZIM CDPA</td>
                        <td class="px-6 py-4 font-mono text-xs text-amber-400">Sec. 13</td>
                        <td class="px-6 py-4 text-white">Retention of data</td>
                        <td class="px-6 py-4">Database Retention Job</td>
                        <td class="px-6 py-4"><span class="bg-amber-500/10 text-amber-400 border border-amber-500/20 px-2 py-1 rounded text-xs font-bold shadow-sm">Review Required</span></td>
                    </tr>
                    <tr class="hover:bg-slate-800/60 transition">
                        <td class="px-6 py-4 font-medium">ISO 27001</td>
                        <td class="px-6 py-4 font-mono text-xs text-blue-400">A.12.4.1</td>
                        <td class="px-6 py-4">Event logging</td>
                        <td class="px-6 py-4">Wazuh SIEM API</td>
                        <td class="px-6 py-4"><span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2 py-1 rounded text-xs font-medium">Compliant</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-slate-800/50 pt-6 pb-6 text-center">
        <p class="text-slate-500 text-sm font-medium">&copy; Copyright 2026 by ZOU</p>
    </footer>
</body>
</html>
