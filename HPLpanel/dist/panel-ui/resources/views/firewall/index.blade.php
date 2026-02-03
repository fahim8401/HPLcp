@extends('layouts.app')

@section('title', 'Firewall')
@section('header', 'Security & Firewall')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Status & Quick Actions -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="font-bold text-slate-800 mb-4">Firewall Status</h3>
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xl">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <div class="text-lg font-bold text-slate-800">Active</div>
                    <div class="text-sm text-slate-500">UFW is running</div>
                </div>
                <div class="ml-auto">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" value="" class="sr-only peer" checked>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                    </label>
                </div>
            </div>
            <p class="text-xs text-slate-400">Last updated: Just now</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="font-bold text-slate-800 mb-4">Add Rule</h3>
            <form method="POST" action="{{ route('firewall.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Port</label>
                    <input type="number" name="port" placeholder="e.g., 8080" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Protocol</label>
                        <select name="proto" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="tcp">TCP</option>
                            <option value="udp">UDP</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Action</label>
                        <select name="action" class="w-full rounded-lg border-slate-200 focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="allow">ALLOW</option>
                            <option value="deny">DENY</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                    Add Rule
                </button>
            </form>
        </div>
    </div>

    <!-- Rules Table -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-semibold text-slate-800">Active Rules</h3>
            </div>
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Port/Protocol</th>
                        <th class="px-6 py-3">Action</th>
                        <th class="px-6 py-3">From</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rules as $rule)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-3 font-mono text-slate-900">{{ $rule['port'] }}/{{ $rule['proto'] }}</td>
                        <td class="px-6 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold {{ $rule['action'] == 'ALLOW' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ strtoupper($rule['action']) }}
                            </span>
                        </td>
                        <td class="px-6 py-3">{{ $rule['from'] }}</td>
                        <td class="px-6 py-3 text-right">
                            <button class="text-red-500 hover:text-red-700 transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                            No firewall rules found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
