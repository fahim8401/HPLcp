@extends('layouts.app')

@section('title', 'PHP Versions')
@section('header', 'PHP Management')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Install Version -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h3 class="font-bold text-slate-800 mb-4">Install PHP Version</h3>
            <form method="POST" action="{{ route('php.versions.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Version</label>
                    <select name="version" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="8.3">PHP 8.3 (Latest)</option>
                        <option value="8.2">PHP 8.2</option>
                        <option value="8.1">PHP 8.1</option>
                        <option value="8.0">PHP 8.0</option>
                        <option value="7.4">PHP 7.4 (Legacy)</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                    Install
                </button>
            </form>
        </div>
    </div>

    <!-- Version List -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-semibold text-slate-800">Installed Versions</h3>
            </div>
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Version</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Path</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($versions as $v)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-3 font-medium text-slate-900">PHP {{ $v['version'] }}</td>
                        <td class="px-6 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                Installed
                            </span>
                        </td>
                        <td class="px-6 py-3 font-mono text-xs">{{ $v['path'] }}</td>
                        <td class="px-6 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('php.extensions.index', ['version' => $v['version']]) }}" class="text-blue-500 hover:text-blue-700" title="Extensions">
                                    <i class="fas fa-puzzle-piece"></i>
                                </a>
                                <button class="text-slate-400 hover:text-green-600" title="Restart FPM">
                                    <i class="fas fa-sync"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                            No PHP versions managed.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
