@extends('layouts.app')

@section('title', 'Terminal Session: ' . $id)
@section('header', 'Terminal Session')

@section('content')
<div class="space-y-6">
    <div class="bg-black text-white p-4 rounded-lg font-mono h-[600px] overflow-y-auto" id="terminal-container">
        <div class="mb-2 text-green-400">Connecting to session {{ $id }}...</div>
        <!-- Terminal output will be rendered here by xterm.js (mocked) -->
    </div>

    <div class="flex justify-between items-center">
        <div class="text-sm text-gray-500">
            Status: <span class="font-semibold text-green-600">Active</span> | 
            Scope: <span class="font-semibold">Home</span>
        </div>
        <form action="{{ route('terminal.terminate') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $id }}">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Disconnect & Kill
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Mock Terminal Logic
    document.addEventListener('DOMContentLoaded', function() {
        const termContainer = document.getElementById('terminal-container');
        const wsUrl = "{{ $wsUrl }}";
        const token = "{{ $token }}";

        termContainer.innerHTML += `<div class="text-gray-400">WebSocket URL: ${wsUrl}</div>`;
        termContainer.innerHTML += `<div class="text-gray-400">Token: ${token.substring(0, 5)}...</div>`;
        termContainer.innerHTML += `<div class="mt-4 text-white">$ <span class="animate-pulse">_</span></div>`;

        // In a real app, we would initialize xterm.js here and connect to WebSocket
        // var term = new Terminal();
        // term.open(termContainer);
    });
</script>
@endpush
@endsection
