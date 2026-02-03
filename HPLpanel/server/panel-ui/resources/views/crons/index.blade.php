@extends('layouts.app')

@section('title', 'Cron Jobs')
@section('header', 'Scheduled Tasks')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <h3 class="font-semibold text-slate-800">System Cron Jobs</h3>
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Cron Job
        </button>
    </div>
    
    <div class="overflow-x-auto">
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
                    <td class="px-6 py-3 font-mono text-xs bg-slate-50 rounded mx-2">{{ is_array($cron) ? $cron['schedule'] : substr($cron, 0, strpos($cron, ' ')) }}</td>
                    <td class="px-6 py-3 font-mono text-xs">{{ is_array($cron) ? $cron['command'] : substr($cron, strpos($cron, ' ') + 1) }}</td>
                    <td class="px-6 py-3 text-right">
                        <button class="text-slate-400 hover:text-red-600" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-12 text-center text-slate-400">
                        No cron jobs found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
