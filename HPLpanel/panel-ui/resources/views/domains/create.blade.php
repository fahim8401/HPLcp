@extends('layouts.app')

@section('title', 'Add Domain')
@section('header', 'Add Domain')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Add New Domain</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Register a domain for DNS management or website hosting.</p>
        </div>
        <div class="border-t border-gray-200">
            <form action="{{ route('domains.store') }}" method="POST" class="p-6 space-y-6">
                @csrf

                <!-- Domain Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Domain Name</label>
                    <div class="mt-1">
                        <input type="text" name="name" id="name" required class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="example.com">
                    </div>
                    <p class="mt-2 text-sm text-gray-500">Enter the root domain name without www.</p>
                </div>

                <!-- DNS Mode -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">DNS Mode</label>
                    <div class="mt-2 space-y-4">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="mode_managed" name="mode" type="radio" value="managed" checked class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="mode_managed" class="font-medium text-gray-700">Managed DNS (Recommended)</label>
                                <p class="text-gray-500">Panel manages the DNS zone. You must point your nameservers to this panel.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="mode_external" name="mode" type="radio" value="external" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="mode_external" class="font-medium text-gray-700">External DNS</label>
                                <p class="text-gray-500">DNS is managed elsewhere (e.g., Cloudflare, GoDaddy). Panel only tracks the domain for website binding.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <a href="{{ route('domains.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Add Domain
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
