@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('subheader', 'Comprehensive overview of your neural server infrastructure.')

@section('content')
<div x-data="dashboardData()" x-init="initDashboard()" class="space-y-6">

    <!-- Top Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Websites -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-4 flex items-center gap-4 hover:border-brand-blue/30 transition-colors group">
            <div class="w-12 h-12 rounded-full bg-brand-blue/10 flex items-center justify-center text-brand-blue group-hover:scale-110 transition-transform">
                <i class="fas fa-globe text-xl"></i>
            </div>
            <div>
                <div class="text-2xl font-bold text-white">0</div>
                <div class="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Websites</div>
            </div>
        </div>

        <!-- Databases -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-4 flex items-center gap-4 hover:border-brand-purple/30 transition-colors group">
            <div class="w-12 h-12 rounded-full bg-brand-purple/10 flex items-center justify-center text-brand-purple group-hover:scale-110 transition-transform">
                <i class="fas fa-database text-xl"></i>
            </div>
            <div>
                <div class="text-2xl font-bold text-white">0</div>
                <div class="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Databases</div>
            </div>
        </div>

        <!-- Email Accounts -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-4 flex items-center gap-4 hover:border-orange-500/30 transition-colors group">
            <div class="w-12 h-12 rounded-full bg-orange-500/10 flex items-center justify-center text-orange-500 group-hover:scale-110 transition-transform">
                <i class="fas fa-envelope text-xl"></i>
            </div>
            <div>
                <div class="text-2xl font-bold text-white">0</div>
                <div class="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Email Accounts</div>
            </div>
        </div>

        <!-- System Users -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-4 flex items-center gap-4 hover:border-brand-green/30 transition-colors group">
            <div class="w-12 h-12 rounded-full bg-brand-green/10 flex items-center justify-center text-brand-green group-hover:scale-110 transition-transform">
                <i class="fas fa-users text-xl"></i>
            </div>
            <div>
                <div class="text-2xl font-bold text-white">0</div>
                <div class="text-[10px] uppercase tracking-wider text-gray-500 font-bold">System Users</div>
            </div>
        </div>

        <!-- Active Quarantine -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-4 flex items-center gap-4 hover:border-red-500/30 transition-colors group relative overflow-hidden">
            <div class="absolute top-2 right-2 flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-brand-green animate-pulse"></span>
                <span class="text-[10px] text-brand-green font-bold uppercase">Active</span>
            </div>
            <div class="w-12 h-12 rounded-full bg-red-500/10 flex items-center justify-center text-red-500 group-hover:scale-110 transition-transform">
                <i class="fas fa-shield-virus text-xl"></i>
            </div>
            <div>
                <div class="text-2xl font-bold text-white">0</div>
                <div class="text-[10px] uppercase tracking-wider text-gray-500 font-bold">Quarantine</div>
            </div>
        </div>
    </div>

    <!-- Resource Gauges Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- CPU Performance -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-6 flex flex-col items-center justify-center relative overflow-hidden">
            <div class="relative w-40 h-40">
                <svg class="w-full h-full transform -rotate-90">
                    <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="10" fill="transparent" class="text-gray-700/30" />
                    <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="10" fill="transparent" class="text-brand-blue transition-all duration-1000 ease-out" :stroke-dasharray="circumference" :stroke-dashoffset="circumference - (cpu / 100) * circumference" />
                </svg>
                <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center flex-col">
                    <span class="text-3xl font-bold text-white" x-text="cpu + '%'">0%</span>
                </div>
            </div>
            <h3 class="mt-4 text-white font-bold">CPU Performance</h3>
            <p class="text-xs text-gray-500">Scanning resources...</p>
        </div>

        <!-- Memory Analytics -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-6 flex flex-col items-center justify-center relative overflow-hidden">
            <div class="relative w-40 h-40">
                <svg class="w-full h-full transform -rotate-90">
                    <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="10" fill="transparent" class="text-gray-700/30" />
                    <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="10" fill="transparent" class="text-brand-purple transition-all duration-1000 ease-out" :stroke-dasharray="circumference" :stroke-dashoffset="circumference - (ram / 100) * circumference" />
                </svg>
                <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center flex-col">
                    <span class="text-3xl font-bold text-white" x-text="ram + '%'">0%</span>
                </div>
            </div>
            <h3 class="mt-4 text-white font-bold">Memory Analytics</h3>
            <p class="text-xs text-gray-500">1.81GB / 3.91GB</p>
        </div>

        <!-- Storage Status -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-6 flex flex-col items-center justify-center relative overflow-hidden">
            <div class="relative w-40 h-40">
                <svg class="w-full h-full transform -rotate-90">
                    <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="10" fill="transparent" class="text-gray-700/30" />
                    <circle cx="80" cy="80" r="70" stroke="currentColor" stroke-width="10" fill="transparent" class="text-orange-500 transition-all duration-1000 ease-out" :stroke-dasharray="circumference" :stroke-dashoffset="circumference - (disk / 100) * circumference" />
                </svg>
                <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center flex-col">
                    <span class="text-3xl font-bold text-white" x-text="disk + '%'">0%</span>
                </div>
            </div>
            <h3 class="mt-4 text-white font-bold">Storage Status</h3>
            <p class="text-xs text-gray-500">9.7GB / 20GB</p>
        </div>
    </div>

    <!-- Graphs Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Network Traffic -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <i class="fas fa-network-wired text-brand-cyan"></i>
                    <h3 class="font-bold text-white">Network Traffic</h3>
                </div>
                <span class="px-2 py-0.5 rounded border border-white/10 text-[10px] text-gray-400">LIVE</span>
            </div>
            <div class="h-48 relative">
                 <canvas id="networkChart"></canvas>
            </div>
            <div class="flex justify-between mt-4 text-xs text-gray-500 border-t border-white/5 pt-4">
                <div>Download: <span class="text-brand-cyan font-bold">2.7 MB/s</span></div>
                <div>Upload: <span class="text-brand-blue font-bold">1.1 MB/s</span></div>
            </div>
        </div>

        <!-- Disk I/O -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <i class="fas fa-hdd text-orange-500"></i>
                    <h3 class="font-bold text-white">Disk I/O</h3>
                </div>
                <span class="px-2 py-0.5 rounded border border-white/10 text-[10px] text-gray-400">LIVE</span>
            </div>
            <div class="h-48 relative">
                 <canvas id="diskChart"></canvas>
            </div>
            <div class="flex justify-between mt-4 text-xs text-gray-500 border-t border-white/5 pt-4">
                <div>Read: <span class="text-orange-500 font-bold">0.0 KB/s</span></div>
                <div>Write: <span class="text-red-500 font-bold">259.4 KB/s</span></div>
            </div>
        </div>
    </div>

    <!-- Bottom Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activities -->
        <div class="lg:col-span-2 bg-dark-card rounded-xl border border-white/5 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <i class="fas fa-list text-brand-blue"></i>
                    <h3 class="font-bold text-white">Recent Activities</h3>
                </div>
                <a href="#" class="text-xs text-brand-blue hover:text-white">Explore History</a>
            </div>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between py-2 border-b border-white/5 last:border-0">
                    <div class="flex items-center gap-4">
                        <span class="text-xs text-gray-500 font-mono">10:29:55</span>
                        <span class="text-sm text-gray-300">System Update to v1.0.2</span>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-brand-green/10 text-brand-green border border-brand-green/20 text-[10px] font-bold">COMPLETED</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-white/5 last:border-0">
                    <div class="flex items-center gap-4">
                        <span class="text-xs text-gray-500 font-mono">09:44:40</span>
                        <span class="text-sm text-gray-300">System Update to v1.0.1</span>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-brand-green/10 text-brand-green border border-brand-green/20 text-[10px] font-bold">COMPLETED</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-white/5 last:border-0">
                    <div class="flex items-center gap-4">
                        <span class="text-xs text-gray-500 font-mono">08:14:12</span>
                        <span class="text-sm text-gray-300">System Update to v1.0.02</span>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-brand-green/10 text-brand-green border border-brand-green/20 text-[10px] font-bold">COMPLETED</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-white/5 last:border-0">
                    <div class="flex items-center gap-4">
                        <span class="text-xs text-gray-500 font-mono">08:13:28</span>
                        <span class="text-sm text-gray-300">System Update to v1.0.02</span>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-brand-green/10 text-brand-green border border-brand-green/20 text-[10px] font-bold">COMPLETED</span>
                </div>
                 <div class="flex items-center justify-between py-2 border-b border-white/5 last:border-0">
                    <div class="flex items-center gap-4">
                        <span class="text-xs text-gray-500 font-mono">07:57:53</span>
                        <span class="text-sm text-gray-300">Set global upload limit to 1024MB</span>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-brand-green/10 text-brand-green border border-brand-green/20 text-[10px] font-bold">COMPLETED</span>
                </div>
            </div>
        </div>

        <!-- System Services -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <i class="fas fa-server text-white"></i>
                    <h3 class="font-bold text-white">System Services</h3>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="flex items-center justify-between p-2 rounded bg-white/5">
                    <span class="text-xs font-bold text-white">Nginx</span>
                    <div class="w-2 h-2 rounded-full bg-brand-green shadow-[0_0_5px_rgba(16,185,129,0.5)]"></div>
                </div>
                <div class="flex items-center justify-between p-2 rounded bg-white/5">
                    <span class="text-xs font-bold text-white">Apache</span>
                    <div class="w-2 h-2 rounded-full bg-red-500 shadow-[0_0_5px_rgba(239,68,68,0.5)]"></div>
                </div>
                <div class="flex items-center justify-between p-2 rounded bg-white/5">
                    <span class="text-xs font-bold text-white">LiteSpeed</span>
                    <div class="w-2 h-2 rounded-full bg-brand-green shadow-[0_0_5px_rgba(16,185,129,0.5)]"></div>
                </div>
                <div class="flex items-center justify-between p-2 rounded bg-white/5">
                    <span class="text-xs font-bold text-white">MySQL</span>
                    <div class="w-2 h-2 rounded-full bg-brand-green shadow-[0_0_5px_rgba(16,185,129,0.5)]"></div>
                </div>
                <div class="flex items-center justify-between p-2 rounded bg-white/5">
                    <span class="text-xs font-bold text-white">phpMyAdmin</span>
                    <div class="w-2 h-2 rounded-full bg-brand-green shadow-[0_0_5px_rgba(16,185,129,0.5)]"></div>
                </div>
                 <div class="flex items-center justify-between p-2 rounded bg-white/5">
                    <span class="text-xs font-bold text-white">DNS</span>
                    <div class="w-2 h-2 rounded-full bg-brand-green shadow-[0_0_5px_rgba(16,185,129,0.5)]"></div>
                </div>
                 <div class="flex items-center justify-between p-2 rounded bg-white/5">
                    <span class="text-xs font-bold text-white">Mail</span>
                    <div class="w-2 h-2 rounded-full bg-brand-green shadow-[0_0_5px_rgba(16,185,129,0.5)]"></div>
                </div>
                 <div class="flex items-center justify-between p-2 rounded bg-white/5">
                    <span class="text-xs font-bold text-white">SSH</span>
                    <div class="w-2 h-2 rounded-full bg-brand-green shadow-[0_0_5px_rgba(16,185,129,0.5)]"></div>
                </div>
                 <div class="flex items-center justify-between p-2 rounded bg-white/5">
                    <span class="text-xs font-bold text-white">FTP</span>
                    <div class="w-2 h-2 rounded-full bg-brand-green shadow-[0_0_5px_rgba(16,185,129,0.5)]"></div>
                </div>
                 <div class="flex items-center justify-between p-2 rounded bg-white/5">
                    <span class="text-xs font-bold text-white">Cron</span>
                    <div class="w-2 h-2 rounded-full bg-brand-green shadow-[0_0_5px_rgba(16,185,129,0.5)]"></div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function dashboardData() {
        return {
            cpu: 24,
            ram: 46,
            disk: 49,
            circumference: 2 * Math.PI * 70,
            initDashboard() {
                // Initialize Charts
                this.initNetworkChart();
                this.initDiskChart();
                
                // Mock live data
                setInterval(() => {
                    this.cpu = Math.floor(Math.random() * (40 - 20) + 20);
                    this.ram = Math.floor(Math.random() * (60 - 40) + 40);
                }, 3000);
            },
            initNetworkChart() {
                const ctx = document.getElementById('networkChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['1s', '2s', '3s', '4s', '5s', '6s', '7s', '8s', '9s', '10s'],
                        datasets: [{
                            label: 'Download',
                            data: [12, 19, 3, 5, 2, 3, 10, 15, 8, 12],
                            borderColor: '#06b6d4',
                            tension: 0.4,
                            fill: false
                        }, {
                            label: 'Upload',
                            data: [2, 5, 1, 2, 1, 2, 5, 4, 2, 3],
                            borderColor: '#3b82f6',
                            tension: 0.4,
                            fill: false
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { display: false },
                            y: { display: false }
                        },
                        elements: { point: { radius: 0 } }
                    }
                });
            },
            initDiskChart() {
                const ctx = document.getElementById('diskChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['1s', '2s', '3s', '4s', '5s', '6s', '7s', '8s', '9s', '10s'],
                        datasets: [{
                            label: 'Read',
                            data: [5, 2, 8, 1, 5, 2, 3, 4, 1, 2],
                            borderColor: '#f97316',
                            tension: 0.4,
                            fill: false
                        }, {
                            label: 'Write',
                            data: [1, 1, 2, 1, 10, 15, 2, 1, 1, 2],
                            borderColor: '#ef4444',
                            tension: 0.4,
                            fill: false
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { display: false },
                            y: { display: false }
                        },
                        elements: { point: { radius: 0 } }
                    }
                });
            }
        }
    }
</script>
@endsection
