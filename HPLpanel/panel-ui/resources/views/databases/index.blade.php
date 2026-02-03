@extends('layouts.app')

@section('title', 'Databases')
@section('header', 'Databases')

@section('content')
<div x-data="{ 
    activeTab: 'overview',
    addModalOpen: false, 
    backupModalOpen: false, 
    restoreModalOpen: false,
    selectedDb: ''
}" class="space-y-6">

    <!-- Tabs -->
    <div class="border-b border-white/5">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button @click="activeTab = 'overview'" 
                :class="activeTab === 'overview' ? 'border-brand-cyan text-brand-cyan' : 'border-transparent text-gray-400 hover:text-white hover:border-gray-300'" 
                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                Overview
            </button>
            <button @click="activeTab = 'databases'" 
                :class="activeTab === 'databases' ? 'border-brand-cyan text-brand-cyan' : 'border-transparent text-gray-400 hover:text-white hover:border-gray-300'" 
                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                Databases
            </button>
            <button @click="activeTab = 'performance'" 
                :class="activeTab === 'performance' ? 'border-brand-cyan text-brand-cyan' : 'border-transparent text-gray-400 hover:text-white hover:border-gray-300'" 
                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors">
                Performance
            </button>
        </nav>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="bg-brand-green/10 border border-brand-green/20 text-brand-green px-4 py-3 rounded-lg relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-400/10 border border-red-400/20 text-red-400 px-4 py-3 rounded-lg relative" role="alert">
            <span class="block sm:inline">{{ $errors->first() }}</span>
        </div>
    @endif

    <!-- Overview Tab -->
    <div x-show="activeTab === 'overview'" style="display: none;">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Status Card -->
            <div class="bg-dark-card overflow-hidden shadow-xl rounded-xl border border-white/5 relative group">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-blue to-brand-cyan opacity-50 group-hover:opacity-100 transition-opacity"></div>
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-server text-brand-blue text-2xl drop-shadow-[0_0_5px_rgba(59,130,246,0.5)]"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-400 truncate uppercase tracking-wider">Status</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-bold text-white">{{ $stats['status'] ?? 'Unknown' }}</div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-white/5 px-5 py-3 border-t border-white/5">
                    <div class="text-xs text-gray-400">
                        Version: <span class="text-white">{{ $stats['version'] ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- QPS Card -->
            <div class="bg-dark-card overflow-hidden shadow-xl rounded-xl border border-white/5 relative group">
                 <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-yellow-400 to-orange-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-bolt text-yellow-500 text-2xl drop-shadow-[0_0_5px_rgba(234,179,8,0.5)]"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-400 truncate uppercase tracking-wider">QPS / Slow</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-bold text-white">{{ $stats['qps'] ?? 0 }}</div>
                                    <span class="ml-2 text-xs text-gray-500">({{ $stats['slow_queries'] ?? 0 }} slow)</span>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-white/5 px-5 py-3 border-t border-white/5">
                    <div class="text-xs text-gray-400">
                        Uptime: <span class="text-white">{{ $stats['uptime'] ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Connections Card -->
            <div class="bg-dark-card overflow-hidden shadow-xl rounded-xl border border-white/5 relative group">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-green to-emerald-600 opacity-50 group-hover:opacity-100 transition-opacity"></div>
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-users text-brand-green text-2xl drop-shadow-[0_0_5px_rgba(16,185,129,0.5)]"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-400 truncate uppercase tracking-wider">Connections</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-bold text-white">{{ $stats['connections'] ?? 0 }}</div>
                                    <span class="ml-2 text-xs text-gray-500">active</span>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-white/5 px-5 py-3 border-t border-white/5">
                    <div class="text-xs text-gray-400">
                        Max Allowed: <span class="text-white">{{ $stats['max_connections'] ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Traffic Card -->
            <div class="bg-dark-card overflow-hidden shadow-xl rounded-xl border border-white/5 relative group">
                 <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-purple to-pink-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exchange-alt text-brand-purple text-2xl drop-shadow-[0_0_5px_rgba(139,92,246,0.5)]"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-400 truncate uppercase tracking-wider">Traffic</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-lg font-bold text-white">{{ $stats['bytes_sent'] ?? '0 B' }}</div>
                                    <span class="ml-1 text-xs text-gray-500">out</span>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-white/5 px-5 py-3 border-t border-white/5">
                    <div class="text-xs text-gray-400">
                        In: <span class="text-white">{{ $stats['bytes_received'] ?? '0 B' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Databases Tab -->
    <div x-show="activeTab === 'databases'" style="display: none;" class="space-y-4">
        <!-- Actions -->
        <div class="flex justify-between">
            <button @click="addModalOpen = true" class="bg-gradient-to-r from-brand-green to-emerald-600 hover:from-brand-green/90 hover:to-emerald-600/90 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-[0_0_15px_rgba(16,185,129,0.3)] transition-all transform hover:-translate-y-0.5">
                <i class="fas fa-plus mr-2"></i> Add Database
            </button>
             <button class="bg-white/5 hover:bg-white/10 text-gray-300 border border-white/10 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                <i class="fas fa-key mr-2"></i> Root Password
            </button>
        </div>

        <!-- Table -->
        <div class="bg-dark-card rounded-xl border border-white/5 overflow-hidden shadow-xl">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/5 border-b border-white/5 text-gray-400 font-medium uppercase tracking-wider text-xs">
                    <tr>
                        <th class="p-4">Database Name</th>
                        <th class="p-4">Username</th>
                        <th class="p-4">Password</th>
                        <th class="p-4">Size</th>
                        <th class="p-4">Access</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($databases as $db)
                    <tr class="hover:bg-white/5 transition-colors group">
                        <td class="p-4 font-bold text-white">{{ $db['name'] }}</td>
                        <td class="p-4 text-gray-300">{{ $db['username'] }}</td>
                        <td class="p-4 font-mono text-xs text-gray-400">
                            <span class="bg-white/5 px-2 py-1 rounded border border-white/10">{{ $db['password'] }}</span>
                        </td>
                        <td class="p-4 text-gray-400">{{ $db['size'] ?? '-' }}</td>
                        <td class="p-4">
                            <span class="px-2 py-0.5 rounded text-xs border border-green-500/20 text-green-500 bg-green-500/10">Localhost</span>
                        </td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end gap-3 opacity-50 group-hover:opacity-100 transition-opacity">
                                <button class="text-brand-blue hover:text-white transition-colors" title="Manage (phpMyAdmin)"><i class="fas fa-external-link-alt"></i></button>
                                <button class="text-yellow-500 hover:text-white transition-colors" title="Change Password"><i class="fas fa-key"></i></button>
                                <button class="text-brand-cyan hover:text-white transition-colors" title="Backup"><i class="fas fa-cloud-download-alt"></i></button>
                                <form action="{{ route('databases.destroy') }}" method="POST" class="inline" onsubmit="return confirm('Delete database {{ $db['name'] }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="name" value="{{ $db['name'] }}">
                                    <button type="submit" class="text-red-500 hover:text-red-400 transition-colors" title="Delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-database text-4xl mb-3 opacity-20"></i>
                                <p>No databases found.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Performance Tab (Placeholder) -->
    <div x-show="activeTab === 'performance'" style="display: none;" class="text-center py-10 text-gray-500">
        <i class="fas fa-chart-line text-4xl mb-4 opacity-20"></i>
        <p>Performance metrics charts coming soon.</p>
    </div>

</div>
@endsection
