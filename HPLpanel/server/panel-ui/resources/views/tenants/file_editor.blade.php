@extends('layouts.app')

@section('title', 'Editing: ' . basename($path))

@section('content')
<div class="bg-white rounded shadow p-4 h-full">
    <form method="POST" action="{{ route('files.update', $tenant) }}">
        @csrf
        <input type="hidden" name="path" value="{{ $path }}">
        <div class="mb-2 flex justify-between">
            <span class="text-gray-500 font-mono">{{ $path }}</span>
            <button type="submit" class="bg-blue-600 text-white px-4 py-1 rounded hover:bg-blue-700">Save Changes</button>
        </div>
        <textarea name="content" class="w-full h-96 font-mono text-sm border p-2 bg-gray-50 rounded focus:outline-none focus:border-blue-500">{{ $content }}</textarea>
    </form>
</div>
@endsection
