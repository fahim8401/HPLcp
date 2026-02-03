@extends('layouts.app')

@section('title', 'Extensions')
@section('header', 'Software Store')

@section('content')
<div class="space-y-6">
    <!-- Installed Extensions -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <h3 class="font-semibold text-slate-800">Installed Software</h3>
            <span class="text-xs text-slate-500">{{ count($installed) }} items installed</span>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($installed as $ext)
                <div class="flex flex-col items-center p-4 bg-slate-50 rounded-lg border border-slate-100 group hover:border-blue-200 hover:shadow-sm transition-all">
                    <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-sm mb-3 text-green-500 text-xl">
                        <i class="fas fa-check"></i>
                    </div>
                    <span class="font-medium text-slate-800 text-sm">{{ $ext }}</span>
                    <span class="text-xs text-green-600 mt-1">Active</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Available Extensions -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-semibold text-slate-800">Available for Install</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Software Name</th>
                        <th class="px-6 py-3">Description</th>
                        <th class="px-6 py-3">Version</th>
                        <th class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($available as $ext)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-4 font-medium text-slate-900 flex items-center gap-3">
                            <div class="w-8 h-8 rounded bg-slate-100 flex items-center justify-center text-slate-500">
                                <i class="fas fa-box"></i>
                            </div>
                            {{ $ext }}
                        </td>
                        <td class="px-6 py-4 text-slate-500">
                            PHP Extension for {{ $ext }} support.
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-slate-500">8.1</td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" action="{{ route('extensions.store') }}">
                                @csrf
                                <input type="hidden" name="extension" value="{{ $ext }}">
                                <button type="submit" class="bg-slate-100 hover:bg-blue-600 hover:text-white text-slate-700 px-4 py-2 rounded-lg text-xs font-medium transition-colors">
                                    Install
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
