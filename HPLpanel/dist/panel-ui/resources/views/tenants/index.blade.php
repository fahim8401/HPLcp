@extends('layouts.app')

@section('title', 'Websites')
@section('header', 'Websites')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <h3 class="font-semibold text-slate-800">Website List</h3>
        <a href="{{ route('tenants.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Site
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3">Domain</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Type</th>
                    <th class="px-6 py-3">Package</th>
                    <th class="px-6 py-3">Created</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($tenants as $tenant)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-6 py-3 font-medium text-slate-900">
                        <div class="flex items-center gap-2">
                            <img src="https://www.google.com/s2/favicons?domain={{ $tenant->domain }}" class="w-4 h-4" alt="">
                            <a href="http://{{ $tenant->domain }}" target="_blank" class="hover:text-blue-600">{{ $tenant->domain }}</a>
                        </div>
                    </td>
                    <td class="px-6 py-3">
                        @if($tenant->status === 'active')
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5"></span> Active
                            </span>
                        @elseif($tenant->status === 'creating')
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                <span class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-1.5 animate-pulse"></span> Creating
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                {{ ucfirst($tenant->status) }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-3">
                        <span class="uppercase text-xs font-bold tracking-wider text-slate-500">{{ $tenant->config['type'] ?? 'PHP' }}</span>
                    </td>
                    <td class="px-6 py-3">
                        <span class="px-2 py-1 bg-slate-100 rounded text-xs text-slate-600">{{ ucfirst($tenant->package) }}</span>
                    </td>
                    <td class="px-6 py-3 text-slate-500 text-xs">
                        {{ $tenant->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-3 text-right">
                        <div x-data="{ open: false }" class="relative inline-block text-left">
                            <button @click="open = !open" @click.away="open = false" class="text-slate-400 hover:text-blue-600 transition-colors">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div x-show="open" x-transition class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-20 focus:outline-none" style="display: none;">
                                <div class="py-1">
                                    <a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        <i class="fas fa-cog w-5 text-slate-400"></i> Settings
                                    </a>
                                    <a href="{{ route('files.index', ['tenant' => $tenant->id]) }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        <i class="fas fa-folder w-5 text-slate-400"></i> File Manager
                                    </a>
                                    <a href="#" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        <i class="fas fa-history w-5 text-slate-400"></i> Logs
                                    </a>
                                    <div class="border-t border-slate-100 my-1"></div>
                                    <form method="POST" action="{{ route('tenants.destroy', $tenant) }}" class="block w-full text-left">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash w-5 text-red-400"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mb-3">
                                <i class="fas fa-globe text-slate-300 text-xl"></i>
                            </div>
                            <p>No websites found.</p>
                            <a href="{{ route('tenants.create') }}" class="text-blue-600 hover:underline mt-1 text-sm">Create your first site</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tenants->hasPages())
        <div class="p-4 border-t border-slate-200 bg-slate-50">
            {{ $tenants->links() }}
        </div>
    @endif
</div>
@endsection
