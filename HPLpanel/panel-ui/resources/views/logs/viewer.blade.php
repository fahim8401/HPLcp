@extends('layouts.app')

@section('title', 'Log Viewer: ' . $source)
@section('header', 'Log Viewer: ' . $source)

@section('content')
<div x-data="logViewer('{{ $source }}')" class="space-y-6 h-full flex flex-col">

    <!-- Toolbar -->
    <div class="bg-white p-4 rounded-lg shadow-sm border border-slate-200 flex flex-wrap gap-4 items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('logs.index') }}" class="text-slate-500 hover:text-slate-700">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <div class="h-6 w-px bg-slate-200"></div>
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" x-model="query" @keydown.enter="search" placeholder="Search logs..." class="pl-10 pr-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 w-64">
            </div>
            <button @click="search" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">
                Search
            </button>
        </div>

        <div class="flex items-center gap-2">
            <button @click="toggleTail" :class="tailing ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-700'" class="px-3 py-2 rounded-lg text-sm font-medium flex items-center gap-2">
                <i class="fas" :class="tailing ? 'fa-pause' : 'fa-play'"></i>
                <span x-text="tailing ? 'Live Tailing' : 'Resume Tail'"></span>
            </button>
            <button @click="exportLog" class="px-3 py-2 bg-slate-100 text-slate-700 rounded-lg text-sm hover:bg-slate-200 flex items-center gap-2">
                <i class="fas fa-download"></i> Export
            </button>
        </div>
    </div>

    <!-- Log Console -->
    <div class="flex-1 bg-slate-900 rounded-xl shadow-inner overflow-hidden flex flex-col font-mono text-xs md:text-sm">
        <div class="flex-1 overflow-y-auto p-4 space-y-1" id="log-container">
            <template x-for="(log, index) in logs" :key="index">
                <div class="flex gap-3 hover:bg-slate-800/50 p-0.5 rounded">
                    <span class="text-slate-500 shrink-0 select-none" x-text="log.timestamp"></span>
                    <span :class="{
                        'text-red-400': log.level === 'ERROR' || log.level === 'CRITICAL',
                        'text-yellow-400': log.level === 'WARN',
                        'text-blue-400': log.level === 'INFO',
                        'text-slate-300': !['ERROR', 'WARN', 'INFO'].includes(log.level)
                    }" x-text="log.level" class="w-16 shrink-0 font-bold"></span>
                    <span class="text-slate-300 break-all whitespace-pre-wrap" x-text="log.message"></span>
                </div>
            </template>
            <div x-show="logs.length === 0" class="text-slate-500 text-center py-10">
                No logs found.
            </div>
        </div>
    </div>

</div>

<script>
    function logViewer(source) {
        return {
            source: source,
            query: '',
            logs: @json($logs),
            tailing: false,
            interval: null,

            init() {
                this.scrollToBottom();
            },

            scrollToBottom() {
                const container = document.getElementById('log-container');
                container.scrollTop = container.scrollHeight;
            },

            toggleTail() {
                this.tailing = !this.tailing;
                if (this.tailing) {
                    this.interval = setInterval(() => {
                        this.fetchLogs();
                    }, 2000);
                } else {
                    clearInterval(this.interval);
                }
            },

            fetchLogs() {
                // Mock fetch implementation
                // In real app: fetch('/logs/tail?source=' + this.source)
                // For now, we just rely on initial load or search re-loads
                // Real implementation would append new logs to this.logs
            },

            search() {
                this.tailing = false;
                clearInterval(this.interval);
                
                fetch('{{ route("logs.search") }}?source=' + this.source + '&query=' + encodeURIComponent(this.query))
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            this.logs = data.data;
                            this.$nextTick(() => this.scrollToBottom());
                        }
                    });
            },

            exportLog() {
                fetch('{{ route("logs.export") }}?source=' + this.source)
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'ready') {
                            // Mock download
                            alert('Download ready: ' + data.download_url);
                        }
                    });
            }
        }
    }
</script>
@endsection
