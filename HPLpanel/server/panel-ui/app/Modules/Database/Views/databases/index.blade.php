@extends('layouts.app')

@section('title', 'Databases')
@section('header', 'Database Management')

@section('content')
<div class="space-y-6">
    <!-- Toolbar -->
    <div class="flex justify-between items-center">
        <div class="flex gap-2">
            <a href="{{ route('database.servers.index') }}" class="bg-white border border-slate-300 text-slate-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-slate-50">
                <i class="fas fa-server mr-2"></i> Manage Servers
            </a>
        </div>
        <button onclick="document.getElementById('createDbModal').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> Create Database
        </button>
    </div>

    <!-- DB List -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3">Database Name</th>
                    <th class="px-6 py-3">Server</th>
                    <th class="px-6 py-3">Users</th>
                    <th class="px-6 py-3">Size</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($databases as $db)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-6 py-3 font-medium text-slate-900 flex items-center gap-2">
                        <i class="fas fa-database text-slate-400"></i>
                        {{ $db['name'] }}
                    </td>
                    <td class="px-6 py-3 text-slate-500">{{ $db['server_name'] }}</td>
                    <td class="px-6 py-3">
                        @foreach($db['users'] as $user)
                            <span class="px-2 py-1 bg-slate-100 rounded text-xs text-slate-600">{{ $user }}</span>
                        @endforeach
                    </td>
                    <td class="px-6 py-3">{{ $db['size'] }}</td>
                    <td class="px-6 py-3 text-right">
                        <div class="flex justify-end gap-2">
                            <form method="POST" action="{{ route('database.databases.destroy', $db['id']) }}" onsubmit="return confirm('Delete database?');">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 hover:text-red-700" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                        No databases found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="createDbModal" class="hidden fixed inset-0 bg-slate-900/50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-4">Create Database</h3>
        <form method="POST" action="{{ route('database.databases.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Server</label>
                <select name="server_id" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="1">Local MySQL</option>
                    <!-- Iterate servers if available -->
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Database Name</label>
                <input type="text" name="name" class="w-full rounded-lg border-slate-300 text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">New Username</label>
                <input type="text" name="username" class="w-full rounded-lg border-slate-300 text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" class="w-full rounded-lg border-slate-300 text-sm" required>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="document.getElementById('createDbModal').classList.add('hidden')" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg text-sm font-medium">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">Create</button>
            </div>
        </form>
    </div>
</div>
@endsection
