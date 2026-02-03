@extends('layouts.app')

@section('title', 'Websites')
@section('header', 'Websites')

@section('content')
<div class="space-y-6">

    <!-- Actions & Toolbar -->
    <div class="flex flex-col md:flex-row justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('website.create') }}" class="bg-gradient-to-r from-brand-green to-emerald-600 hover:from-brand-green/90 hover:to-emerald-600/90 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-[0_0_15px_rgba(16,185,129,0.3)] transition-all transform hover:-translate-y-0.5">
                <i class="fas fa-plus mr-2"></i> Add Site
            </a>
            <button class="bg-white/5 hover:bg-white/10 text-gray-300 border border-white/10 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Default Page
            </button>
            <button class="bg-white/5 hover:bg-white/10 text-gray-300 border border-white/10 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                PHP Version
            </button>
        </div>

        <div class="flex items-center gap-2">
            <div class="relative">
                <input type="text" placeholder="Search domain..." class="bg-dark-bg/50 text-white pl-4 pr-10 py-2 border border-white/10 rounded-lg text-sm focus:outline-none focus:border-brand-cyan/50 focus:ring-1 focus:ring-brand-cyan/50 w-64 placeholder-gray-600">
                <button class="absolute right-3 top-2.5 text-gray-500 hover:text-brand-cyan transition-colors">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-dark-card rounded-xl border border-white/5 overflow-hidden shadow-xl">
        <table class="w-full text-left text-sm">
            <thead class="bg-white/5 border-b border-white/5 text-gray-400 font-medium uppercase tracking-wider text-xs">
                <tr>
                    <th class="p-4 w-10"><input type="checkbox" class="rounded border-white/10 bg-white/5 checked:bg-brand-cyan focus:ring-0"></th>
                    <th class="p-4">Site Name</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">PHP Version</th>
                    <th class="p-4">SSL</th>
                    <th class="p-4">Tenant</th>
                    <th class="p-4 text-right">Operation</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @forelse($websites as $site)
                <tr class="hover:bg-white/5 transition-colors group">
                    <td class="p-4"><input type="checkbox" class="rounded border-white/10 bg-white/5 checked:bg-brand-cyan focus:ring-0"></td>
                    <td class="p-4">
                        <a href="{{ route('website.show', $site['id']) }}" class="font-bold text-white hover:text-brand-cyan transition-colors">{{ $site['domain'] }}</a>
                        @if(!empty($site['aliases']))
                            <div class="text-xs text-gray-500 mt-0.5">{{ count($site['aliases']) }} alias(es)</div>
                        @endif
                    </td>
                    <td class="p-4">
                        @if($site['status'] == 'Enabled')
                            <span class="inline-flex items-center text-brand-green gap-1.5 text-xs font-medium bg-brand-green/10 px-2 py-1 rounded border border-brand-green/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-green animate-pulse"></span> Running
                            </span>
                        @else
                            <span class="inline-flex items-center text-red-400 gap-1.5 text-xs font-medium bg-red-400/10 px-2 py-1 rounded border border-red-400/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span> Stopped
                            </span>
                        @endif
                    </td>
                    <td class="p-4 text-gray-400 font-mono text-xs">{{ $site['php_version'] ?? 'Static' }}</td>
                    <td class="p-4">
                        @if(($site['ssl_status'] ?? 'Disabled') == 'Enabled')
                            <div class="flex flex-col">
                                <span class="text-brand-green text-xs font-medium"><i class="fas fa-lock mr-1"></i> Secure</span>
                                @if(isset($site['ssl_expiry']))
                                    <span class="text-[10px] text-gray-500">{{ \Carbon\Carbon::parse($site['ssl_expiry'])->diffForHumans() }}</span>
                                @endif
                            </div>
                        @else
                            <span class="text-gray-500 text-xs"><i class="fas fa-lock-open mr-1"></i> Not Set</span>
                        @endif
                    </td>
                    <td class="p-4 text-gray-400">{{ $site['tenant'] }}</td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-3 text-xs font-medium opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('website.show', $site['id']) }}" class="text-brand-cyan hover:text-white transition-colors">Config</a>
                            <span class="text-gray-600">|</span>
                            <form action="{{ route('website.destroy', $site['id']) }}" method="POST" class="inline" onsubmit="return confirm('Delete website {{ $site['domain'] }}? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-400 transition-colors">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-globe text-4xl mb-3 opacity-20"></i>
                            <p>No websites found. Create your first one!</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
