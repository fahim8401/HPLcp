@extends('layouts.app')

@section('title', 'FTP Manager')
@section('header', 'FTP Manager')

@section('content')
<div x-data="{ 
    addModalOpen: false, 
    passModalOpen: false,
    portModalOpen: false,
    selectedUser: null,
    togglePassword(id) {
        let el = document.getElementById(id);
        if (el.type === 'password') {
            el.type = 'text';
        } else {
            el.type = 'password';
        }
    }
}" class="space-y-6">

    <!-- Alerts -->
    @if(session('success'))
        <div class="bg-brand-green/10 border border-brand-green/20 text-brand-green px-4 py-3 rounded-lg relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-400/10 border border-red-400/20 text-red-400 px-4 py-3 rounded-lg relative" role="alert">
            <span class="block sm:inline">{{ $errors->first() }}</span>
        </div>
    @endif

    <!-- Info Bar -->
    <div class="bg-brand-blue/10 p-4 rounded-xl flex items-center gap-3 text-sm text-brand-blue border border-brand-blue/20 shadow-[0_0_15px_rgba(59,130,246,0.1)]">
        <i class="fas fa-info-circle text-xl"></i>
        <div>
            <span class="font-medium opacity-70">FTP Address: </span>
            <span class="font-mono font-bold text-white ml-1">ftp://{{ request()->server('SERVER_ADDR') ?? '103.7.4.169' }}:{{ $port ?? 21 }}</span>
        </div>
    </div>

    <!-- Actions & Search -->
    <div class="flex flex-col md:flex-row justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3">
            <button @click="addModalOpen = true" class="bg-gradient-to-r from-brand-green to-emerald-600 hover:from-brand-green/90 hover:to-emerald-600/90 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-[0_0_15px_rgba(16,185,129,0.3)] transition-all transform hover:-translate-y-0.5">
                <i class="fas fa-plus mr-2"></i> Add FTP
            </button>
            <button @click="portModalOpen = true" class="bg-white/5 hover:bg-white/10 text-gray-300 border border-white/10 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Change Port
            </button>
            <button class="bg-white/5 hover:bg-white/10 text-gray-300 border border-white/10 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Log Analysis
            </button>
            
            <div class="flex items-center gap-2 px-3 py-1.5 bg-brand-green/10 text-brand-green rounded-lg text-sm border border-brand-green/20">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-green animate-pulse"></span>
                <span class="font-medium">Pureftpd 1.0.49</span>
            </div>
        </div>

        <div class="relative">
            <input type="text" placeholder="Search FTP user..." class="bg-dark-bg/50 text-white pl-4 pr-10 py-2 border border-white/10 rounded-lg text-sm focus:outline-none focus:border-brand-blue focus:ring-1 focus:ring-brand-blue w-full md:w-64 placeholder-gray-600">
            <button class="absolute right-3 top-2.5 text-gray-500 hover:text-brand-blue transition-colors">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-dark-card rounded-xl border border-white/5 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/5 border-b border-white/5 text-gray-400 font-medium uppercase tracking-wider text-xs">
                    <tr>
                        <th class="p-4 w-10"><input type="checkbox" class="rounded border-white/10 bg-white/5 checked:bg-brand-blue focus:ring-0"></th>
                        <th class="p-4">Username</th>
                        <th class="p-4">Password</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Document Root</th>
                        <th class="p-4">Quota</th>
                        <th class="p-4">Note</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($accounts as $account)
                    <tr class="hover:bg-white/5 transition-colors group">
                        <td class="p-4"><input type="checkbox" class="rounded border-white/10 bg-white/5 checked:bg-brand-blue focus:ring-0"></td>
                        <td class="p-4 font-bold text-white">{{ $account['username'] }}</td>
                        <td class="p-4">
                            <div class="flex items-center gap-2">
                                <input type="password" value="{{ $account['password'] }}" readonly id="pass-{{ $loop->index }}" class="bg-transparent border-none p-0 w-24 text-gray-400 focus:ring-0 font-mono text-xs">
                                <button @click="togglePassword('pass-{{ $loop->index }}')" class="text-gray-500 hover:text-brand-cyan transition-colors">
                                    <i class="far fa-eye"></i>
                                </button>
                                <button class="text-gray-500 hover:text-brand-cyan transition-colors" title="Copy">
                                    <i class="far fa-copy"></i>
                                </button>
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="inline-flex items-center text-brand-green gap-1.5 text-xs font-medium bg-brand-green/10 px-2 py-1 rounded border border-brand-green/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-green animate-pulse"></span> Running
                            </span>
                        </td>
                        <td class="p-4 text-gray-400 font-mono text-xs">{{ $account['root'] ?? '/www/wwwroot' }}</td>
                        <td class="p-4 text-gray-400">Unlimited</td>
                        <td class="p-4 text-gray-500 italic">{{ $account['note'] ?? '' }}</td>
                        <td class="p-4 text-right">
                            <div class="flex items-center justify-end gap-3 opacity-50 group-hover:opacity-100 transition-opacity">
                                <button class="text-brand-blue hover:text-white transition-colors" title="Change Password"><i class="fas fa-key"></i></button>
                                <form action="{{ route('ftp.destroy', $account['username']) }}" method="POST" class="inline" onsubmit="return confirm('Delete FTP account {{ $account['username'] }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-400 transition-colors" title="Delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <i class="fas fa-exchange-alt text-4xl mb-3 opacity-20"></i>
                                <p>No FTP accounts found.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
