<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BoostonCP') - God Mode</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        
        /* Dark Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }

        /* Firefox Scrollbar */
        * {
            scrollbar-width: thin;
            scrollbar-color: #334155 #0f172a;
        }
        
        .glass {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .card-gradient {
            background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%);
        }

        .neon-text {
            text-shadow: 0 0 10px rgba(56, 189, 248, 0.5);
        }
    </style>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            bg: '#0B1120', // Deepest Navy
                            panel: '#151e32', // Panel Background
                            card: '#1e293b', // Card Background
                        },
                        brand: {
                            cyan: '#06b6d4', // Cyan-500
                            blue: '#3b82f6', // Blue-500
                            green: '#10b981', // Emerald-500
                            purple: '#8b5cf6', // Violet-500
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark-bg text-gray-300 antialiased h-screen overflow-hidden flex" x-data="{ sidebarOpen: false }">

    <!-- Sidebar -->
    <aside 
        id="sidebar-menu"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
        class="fixed inset-y-0 left-0 z-50 w-64 bg-dark-panel border-r border-white/5 transition-transform duration-300 ease-in-out md:relative md:translate-x-0 flex flex-col"
    >
        <!-- Logo -->
        <div class="h-20 flex flex-col items-center justify-center border-b border-white/5 bg-black/20">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-white font-bold text-xl tracking-wider">
                <i class="fas fa-cube text-brand-cyan"></i>
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-white to-gray-400">BOOSTON<span class="text-brand-cyan">CP</span></span>
            </a>
            <div class="mt-1 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-green animate-pulse"></span>
                <span class="text-[10px] uppercase tracking-widest text-brand-cyan font-bold">
                    @if(auth()->user()->isAdmin()) God Mode Active @else Customer Panel @endif
                </span>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1 custom-scrollbar">
            
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}"
            >
                <i class="fas fa-tachometer-alt w-6 text-center mr-2"></i>
                Dashboard
            </a>

            @if(auth()->user()->isAdmin())
            
            <a href="{{ route('terminal.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('terminal.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-terminal w-6 text-center mr-2"></i> Terminal
            </a>
            
            <a href="{{ route('monitor.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('monitor.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-chart-pie w-6 text-center mr-2"></i> Resource Monitoring
            </a>

            <a href="{{ route('tenants.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('tenants.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-globe w-6 text-center mr-2"></i> Websites
            </a>

            <a href="{{ route('filemanager.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('filemanager.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-folder w-6 text-center mr-2"></i> File Manager
            </a>

            <a href="{{ route('databases.global') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('databases.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-database w-6 text-center mr-2"></i> Databases
            </a>
            
            <a href="{{ route('mail.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('mail.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-envelope w-6 text-center mr-2"></i> Email Accounts
            </a>

            <a href="{{ route('ftp.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('ftp.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-user-friends w-6 text-center mr-2"></i> FTP Accounts
            </a>

            <a href="{{ route('domains.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('domains.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-network-wired w-6 text-center mr-2"></i> DNS
            </a>

            <a href="{{ route('cron.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('cron.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-clock w-6 text-center mr-2"></i> Cron Jobs
            </a>

            <a href="{{ route('backups.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('backups.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-save w-6 text-center mr-2"></i> Backups
            </a>

            <a href="{{ route('migration.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('migration.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-random w-6 text-center mr-2"></i> Migration Center
            </a>

            <a href="{{ route('api.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('api.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-code w-6 text-center mr-2"></i> API Manager
            </a>

            <a href="{{ route('users.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('users.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-users w-6 text-center mr-2"></i> Users
            </a>

            <a href="{{ route('packages.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('packages.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-box-open w-6 text-center mr-2"></i> Packages
            </a>

            <a href="{{ route('malware.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('malware.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-shield-virus w-6 text-center mr-2"></i> Malware Scanner
            </a>

            <a href="{{ route('security.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('security.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-lock w-6 text-center mr-2"></i> Security
            </a>

            <a href="{{ route('appstore.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('appstore.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-shapes w-6 text-center mr-2"></i> App Store
            </a>

            <a href="{{ route('oneclick.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('oneclick.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-mouse-pointer w-6 text-center mr-2"></i> 1 Click Install
            </a>

            <a href="{{ route('php.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('php.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fab fa-php w-6 text-center mr-2"></i> PHP Settings
            </a>

            <a href="{{ route('settings.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('settings.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-cog w-6 text-center mr-2"></i> Settings
            </a>

            <a href="{{ route('tasklogs.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('tasklogs.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-list-ul w-6 text-center mr-2"></i> Task Logs
            </a>

            @else
            <!-- Customer Menu -->
            <a href="{{ route('tenants.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('tenants.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-globe w-6 text-center mr-2"></i> Websites
            </a>

            <a href="{{ route('filemanager.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('filemanager.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-folder w-6 text-center mr-2"></i> File Manager
            </a>

            <a href="{{ route('databases.global') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('databases.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-database w-6 text-center mr-2"></i> Databases
            </a>
            
            <a href="{{ route('mail.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('mail.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-envelope w-6 text-center mr-2"></i> Email Accounts
            </a>

            <a href="{{ route('ftp.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all {{ request()->routeIs('ftp.*') ? 'bg-brand-blue/10 text-brand-cyan border-l-2 border-brand-cyan' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-exchange-alt w-6 text-center mr-2"></i> FTP Accounts
            </a>
            @endif

        </nav>

        <!-- User Profile (Bottom) -->
        <div class="p-4 border-t border-white/5 bg-black/20">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-brand-blue to-brand-cyan flex items-center justify-center text-white font-bold shadow-lg shadow-brand-blue/20">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name ?? 'Administrator' }}</p>
                    <div class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        <p class="text-xs text-gray-400 truncate">Premium</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-white transition-colors">
                        <i class="fas fa-power-off"></i>
                    </button>
                </form>
            </div>
            
            <!-- System Health Bar -->
            <div class="mt-4">
                <div class="flex justify-between text-[10px] text-gray-400 mb-1">
                    <span>System Health</span>
                    <span class="text-brand-green">100%</span>
                </div>
                <div class="w-full bg-gray-700/50 rounded-full h-1">
                    <div class="bg-brand-green h-1 rounded-full w-full shadow-[0_0_10px_rgba(16,185,129,0.5)]"></div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden relative bg-dark-bg" id="main-content">
        <!-- Top Header -->
        <header class="h-16 border-b border-white/5 flex items-center justify-between px-6 z-10 bg-dark-bg/80 backdrop-blur-md">
            <div class="flex items-center gap-4">
                <button 
                    @click="sidebarOpen = !sidebarOpen" 
                    class="md:hidden text-gray-400 hover:text-white"
                >
                    <i class="fas fa-bars fa-lg"></i>
                </button>
                
                <!-- Cloud Infrastructure Pill -->
                <div class="hidden md:flex items-center px-3 py-1 rounded-full bg-white/5 border border-white/10">
                    <span class="text-xs text-gray-400 font-medium tracking-wide">Cloud Infrastructure</span>
                    <span class="mx-2 text-white/20">|</span>
                    <span class="text-[10px] text-brand-cyan font-bold uppercase tracking-wider">Powered by BoostonServer</span>
                </div>
            </div>
            
            <div class="flex items-center gap-6">
                <!-- Clock -->
                <div class="hidden md:flex flex-col items-end" x-data="{ time: new Date() }" x-init="setInterval(() => time = new Date(), 1000)">
                    <span class="text-lg font-mono font-bold text-white" x-text="time.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit', second:'2-digit'})">00:00:00</span>
                    <span class="text-[10px] text-gray-500 uppercase tracking-widest" x-text="time.toLocaleDateString([], {weekday: 'short', day: 'numeric', month: 'short', year: 'numeric'})">MON, 2 FEB 2026</span>
                </div>

                <div class="h-8 w-px bg-white/10 hidden md:block"></div>

                <div class="flex items-center gap-3">
                    <button class="w-9 h-9 rounded-full bg-white/5 hover:bg-white/10 text-gray-400 hover:text-white flex items-center justify-center transition-colors">
                        <i class="fas fa-cog"></i>
                    </button>
                    <button class="w-9 h-9 rounded-full bg-white/5 hover:bg-white/10 text-gray-400 hover:text-white flex items-center justify-center transition-colors relative">
                        <i class="fas fa-bell"></i>
                        <span class="absolute top-2 right-2.5 w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Scrollable Content -->
        <div class="flex-1 overflow-y-auto p-6 custom-scrollbar">
            <!-- Page Title -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-white mb-1">@yield('header', 'Dashboard')</h1>
                <p class="text-gray-500 text-sm">@yield('subheader', 'Comprehensive overview of your neural server infrastructure.')</p>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-lg bg-brand-green/10 border border-brand-green/20 text-brand-green flex items-center gap-3">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
            
            <!-- Footer -->
            <div class="mt-12 pt-6 border-t border-white/5 flex flex-col md:flex-row items-center justify-between text-xs text-gray-600">
                <span class="font-bold text-gray-500">BOOSTON_CP</span>
                <span>&copy; 2026 BoostonServer. All Rights Reserved.</span>
                <div class="flex items-center gap-2 mt-2 md:mt-0">
                    <span class="px-2 py-0.5 rounded bg-brand-green/10 text-brand-green border border-brand-green/20">STABLE VERSION</span>
                    <span class="px-2 py-0.5 rounded bg-brand-purple/10 text-brand-purple border border-brand-purple/20">BUILD v1.0.4</span>
                </div>
            </div>
        </div>
    </main>

    <!-- Overlay for mobile sidebar -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/80 z-40 md:hidden backdrop-blur-sm"></div>

</body>
</html>