@extends('layouts.app')

@section('title', 'Install ' . $app['name'])
@section('header', 'Install ' . $app['name'])

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- App Details (Left) -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 flex items-center justify-between">
                <h3 class="text-lg leading-6 font-medium text-gray-900">App Details</h3>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    {{ $app['category'] }}
                </span>
            </div>
            <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
                <dl class="sm:divide-y sm:divide-gray-200">
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Version</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $app['version'] }}</dd>
                    </div>
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Vendor</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $app['vendor'] }}</dd>
                    </div>
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">{{ $app['last_updated'] }}</dd>
                    </div>
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Risk Level</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            <span class="px-2 py-0.5 rounded text-xs font-medium {{ $app['risk_level'] === 'high' ? 'bg-red-100 text-red-800' : ($app['risk_level'] === 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                {{ ucfirst($app['risk_level']) }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Requirements</h3>
            </div>
            <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                <ul class="list-disc list-inside text-sm text-gray-600 space-y-2">
                    <li>PHP Version: <strong>{{ $app['requirements']['php_version'] }}</strong></li>
                    @if($app['requirements']['db_required'])
                        <li>Database: <strong>{{ $app['requirements']['db_type'] }}</strong></li>
                    @endif
                    <li>Disk Space: <strong>{{ $app['requirements']['disk_space'] }}</strong></li>
                    <li>
                        Extensions: 
                        <span class="text-gray-500">{{ implode(', ', $app['requirements']['extensions']) }}</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Description</h3>
            </div>
             <div class="border-t border-gray-200 px-4 py-5 sm:px-6 text-sm text-gray-600">
                <p>{{ $app['description'] }}</p>
                <h4 class="mt-4 font-medium text-gray-900">Changelog</h4>
                <p class="mt-1 text-xs">{{ $app['changelog'] }}</p>
             </div>
        </div>
    </div>

    <!-- Install Wizard (Right) -->
    <div class="lg:col-span-2">
        <form action="{{ route('appstore.install') }}" method="POST" x-data="{ 
            step: 1,
            selectedWebsite: '',
            installPath: '/public_html',
            dbRequired: {{ $app['requirements']['db_required'] ? 'true' : 'false' }}
        }">
            @csrf
            <input type="hidden" name="app_id" value="{{ $app['id'] }}">

            <div class="bg-white shadow sm:rounded-lg">
                <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Installation Wizard</h3>
                        <div class="text-sm text-gray-500">Step <span x-text="step"></span> of 3</div>
                    </div>
                    <!-- Progress Bar -->
                    <div class="mt-4 w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-indigo-600 h-2.5 rounded-full transition-all duration-300" :style="'width: ' + ((step/3)*100) + '%'"></div>
                    </div>
                </div>

                <!-- Step 1: Target Selection -->
                <div x-show="step === 1" class="p-6 space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Select Website</label>
                        <select name="website" x-model="selectedWebsite" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                            <option value="" disabled selected>Choose a website...</option>
                            @foreach($websites as $site)
                                <option value="{{ $site['domain'] }}">{{ $site['domain'] }}</option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-sm text-gray-500">The app will be installed under this domain.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Install Path</label>
                        <div class="mt-1 flex rounded-md shadow-sm">
                            <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                /home/tenant/web/<span x-text="selectedWebsite || 'domain.com'"></span>
                            </span>
                            <input type="text" name="install_path" x-model="installPath" required class="flex-1 min-w-0 block w-full px-3 py-2 rounded-none rounded-r-md focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300" placeholder="/public_html">
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Use <code>/public_html</code> for root, or <code>/public_html/blog</code> for sub-directory.</p>
                    </div>
                </div>

                <!-- Step 2: Configuration -->
                <div x-show="step === 2" class="p-6 space-y-6">
                    <h4 class="text-md font-medium text-gray-900">App Configuration</h4>
                    
                    @if($app['requirements']['db_required'])
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    A new MariaDB database and user will be automatically created for this installation. Credentials will be shown at the end.
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @foreach($app['install_options'] as $option)
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ $option['label'] }}</label>
                        <input type="{{ $option['type'] }}" name="{{ $option['name'] }}" value="{{ $option['default'] ?? '' }}" class="mt-1 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        @if(isset($option['description']))
                            <p class="mt-1 text-xs text-gray-500">{{ $option['description'] }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>

                <!-- Step 3: Review & Install -->
                <div x-show="step === 3" class="p-6 space-y-6">
                    <h4 class="text-md font-medium text-gray-900">Review Installation</h4>
                    
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Application</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $app['name'] }} v{{ $app['version'] }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Target Website</dt>
                            <dd class="mt-1 text-sm text-gray-900" x-text="selectedWebsite"></dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Installation Path</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-mono" x-text="installPath"></dd>
                        </div>
                    </dl>
                    
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mt-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700">
                                    Please verify the path. Any existing files in the target directory may be overwritten.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" x-show="step < 3" @click="if(selectedWebsite) step++" :class="{'opacity-50 cursor-not-allowed': !selectedWebsite}" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Next Step
                    </button>
                    
                    <button type="submit" x-show="step === 3" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Install Now
                    </button>
                    
                    <button type="button" x-show="step > 1" @click="step--" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Back
                    </button>
                    
                    <a href="{{ route('appstore.index') }}" x-show="step === 1" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
