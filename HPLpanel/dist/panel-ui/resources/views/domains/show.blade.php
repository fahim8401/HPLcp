@extends('layouts.app')

@section('title', 'Manage Domain: ' . $domain['name'])
@section('header', 'Manage Domain')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'overview' }">

    <!-- Header / Status -->
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
            <div>
                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $domain['name'] }}</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">
                    Tenant: {{ $domain['tenant'] }} | Mode: <span class="uppercase">{{ $domain['mode'] }}</span>
                </p>
            </div>
            <div>
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $domain['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ ucfirst($domain['status']) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button @click="activeTab = 'overview'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'overview', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'overview'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Overview & Health
            </button>
            <button @click="activeTab = 'dns'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'dns', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'dns'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                DNS Zone
            </button>
            <button @click="activeTab = 'settings'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'settings', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'settings'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Settings
            </button>
        </nav>
    </div>

    <!-- Overview Tab -->
    <div x-show="activeTab === 'overview'" class="space-y-6">
        <!-- Health Checks -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Health Status</h3>
            </div>
            <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
                <dl class="sm:divide-y sm:divide-gray-200">
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">DNS Resolution</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            @if($health['resolution'] === 'ok')
                                <span class="text-green-600"><i class="fas fa-check-circle mr-1"></i> Resolving Correctly</span>
                            @else
                                <span class="text-red-600"><i class="fas fa-times-circle mr-1"></i> Resolution Failed</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Nameservers</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            @if($domain['mode'] === 'managed')
                                <ul class="list-disc pl-5">
                                    @foreach($domain['nameservers'] as $ns)
                                        <li>{{ $ns }}</li>
                                    @endforeach
                                </ul>
                                <p class="text-xs text-gray-500 mt-1">Ensure these are set at your registrar.</p>
                            @else
                                <span class="text-gray-500">Managed Externally</span>
                            @endif
                        </dd>
                    </div>
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">Web Reachability</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            {{ $health['web_reachability'] }}
                        </dd>
                    </div>
                    @if(!empty($health['warnings']))
                    <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 bg-yellow-50">
                        <dt class="text-sm font-medium text-yellow-800">Warnings</dt>
                        <dd class="mt-1 text-sm text-yellow-700 sm:mt-0 sm:col-span-2">
                            <ul class="list-disc pl-5">
                                @foreach($health['warnings'] as $warning)
                                    <li>{{ $warning }}</li>
                                @endforeach
                            </ul>
                        </dd>
                    </div>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <!-- DNS Zone Tab -->
    <div x-show="activeTab === 'dns'" class="space-y-6">
        @if($domain['mode'] === 'external')
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            This domain is in <strong>External DNS</strong> mode. Records shown here are for reference only and do not affect live DNS.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900">DNS Records</h3>
                <span class="text-sm text-gray-500">Revision: {{ $zone['revision'] ?? 0 }} (Last updated: {{ $zone['last_updated'] ?? 'Never' }})</span>
            </div>
            
            <form action="{{ route('domains.zone.update', $domain['id']) }}" method="POST">
                @csrf
                <div class="border-t border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200" id="dns-table">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Value</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TTL</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Priority</th>
                                <th class="relative px-6 py-3"><span class="sr-only">Delete</span></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" x-data="{ records: {{ json_encode($zone['records'] ?? []) }} }">
                            <template x-for="(record, index) in records" :key="index">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="hidden" :name="'records['+index+'][type]'" :value="record.type">
                                        <span x-text="record.type" class="text-sm font-medium text-gray-900"></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="text" :name="'records['+index+'][name]'" x-model="record.name" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="text" :name="'records['+index+'][value]'" x-model="record.value" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="number" :name="'records['+index+'][ttl]'" x-model="record.ttl" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-24 sm:text-sm border-gray-300 rounded-md">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="number" :name="'records['+index+'][priority]'" x-model="record.priority" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-16 sm:text-sm border-gray-300 rounded-md" :disabled="record.type !== 'MX'">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button type="button" @click="records.splice(index, 1)" class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            
                            <!-- Add New Record Row (Simplified for UI, normally a separate form or modal) -->
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center">
                                    <button type="button" @click="records.push({type: 'A', name: '@', value: '', ttl: 3600, priority: 0})" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200">
                                        <i class="fas fa-plus mr-1"></i> Add Record
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Settings Tab -->
    <div x-show="activeTab === 'settings'" class="space-y-6">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Website Binding</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Link this domain to an existing website.</p>
            </div>
            <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
                <form action="{{ route('domains.bind', $domain['id']) }}" method="POST" class="max-w-xl">
                    @csrf
                    <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                        <div class="sm:col-span-4">
                            <label for="website_id" class="block text-sm font-medium text-gray-700">Website ID</label>
                            <div class="mt-1">
                                <input type="text" name="website_id" id="website_id" value="{{ $domain['website_id'] }}" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                            </div>
                        </div>
                        <div class="sm:col-span-2 flex items-end">
                            <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Update Binding
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
