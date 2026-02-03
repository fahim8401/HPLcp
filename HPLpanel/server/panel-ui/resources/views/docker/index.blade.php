@extends('layouts.app')

@section('title', 'Docker Management')
@section('header', 'Docker Management')

@section('content')
<div x-data="{ tab: 'containers' }" class="space-y-6">

    <!-- Alerts -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ $errors->first() }}</span>
        </div>
    @endif

    <!-- Tabs -->
    <div class="border-b border-slate-200">
        <nav class="-mb-px flex gap-6" aria-label="Tabs">
            <button @click="tab = 'containers'" :class="{ 'border-blue-500 text-blue-600': tab === 'containers', 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300': tab !== 'containers' }" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Containers
            </button>
            <button @click="tab = 'images'" :class="{ 'border-blue-500 text-blue-600': tab === 'images', 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300': tab !== 'images' }" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Images
            </button>
        </nav>
    </div>

    <!-- Containers Tab -->
    <div x-show="tab === 'containers'" class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h3 class="font-semibold text-slate-800">Container List</h3>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">
                <i class="fas fa-plus"></i> Run Container
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Image</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Ports</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($containers as $container)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-3 font-mono text-xs text-slate-500">{{ substr($container['id'], 0, 12) }}</td>
                        <td class="px-6 py-3 font-medium text-slate-900">{{ $container['name'] }}</td>
                        <td class="px-6 py-3 text-slate-600">{{ $container['image'] }}</td>
                        <td class="px-6 py-3">
                            @if($container['state'] == 'running')
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Running</span>
                            @else
                                <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded-full text-xs font-medium">Exited</span>
                            @endif
                            <div class="text-xs text-slate-400 mt-1">{{ $container['status'] }}</div>
                        </td>
                        <td class="px-6 py-3 font-mono text-xs text-slate-500">{{ $container['ports'] }}</td>
                        <td class="px-6 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <form action="{{ route('docker.action') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $container['id'] }}">
                                    @if($container['state'] == 'running')
                                        <input type="hidden" name="action" value="stop">
                                        <button type="submit" class="text-slate-400 hover:text-red-600" title="Stop">
                                            <i class="fas fa-stop"></i>
                                        </button>
                                        <button type="submit" name="action" value="restart" class="text-slate-400 hover:text-blue-600 ml-2" title="Restart">
                                            <i class="fas fa-redo"></i>
                                        </button>
                                    @else
                                        <input type="hidden" name="action" value="start">
                                        <button type="submit" class="text-slate-400 hover:text-green-600" title="Start">
                                            <i class="fas fa-play"></i>
                                        </button>
                                    @endif
                                </form>
                                <button class="text-slate-400 hover:text-red-600 ml-2" title="Remove">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                            No containers found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Images Tab -->
    <div x-show="tab === 'images'" style="display: none;" class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h3 class="font-semibold text-slate-800">Image List</h3>
            <button class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">
                <i class="fas fa-download"></i> Pull Image
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Repository</th>
                        <th class="px-6 py-3">Tag</th>
                        <th class="px-6 py-3">Size</th>
                        <th class="px-6 py-3">Created</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($images as $image)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-3 font-mono text-xs text-slate-500">{{ substr($image['id'], 7, 12) }}</td>
                        <td class="px-6 py-3 font-medium text-slate-900">{{ $image['repository'] }}</td>
                        <td class="px-6 py-3 text-slate-600">
                            <span class="px-2 py-1 bg-slate-100 rounded text-xs">{{ $image['tag'] }}</span>
                        </td>
                        <td class="px-6 py-3">{{ $image['size'] }}</td>
                        <td class="px-6 py-3 text-slate-500">{{ $image['created'] }}</td>
                        <td class="px-6 py-3 text-right">
                            <button class="text-slate-400 hover:text-red-600" title="Remove">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                            No images found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
