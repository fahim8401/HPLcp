@extends('layouts.app')

@section('title', 'Cron Jobs')
@section('header', 'Cron Jobs')

@section('content')
<div x-data="{ 
    showCreateModal: false, 
    showHistoryModal: false,
    historyLogs: [],
    loadingHistory: false,
    cronType: 'command',
    scheduleType: 'custom',
    scheduleValue: '* * * * *',
    
    presets: {
        'hourly': '0 * * * *',
        'daily': '0 0 * * *',
        'weekly': '0 0 * * 0',
        'monthly': '0 0 1 * *'
    },
    
    updateSchedule() {
        if (this.scheduleType !== 'custom') {
            this.scheduleValue = this.presets[this.scheduleType];
        }
    },
    
    fetchHistory(id) {
        this.loadingHistory = true;
        this.showHistoryModal = true;
        this.historyLogs = [];
        
        fetch(`{{ url('/cron/history') }}?id=${id}`)
            .then(res => res.json())
            .then(data => {
                this.historyLogs = data;
                this.loadingHistory = false;
            })
            .catch(err => {
                console.error(err);
                this.loadingHistory = false;
            });
    }
}" class="space-y-6">

    <!-- Stats -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 mb-6">
        <div class="bg-dark-card overflow-hidden shadow-xl rounded-xl border border-white/5 relative group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-blue to-cyan-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-brand-blue/10 rounded-md p-3">
                        <i class="fas fa-clock text-brand-blue text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-400 truncate uppercase tracking-wider">Total Jobs</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-bold text-white">{{ count($cronJobs) }}</div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-dark-card overflow-hidden shadow-xl rounded-xl border border-white/5 relative group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-green to-emerald-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-brand-green/10 rounded-md p-3">
                        <i class="fas fa-check-circle text-brand-green text-xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-400 truncate uppercase tracking-wider">Active Jobs</dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-bold text-white">{{ collect($cronJobs)->where('status', 'enabled')->count() }}</div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Add Button (Large) -->
        <button @click="showCreateModal = true" class="bg-gradient-to-r from-brand-purple to-indigo-600 hover:from-brand-purple/90 hover:to-indigo-600/90 rounded-xl shadow-xl border border-white/5 p-5 flex items-center justify-center gap-3 text-white transition-all transform hover:-translate-y-1 group">
            <div class="bg-white/20 rounded-full p-2 group-hover:scale-110 transition-transform">
                <i class="fas fa-plus text-xl"></i>
            </div>
            <span class="font-bold text-lg">Create New Job</span>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-dark-card rounded-xl border border-white/5 overflow-hidden shadow-xl">
        <table class="w-full text-left text-sm">
            <thead class="bg-white/5 border-b border-white/5 text-gray-400 font-medium uppercase tracking-wider text-xs">
                <tr>
                    <th class="p-4 w-10"><input type="checkbox" class="rounded border-white/10 bg-white/5 checked:bg-brand-blue focus:ring-0"></th>
                    <th class="p-4">Name</th>
                    <th class="p-4">Schedule</th>
                    <th class="p-4">Next Run</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($cronJobs as $job)
                <tr class="hover:bg-white/5 transition-colors group">
                    <td class="p-4"><input type="checkbox" class="rounded border-white/10 bg-white/5 checked:bg-brand-blue focus:ring-0"></td>
                    <td class="p-4">
                        <div class="font-bold text-white">{{ $job['name'] }}</div>
                        <div class="text-xs text-gray-500 font-mono mt-0.5 truncate max-w-xs" title="{{ $job['command'] }}">{{ $job['command'] }}</div>
                    </td>
                    <td class="p-4">
                        <div class="font-mono text-brand-cyan text-xs bg-brand-cyan/10 px-2 py-1 rounded border border-brand-cyan/20 inline-block">
                            {{ $job['schedule'] }}
                        </div>
                    </td>
                    <td class="p-4 text-gray-400 text-xs">
                        {{ \Carbon\Carbon::parse($job['next_run'] ?? now())->diffForHumans() }}
                    </td>
                    <td class="p-4">
                        @if(($job['status'] ?? 'enabled') === 'enabled')
                            <span class="inline-flex items-center text-brand-green gap-1.5 text-xs font-medium bg-brand-green/10 px-2 py-1 rounded border border-brand-green/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-green animate-pulse"></span> Active
                            </span>
                        @else
                            <span class="inline-flex items-center text-gray-400 gap-1.5 text-xs font-medium bg-white/5 px-2 py-1 rounded border border-white/10">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-500"></span> Paused
                            </span>
                        @endif
                    </td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-3 opacity-50 group-hover:opacity-100 transition-opacity">
                            <form action="{{ route('cron.run') }}" method="POST" class="inline" onsubmit="return confirm('Run this job now?')">
                                @csrf
                                <input type="hidden" name="id" value="{{ $job['id'] }}">
                                <button type="submit" class="text-brand-green hover:text-white transition-colors" title="Run Now"><i class="fas fa-play"></i></button>
                            </form>
                            <form action="{{ route('cron.toggle') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="id" value="{{ $job['id'] }}">
                                <button type="submit" class="text-yellow-500 hover:text-white transition-colors" title="{{ ($job['status'] ?? 'enabled') === 'enabled' ? 'Pause' : 'Resume' }}">
                                    <i class="fas fa-{{ ($job['status'] ?? 'enabled') === 'enabled' ? 'pause' : 'play' }}"></i>
                                </button>
                            </form>
                            <button @click="fetchHistory('{{ $job['id'] }}')" class="text-brand-blue hover:text-white transition-colors" title="History"><i class="fas fa-history"></i></button>
                            <form action="{{ route('cron.destroy') }}" method="POST" class="inline" onsubmit="return confirm('Delete cron job?')">
                                @csrf
                                <input type="hidden" name="id" value="{{ $job['id'] }}">
                                <button type="submit" class="text-red-500 hover:text-red-400 transition-colors" title="Delete"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-clock text-4xl mb-3 opacity-20"></i>
                            <p>No cron jobs configured.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Create Modal -->
    <div x-show="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" style="display: none;">
        <div class="bg-dark-card rounded-xl border border-white/10 shadow-2xl p-6 w-full max-w-lg neon-glow">
            <h3 class="text-lg font-bold text-white mb-4">Create Cron Job</h3>
            <form action="{{ route('cron.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Job Name</label>
                    <input type="text" name="name" class="w-full bg-dark-bg text-white rounded-lg border border-white/10 p-2.5 focus:border-brand-blue focus:ring-1 focus:ring-brand-blue outline-none" required>
                </div>
                
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Schedule</label>
                    <div class="grid grid-cols-2 gap-4 mb-2">
                        <select x-model="scheduleType" @change="updateSchedule" class="bg-dark-bg text-white rounded-lg border border-white/10 p-2.5 focus:border-brand-blue outline-none">
                            <option value="custom">Custom Expression</option>
                            <option value="hourly">Hourly (0 * * * *)</option>
                            <option value="daily">Daily (0 0 * * *)</option>
                            <option value="weekly">Weekly (0 0 * * 0)</option>
                            <option value="monthly">Monthly (0 0 1 * *)</option>
                        </select>
                        <input type="text" name="schedule" x-model="scheduleValue" class="bg-dark-bg text-white rounded-lg border border-white/10 p-2.5 font-mono text-sm focus:border-brand-blue outline-none" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Command</label>
                    <textarea name="command" rows="3" class="w-full bg-dark-bg text-white rounded-lg border border-white/10 p-2.5 font-mono text-sm focus:border-brand-blue outline-none" required></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <button type="button" @click="showCreateModal = false" class="px-4 py-2 text-gray-400 hover:text-white transition-colors">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-brand-blue text-white font-bold rounded-lg hover:bg-brand-blue/90 transition-colors shadow-lg shadow-brand-blue/30">Create Job</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
