@extends('layouts.app')

@section('title', 'Domains')
@section('header', 'Domains')

@section('content')
<div class="space-y-6">

    <!-- Toolbar -->
    <div class="flex justify-between items-center">
        <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold leading-7 text-white sm:text-3xl sm:truncate">
                Domain Management
            </h2>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4">
            <a href="{{ route('domains.create') }}" class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-[0_0_15px_rgba(6,182,212,0.3)] text-sm font-bold text-white bg-gradient-to-r from-brand-cyan to-brand-blue hover:from-brand-cyan/90 hover:to-brand-blue/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-cyan transition-all transform hover:-translate-y-0.5">
                <i class="fas fa-plus mr-2"></i> Add Domain
            </a>
        </div>
    </div>

    <!-- Domains Table -->
    <div class="flex flex-col">
        <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                <div class="shadow-xl overflow-hidden border border-white/5 sm:rounded-xl bg-dark-card">
                    <table class="min-w-full divide-y divide-white/5">
                        <thead class="bg-white/5 text-gray-400 font-medium uppercase tracking-wider text-xs">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left">
                                    Domain
                                </th>
                                <th scope="col" class="px-6 py-4 text-left">
                                    Mode
                                </th>
                                <th scope="col" class="px-6 py-4 text-left">
                                    Status
                                </th>
                                <th scope="col" class="px-6 py-4 text-left">
                                    Website Binding
                                </th>
                                <th scope="col" class="relative px-6 py-4">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @forelse($domains as $domain)
                            <tr class="hover:bg-white/5 transition-colors group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 flex items-center justify-center bg-brand-blue/10 rounded-full text-brand-blue">
                                            <i class="fas fa-globe"></i>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-bold text-white">{{ $domain['name'] }}</div>
                                            <div class="text-xs text-gray-500">TTL: {{ $domain['ttl'] ?? '3600' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ ($domain['mode'] ?? 'master') === 'master' ? 'bg-brand-purple/10 text-brand-purple border border-brand-purple/20' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($domain['mode'] ?? 'master') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ ($domain['status'] ?? 'active') === 'active' ? 'bg-brand-green/10 text-brand-green border border-brand-green/20' : 'bg-red-100 text-red-800' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-brand-green animate-pulse mr-1.5 mt-1.5"></span>
                                        {{ ucfirst($domain['status'] ?? 'active') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                    {{ $domain['website_id'] ? 'Bound' : 'Unbound' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end gap-3 opacity-50 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('domains.show', $domain['id']) }}" class="text-brand-cyan hover:text-white transition-colors">Edit Zone</a>
                                        <form action="{{ route('domains.destroy', $domain['id']) }}" method="POST" class="inline" onsubmit="return confirm('Delete domain?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-400 transition-colors">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="fas fa-network-wired text-4xl mb-3 opacity-20"></i>
                                        <p>No domains found. Add one to get started.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
