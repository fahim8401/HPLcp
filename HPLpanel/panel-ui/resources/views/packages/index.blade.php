@extends('layouts.app')

@section('title', 'Packages')
@section('header', 'Packages')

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

    <div class="bg-dark-card p-6 rounded-xl border border-white/5 shadow-xl">
        <h3 class="text-white font-semibold mb-4">Create Package</h3>
        <form action="{{ route('packages.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-7 gap-4">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Name</label>
                <input type="text" name="name" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">CPU</label>
                <input type="number" name="cpu" min="1" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">RAM (MB)</label>
                <input type="number" name="ram" min="256" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Storage (GB)</label>
                <input type="number" name="storage" min="1" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Websites</label>
                <input type="number" name="websites" min="1" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">DBs</label>
                <input type="number" name="databases" min="0" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Bandwidth (GB)</label>
                <input type="number" name="bandwidth" min="1" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
            </div>
            <div class="md:col-span-7">
                <button type="submit" class="bg-gradient-to-r from-brand-blue to-brand-cyan text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                    Create Package
                </button>
            </div>
        </form>
    </div>

    <div class="bg-dark-card rounded-xl border border-white/5 overflow-hidden shadow-xl">
        <div class="p-4 border-b border-white/5">
            <h3 class="text-white font-semibold">Packages</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/5 text-gray-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="p-4">Name</th>
                        <th class="p-4">CPU</th>
                        <th class="p-4">RAM</th>
                        <th class="p-4">Storage</th>
                        <th class="p-4">Websites</th>
                        <th class="p-4">DBs</th>
                        <th class="p-4">Bandwidth</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($packages as $package)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="p-4 text-white font-medium">{{ $package['name'] ?? '-' }}</td>
                            <td class="p-4 text-gray-400">{{ $package['cpu'] ?? '-' }}</td>
                            <td class="p-4 text-gray-400">{{ $package['ram'] ?? '-' }} MB</td>
                            <td class="p-4 text-gray-400">{{ $package['storage'] ?? '-' }} GB</td>
                            <td class="p-4 text-gray-400">{{ $package['websites'] ?? '-' }}</td>
                            <td class="p-4 text-gray-400">{{ $package['databases'] ?? '-' }}</td>
                            <td class="p-4 text-gray-400">{{ $package['bandwidth'] ?? '-' }} GB</td>
                            <td class="p-4 text-right">
                                <form action="{{ route('packages.destroy', $package['id'] ?? '') }}" method="POST" onsubmit="return confirm('Delete package {{ $package['name'] ?? '' }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition-colors">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-gray-500">
                                No packages found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
