@extends('layouts.app')

@section('title', 'Terminal')
@section('header', 'Terminal Management')

@section('content')
<div class="space-y-6">

    <!-- Status & Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-dark-card overflow-hidden shadow-xl rounded-xl border border-white/5 p-5 relative group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-green to-emerald-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-brand-green/10 rounded-md p-3">
                    <i class="fas fa-terminal text-brand-green text-xl drop-shadow-[0_0_5px_rgba(16,185,129,0.5)]"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-400 truncate uppercase tracking-wider">Status</dt>
                    <dd class="mt-1 text-2xl font-bold text-white">{{ $status['enabled'] ? 'Enabled' : 'Disabled' }}</dd>
                </div>
            </div>
        </div>

        <div class="bg-dark-card overflow-hidden shadow-xl rounded-xl border border-white/5 p-5 relative group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-blue to-cyan-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-brand-blue/10 rounded-md p-3">
                    <i class="fas fa-users text-brand-blue text-xl drop-shadow-[0_0_5px_rgba(59,130,246,0.5)]"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-400 truncate uppercase tracking-wider">Active Sessions</dt>
                    <dd class="mt-1 text-2xl font-bold text-white">{{ $status['active_sessions'] }} / {{ $status['max_sessions'] }}</dd>
                </div>
            </div>
        </div>

        <div class="bg-dark-card overflow-hidden shadow-xl rounded-xl border border-white/5 p-5 relative group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-purple to-pink-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-brand-purple/10 rounded-md p-3">
                    <i class="fas fa-user-shield text-brand-purple text-xl drop-shadow-[0_0_5px_rgba(139,92,246,0.5)]"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-400 truncate uppercase tracking-wider">Allowed Roles</dt>
                    <dd class="mt-1 text-sm font-bold text-white">
                        {{ implode(', ', $status['allowed_roles']) }}
                    </dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Terminal Window (Mockup for now, actual implementation would use xterm.js) -->
    <div class="bg-black rounded-xl shadow-2xl border border-white/10 overflow-hidden font-mono text-sm relative">
        <!-- Window Controls -->
        <div class="bg-white/5 px-4 py-2 flex items-center justify-between border-b border-white/5">
            <div class="flex gap-2">
                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                <div class="w-3 h-3 rounded-full bg-green-500"></div>
            </div>
            <div class="text-gray-500 text-xs">root@server: ~</div>
            <div class="w-10"></div>
        </div>
        
        <!-- Terminal Content -->
        <div class="p-4 h-96 overflow-y-auto text-gray-300">
            <div class="mb-2">Welcome to BoostonCP Terminal v2.0</div>
            <div class="mb-2">System load: 0.12, 0.08, 0.05</div>
            <div class="mb-4">Type 'help' for a list of commands.</div>
            
            <div class="flex">
                <span class="text-brand-green mr-2">root@server:~#</span>
                <span class="typing-cursor">_</span>
            </div>
        </div>
        
        <!-- Overlay for Start Session -->
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center">
            <form action="{{ route('terminal.create') }}" method="POST">
                @csrf
                <button type="submit" class="bg-brand-green hover:bg-brand-green/90 text-black font-bold px-8 py-4 rounded-xl shadow-[0_0_20px_rgba(16,185,129,0.4)] transition-all transform hover:scale-105 flex items-center gap-3">
                    <i class="fas fa-terminal"></i> Start New Session
                </button>
            </form>
        </div>
    </div>

</div>

<style>
    .typing-cursor {
        animation: blink 1s step-end infinite;
    }
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0; }
    }
</style>
@endsection
