@extends('layouts.app')

@section('title', 'App Store')
@section('header', 'App Store')

@section('content')
<div class="space-y-6">

    <!-- Categories & Search -->
    <div class="flex flex-col md:flex-row justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <button class="px-4 py-2 rounded-lg bg-brand-blue/10 text-brand-blue border border-brand-blue/20 font-medium text-sm">All Apps</button>
            <button class="px-4 py-2 rounded-lg bg-white/5 text-gray-400 border border-white/10 hover:bg-white/10 hover:text-white transition-colors text-sm">Web Server</button>
            <button class="px-4 py-2 rounded-lg bg-white/5 text-gray-400 border border-white/10 hover:bg-white/10 hover:text-white transition-colors text-sm">Database</button>
            <button class="px-4 py-2 rounded-lg bg-white/5 text-gray-400 border border-white/10 hover:bg-white/10 hover:text-white transition-colors text-sm">Tools</button>
        </div>
        <div class="relative">
            <input type="text" placeholder="Search apps..." class="bg-dark-bg/50 text-white pl-4 pr-10 py-2 border border-white/10 rounded-lg text-sm focus:outline-none focus:border-brand-cyan focus:ring-1 focus:ring-brand-cyan w-full md:w-64 placeholder-gray-600">
            <button class="absolute right-3 top-2.5 text-gray-500 hover:text-brand-cyan transition-colors">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>

    <!-- Apps Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        
        <!-- Nginx -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-5 shadow-xl hover:border-brand-cyan/30 transition-all group">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-green-500/10 flex items-center justify-center text-green-500 text-2xl font-bold border border-green-500/20">
                        N
                    </div>
                    <div>
                        <h3 class="font-bold text-white group-hover:text-brand-cyan transition-colors">Nginx</h3>
                        <p class="text-xs text-gray-500">Web Server</p>
                    </div>
                </div>
                <span class="px-2 py-1 rounded text-[10px] font-bold bg-green-500/10 text-green-500 border border-green-500/20">INSTALLED</span>
            </div>
            <p class="text-sm text-gray-400 mb-4 h-10 overflow-hidden line-clamp-2">High performance web server and reverse proxy server.</p>
            <div class="flex items-center justify-between border-t border-white/5 pt-4">
                <span class="text-xs text-gray-500">v1.22.1</span>
                <button class="text-brand-cyan hover:text-white text-sm font-medium transition-colors">Settings</button>
            </div>
        </div>

        <!-- Apache -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-5 shadow-xl hover:border-brand-cyan/30 transition-all group">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-red-500/10 flex items-center justify-center text-red-500 text-2xl font-bold border border-red-500/20">
                        A
                    </div>
                    <div>
                        <h3 class="font-bold text-white group-hover:text-brand-cyan transition-colors">Apache</h3>
                        <p class="text-xs text-gray-500">Web Server</p>
                    </div>
                </div>
                <button class="px-3 py-1 rounded text-xs font-bold bg-white/5 text-gray-400 border border-white/10 hover:bg-brand-blue hover:text-white hover:border-brand-blue transition-colors">INSTALL</button>
            </div>
            <p class="text-sm text-gray-400 mb-4 h-10 overflow-hidden line-clamp-2">The world's most used web server software.</p>
            <div class="flex items-center justify-between border-t border-white/5 pt-4">
                <span class="text-xs text-gray-500">v2.4.54</span>
                <span class="text-xs text-gray-600">Free</span>
            </div>
        </div>

        <!-- MySQL -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-5 shadow-xl hover:border-brand-cyan/30 transition-all group">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-500 text-2xl font-bold border border-blue-500/20">
                        <i class="fas fa-database"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-white group-hover:text-brand-cyan transition-colors">MySQL</h3>
                        <p class="text-xs text-gray-500">Database</p>
                    </div>
                </div>
                <span class="px-2 py-1 rounded text-[10px] font-bold bg-green-500/10 text-green-500 border border-green-500/20">INSTALLED</span>
            </div>
            <p class="text-sm text-gray-400 mb-4 h-10 overflow-hidden line-clamp-2">The world's most popular open source database.</p>
            <div class="flex items-center justify-between border-t border-white/5 pt-4">
                <span class="text-xs text-gray-500">v5.7 / 8.0</span>
                <button class="text-brand-cyan hover:text-white text-sm font-medium transition-colors">Settings</button>
            </div>
        </div>

        <!-- PHP -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-5 shadow-xl hover:border-brand-cyan/30 transition-all group">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-purple-500/10 flex items-center justify-center text-purple-500 text-2xl font-bold border border-purple-500/20">
                        P
                    </div>
                    <div>
                        <h3 class="font-bold text-white group-hover:text-brand-cyan transition-colors">PHP</h3>
                        <p class="text-xs text-gray-500">Language</p>
                    </div>
                </div>
                <span class="px-2 py-1 rounded text-[10px] font-bold bg-green-500/10 text-green-500 border border-green-500/20">INSTALLED</span>
            </div>
            <p class="text-sm text-gray-400 mb-4 h-10 overflow-hidden line-clamp-2">General-purpose scripting language especially suited to web development.</p>
            <div class="flex items-center justify-between border-t border-white/5 pt-4">
                <span class="text-xs text-gray-500">Multi-version</span>
                <button class="text-brand-cyan hover:text-white text-sm font-medium transition-colors">Manage</button>
            </div>
        </div>

        <!-- Redis -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-5 shadow-xl hover:border-brand-cyan/30 transition-all group">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-red-600/10 flex items-center justify-center text-red-600 text-2xl font-bold border border-red-600/20">
                        R
                    </div>
                    <div>
                        <h3 class="font-bold text-white group-hover:text-brand-cyan transition-colors">Redis</h3>
                        <p class="text-xs text-gray-500">Cache</p>
                    </div>
                </div>
                <button class="px-3 py-1 rounded text-xs font-bold bg-white/5 text-gray-400 border border-white/10 hover:bg-brand-blue hover:text-white hover:border-brand-blue transition-colors">INSTALL</button>
            </div>
            <p class="text-sm text-gray-400 mb-4 h-10 overflow-hidden line-clamp-2">In-memory data structure store, used as a database, cache and message broker.</p>
            <div class="flex items-center justify-between border-t border-white/5 pt-4">
                <span class="text-xs text-gray-500">v7.0</span>
                <span class="text-xs text-gray-600">Free</span>
            </div>
        </div>

        <!-- Docker -->
        <div class="bg-dark-card rounded-xl border border-white/5 p-5 shadow-xl hover:border-brand-cyan/30 transition-all group">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-blue-400/10 flex items-center justify-center text-blue-400 text-2xl font-bold border border-blue-400/20">
                        <i class="fab fa-docker"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-white group-hover:text-brand-cyan transition-colors">Docker Manager</h3>
                        <p class="text-xs text-gray-500">Container</p>
                    </div>
                </div>
                <button class="px-3 py-1 rounded text-xs font-bold bg-white/5 text-gray-400 border border-white/10 hover:bg-brand-blue hover:text-white hover:border-brand-blue transition-colors">INSTALL</button>
            </div>
            <p class="text-sm text-gray-400 mb-4 h-10 overflow-hidden line-clamp-2">Manage Docker containers and images easily.</p>
            <div class="flex items-center justify-between border-t border-white/5 pt-4">
                <span class="text-xs text-gray-500">Latest</span>
                <span class="text-xs text-gray-600">Free</span>
            </div>
        </div>

    </div>
</div>
@endsection
