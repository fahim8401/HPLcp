@extends('layouts.app')

@section('title', 'WordPress Toolkit')
@section('header', 'WordPress Toolkit')

@section('content')
<div x-data="{ 
    addModalOpen: false,
    tab: 'local'
}" class="space-y-6">

    <!-- Alerts -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ $errors->first() }}</span>
        </div>
    @endif

    <!-- Tabs -->
    <div class="border-b border-slate-200">
        <nav class="-mb-px flex gap-6" aria-label="Tabs">
            <button @click="tab = 'local'" :class="{ 'border-green-500 text-green-600': tab === 'local', 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300': tab !== 'local' }" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Local Manage
            </button>
            <button @click="tab = 'remote'" :class="{ 'border-green-500 text-green-600': tab === 'remote', 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300': tab !== 'remote' }" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Remote Manage
            </button>
        </nav>
    </div>

    <!-- Actions & Toolbar -->
    <div class="flex flex-col md:flex-row justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <button @click="addModalOpen = true" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-medium transition-colors shadow-sm">
                Add Wordpress
            </button>
            <button class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-3 py-2 rounded text-sm font-medium transition-colors shadow-sm">
                Migrate Site
            </button>
            <button class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-3 py-2 rounded text-sm font-medium transition-colors shadow-sm">
                WP Sets
            </button>
            <button class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-3 py-2 rounded text-sm font-medium transition-colors shadow-sm">
                Data Copy
            </button>
            <button class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-3 py-2 rounded text-sm font-medium transition-colors shadow-sm">
                Statistics
            </button>
            
            <div class="relative inline-block text-left">
                <button type="button" class="inline-flex justify-center w-full rounded-md border border-slate-200 shadow-sm px-4 py-2 bg-white text-sm font-medium text-green-600 hover:bg-slate-50" id="menu-button" aria-expanded="true" aria-haspopup="true">
                    <i class="fas fa-share-alt mr-2"></i> Nginx 1.24.0
                    <svg class="-mr-1 ml-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>

            <button class="text-slate-500 hover:text-slate-700 text-sm flex items-center gap-1 ml-2">
                <i class="far fa-comment-alt"></i> Feedback
            </button>
        </div>

        <div class="flex items-center gap-2">
            <select class="border border-slate-200 rounded text-sm py-2 pl-3 pr-8 focus:ring-green-500 focus:border-green-500 text-slate-600">
                <option>All categories</option>
            </select>
            <div class="relative">
                <input type="text" placeholder="Please enter domain" class="pl-3 pr-10 py-2 border border-slate-200 rounded text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 w-48">
                <button class="absolute right-3 top-2.5 text-slate-400 hover:text-green-600">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-medium">
                <tr>
                    <th class="p-4 w-10"><input type="checkbox" class="rounded border-slate-300"></th>
                    <th class="p-4">Site name <i class="fas fa-sort text-xs ml-1 opacity-50"></i></th>
                    <th class="p-4">Status <i class="fas fa-sort text-xs ml-1 opacity-50"></i></th>
                    <th class="p-4">Backup</th>
                    <th class="p-4 text-center">Quick action</th>
                    <th class="p-4">SSL <i class="fas fa-sort text-xs ml-1 opacity-50"></i></th>
                    <th class="p-4">Requests <i class="fas fa-sort text-xs ml-1 opacity-50"></i></th>
                    <th class="p-4 text-right">Operation</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($sites as $site)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-4"><input type="checkbox" class="rounded border-slate-300"></td>
                    <td class="p-4">
                        <div class="font-medium text-slate-800">{{ $site['name'] }}</div>
                        <div class="text-xs text-slate-400">{{ $site['path'] }}</div>
                    </td>
                    <td class="p-4">
                        @if($site['status'] == 'Running')
                            <span class="inline-flex items-center text-green-600 gap-1 text-xs">
                                <i class="fas fa-check-circle"></i> Running
                            </span>
                        @else
                            <span class="inline-flex items-center text-slate-400 gap-1 text-xs">
                                <i class="fas fa-pause-circle"></i> Stopped
                            </span>
                        @endif
                    </td>
                    <td class="p-4 text-slate-500">{{ $site['backup'] ?? 'None' }}</td>
                    <td class="p-4 text-center">
                        <button class="text-slate-400 hover:text-green-600" title="Clear Cache"><i class="fas fa-broom"></i></button>
                    </td>
                    <td class="p-4">
                        <span class="px-2 py-0.5 rounded text-xs border {{ $site['ssl'] == 'Enabled' ? 'border-green-200 text-green-700 bg-green-50' : 'border-slate-200 text-slate-500 bg-slate-50' }}">
                            {{ $site['ssl'] ?? 'Not Set' }}
                        </span>
                    </td>
                    <td class="p-4 text-slate-500">{{ $site['requests'] ?? 0 }}</td>
                    <td class="p-4 text-right">
                        <div class="flex items-center justify-end gap-3 text-xs font-medium">
                            <a href="#" class="text-green-600 hover:text-green-700">Manage</a>
                            <form action="{{ route('wptoolkit.destroy', $site['name']) }}" method="POST" class="inline" onsubmit="return confirm('Delete WP Site {{ $site['name'] }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="p-12 text-center">
                        <div class="flex flex-col items-center justify-center text-slate-300">
                            <i class="far fa-folder-open text-4xl mb-3"></i>
                            <span class="text-sm">No Data</span>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <!-- Pagination -->
        <div class="p-4 border-t border-slate-200 flex items-center justify-between text-sm text-slate-500">
            <div class="flex items-center gap-2">
                <input type="checkbox" class="rounded border-slate-300">
                <select class="border border-slate-200 rounded px-2 py-1 text-xs bg-slate-50 text-slate-500">
                    <option>Please choose</option>
                </select>
                <button class="px-3 py-1 border border-slate-200 rounded hover:bg-slate-50 text-xs">Execute</button>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex gap-1">
                    <button class="w-8 h-8 flex items-center justify-center rounded border border-slate-200 hover:bg-slate-50"><i class="fas fa-chevron-left text-xs"></i></button>
                    <button class="w-8 h-8 flex items-center justify-center rounded bg-green-500 text-white border border-green-500">1</button>
                    <button class="w-8 h-8 flex items-center justify-center rounded border border-slate-200 hover:bg-slate-50"><i class="fas fa-chevron-right text-xs"></i></button>
                </div>
                <select class="border border-slate-200 rounded px-2 py-1 text-xs">
                    <option>10 / page</option>
                </select>
                <div class="flex items-center gap-2">
                    <span>Goto</span>
                    <input type="text" value="1" class="w-10 border border-slate-200 rounded px-2 py-1 text-center">
                </div>
                <span>Total {{ count($sites) }}</span>
            </div>
        </div>
    </div>

    <!-- Add WP Modal -->
    <div x-show="addModalOpen" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-slate-900 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <form action="{{ route('wptoolkit.store') }}" method="POST">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-slate-900 mb-4">Add WordPress Site</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Domain / Site Name</label>
                                <input type="text" name="name" class="w-full border-slate-300 rounded shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm" required placeholder="example.com">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Installation Path</label>
                                <input type="text" name="path" class="w-full border-slate-300 rounded shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm" required value="/www/wwwroot/">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">PHP Version</label>
                                <select name="php_ver" class="w-full border-slate-300 rounded shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm">
                                    <option value="8.2">PHP-8.2</option>
                                    <option value="8.1">PHP-8.1</option>
                                    <option value="7.4">PHP-7.4</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 sm:ml-3 sm:w-auto sm:text-sm">Install</button>
                        <button type="button" @click="addModalOpen = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
