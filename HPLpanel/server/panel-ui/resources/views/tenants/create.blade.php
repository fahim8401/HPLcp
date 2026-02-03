@extends('layouts.app')

@section('title', 'Create New Tenant')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-200 bg-slate-50">
            <h3 class="text-lg font-medium leading-6 text-slate-900">Provisioning Wizard</h3>
            <p class="mt-1 text-sm text-slate-500">Configure the new environment parameters below.</p>
        </div>
        
        <form action="{{ route('tenants.store') }}" method="POST">
            @csrf
            <div class="px-8 py-6 space-y-6">
                <!-- Basic Info -->
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                        <label for="username" class="block text-sm font-medium text-slate-700">Username</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-slate-400 text-sm"></i>
                            </div>
                            <input type="text" name="username" id="username" class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-slate-300 rounded-md" placeholder="client1" value="{{ old('username') }}" required>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">Linux system user (3-16 chars).</p>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="domain" class="block text-sm font-medium text-slate-700">Domain Name</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-globe text-slate-400 text-sm"></i>
                            </div>
                            <input type="text" name="domain" id="domain" class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-slate-300 rounded-md" placeholder="example.com" value="{{ old('domain') }}" required>
                        </div>
                    </div>
                </div>

                <!-- Package & Stack -->
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6 pt-4 border-t border-slate-100">
                    <div class="sm:col-span-3">
                        <label for="package" class="block text-sm font-medium text-slate-700">Resource Package</label>
                        <select id="package" name="package" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-slate-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                            <option value="basic">Basic (1 CPU, 1GB RAM)</option>
                            <option value="pro">Pro (2 CPU, 4GB RAM)</option>
                            <option value="business">Business (4 CPU, 8GB RAM)</option>
                        </select>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="type" class="block text-sm font-medium text-slate-700">Application Stack</label>
                        <div class="mt-1 grid grid-cols-3 gap-2">
                            <!-- Radio Group -->
                            <label class="relative flex flex-col items-center p-2 border rounded-md cursor-pointer hover:bg-slate-50 focus-within:ring-2 focus-within:ring-blue-500">
                                <input type="radio" name="type" value="php" class="sr-only peer" checked>
                                <i class="fab fa-php text-2xl text-indigo-600 mb-1"></i>
                                <span class="text-xs font-medium text-slate-900">PHP</span>
                                <div class="absolute inset-0 border-2 border-transparent rounded-md peer-checked:border-blue-500 pointer-events-none"></div>
                            </label>

                            <label class="relative flex flex-col items-center p-2 border rounded-md cursor-pointer hover:bg-slate-50 focus-within:ring-2 focus-within:ring-blue-500">
                                <input type="radio" name="type" value="node" class="sr-only peer">
                                <i class="fab fa-node-js text-2xl text-green-600 mb-1"></i>
                                <span class="text-xs font-medium text-slate-900">Node.js</span>
                                <div class="absolute inset-0 border-2 border-transparent rounded-md peer-checked:border-blue-500 pointer-events-none"></div>
                            </label>

                            <label class="relative flex flex-col items-center p-2 border rounded-md cursor-pointer hover:bg-slate-50 focus-within:ring-2 focus-within:ring-blue-500">
                                <input type="radio" name="type" value="python" class="sr-only peer">
                                <i class="fab fa-python text-2xl text-yellow-500 mb-1"></i>
                                <span class="text-xs font-medium text-slate-900">Python</span>
                                <div class="absolute inset-0 border-2 border-transparent rounded-md peer-checked:border-blue-500 pointer-events-none"></div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="px-8 py-5 bg-slate-50 border-t border-slate-200 flex items-center justify-end">
                <a href="{{ route('tenants.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900 mr-6">Cancel</a>
                <button type="submit" class="inline-flex justify-center py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-slate-900 hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-900">
                    <i class="fas fa-rocket mr-2 mt-0.5"></i> Launch Tenant
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
