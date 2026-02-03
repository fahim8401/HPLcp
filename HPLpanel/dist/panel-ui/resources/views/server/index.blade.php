@extends('layouts.app')

@section('title', 'Server Manager')
@section('header', 'Server Manager')

@section('content')
<div x-data="{ 
    activeTab: 'overview',
    configModalOpen: false,
    updatesModalOpen: false
}" class="space-y-6">

    <!-- Tabs -->
    <div class="border-b border-slate-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button @click="activeTab = 'overview'" :class="activeTab === 'overview' ? 'border-blue-500 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Overview
            </button>
            <button @click="activeTab = 'services'" :class="activeTab === 'services' ? 'border-blue-500 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Service Manager
            </button>
            <button @click="activeTab = 'updates'" :class="activeTab === 'updates' ? 'border-blue-500 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Updates
            </button>
        </nav>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ $errors->first() }}</span>
        </div>
    @endif

    <!-- Overview Tab -->
    <div x-show="activeTab === 'overview'" style="display: none;">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
            <!-- System Info -->
            <div class="bg-white overflow-hidden shadow rounded-lg col-span-1 md:col-span-2 lg:col-span-3">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">System Information</h3>
                </div>
                <div class="px-4 py-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Hostname</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $info['hostname'] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">OS</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $info['os'] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Kernel</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $info['kernel'] ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Uptime</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $info['uptime'] ?? '-' }}</dd>
                    </div>
                </div>
            </div>

            <!-- CPU -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-microchip text-blue-500 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">CPU Usage</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold text-gray-900">{{ number_format($stats['cpu']['usage_percent'] ?? 0, 1) }}%</div>
                                    <span class="ml-2 text-sm text-gray-500">{{ $stats['cpu']['cores'] ?? 1 }} Cores</span>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm text-gray-500">
                        Load: {{ implode(', ', $stats['load'] ?? []) }}
                    </div>
                </div>
            </div>

            <!-- Memory -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-memory text-purple-500 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Memory</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold text-gray-900">
                                        {{ number_format(($stats['memory']['used'] ?? 0) / 1024, 1) }} GB
                                    </div>
                                    <span class="ml-2 text-sm text-gray-500">
                                        / {{ number_format(($stats['memory']['total'] ?? 0) / 1024, 1) }} GB
                                    </span>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="w-full bg-gray-200 rounded-full h-1.5 dark:bg-gray-700">
                        <div class="bg-purple-600 h-1.5 rounded-full" style="width: {{ ($stats['memory']['total'] ?? 0) > 0 ? (($stats['memory']['used'] ?? 0) / $stats['memory']['total']) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Disk -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-hdd text-green-500 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Primary Disk</dt>
                                <dd class="flex items-baseline">
                                    <div class="text-2xl font-semibold text-gray-900">
                                        {{ $stats['disk'][0]['used'] ?? '0' }}
                                    </div>
                                    <span class="ml-2 text-sm text-gray-500">
                                        of {{ $stats['disk'][0]['total'] ?? '0' }}
                                    </span>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm text-gray-500">
                        {{ $stats['disk'][0]['mount'] ?? '/' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Services Tab -->
    <div x-show="activeTab === 'services'" style="display: none;">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-semibold text-slate-800">Managed Services</h3>
                <div class="flex gap-2">
                    <form action="{{ route('server.nginx.test') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors">
                            Test Nginx
                        </button>
                    </form>
                    <form action="{{ route('server.config.rollback') }}" method="POST" onsubmit="return confirm('Rollback to last good config? This will restart services.')">
                        @csrf
                        <button type="submit" class="bg-orange-100 hover:bg-orange-200 text-orange-700 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors">
                            Rollback Config
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3">Service</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Uptime</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($services as $svc)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-3 font-medium text-slate-900">{{ $svc['name'] }}</td>
                            <td class="px-6 py-3">
                                @if($svc['status'] === 'active')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Running
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        {{ ucfirst($svc['status']) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-slate-500">{{ $svc['uptime'] ?? '-' }}</td>
                            <td class="px-6 py-3 text-right">
                                <div class="flex justify-end gap-2">
                                    <form action="{{ route('server.service') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="name" value="{{ $svc['name'] }}">
                                        <input type="hidden" name="action" value="restart">
                                        <button type="submit" class="text-blue-600 hover:text-blue-900 text-xs font-medium uppercase">Restart</button>
                                    </form>
                                    <form action="{{ route('server.service') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="name" value="{{ $svc['name'] }}">
                                        <input type="hidden" name="action" value="reload">
                                        <button type="submit" class="text-gray-600 hover:text-gray-900 text-xs font-medium uppercase">Reload</button>
                                    </form>
                                    @if($svc['status'] === 'active')
                                    <form action="{{ route('server.service') }}" method="POST" class="inline" onsubmit="return confirm('Stop {{ $svc['name'] }}?');">
                                        @csrf
                                        <input type="hidden" name="name" value="{{ $svc['name'] }}">
                                        <input type="hidden" name="action" value="stop">
                                        <button type="submit" class="text-red-600 hover:text-red-900 text-xs font-medium uppercase">Stop</button>
                                    </form>
                                    @else
                                    <form action="{{ route('server.service') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="name" value="{{ $svc['name'] }}">
                                        <input type="hidden" name="action" value="start">
                                        <button type="submit" class="text-green-600 hover:text-green-900 text-xs font-medium uppercase">Start</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                No services found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Updates Tab -->
    <div x-show="activeTab === 'updates'" style="display: none;">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="font-semibold text-slate-800">Pending Updates</h3>
                @if(count($updates) > 0)
                <form action="{{ route('server.updates.apply') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                        Apply All Updates
                    </button>
                </form>
                @endif
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3">Package</th>
                            <th class="px-6 py-3">Current Version</th>
                            <th class="px-6 py-3">New Version</th>
                            <th class="px-6 py-3">Severity</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($updates as $up)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-3 font-medium text-slate-900">{{ $up['package'] }}</td>
                            <td class="px-6 py-3">{{ $up['current'] }}</td>
                            <td class="px-6 py-3 text-green-600 font-medium">{{ $up['new'] }}</td>
                            <td class="px-6 py-3">
                                @if(($up['severity'] ?? '') === 'high')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">High</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Normal</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-check-circle text-green-500 text-4xl mb-3"></i>
                                    <span class="text-lg font-medium text-slate-900">System Up to Date</span>
                                    <span class="text-slate-500">No pending updates found.</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
