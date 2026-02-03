@extends('layouts.app')

@section('title', 'FTP Accounts - ' . $tenant->domain)
@section('header', 'FTP Management')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Add FTP Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="font-bold text-slate-800 mb-4">Create FTP Account</h3>
            <form method="POST" action="{{ route('ftp.store', $tenant) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-slate-300 bg-slate-50 text-slate-500 text-sm">
                            {{ $tenant->username }}_
                        </span>
                        <input type="text" name="username" class="flex-1 rounded-r-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="user" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Directory</label>
                    <input type="text" name="path" value="/public_html" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm font-mono" required>
                </div>
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                    Create Account
                </button>
            </form>
        </div>
    </div>

    <!-- FTP List -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-semibold text-slate-800">FTP Accounts</h3>
            </div>
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Username</th>
                        <th class="px-6 py-3">Path</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($accounts as $account)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-3 font-medium text-slate-900">{{ $account['user'] }}</td>
                        <td class="px-6 py-3 font-mono text-xs text-slate-500">{{ $account['path'] }}</td>
                        <td class="px-6 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Active</span>
                        </td>
                        <td class="px-6 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <button class="text-slate-400 hover:text-blue-600" title="Change Password">
                                    <i class="fas fa-key"></i>
                                </button>
                                <button class="text-slate-400 hover:text-red-600" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                            No FTP accounts found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
