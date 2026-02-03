@extends('layouts.app')

@section('title', 'PHP Extensions')
@section('header', 'PHP ' . $version . ' Extensions')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div class="flex gap-2">
            <a href="{{ route('php.versions.index') }}" class="bg-white border border-slate-300 text-slate-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-slate-50">
                <i class="fas fa-arrow-left mr-2"></i> Back to Versions
            </a>
        </div>
        <div class="relative">
            <input type="text" placeholder="Search extensions..." class="pl-10 pr-4 py-2 rounded-lg border-slate-300 text-sm focus:ring-blue-500 focus:border-blue-500">
            <i class="fas fa-search absolute left-3 top-2.5 text-slate-400 text-sm"></i>
        </div>
    </div>

    <!-- Installed -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-semibold text-slate-800">Installed Extensions</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($installed as $ext)
                <div class="flex flex-col items-center p-4 bg-slate-50 rounded-lg border border-slate-100 group hover:border-blue-200 hover:shadow-sm transition-all relative">
                    <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <form method="POST" action="{{ route('php.extensions.store') }}">
                            @csrf
                            <input type="hidden" name="version" value="{{ $version }}">
                            <input type="hidden" name="extension" value="{{ $ext }}">
                            <input type="hidden" name="action" value="uninstall">
                            <button type="submit" class="text-red-400 hover:text-red-600"><i class="fas fa-times"></i></button>
                        </form>
                    </div>
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm mb-3 text-blue-500">
                        <i class="fas fa-puzzle-piece"></i>
                    </div>
                    <span class="font-medium text-slate-800 text-sm">{{ $ext }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Available -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-semibold text-slate-800">Available to Install</h3>
        </div>
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3">Extension</th>
                    <th class="px-6 py-3">Description</th>
                    <th class="px-6 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($available as $ext)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-6 py-3 font-medium text-slate-900">{{ $ext }}</td>
                    <td class="px-6 py-3 text-slate-500">PHP {{ $version }} extension</td>
                    <td class="px-6 py-3 text-right">
                        <form method="POST" action="{{ route('php.extensions.store') }}">
                            @csrf
                            <input type="hidden" name="version" value="{{ $version }}">
                            <input type="hidden" name="extension" value="{{ $ext }}">
                            <input type="hidden" name="action" value="install">
                            <button type="submit" class="bg-slate-100 hover:bg-green-600 hover:text-white text-slate-700 px-3 py-1.5 rounded text-xs font-medium transition-colors">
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
@endsection
