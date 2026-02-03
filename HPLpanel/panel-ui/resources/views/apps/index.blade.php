@extends('layouts.app')

@section('title', 'App Store')
@section('header', 'App Store')

@section('content')
<div x-data="{ activeTab: 'catalog' }">

    <!-- Success with Credentials Display -->
    @if(session('install_result'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-6 shadow-sm">
            <h3 class="text-lg font-medium text-green-900 mb-2">Installation Successful!</h3>
            <p class="text-green-800 mb-4">{{ session('install_result')['message'] }}</p>
            
            <div class="bg-white p-4 rounded border border-green-100">
                <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-2">Credentials (Save these now!)</h4>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                    @foreach(session('install_result')['credentials'] as $key => $value)
                        @if($value)
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">{{ ucwords(str_replace('_', ' ', $key)) }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-mono select-all">{{ $value }}</dd>
                        </div>
                        @endif
                    @endforeach
                </dl>
                <div class="mt-4 pt-4 border-t border-gray-100">
                     <a href="{{ session('install_result')['app']['admin_url'] }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                        Go to Admin Panel
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Tabs -->
    <div class="border-b border-gray-200 mb-6">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button @click="activeTab = 'catalog'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'catalog', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'catalog'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Browse Catalog
            </button>
            <button @click="activeTab = 'installed'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'installed', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'installed'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Installed Apps
                @if(count($installed) > 0)
                    <span class="ml-2 py-0.5 px-2.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">{{ count($installed) }}</span>
                @endif
            </button>
        </nav>
    </div>

    <!-- Catalog Tab -->
    <div x-show="activeTab === 'catalog'" class="space-y-6">
        
        <!-- Filters (Mock) -->
        <div class="flex gap-4 mb-4 overflow-x-auto pb-2">
            <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-800 text-sm font-medium cursor-pointer">All Apps</span>
            <span class="px-3 py-1 rounded-full bg-white border border-gray-300 text-gray-700 text-sm font-medium cursor-pointer hover:bg-gray-50">CMS</span>
            <span class="px-3 py-1 rounded-full bg-white border border-gray-300 text-gray-700 text-sm font-medium cursor-pointer hover:bg-gray-50">E-commerce</span>
            <span class="px-3 py-1 rounded-full bg-white border border-gray-300 text-gray-700 text-sm font-medium cursor-pointer hover:bg-gray-50">Tools</span>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($apps as $app)
            <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-200 hover:shadow-md transition-shadow">
                <div class="p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-md bg-indigo-500 flex items-center justify-center text-white font-bold text-lg uppercase">
                                {{ substr($app['name'], 0, 2) }}
                            </div>
                            <div class="ml-3">
                                <h3 class="text-lg font-medium text-gray-900">{{ $app['name'] }}</h3>
                                <p class="text-xs text-gray-500">{{ $app['vendor'] }}</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $app['category'] }}
                        </span>
                    </div>
                    
                    <p class="text-sm text-gray-500 mb-4 h-10 line-clamp-2">
                        {{ $app['description'] }}
                    </p>
                    
                    <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                        <span>v{{ $app['version'] }}</span>
                        <span>Updated: {{ $app['last_updated'] }}</span>
                    </div>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-xs">
                             <svg class="h-4 w-4 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                            </svg>
                            PHP {{ $app['requirements']['php_version'] }}
                        </div>
                        @if($app['requirements']['db_required'])
                        <div class="flex items-center text-xs">
                            <svg class="h-4 w-4 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                            </svg>
                            {{ $app['requirements']['db_type'] }}
                        </div>
                        @endif
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3 border-t border-gray-200">
                    <a href="{{ route('appstore.show', $app['id']) }}" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        View Details & Install
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Installed Tab -->
    <div x-show="activeTab === 'installed'" class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Your Installed Applications</h3>
        </div>
        <div class="border-t border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">App</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Installed On</th>
                        <th scope="col" class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($installed as $inst)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-indigo-100 text-indigo-500 rounded-md flex items-center justify-center font-bold">
                                     {{ substr($inst['app_name'], 0, 1) }}
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $inst['app_name'] }}</div>
                                    <div class="text-sm text-gray-500">v{{ $inst['version'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $inst['website'] }}</div>
                            <div class="text-xs text-gray-500 truncate max-w-xs" title="{{ $inst['install_path'] }}">{{ $inst['install_path'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($inst['status'] === 'healthy')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Healthy</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">{{ ucfirst($inst['status']) }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $inst['install_date'] }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                            @if(isset($inst['admin_url']))
                            <a href="{{ $inst['admin_url'] }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">Admin</a>
                            @endif
                            
                            <form action="{{ route('appstore.update') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="id" value="{{ $inst['id'] }}">
                                <button type="submit" class="text-blue-600 hover:text-blue-900" title="Check for updates">Update</button>
                            </form>
                            
                            <form action="{{ route('appstore.uninstall') }}" method="POST" class="inline" onsubmit="return confirm('Are you sure? This will delete files and database data.');">
                                @csrf
                                <input type="hidden" name="id" value="{{ $inst['id'] }}">
                                <button type="submit" class="text-red-600 hover:text-red-900">Uninstall</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">No apps installed yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
