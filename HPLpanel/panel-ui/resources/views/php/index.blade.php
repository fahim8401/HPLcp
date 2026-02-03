@extends('layouts.app')

@section('title', 'PHP Settings')
@section('header', 'PHP Settings')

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

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-dark-card p-6 rounded-xl border border-white/5 shadow-xl">
            <h3 class="text-white font-semibold mb-4">Install PHP Version</h3>
            <form action="{{ route('php.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                <input type="hidden" name="type" value="version">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Version</label>
                    <input type="text" name="version" placeholder="8.2" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
                </div>
                <button type="submit" class="bg-gradient-to-r from-brand-blue to-brand-cyan text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                    Install Version
                </button>
            </form>
        </div>

        <div class="bg-dark-card p-6 rounded-xl border border-white/5 shadow-xl">
            <h3 class="text-white font-semibold mb-4">Manage Extensions</h3>
            <form action="{{ route('php.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <input type="hidden" name="type" value="extension">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Version</label>
                    <input type="text" name="version" placeholder="8.2" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Extension</label>
                    <input type="text" name="extension" placeholder="redis" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Action</label>
                    <select name="action" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue">
                        <option value="install">Install</option>
                        <option value="uninstall">Uninstall</option>
                    </select>
                </div>
                <div class="md:col-span-3">
                    <button type="submit" class="bg-gradient-to-r from-brand-blue to-brand-cyan text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                        Apply Extension
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-dark-card rounded-xl border border-white/5 overflow-hidden shadow-xl">
            <div class="p-4 border-b border-white/5">
                <h3 class="text-white font-semibold">Installed PHP Versions</h3>
            </div>
            <div class="p-4 space-y-3">
                @forelse($versions as $version)
                    <div class="flex items-center justify-between bg-dark-bg/60 border border-white/5 rounded-lg px-4 py-3">
                        <div class="text-white">{{ $version['version'] ?? '-' }}</div>
                        <div class="text-xs text-gray-500">{{ $version['path'] ?? '-' }}</div>
                    </div>
                @empty
                    <div class="text-gray-500">No PHP versions found.</div>
                @endforelse
            </div>
        </div>

        <div class="bg-dark-card rounded-xl border border-white/5 overflow-hidden shadow-xl">
            <div class="p-4 border-b border-white/5">
                <h3 class="text-white font-semibold">Installed Extensions</h3>
            </div>
            <div class="p-4 space-y-2">
                @forelse($extensions as $ext)
                    <div class="flex items-center justify-between bg-dark-bg/60 border border-white/5 rounded-lg px-4 py-2">
                        <div class="text-white text-sm">{{ $ext['name'] ?? '-' }}</div>
                        <span class="text-xs text-brand-green">{{ $ext['status'] ?? 'enabled' }}</span>
                    </div>
                @empty
                    <div class="text-gray-500">No extensions found.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
