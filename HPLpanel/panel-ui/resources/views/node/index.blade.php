@extends('layouts.app')

@section('title', 'Node.js Management')
@section('header', 'Node.js Management')

@section('content')
<div class="space-y-6">

    <!-- Node.js Status Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-md p-3">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-500 truncate">PM2 Status</dt>
                    <dd class="mt-1 text-2xl font-semibold text-gray-900">{{ $status['installed'] ? 'Running' : 'Stopped' }}</dd>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                    <i class="fas fa-server text-blue-600 text-xl"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-500 truncate">Active Apps</dt>
                    <dd class="mt-1 text-2xl font-semibold text-gray-900">{{ count($apps) }}</dd>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg p-5">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-100 rounded-md p-3">
                    <i class="fas fa-code-branch text-purple-600 text-xl"></i>
                </div>
                <div class="ml-5">
                    <dt class="text-sm font-medium text-gray-500 truncate">Installed Versions</dt>
                    <dd class="mt-1 text-2xl font-semibold text-gray-900">{{ count($versions) }}</dd>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions Toolbar -->
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-semibold text-gray-800">Node.js Applications</h2>
        <a href="{{ route('node.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            <i class="fas fa-plus mr-2"></i> Create New App
        </a>
    </div>

    <!-- Applications List -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($apps as $app)
            <li>
                <div class="px-4 py-4 sm:px-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                             <div class="flex-shrink-0 h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500">
                                <i class="fab fa-node-js text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-indigo-600 truncate">{{ $app['name'] }}</div>
                                <div class="flex items-center text-sm text-gray-500">
                                    <span class="mr-2">Port: {{ $app['port'] }}</span>
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $app['status'] == 'online' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $app['status'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <form action="{{ route('node.action', $app['id']) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="action" value="restart">
                                <button type="submit" class="text-yellow-600 hover:text-yellow-900" title="Restart">
                                    <i class="fas fa-redo"></i>
                                </button>
                            </form>
                            <form action="{{ route('node.action', $app['id']) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="action" value="{{ $app['status'] == 'online' ? 'stop' : 'start' }}">
                                <button type="submit" class="text-{{ $app['status'] == 'online' ? 'red' : 'green' }}-600 hover:text-{{ $app['status'] == 'online' ? 'red' : 'green' }}-900" title="{{ $app['status'] == 'online' ? 'Stop' : 'Start' }}">
                                    <i class="fas fa-{{ $app['status'] == 'online' ? 'stop' : 'play' }}"></i>
                                </button>
                            </form>
                             <form action="{{ route('node.action', $app['id']) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this app?');">
                                @csrf
                                <input type="hidden" name="action" value="delete">
                                <button type="submit" class="text-red-600 hover:text-red-900" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                     <div class="mt-2 sm:flex sm:justify-between">
                        <div class="sm:flex">
                            <p class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-code-branch mr-1.5 text-gray-400"></i>
                                {{ $app['node_version'] }}
                            </p>
                            <p class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0 sm:ml-6">
                                <i class="fas fa-file-code mr-1.5 text-gray-400"></i>
                                {{ $app['path'] }}
                            </p>
                        </div>
                        <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                            <i class="fas fa-memory mr-1.5 text-gray-400"></i>
                            {{ $app['memory'] ?? '0' }} / {{ $app['cpu'] ?? '0%' }}
                        </div>
                    </div>
                </div>
            </li>
            @empty
            <li class="px-4 py-4 sm:px-6 text-gray-500 text-center">No Node.js applications found.</li>
            @endforelse
        </ul>
    </div>

    <!-- Version Management (Admin Only) -->
    <!-- Assuming user is admin for now or showing to everyone -->
    <div class="bg-white shadow rounded-lg overflow-hidden mt-6">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Installed Node.js Versions</h3>
             <form action="{{ route('node.install_version') }}" method="POST" class="flex">
                @csrf
                <input type="text" name="version" placeholder="e.g. 18.16.0" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md mr-2">
                <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Install
                </button>
            </form>
        </div>
        <ul class="divide-y divide-gray-200">
            @forelse($versions as $v)
             <li class="px-4 py-4 sm:px-6 hover:bg-gray-50 flex justify-between items-center">
                <span class="text-sm font-medium text-gray-900">{{ $v['version'] }}</span>
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $v['status'] == 'installed' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ ucfirst($v['status']) }}
                </span>
            </li>
            @empty
            <li class="px-4 py-4 sm:px-6 text-gray-500 text-center">No versions installed.</li>
            @endforelse
        </ul>
    </div>

</div>
@endsection
