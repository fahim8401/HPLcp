@extends('layouts.app')

@section('title', 'Backups')
@section('header', 'Backups')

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
        <h3 class="text-white font-semibold mb-4">Create Backup</h3>
        <form action="{{ route('backups.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Backup Name</label>
                <input type="text" name="name" placeholder="optional label" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Source Path</label>
                <input type="text" name="path" placeholder="/HPLpanel/storage/mock_fs/admin" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue">
            </div>
            <div class="md:col-span-3">
                <button type="submit" class="bg-gradient-to-r from-brand-blue to-brand-cyan text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                    Create Backup
                </button>
            </div>
        </form>
    </div>

    <div class="bg-dark-card rounded-xl border border-white/5 overflow-hidden shadow-xl">
        <div class="p-4 border-b border-white/5 flex items-center justify-between">
            <h3 class="text-white font-semibold">Backups</h3>
            <span class="text-xs text-gray-500">{{ count($backups ?? []) }} items</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/5 text-gray-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="p-4">Name</th>
                        <th class="p-4">Size</th>
                        <th class="p-4">Created</th>
                        <th class="p-4">Path</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($backups as $backup)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="p-4 text-white font-medium">{{ $backup['name'] ?? '-' }}</td>
                            <td class="p-4 text-gray-400">{{ $backup['size'] ?? '-' }}</td>
                            <td class="p-4 text-gray-400">{{ $backup['created_at'] ?? '-' }}</td>
                            <td class="p-4 text-gray-500 font-mono text-xs">{{ $backup['path'] ?? '-' }}</td>
                            <td class="p-4 text-right">
                                <form action="{{ route('backups.destroy', $backup['name'] ?? '') }}" method="POST" onsubmit="return confirm('Delete backup {{ $backup['name'] ?? '' }}?')">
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
                            <td colspan="5" class="p-8 text-center text-gray-500">
                                No backups found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
