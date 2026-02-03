@extends('layouts.app')

@section('title', 'My Account')
@section('header', 'My Account')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'profile' }">

    <!-- Tabs -->
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button @click="activeTab = 'profile'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'profile', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'profile'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Profile
            </button>
            <button @click="activeTab = 'security'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'security', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'security'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Security & 2FA
            </button>
            <button @click="activeTab = 'sessions'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'sessions', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'sessions'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Active Sessions
            </button>
            <button @click="activeTab = 'tokens'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'tokens', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'tokens'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                API Tokens
            </button>
             <button @click="activeTab = 'audit'" :class="{'border-indigo-500 text-indigo-600': activeTab === 'audit', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'audit'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Audit Log
            </button>
        </nav>
    </div>

    <!-- Profile Tab -->
    <div x-show="activeTab === 'profile'" class="space-y-6">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Personal Information</h3>
            </div>
            <div class="border-t border-gray-200">
                <form action="{{ route('account.update_profile') }}" method="POST" class="p-6 space-y-6 max-w-2xl">
                    @csrf
                    <div class="grid grid-cols-6 gap-6">
                        <div class="col-span-6 sm:col-span-4">
                            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                            <input type="text" name="username" id="username" value="{{ $profile['username'] }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ $profile['email'] }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                        </div>

                        <div class="col-span-6">
                             <span class="text-sm text-gray-500">Role: <strong class="text-gray-900">{{ $profile['role'] }}</strong></span>
                             <span class="ml-4 text-sm text-gray-500">Tenants: <strong class="text-gray-900">{{ implode(', ', $profile['tenants']) }}</strong></span>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Save Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Security Tab -->
    <div x-show="activeTab === 'security'" class="space-y-6">
        
        <!-- Change Password -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Change Password</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Last changed: {{ $profile['password_changed'] }}</p>
            </div>
            <div class="border-t border-gray-200 p-6">
                <form action="{{ route('account.change_password') }}" method="POST" class="max-w-2xl space-y-6">
                    @csrf
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password</label>
                        <input type="password" name="current_password" id="current_password" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label for="new_password" class="block text-sm font-medium text-gray-700">New Password</label>
                        <input type="password" name="new_password" id="new_password" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" required class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 2FA -->
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
             <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Two-Factor Authentication</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        Add additional security to your account using TOTP apps like Google Authenticator.
                    </p>
                </div>
                 <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $profile['two_fa_enabled'] ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $profile['two_fa_enabled'] ? 'Enabled' : 'Disabled' }}
                </span>
            </div>
            <div class="border-t border-gray-200 p-6">
                <form action="{{ route('account.toggle_2fa') }}" method="POST">
                    @csrf
                    @if($profile['two_fa_enabled'])
                        <p class="text-sm text-gray-600 mb-4">2FA is currently enabled. Disabling it will lower your account security.</p>
                        <button type="submit" name="disable" value="1" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Disable 2FA
                        </button>
                    @else
                        <p class="text-sm text-gray-600 mb-4">Click below to enable 2FA. You will be shown a QR code to scan.</p>
                         <button type="submit" name="enable" value="1" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Enable 2FA
                        </button>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <!-- Sessions Tab -->
    <div x-show="activeTab === 'sessions'" class="space-y-6">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Active Sessions</h3>
            </div>
            <ul class="divide-y divide-gray-200">
                @foreach($sessions as $session)
                <li class="px-4 py-4 sm:px-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-indigo-600 truncate">
                                {{ $session['ip'] }} <span class="text-gray-500 text-xs">({{ $session['location'] }})</span>
                            </p>
                            <p class="text-sm text-gray-500">{{ $session['user_agent'] }}</p>
                            <p class="text-xs text-gray-400 mt-1">
                                Last active: {{ $session['last_active'] }}
                                @if($session['is_current'])
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                        Current Device
                                    </span>
                                @endif
                            </p>
                        </div>
                        <div>
                             @if(!$session['is_current'])
                            <form action="{{ route('account.revoke_session') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $session['id'] }}">
                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">Revoke</button>
                            </form>
                            @endif
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Tokens Tab -->
    <div x-show="activeTab === 'tokens'" class="space-y-6">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                <h3 class="text-lg leading-6 font-medium text-gray-900">API Tokens</h3>
                
                <!-- Create Token Form (Simplified inline) -->
                <form action="{{ route('account.create_token') }}" method="POST" class="flex space-x-2">
                    @csrf
                    <input type="text" name="name" placeholder="Token Name" required class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block sm:text-sm border-gray-300 rounded-md">
                    <!-- Hidden scopes for simple UI -->
                    <input type="hidden" name="scopes[]" value="read"> 
                    <button type="submit" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none">
                        Create
                    </button>
                </form>
            </div>
            <div class="border-t border-gray-200">
                 <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Used</th>
                            <th scope="col" class="relative px-6 py-3"><span class="sr-only">Revoke</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($tokens as $token)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $token['name'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $token['created'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $token['last_used'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <form action="{{ route('account.revoke_token') }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $token['id'] }}">
                                    <button type="submit" class="text-red-600 hover:text-red-900">Revoke</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">No active tokens.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Audit Log Tab -->
    <div x-show="activeTab === 'audit'" class="space-y-6">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Activity</h3>
            </div>
             <div class="flex flex-col">
                <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                        <div class="border-t border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($auditLogs as $log)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $log['action'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log['details'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log['ip'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $log['timestamp'] }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">No activity recorded.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
