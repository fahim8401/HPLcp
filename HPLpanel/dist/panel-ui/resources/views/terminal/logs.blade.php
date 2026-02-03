@extends('layouts.app')

@section('title', 'Session Logs: ' . $id)
@section('header', 'Session Logs: ' . $id)

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Command History</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Audit trail for session {{ $id }}.</p>
        </div>
        <div class="border-t border-gray-200">
            <div class="bg-gray-900 text-gray-300 font-mono p-4 overflow-x-auto text-sm">
                @foreach($logs as $log)
                    <div class="py-1 border-b border-gray-800 last:border-0">
                        {{ $log }}
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <a href="{{ route('terminal.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Back to Overview
        </a>
    </div>
</div>
@endsection
