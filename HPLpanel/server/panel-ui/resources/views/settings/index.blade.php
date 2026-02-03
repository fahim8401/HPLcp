@extends('layouts.app')

@section('title', 'System Settings')
@section('header', 'System Settings')

@section('content')
<div x-data="{ activeTab: 'panel' }" class="flex flex-col lg:flex-row gap-6">

    <!-- Sidebar Navigation -->
    <div class="w-full lg:w-64 flex-shrink-0">
        <div class="bg-dark-card shadow-xl rounded-xl border border-white/5 overflow-hidden">
            <nav class="flex flex-col" aria-label="Settings Categories">
                <button @click="activeTab = 'panel'" :class="{'bg-brand-blue/10 text-brand-blue border-l-4 border-brand-blue': activeTab === 'panel', 'text-gray-400 hover:bg-white/5 hover:text-white border-l-4 border-transparent': activeTab !== 'panel'}" class="text-left px-4 py-3 flex items-center text-sm font-medium transition-colors">
                    <i class="fas fa-sliders-h w-6 text-center mr-2"></i> Panel Config
                </button>
                <button @click="activeTab = 'features'" :class="{'bg-brand-blue/10 text-brand-blue border-l-4 border-brand-blue': activeTab === 'features', 'text-gray-400 hover:bg-white/5 hover:text-white border-l-4 border-transparent': activeTab !== 'features'}" class="text-left px-4 py-3 flex items-center text-sm font-medium transition-colors">
                    <i class="fas fa-toggle-on w-6 text-center mr-2"></i> Feature Toggles
                </button>
                <button @click="activeTab = 'services'" :class="{'bg-brand-blue/10 text-brand-blue border-l-4 border-brand-blue': activeTab === 'services', 'text-gray-400 hover:bg-white/5 hover:text-white border-l-4 border-transparent': activeTab !== 'services'}" class="text-left px-4 py-3 flex items-center text-sm font-medium transition-colors">
                    <i class="fas fa-server w-6 text-center mr-2"></i> Services
                </button>
                <button @click="activeTab = 'security'" :class="{'bg-brand-blue/10 text-brand-blue border-l-4 border-brand-blue': activeTab === 'security', 'text-gray-400 hover:bg-white/5 hover:text-white border-l-4 border-transparent': activeTab !== 'security'}" class="text-left px-4 py-3 flex items-center text-sm font-medium transition-colors">
                    <i class="fas fa-shield-alt w-6 text-center mr-2"></i> Security
                </button>
                <button @click="activeTab = 'backup'" :class="{'bg-brand-blue/10 text-brand-blue border-l-4 border-brand-blue': activeTab === 'backup', 'text-gray-400 hover:bg-white/5 hover:text-white border-l-4 border-transparent': activeTab !== 'backup'}" class="text-left px-4 py-3 flex items-center text-sm font-medium transition-colors">
                    <i class="fas fa-save w-6 text-center mr-2"></i> Backups
                </button>
                <button @click="activeTab = 'update'" :class="{'bg-brand-blue/10 text-brand-blue border-l-4 border-brand-blue': activeTab === 'update', 'text-gray-400 hover:bg-white/5 hover:text-white border-l-4 border-transparent': activeTab !== 'update'}" class="text-left px-4 py-3 flex items-center text-sm font-medium transition-colors">
                    <i class="fas fa-sync w-6 text-center mr-2"></i> Updates
                </button>
                <button @click="activeTab = 'history'" :class="{'bg-brand-blue/10 text-brand-blue border-l-4 border-brand-blue': activeTab === 'history', 'text-gray-400 hover:bg-white/5 hover:text-white border-l-4 border-transparent': activeTab !== 'history'}" class="text-left px-4 py-3 flex items-center text-sm font-medium transition-colors">
                    <i class="fas fa-history w-6 text-center mr-2"></i> History & Rollback
                </button>
            </nav>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 space-y-6">

        <!-- Panel Config -->
        <div x-show="activeTab === 'panel'" class="bg-dark-card shadow-xl rounded-xl border border-white/5 p-6" style="display: none;">
            <h3 class="text-lg font-bold text-white mb-4">Panel Configuration</h3>
            <form action="{{ route('settings.update') }}" method="POST">
                @csrf
                <input type="hidden" name="category" value="panel">
                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Panel Name</label>
                        <input type="text" name="panel_name" value="{{ $settings['panel']['panel_name'] ?? 'BoostonCP' }}" class="w-full bg-dark-bg text-white rounded-lg border border-white/10 p-2.5 focus:border-brand-blue focus:ring-1 focus:ring-brand-blue outline-none">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Listen Port</label>
                        <input type="number" name="port" value="{{ $settings['panel']['port'] ?? 8888 }}" class="w-full bg-dark-bg text-white rounded-lg border border-white/10 p-2.5 focus:border-brand-blue focus:ring-1 focus:ring-brand-blue outline-none">
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" class="bg-brand-blue hover:bg-brand-blue/90 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-lg shadow-brand-blue/30 transition-all transform hover:-translate-y-0.5">Save Changes</button>
                </div>
            </form>
        </div>

        <!-- Features (Placeholder for other tabs) -->
        <div x-show="activeTab !== 'panel'" class="bg-dark-card shadow-xl rounded-xl border border-white/5 p-6 flex flex-col items-center justify-center min-h-[300px] text-gray-500">
            <i class="fas fa-cogs text-6xl mb-4 opacity-20"></i>
            <p>Settings for <span x-text="activeTab" class="font-bold text-brand-blue"></span> will be available soon.</p>
        </div>

    </div>
</div>
@endsection
