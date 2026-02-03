@extends('layouts.app')

@section('title', 'API Manager')
@section('header', 'API Manager')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="bg-brand-green/10 border border-brand-green/20 text-brand-green px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    @if(session('token'))
        <div class="bg-brand-blue/10 border border-brand-blue/20 text-brand-blue px-4 py-3 rounded-lg">
            <div class="text-xs uppercase tracking-wider opacity-70 mb-1">New API Token</div>
            <div class="font-mono text-white break-all">{{ session('token') }}</div>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-400/10 border border-red-400/20 text-red-400 px-4 py-3 rounded-lg">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-dark-card p-6 rounded-xl border border-white/5 shadow-xl">
        <h3 class="text-white font-semibold mb-4">Create API Token</h3>
        <form action="{{ route('api.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Token Name</label>
                <input type="text" name="name" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Abilities</label>
                <input type="text" name="abilities" placeholder="comma separated, leave blank for full access" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue">
            </div>
            <div class="md:col-span-3">
                <button type="submit" class="bg-gradient-to-r from-brand-blue to-brand-cyan text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                    Generate Token
                </button>
            </div>
        </form>
    </div>

    <div class="bg-dark-card rounded-xl border border-white/5 overflow-hidden shadow-xl">
        <div class="p-4 border-b border-white/5">
            <h3 class="text-white font-semibold">Active Tokens</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/5 text-gray-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="p-4">Name</th>
                        <th class="p-4">Abilities</th>
                        <th class="p-4">Last Used</th>
                        <th class="p-4">Created</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($tokens as $token)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="p-4 text-white font-medium">{{ $token->name }}</td>
                            <td class="p-4 text-gray-400">
                                {{ $token->abilities ? implode(', ', $token->abilities) : 'full access' }}
                            </td>
                            <td class="p-4 text-gray-400">{{ $token->last_used_at ?? 'never' }}</td>
                            <td class="p-4 text-gray-400">{{ $token->created_at }}</td>
                            <td class="p-4 text-right">
                                <form action="{{ route('api.destroy', $token->id) }}" method="POST" onsubmit="return confirm('Revoke token {{ $token->name }}?')">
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
                                No API tokens created.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
