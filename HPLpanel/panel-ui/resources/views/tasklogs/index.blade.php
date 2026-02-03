@extends('layouts.app')

@section('title', 'Task Logs')
@section('header', 'Task Logs')

@section('content')
<div class="space-y-6">
    @if($errors->any())
        <div class="bg-red-400/10 border border-red-400/20 text-red-400 px-4 py-3 rounded-lg">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-dark-card rounded-xl border border-white/5 overflow-hidden shadow-xl">
        <div class="p-4 border-b border-white/5 flex items-center justify-between">
            <h3 class="text-white font-semibold">Task Logs</h3>
            <span class="text-xs text-gray-500">{{ count($logs ?? []) }} entries</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/5 text-gray-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Type</th>
                        <th class="p-4">Message</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Created</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($logs as $log)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="p-4 text-gray-400 font-mono text-xs">{{ $log['id'] ?? '-' }}</td>
                            <td class="p-4 text-white">{{ $log['type'] ?? '-' }}</td>
                            <td class="p-4 text-gray-400">{{ $log['message'] ?? '-' }}</td>
                            <td class="p-4 text-gray-400">{{ $log['status'] ?? '-' }}</td>
                            <td class="p-4 text-gray-400">{{ $log['created_at'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">
                                No task logs found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
