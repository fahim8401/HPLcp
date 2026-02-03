@extends('layouts.app')

@section('title', '1 Click Install')
@section('header', '1 Click Install')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="bg-brand-green/10 border border-brand-green/20 text-brand-green px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-400/10 border border-red-400/20 text-red-400 px-4 py-3 rounded-lg">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-dark-card p-6 rounded-xl border border-white/5 shadow-xl lg:col-span-1">
            <h3 class="text-white font-semibold mb-4">Install App</h3>
            <form action="{{ route('oneclick.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">App</label>
                    <select name="app" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue">
                        @foreach($apps as $app)
                            <option value="{{ $app['slug'] }}">{{ $app['name'] }} {{ $app['version'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Install Path</label>
                    <input type="text" name="path" placeholder="/HPLpanel/storage/mock_fs/admin/public_html" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-brand-blue to-brand-cyan text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                    Install
                </button>
            </form>
        </div>

        <div class="bg-dark-card p-6 rounded-xl border border-white/5 shadow-xl lg:col-span-2">
            <h3 class="text-white font-semibold mb-4">Catalog</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($apps as $app)
                    <div class="bg-dark-bg/50 border border-white/5 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div class="text-white font-medium">{{ $app['name'] }}</div>
                            <span class="text-xs text-brand-cyan">{{ $app['version'] }}</span>
                        </div>
                        <p class="text-gray-500 text-sm mt-2">{{ $app['description'] }}</p>
                        <div class="text-xs text-gray-600 mt-2">Slug: {{ $app['slug'] }}</div>
                    </div>
                @empty
                    <div class="text-gray-500">No apps available.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="bg-dark-card rounded-xl border border-white/5 overflow-hidden shadow-xl">
        <div class="p-4 border-b border-white/5">
            <h3 class="text-white font-semibold">Recent Installs</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/5 text-gray-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">App</th>
                        <th class="p-4">Path</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Created</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($installs as $install)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="p-4 text-gray-400 font-mono text-xs">{{ $install['id'] ?? '-' }}</td>
                            <td class="p-4 text-white">{{ $install['app'] ?? '-' }}</td>
                            <td class="p-4 text-gray-400 font-mono text-xs">{{ $install['path'] ?? '-' }}</td>
                            <td class="p-4 text-gray-400">{{ $install['status'] ?? '-' }}</td>
                            <td class="p-4 text-gray-400">{{ $install['created_at'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500">
                                No installs yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
