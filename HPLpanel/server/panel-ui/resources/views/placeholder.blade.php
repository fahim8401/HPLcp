@extends('layouts.app')

@section('title', $title ?? 'Page Under Construction')
@section('header', $title ?? 'Page Under Construction')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200">
    <div class="text-center py-12">
        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-hammer text-blue-500 text-2xl"></i>
        </div>
        <h2 class="text-xl font-semibold text-slate-800 mb-2">{{ $title ?? 'Under Construction' }}</h2>
        <p class="text-slate-500 max-w-md mx-auto">
            This page is currently being built. Check back soon for updates.
        </p>
    </div>
</div>
@endsection
