@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('subheader', 'Comprehensive overview of your neural server infrastructure.')

@section('content')
<div x-data="dashboardData()" x-init="initDashboard()" class="space-y-6">

    <!-- Top Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- File & Resources (Shortcuts) -->
        <div class="lg:col-span-2 bg-dark-card rounded-xl border border-white/5 shadow-xl overflow-hidden relative group">
            <!-- Glow Effect -->
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-cyan to-brand-blue opacity-50 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-1 h-6 bg-brand-cyan rounded-full"></div>
                    <h2 class="text-lg font-bold text-white tracking-wide uppercase">File & Resources</h2>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <!-- Shortcut Item -->
                    <a href="{{ route('filemanager.index') }}" class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item">
                        <div class="w-12 h-12 rounded-full bg-brand-blue/10 flex items-center justify-center text-brand-blue group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-folder-open text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">File Manager</span>
                    </a>

                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-brand-cyan/10 flex items-center justify-center text-brand-cyan group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-chart-pie text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">Disk Usage</span>
                    </div>

                    <a href="{{ route('ftp.index') }}" class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item">
                        <div class="w-12 h-12 rounded-full bg-brand-purple/10 flex items-center justify-center text-brand-purple group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-exchange-alt text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">FTP Accounts</span>
                    </a>

                    <!-- Mock Items -->
                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-orange-500/10 flex items-center justify-center text-orange-500 group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-cloud-upload-alt text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">Backup Master</span>
                    </div>

                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-red-500/10 flex items-center justify-center text-red-500 group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fab fa-git-alt text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">Git Control</span>
                    </div>

                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-gray-500/10 flex items-center justify-center text-gray-400 group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-microchip text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">Inode Monitor</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resource Insights -->
        <div class="bg-dark-card rounded-xl border border-white/5 shadow-xl overflow-hidden relative group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-green to-brand-cyan opacity-50 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-6 bg-brand-green rounded-full"></div>
                        <h2 class="text-lg font-bold text-white tracking-wide uppercase">Resource Insights</h2>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-brand-green/10 text-brand-green border border-brand-green/20 text-[10px] font-bold uppercase animate-pulse">Live</span>
                </div>

                <div class="space-y-5">
                    <!-- CPU -->
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="flex items-center gap-2 text-gray-400">
                                <span class="w-2 h-2 rounded-full bg-brand-blue"></span> CPU
                            </span>
                            <span class="font-mono text-brand-blue" x-text="cpu + '%'">0%</span>
                        </div>
                        <div class="w-full bg-white/5 rounded-full h-1.5">
                            <div class="bg-brand-blue h-1.5 rounded-full transition-all duration-500 shadow-[0_0_10px_rgba(59,130,246,0.5)]" :style="'width: ' + cpu + '%'"></div>
                        </div>
                    </div>

                    <!-- RAM -->
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="flex items-center gap-2 text-gray-400">
                                <span class="w-2 h-2 rounded-full bg-brand-purple"></span> RAM
                            </span>
                            <span class="font-mono text-brand-purple" x-text="ram.percent + '%'">0%</span>
                        </div>
                        <div class="w-full bg-white/5 rounded-full h-1.5">
                            <div class="bg-brand-purple h-1.5 rounded-full transition-all duration-500 shadow-[0_0_10px_rgba(139,92,246,0.5)]" :style="'width: ' + ram.percent + '%'"></div>
                        </div>
                    </div>

                    <!-- Disk -->
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="flex items-center gap-2 text-gray-400">
                                <span class="w-2 h-2 rounded-full bg-brand-cyan"></span> Disk
                            </span>
                            <span class="font-mono text-brand-cyan" x-text="disk + '%'">0%</span>
                        </div>
                        <div class="w-full bg-white/5 rounded-full h-1.5">
                            <div class="bg-brand-cyan h-1.5 rounded-full transition-all duration-500 shadow-[0_0_10px_rgba(6,182,212,0.5)]" :style="'width: ' + disk + '%'"></div>
                        </div>
                    </div>

                    <!-- Entry Procs (Mock) -->
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="flex items-center gap-2 text-gray-400">
                                <span class="w-2 h-2 rounded-full bg-yellow-500"></span> Entry Procs
                            </span>
                            <span class="font-mono text-yellow-500">0%</span>
                        </div>
                        <div class="w-full bg-white/5 rounded-full h-1.5">
                            <div class="bg-yellow-500 h-1.5 rounded-full transition-all duration-500 w-0"></div>
                        </div>
                    </div>

                    <!-- Processes (Mock) -->
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="flex items-center gap-2 text-gray-400">
                                <span class="w-2 h-2 rounded-full bg-pink-500"></span> Processes
                            </span>
                            <span class="font-mono text-pink-500">0%</span>
                        </div>
                        <div class="w-full bg-white/5 rounded-full h-1.5">
                            <div class="bg-pink-500 h-1.5 rounded-full transition-all duration-500 w-0"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Middle Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Database Systems -->
        <div class="lg:col-span-2 bg-dark-card rounded-xl border border-white/5 shadow-xl overflow-hidden relative group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-purple to-brand-blue opacity-50 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-1 h-6 bg-brand-purple rounded-full"></div>
                    <h2 class="text-lg font-bold text-white tracking-wide uppercase">Database Systems</h2>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <a href="{{ route('databases.global') }}" class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-purple/30 transition-all group/item">
                        <div class="w-12 h-12 rounded-full bg-brand-blue/10 flex items-center justify-center text-brand-blue group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-database text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">MySQL Databases</span>
                    </a>

                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-purple/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-brand-cyan/10 flex items-center justify-center text-brand-cyan group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-magic text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">MySQL Wizard</span>
                    </div>

                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-purple/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-orange-500/10 flex items-center justify-center text-orange-500 group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-table text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">phpMyAdmin</span>
                    </div>

                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-purple/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-gray-500/10 flex items-center justify-center text-gray-400 group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-network-wired text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">Remote MySQL</span>
                    </div>

                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-purple/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-blue-700/10 flex items-center justify-center text-blue-500 group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-elephant text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">PostgreSQL</span>
                    </div>

                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-purple/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-brand-purple/10 flex items-center justify-center text-brand-purple group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-tools text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">Database Manager</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Server Statistics -->
        <div class="bg-dark-card rounded-xl border border-white/5 shadow-xl overflow-hidden relative group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-cyan to-brand-green opacity-50 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-1 h-6 bg-brand-cyan rounded-full"></div>
                    <h2 class="text-lg font-bold text-white tracking-wide uppercase">Server Statistics</h2>
                </div>

                <div class="space-y-6">
                    <div>
                        <h3 class="text-xs font-bold text-gray-500 uppercase mb-3">Resource Usage</h3>
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-8 h-8 rounded bg-brand-blue/10 flex items-center justify-center text-brand-blue">
                                <i class="fas fa-hdd"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="text-gray-300 font-medium">Disk Usage</span>
                                    <span class="text-gray-400" x-text="formatBytes(ram.used) + ' / ' + formatBytes(ram.total)">0 MB / 0 MB</span>
                                </div>
                                <div class="w-full bg-white/5 rounded-full h-1.5">
                                    <div class="bg-brand-blue h-1.5 rounded-full transition-all duration-500" :style="'width: ' + disk + '%'"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between py-3 border-b border-white/5">
                            <div class="flex items-center gap-3">
                                <span class="w-2 h-2 rounded-full bg-brand-green shadow-[0_0_5px_rgba(16,185,129,0.5)]"></span>
                                <span class="text-sm text-gray-300">Active Domains</span>
                            </div>
                            <span class="font-mono text-white" x-text="tenants + '/10'">0/10</span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-white/5">
                            <div class="flex items-center gap-3">
                                <span class="w-2 h-2 rounded-full bg-brand-green shadow-[0_0_5px_rgba(16,185,129,0.5)]"></span>
                                <span class="text-sm text-gray-300">Active Databases</span>
                            </div>
                            <span class="font-mono text-white">0/20</span>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <div class="flex items-center gap-3">
                                <span class="w-2 h-2 rounded-full bg-brand-green shadow-[0_0_5px_rgba(16,185,129,0.5)]"></span>
                                <span class="text-sm text-gray-300">System Uptime</span>
                            </div>
                            <span class="font-mono text-white" x-text="uptime">0:00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Recent Activities -->
        <div class="lg:col-span-2 bg-dark-card rounded-xl border border-white/5 shadow-xl overflow-hidden relative">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-6 bg-brand-blue rounded-full"></div>
                        <h2 class="text-lg font-bold text-white tracking-wide uppercase">Recent Activities</h2>
                    </div>
                    <button class="text-xs font-bold text-brand-blue hover:text-white transition-colors uppercase">Explore History</button>
                </div>

                <div class="space-y-1">
                    <div class="flex items-center gap-4 py-3 px-4 bg-white/5 rounded-lg border border-white/5 hover:border-brand-blue/30 transition-colors">
                        <span class="font-mono text-xs text-brand-cyan">10:49:59</span>
                        <div class="flex-1">
                            <span class="text-sm text-gray-300">System Update to v1.0.4</span>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-brand-green/10 text-brand-green text-[10px] font-bold border border-brand-green/20">COMPLETED</span>
                    </div>
                    <div class="flex items-center gap-4 py-3 px-4 rounded-lg hover:bg-white/5 transition-colors">
                        <span class="font-mono text-xs text-gray-500">10:42:15</span>
                        <div class="flex-1">
                            <span class="text-sm text-gray-400">Database backup created automatically</span>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-brand-green/10 text-brand-green text-[10px] font-bold border border-brand-green/20">COMPLETED</span>
                    </div>
                    <div class="flex items-center gap-4 py-3 px-4 rounded-lg hover:bg-white/5 transition-colors">
                        <span class="font-mono text-xs text-gray-500">08:12:42</span>
                        <div class="flex-1">
                            <span class="text-sm text-gray-400">Firewall rules updated</span>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-brand-green/10 text-brand-green text-[10px] font-bold border border-brand-green/20">COMPLETED</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Services -->
        <div class="bg-dark-card rounded-xl border border-white/5 shadow-xl overflow-hidden relative">
            <div class="p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-1 h-6 bg-brand-green rounded-full"></div>
                    <h2 class="text-lg font-bold text-white tracking-wide uppercase">System Services</h2>
                </div>

                <div class="grid grid-cols-2 gap-3" x-show="services.length > 0">
                    <template x-for="service in services" :key="service.name">
                        <div class="flex items-center justify-between p-2 rounded bg-white/5">
                            <span class="text-xs font-medium text-gray-300 capitalize" x-text="service.name"></span>
                            <span class="w-2 h-2 rounded-full shadow-[0_0_5px_rgba(16,185,129,0.5)]" 
                                  :class="service.status === 'active' ? 'bg-brand-green' : 'bg-red-500'"></span>
                        </div>
                    </template>
                </div>
                <div x-show="services.length === 0" class="text-xs text-gray-500 text-center py-4">
                    Loading services...
                </div>
            </div>
        </div>

    </div>

</div>

<script>
    function dashboardData() {
        return {
            cpu: 0,
            ram: { total: 0, used: 0, percent: 0 },
            disk: 0,
            uptime: '0:00',
            os: 'Loading...',
            public_ip: 'Loading...',
            tenants: 0,

            initDashboard() {
                this.fetchStats();
                setInterval(() => this.fetchStats(), 3000); // Poll every 3s
            },

            formatBytes(mb) {
                if (!mb || mb === 0) return '0 B';
                const k = 1024;
                const sizes = ['MB', 'GB', 'TB'];
                const i = Math.floor(Math.log(mb) / Math.log(k));
                return parseFloat((mb / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            },

            fetchStats() {
                fetch('{{ route('dashboard.stats') }}')
                    .then(response => response.json())
                    .then(data => {
                        this.cpu = data.cpu;
                        this.ram = data.ram;
                        this.disk = data.disk;
                        this.uptime = data.uptime;
                        this.os = data.os;
                        this.tenants = data.tenants;
                    })
                    .catch(err => console.error('Stats error:', err));
            }
        }
    }
</script>
@endsection