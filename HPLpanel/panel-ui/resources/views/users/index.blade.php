@extends('layouts.app')

@section('title', 'User Management')
@section('header', 'User Management')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="bg-brand-green/10 border border-brand-green/20 text-brand-green px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-400/10 border border-red-400/20 text-red-400 px-4 py-3 rounded-lg">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-dark-card p-6 rounded-xl border border-white/5 shadow-xl">
        <h3 class="text-white font-semibold mb-4">Add User</h3>
        <form action="{{ route('users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Name</label>
                <input type="text" name="name" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Email</label>
                <input type="email" name="email" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Password</label>
                <input type="password" name="password" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue" required>
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-gray-500 mb-2">Role</label>
                <select name="role" class="w-full bg-dark-bg/60 text-white border border-white/10 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-brand-blue">
                    <option value="admin">Admin</option>
                    <option value="operator">Operator</option>
                    <option value="support">Support</option>
                    <option value="readonly" selected>Read Only</option>
                </select>
            </div>
            <div class="md:col-span-4">
                <button type="submit" class="bg-gradient-to-r from-brand-blue to-brand-cyan text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                    Create User
                </button>
            </div>
        </form>
    </div>

    <div class="bg-dark-card rounded-xl border border-white/5 overflow-hidden shadow-xl">
        <div class="p-4 border-b border-white/5">
            <h3 class="text-white font-semibold">Users</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-white/5 text-gray-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="p-4">Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">2FA</th>
                        <th class="p-4">Created</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($users as $user)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="p-4 text-white font-medium">{{ $user->name }}</td>
                            <td class="p-4 text-gray-400">{{ $user->email }}</td>
                            <td class="p-4">
                                <form action="{{ route('users.update', $user->id) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="role" class="bg-dark-bg/60 text-white border border-white/10 rounded-lg px-2 py-1 text-xs focus:outline-none focus:border-brand-blue">
                                        <option value="admin" @if($user->role === 'admin') selected @endif>Admin</option>
                                        <option value="operator" @if($user->role === 'operator') selected @endif>Operator</option>
                                        <option value="support" @if($user->role === 'support') selected @endif>Support</option>
                                        <option value="readonly" @if($user->role === 'readonly') selected @endif>Read Only</option>
                                    </select>
                                    <button type="submit" class="text-brand-blue hover:text-brand-cyan text-xs">Update</button>
                                </form>
                            </td>
                            <td class="p-4 text-gray-400">{{ $user->two_factor_enabled ? 'Enabled' : 'Disabled' }}</td>
                            <td class="p-4 text-gray-400">{{ $user->created_at }}</td>
                            <td class="p-4 text-right">
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Delete user {{ $user->email }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition-colors" @if($user->id === auth()->id()) disabled @endif>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
