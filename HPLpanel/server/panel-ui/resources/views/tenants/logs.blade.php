@extends('layouts.app')

@section('title', 'Log Viewer: ' . $tenant->domain)

@section('content')
<div class="bg-white rounded shadow p-4">
    <div class="mb-4">
        <h3 class="text-lg font-bold">Nginx {{ ucfirst($type) }} Log</h3>
        <p class="text-sm text-gray-600">File: /home/{{ $tenant->username }}/logs/nginx_{{ $type }}.log</p>
    </div>

    <div class="bg-gray-900 text-green-400 p-4 rounded font-mono text-xs overflow-x-auto h-96 whitespace-pre">
{{ $content }}
    </div>

    <div class="mt-4">
        <a href="{{ route('tenants.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Back</a>
    </div>
</div>
@endsection
