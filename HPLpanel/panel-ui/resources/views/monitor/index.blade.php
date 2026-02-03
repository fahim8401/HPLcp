@extends('layouts.app')

@section('title', 'System Monitor')
@section('header', 'System Monitor')

@section('content')
<div x-data="monitorDashboard()" x-init="init()" class="space-y-6">

    <!-- Header Actions -->
    <div class="flex justify-between items-center bg-dark-card p-4 rounded-xl shadow-xl border border-white/5">
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2 text-sm text-gray-400">
                <span class="w-2 h-2 rounded-full bg-brand-green animate-pulse shadow-[0_0_5px_rgba(16,185,129,0.5)]"></span>
                Last updated: <span x-text="lastUpdated" class="text-white font-mono">Never</span>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <label class="text-sm text-gray-400 font-medium">Auto Refresh:</label>
            <select x-model="refreshInterval" @change="updateInterval" class="bg-dark-bg text-white border border-white/10 rounded-lg text-sm py-1.5 focus:ring-brand-green focus:border-brand-green outline-none">
                <option value="0">Off</option>
                <option value="5000">5s</option>
                <option value="10000">10s</option>
                <option value="30000">30s</option>
                <option value="60000">60s</option>
            </select>
            <button @click="fetchStats" :disabled="loading" class="p-2 text-gray-400 hover:text-brand-green transition-colors">
                <i class="fas fa-sync-alt" :class="{'fa-spin': loading}"></i>
            </button>
        </div>
    </div>

    <!-- Section A: System Overview (Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- CPU Card -->
        <div class="bg-dark-card rounded-xl shadow-xl border border-white/5 p-6 relative overflow-hidden group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-blue to-cyan-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
            <h3 class="text-gray-400 text-sm font-medium mb-2 uppercase tracking-wider">CPU Usage</h3>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-white" x-text="stats.cpu.usage_percent.toFixed(1) + '%'">0%</span>
                <span class="text-xs text-gray-500" x-text="stats.cpu.cores + ' Cores'"></span>
            </div>
            <div class="mt-4 w-full bg-white/5 rounded-full h-1.5">
                <div class="bg-brand-blue h-1.5 rounded-full transition-all duration-500 shadow-[0_0_10px_rgba(59,130,246,0.5)]" :style="'width: ' + stats.cpu.usage_percent + '%'"></div>
            </div>
            <div class="mt-2 flex justify-between text-xs text-gray-500 font-mono">
                <span>Load Avg:</span>
                <span x-text="stats.load.join(' / ')">0.00 / 0.00 / 0.00</span>
            </div>
        </div>

        <!-- RAM Card -->
        <div class="bg-dark-card rounded-xl shadow-xl border border-white/5 p-6 relative overflow-hidden group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-purple to-pink-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
            <h3 class="text-gray-400 text-sm font-medium mb-2 uppercase tracking-wider">Memory Usage</h3>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-white" x-text="stats.memory.usage_percent.toFixed(1) + '%'">0%</span>
                <span class="text-xs text-gray-500" x-text="formatBytes(stats.memory.used) + ' / ' + formatBytes(stats.memory.total)"></span>
            </div>
            <div class="mt-4 w-full bg-white/5 rounded-full h-1.5">
                <div class="bg-brand-purple h-1.5 rounded-full transition-all duration-500 shadow-[0_0_10px_rgba(139,92,246,0.5)]" :style="'width: ' + stats.memory.usage_percent + '%'"></div>
            </div>
            <div class="mt-2 flex justify-between text-xs text-gray-500 font-mono">
                <span>Cached:</span>
                <span x-text="formatBytes(stats.memory.cached)">0 B</span>
            </div>
        </div>

        <!-- Disk Card -->
        <div class="bg-dark-card rounded-xl shadow-xl border border-white/5 p-6 relative overflow-hidden group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-green to-emerald-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
            <h3 class="text-gray-400 text-sm font-medium mb-2 uppercase tracking-wider">Disk Usage</h3>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-bold text-white" x-text="stats.disk.usage_percent.toFixed(1) + '%'">0%</span>
                <span class="text-xs text-gray-500">Root /</span>
            </div>
            <div class="mt-4 w-full bg-white/5 rounded-full h-1.5">
                <div class="bg-brand-green h-1.5 rounded-full transition-all duration-500 shadow-[0_0_10px_rgba(16,185,129,0.5)]" :style="'width: ' + stats.disk.usage_percent + '%'"></div>
            </div>
            <div class="mt-2 flex justify-between text-xs text-gray-500 font-mono">
                <span>Free:</span>
                <span x-text="formatBytes(stats.disk.free)">0 B</span>
            </div>
        </div>

        <!-- Network Card -->
        <div class="bg-dark-card rounded-xl shadow-xl border border-white/5 p-6 relative overflow-hidden group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-400 to-orange-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
            <h3 class="text-gray-400 text-sm font-medium mb-2 uppercase tracking-wider">Network I/O</h3>
            <div class="flex flex-col gap-1">
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500"><i class="fas fa-arrow-down text-brand-green mr-1"></i> RX</span>
                    <span class="text-lg font-bold text-white font-mono" x-text="formatBytes(stats.network.rx_sec) + '/s'">0 B/s</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500"><i class="fas fa-arrow-up text-brand-blue mr-1"></i> TX</span>
                    <span class="text-lg font-bold text-white font-mono" x-text="formatBytes(stats.network.tx_sec) + '/s'">0 B/s</span>
                </div>
            </div>
            <div class="mt-3 text-xs text-gray-500 text-right">
                Total: <span x-text="formatBytes(stats.network.rx_total + stats.network.tx_total)">0 B</span>
            </div>
        </div>

    </div>

</div>

<script>
    function monitorDashboard() {
        return {
            loading: false,
            refreshInterval: 5000,
            intervalId: null,
            lastUpdated: 'Never',
            stats: {
                cpu: { usage_percent: 0, cores: 0 },
                memory: { usage_percent: 0, total: 0, used: 0, cached: 0 },
                disk: { usage_percent: 0, total: 0, used: 0, free: 0 },
                network: { rx_sec: 0, tx_sec: 0, rx_total: 0, tx_total: 0 },
                load: [0, 0, 0]
            },
            init() {
                this.fetchStats();
                this.updateInterval();
            },
            updateInterval() {
                if (this.intervalId) clearInterval(this.intervalId);
                if (this.refreshInterval > 0) {
                    this.intervalId = setInterval(() => this.fetchStats(), this.refreshInterval);
                }
            },
            fetchStats() {
                this.loading = true;
                // Mock fetch for now, replace with actual API call
                // fetch('/monitor/api/stats').then(...)
                
                // Simulate data
                setTimeout(() => {
                    this.stats.cpu.usage_percent = Math.random() * 100;
                    this.stats.cpu.cores = 4;
                    this.stats.memory.usage_percent = Math.random() * 100;
                    this.stats.memory.total = 16 * 1024 * 1024 * 1024;
                    this.stats.memory.used = this.stats.memory.total * (this.stats.memory.usage_percent / 100);
                    this.stats.disk.usage_percent = 45;
                    this.stats.network.rx_sec = Math.random() * 1024 * 1024;
                    this.stats.network.tx_sec = Math.random() * 1024 * 1024;
                    this.stats.load = [0.5, 0.4, 0.3];
                    
                    this.lastUpdated = new Date().toLocaleTimeString();
                    this.loading = false;
                }, 500);
            },
            formatBytes(bytes, decimals = 2) {
                if (bytes === 0) return '0 B';
                const k = 1024;
                const dm = decimals < 0 ? 0 : decimals;
                const sizes = ['B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
            }
        }
    }
</script>
@endsection
