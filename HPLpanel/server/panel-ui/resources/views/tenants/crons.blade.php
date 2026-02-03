@extends('layouts.app')

@section('title', 'Cron Jobs - ' . $tenant->domain)
@section('header', 'Scheduled Tasks')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Add Cron Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="font-bold text-slate-800 mb-4">Add Cron Job</h3>
            <form method="POST" action="{{ route('crons.store', $tenant) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Common Settings</label>
                    <select class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm" onchange="updateSchedule(this.value)">
                        <option value="">-- Select --</option>
                        <option value="* * * * *">Every Minute</option>
                        <option value="0 * * * *">Hourly</option>
                        <option value="0 0 * * *">Daily</option>
                        <option value="0 0 * * 0">Weekly</option>
                        <option value="0 0 1 * *">Monthly</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Schedule</label>
                    <input type="text" name="schedule" id="scheduleInput" placeholder="* * * * *" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm font-mono" required>
                    <p class="text-xs text-slate-500 mt-1">Format: min hour day month weekday</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Command</label>
                    <input type="text" name="command" placeholder="php /home/{{ $tenant->username }}/artisan schedule:run" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm font-mono" required>
                </div>
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                    Add Task
                </button>
            </form>
        </div>
    </div>

    <!-- Cron List -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-semibold text-slate-800">Active Tasks</h3>
            </div>
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Schedule</th>
                        <th class="px-6 py-3">Command</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($crons as $cron)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-3 font-mono text-slate-900 font-bold bg-slate-50/50 w-32 text-center">{{ $cron['schedule'] }}</td>
                        <td class="px-6 py-3 font-mono text-xs break-all">{{ $cron['command'] }}</td>
                        <td class="px-6 py-3 text-right">
                            <button class="text-red-500 hover:text-red-700 transition-colors" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-12 text-center text-slate-400">
                            No cron jobs found for this site.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function updateSchedule(val) {
        if(val) document.getElementById('scheduleInput').value = val;
    }
</script>
@endsection
