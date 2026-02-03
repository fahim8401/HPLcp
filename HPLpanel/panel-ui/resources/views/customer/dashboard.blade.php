@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('subheader', 'Manage your hosting environment.')

@section('content')
<div class="space-y-6">

    <!-- Top Row: File & Resources -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- File & Resources -->
        <div class="lg:col-span-2 bg-dark-card rounded-xl border border-white/5 shadow-xl overflow-hidden relative group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-cyan to-brand-blue opacity-50 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-1 h-6 bg-brand-cyan rounded-full"></div>
                    <h2 class="text-lg font-bold text-white tracking-wide uppercase">File & Resources</h2>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <!-- File Manager -->
                    <a href="{{ route('filemanager.index') }}" class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item">
                        <div class="w-12 h-12 rounded-full bg-brand-blue/10 flex items-center justify-center text-brand-blue group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-folder-open text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">File Manager</span>
                    </a>

                    <!-- Disk Usage -->
                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-brand-cyan/10 flex items-center justify-center text-brand-cyan group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-chart-pie text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">Disk Usage</span>
                    </div>

                    <!-- Backup Master -->
                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-white group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-save text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">Backup Master</span>
                    </div>

                    <!-- FTP Accounts -->
                    <a href="{{ route('ftp.index') }}" class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item">
                        <div class="w-12 h-12 rounded-full bg-brand-purple/10 flex items-center justify-center text-brand-purple group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-user-friends text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">FTP Accounts</span>
                    </a>

                    <!-- Git Control -->
                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-red-500/10 flex items-center justify-center text-red-500 group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fab fa-git-alt text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">Git Control</span>
                    </div>

                    <!-- Inode Monitor -->
                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-gray-500/10 flex items-center justify-center text-gray-400 group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-microchip text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">Inode Monitor</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resource Insights (Sidebar Widget) -->
        <div class="bg-dark-card rounded-xl border border-white/5 shadow-xl overflow-hidden relative group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-green to-emerald-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-6 bg-brand-green rounded-full"></div>
                        <h2 class="text-lg font-bold text-white tracking-wide uppercase">Resource Insights</h2>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-brand-green/10 text-brand-green border border-brand-green/20 text-[10px] font-bold uppercase animate-pulse">Live</span>
                </div>

                <div class="space-y-6">
                    <!-- CPU -->
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="flex items-center gap-2 text-gray-400">
                                <span class="w-2 h-2 rounded-full bg-brand-blue"></span> CPU
                            </span>
                            <span class="font-mono text-brand-blue">0%</span>
                        </div>
                        <div class="w-full bg-white/5 rounded-full h-1.5">
                            <div class="bg-brand-blue h-1.5 rounded-full w-0 transition-all duration-500"></div>
                        </div>
                    </div>

                    <!-- RAM -->
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="flex items-center gap-2 text-gray-400">
                                <span class="w-2 h-2 rounded-full bg-brand-green"></span> RAM
                            </span>
                            <span class="font-mono text-brand-green">0%</span>
                        </div>
                        <div class="w-full bg-white/5 rounded-full h-1.5">
                            <div class="bg-brand-green h-1.5 rounded-full w-0 transition-all duration-500"></div>
                        </div>
                    </div>

                    <!-- Entry Procs -->
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="flex items-center gap-2 text-gray-400">
                                <span class="w-2 h-2 rounded-full bg-yellow-500"></span> Entry Procs
                            </span>
                            <span class="font-mono text-yellow-500">0%</span>
                        </div>
                        <div class="w-full bg-white/5 rounded-full h-1.5">
                            <div class="bg-yellow-500 h-1.5 rounded-full w-0 transition-all duration-500"></div>
                        </div>
                    </div>

                    <!-- Processes -->
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="flex items-center gap-2 text-gray-400">
                                <span class="w-2 h-2 rounded-full bg-brand-cyan"></span> Processes
                            </span>
                            <span class="font-mono text-brand-cyan">0%</span>
                        </div>
                        <div class="w-full bg-white/5 rounded-full h-1.5">
                            <div class="bg-brand-cyan h-1.5 rounded-full w-0 transition-all duration-500"></div>
                        </div>
                    </div>

                    <!-- Disk -->
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="flex items-center gap-2 text-gray-400">
                                <span class="w-2 h-2 rounded-full bg-white"></span> Disk
                            </span>
                            <span class="font-mono text-white">0%</span>
                        </div>
                        <div class="w-full bg-white/5 rounded-full h-1.5">
                            <div class="bg-white h-1.5 rounded-full w-0 transition-all duration-500"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Database Systems & Server Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Database Systems -->
        <div class="lg:col-span-2 bg-dark-card rounded-xl border border-white/5 shadow-xl overflow-hidden relative group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-cyan to-brand-blue opacity-50 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="p-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-1 h-6 bg-brand-cyan rounded-full"></div>
                    <h2 class="text-lg font-bold text-white tracking-wide uppercase">Database Systems</h2>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <!-- MySQL Databases -->
                    <a href="{{ route('databases.global') }}" class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item">
                        <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-white group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-database text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">MySQL Databases</span>
                    </a>

                    <!-- MySQL Wizard -->
                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-white group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-magic text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">MySQL Wizard</span>
                    </div>

                    <!-- phpMyAdmin -->
                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-orange-500/10 flex items-center justify-center text-orange-500 group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-table text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">phpMyAdmin</span>
                    </div>

                    <!-- Remote MySQL -->
                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-white group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-network-wired text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">Remote MySQL</span>
                    </div>

                    <!-- PostgreSQL -->
                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-500 group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-layer-group text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">PostgreSQL</span>
                    </div>

                    <!-- Database Manager -->
                    <div class="flex flex-col items-center justify-center p-4 bg-white/5 hover:bg-white/10 rounded-xl border border-white/5 hover:border-brand-cyan/30 transition-all group/item cursor-pointer">
                        <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-white group-hover/item:scale-110 transition-transform mb-3">
                            <i class="fas fa-tools text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-300 group-hover/item:text-white">Database Manager</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Server Statistics (Sidebar Widget) -->
        <div class="bg-dark-card rounded-xl border border-white/5 shadow-xl overflow-hidden relative group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-blue to-cyan-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-6 bg-brand-blue rounded-full"></div>
                        <h2 class="text-lg font-bold text-white tracking-wide uppercase">Server Statistics</h2>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="text-xs font-bold text-brand-blue uppercase tracking-widest mb-2">Resource Usage</div>
                    
                    <div class="flex items-center justify-between p-3 rounded bg-white/5 border border-white/5">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-hdd text-brand-cyan"></i>
                            <span class="text-sm text-gray-300">Disk Usage</span>
                        </div>
                        <span class="text-sm font-mono text-white">0 MB / 20480 MB</span>
                    </div>

                    <div class="flex items-center justify-between p-3 rounded bg-white/5 border border-white/5">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-globe text-brand-cyan"></i>
                            <span class="text-sm text-gray-300">Active Domains</span>
                        </div>
                        <span class="text-sm font-mono text-white">1 / 10</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
