@extends('layouts.app')

@section('title', 'System Logs')
@section('header', 'System Logs')

@section('content')
<div class="space-y-6">

    <!-- Overview Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                    <i class="fas fa-database text-blue-600 text-xl"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-500 truncate">Total Log Size</dt>
                    <dd class="mt-1 text-2xl font-semibold text-gray-900">{{ $overview['total_size'] }}</dd>
                </div>
            </div>
        </div>
        
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-red-100 rounded-md p-3">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-500 truncate">Recent Errors</dt>
                    <dd class="mt-1 text-2xl font-semibold text-gray-900">{{ $overview['error_count'] }}</dd>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-md p-3">
                    <i class="fas fa-list text-green-600 text-xl"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-500 truncate">Available Sources</dt>
                    <dd class="mt-1 text-2xl font-semibold text-gray-900">{{ count($sources) }}</dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Critical Events -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Critical Events</h3>
        </div>
        <ul class="divide-y divide-gray-200">
            @forelse($overview['recent_events'] ?? [] as $event)
            <li class="px-4 py-4 sm:px-6 hover:bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="text-sm font-medium text-red-600 truncate">
                        {{ $event['level'] }}
                    </div>
                    <div class="ml-2 flex-shrink-0 flex">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                            {{ \Carbon\Carbon::parse($event['timestamp'])->diffForHumans() }}
                        </span>
                    </div>
                </div>
                <div class="mt-2 sm:flex sm:justify-between">
                    <div class="sm:flex">
                        <p class="flex items-center text-sm text-gray-500">
                            {{ $event['message'] }}
                        </p>
                    </div>
                </div>
            </li>
            @empty
            <li class="px-4 py-4 sm:px-6 text-gray-500 text-center">No recent critical events found.</li>
            @endforelse
        </ul>
    </div>

    <!-- Log Sources List -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Log Sources</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 p-6">
            @foreach($sources as $source)
            <a href="{{ route('logs.viewer', ['source' => $source]) }}" class="block p-4 border border-gray-200 rounded-lg hover:border-blue-500 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between">
                    <span class="font-medium text-gray-900 group-hover:text-blue-600">{{ $source }}</span>
                    <i class="fas fa-chevron-right text-gray-400 group-hover:text-blue-500"></i>
                </div>
                <div class="mt-2 text-xs text-gray-500">
                    Click to view logs
                </div>
            </a>
            @endforeach
        </div>
    </div>

</div>
@endsection
