@extends('layouts.app')

@section('title', 'Create Node.js App')
@section('header', 'Create Node.js App')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">New Node.js Application</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Configure your new Node.js application.</p>
        </div>
        <div class="border-t border-gray-200">
            <form action="{{ route('node.store') }}" method="POST" class="p-6 space-y-6">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">App Name</label>
                    <div class="mt-1">
                        <input type="text" name="name" id="name" required class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="my-app">
                    </div>
                    <p class="mt-2 text-sm text-gray-500">Unique identifier for your application.</p>
                </div>

                <div>
                    <label for="version" class="block text-sm font-medium text-gray-700">Node Version</label>
                    <div class="mt-1">
                        <select id="version" name="version" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                            @foreach($versions as $version)
                                <option value="{{ $version['version'] }}">{{ $version['version'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="script" class="block text-sm font-medium text-gray-700">Entry Script</label>
                    <div class="mt-1">
                        <input type="text" name="script" id="script" required class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="app.js or server/index.js">
                    </div>
                     <p class="mt-2 text-sm text-gray-500">Relative path to your application's entry point.</p>
                </div>

                <div>
                    <label for="port" class="block text-sm font-medium text-gray-700">Port</label>
                    <div class="mt-1">
                        <input type="number" name="port" id="port" required min="1024" max="65535" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="3000">
                    </div>
                    <p class="mt-2 text-sm text-gray-500">Port number (>1024) your app listens on.</p>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('node.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Create Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
