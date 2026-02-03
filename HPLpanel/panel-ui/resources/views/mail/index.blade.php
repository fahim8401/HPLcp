@extends('layouts.app')

@section('title', 'Mail Server')

@section('content')
<div class="p-6" x-data="mailManager()">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                <i class="fas fa-envelope text-brand-purple drop-shadow-[0_0_5px_rgba(139,92,246,0.5)]"></i> Mail Server
            </h1>
            <p class="text-gray-400 mt-1">Manage email services, domains, and anti-spam protection.</p>
        </div>
        <div class="flex items-center gap-3" x-show="status.installed">
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-medium border"
                 :class="status.enabled ? 'bg-brand-green/10 text-brand-green border-brand-green/20' : 'bg-white/5 text-gray-400 border-white/10'">
                <div class="w-2 h-2 rounded-full shadow-[0_0_5px_currentColor]" :class="status.enabled ? 'bg-brand-green animate-pulse' : 'bg-gray-400'"></div>
                <span x-text="status.enabled ? 'Service Running' : 'Service Stopped'"></span>
            </div>
            <button @click="fetchStatus()" class="p-2 text-gray-400 hover:text-brand-purple transition-colors" title="Refresh Status">
                <i class="fas fa-sync-alt" :class="loading ? 'animate-spin' : ''"></i>
            </button>
        </div>
    </div>

    <!-- INSTALL WIZARD -->
    <div x-show="!status.installed && !loading" x-cloak>
        <div class="bg-dark-card rounded-xl shadow-2xl border border-white/5 max-w-4xl mx-auto overflow-hidden neon-glow">
            <div class="bg-gradient-to-r from-brand-purple to-indigo-600 px-8 py-6 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10 blur-2xl"></div>
                <h2 class="text-xl font-bold relative z-10">Mail Server Setup Wizard</h2>
                <p class="text-purple-100 mt-1 relative z-10">Configure your Postfix & Dovecot mail server in a few steps.</p>
            </div>
            
            <div class="p-8">
                <!-- Wizard Steps Indicator -->
                <div class="flex items-center justify-between mb-8 relative">
                    <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-1 bg-white/5 -z-10"></div>
                    <template x-for="(s, index) in steps">
                        <div class="flex flex-col items-center bg-dark-card px-2">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold border-2 transition-all shadow-[0_0_10px_rgba(0,0,0,0.5)]"
                                 :class="step > index + 1 ? 'bg-brand-green border-brand-green text-white shadow-[0_0_10px_rgba(16,185,129,0.5)]' : (step === index + 1 ? 'border-brand-purple text-brand-purple bg-brand-purple/10 shadow-[0_0_10px_rgba(139,92,246,0.5)]' : 'border-white/10 text-gray-500 bg-dark-card')">
                                <span x-show="step <= index + 1" x-text="index + 1"></span>
                                <i x-show="step > index + 1" class="fas fa-check"></i>
                            </div>
                            <span class="text-xs font-medium mt-2 uppercase tracking-wide" :class="step === index + 1 ? 'text-brand-purple' : 'text-gray-500'" x-text="s"></span>
                        </div>
                    </template>
                </div>

                <!-- Step 1: Features -->
                <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                    <h3 class="text-lg font-bold text-white mb-4">Choose Features</h3>
                    <div class="space-y-4">
                        <label class="flex items-start p-4 border rounded-lg cursor-pointer hover:bg-white/5 transition-colors" :class="installForm.features.includes('smtp') ? 'border-brand-purple bg-brand-purple/5 ring-1 ring-brand-purple/50' : 'border-white/10'">
                            <input type="checkbox" value="smtp" checked disabled class="mt-1 mr-3 text-brand-purple focus:ring-brand-purple bg-dark-bg border-white/10 rounded">
                            <div>
                                <span class="font-bold text-white block">SMTP Server (Postfix)</span>
                                <span class="text-sm text-gray-400">Required. Handles sending and receiving emails.</span>
                            </div>
                        </label>
                        <label class="flex items-start p-4 border rounded-lg cursor-pointer hover:bg-white/5 transition-colors" :class="installForm.features.includes('imap') ? 'border-brand-purple bg-brand-purple/5 ring-1 ring-brand-purple/50' : 'border-white/10'">
                            <input type="checkbox" value="imap" x-model="installForm.features" class="mt-1 mr-3 text-brand-purple focus:ring-brand-purple bg-dark-bg border-white/10 rounded">
                            <div>
                                <span class="font-bold text-white block">IMAP/POP3 Server (Dovecot)</span>
                                <span class="text-sm text-gray-400">Enable if you want to host mailboxes and read email.</span>
                            </div>
                        </label>
                        <label class="flex items-start p-4 border rounded-lg cursor-pointer hover:bg-white/5 transition-colors" :class="installForm.features.includes('rspamd') ? 'border-brand-purple bg-brand-purple/5 ring-1 ring-brand-purple/50' : 'border-white/10'">
                            <input type="checkbox" value="rspamd" x-model="installForm.features" class="mt-1 mr-3 text-brand-purple focus:ring-brand-purple bg-dark-bg border-white/10 rounded">
                            <div>
                                <span class="font-bold text-white block">Spam Filtering (Rspamd)</span>
                                <span class="text-sm text-gray-400">Highly recommended. Filters spam and signs outgoing mail (DKIM).</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Step 2: Host Identity -->
                <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                    <h3 class="text-lg font-bold text-white mb-4">Host Identity</h3>
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Mail Server Hostname (FQDN)</label>
                            <input type="text" x-model="installForm.hostname" placeholder="mail.example.com" class="w-full bg-dark-bg text-white rounded-lg border border-white/10 p-3 focus:border-brand-purple focus:ring-1 focus:ring-brand-purple outline-none placeholder-gray-600">
                            <p class="text-xs text-gray-500 mt-2">Must resolve to this server's IP. Ensure Reverse DNS (PTR) is set for this IP.</p>
                        </div>
                        <div class="bg-yellow-500/10 border border-yellow-500/20 rounded-lg p-4 flex gap-3">
                            <i class="fas fa-exclamation-triangle text-yellow-500 mt-0.5"></i>
                            <div>
                                <h4 class="text-sm font-bold text-yellow-500">TLS Certificate</h4>
                                <p class="text-sm text-yellow-600/80 mt-1">A Let's Encrypt certificate will be automatically requested for this hostname.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Auth & Security -->
                <div x-show="step === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                    <h3 class="text-lg font-bold text-white mb-4">Security Presets</h3>
                    <!-- ... (Security content would go here, themed similarly) ... -->
                    <p class="text-gray-400">Security settings are configured automatically based on best practices.</p>
                </div>
                
                <!-- Navigation -->
                <div class="mt-8 flex justify-between border-t border-white/5 pt-6">
                     <button x-show="step > 1" @click="step--" class="px-6 py-2.5 rounded-lg border border-white/10 text-gray-300 hover:text-white hover:bg-white/5 transition-colors font-medium">
                        Back
                    </button>
                    <div class="flex-1"></div> <!-- Spacer -->
                    <button x-show="step < 3" @click="step++" class="px-6 py-2.5 bg-brand-purple hover:bg-brand-purple/90 text-white rounded-lg font-bold shadow-lg shadow-brand-purple/30 transition-all transform hover:-translate-y-0.5">
                        Next Step <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                     <button x-show="step === 3" @click="install()" class="px-6 py-2.5 bg-brand-green hover:bg-brand-green/90 text-white rounded-lg font-bold shadow-lg shadow-brand-green/30 transition-all transform hover:-translate-y-0.5">
                        Install Mail Server <i class="fas fa-check ml-2"></i>
                    </button>
                </div>

            </div>
        </div>
    </div>
    
    <!-- DASHBOARD (If installed) -->
    <div x-show="status.installed" x-cloak class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Sidebar Menu -->
        <div class="col-span-1 space-y-4">
             <div class="bg-dark-card rounded-xl border border-white/5 p-4 shadow-lg">
                <nav class="space-y-1">
                    <a href="#" class="flex items-center px-4 py-3 text-brand-purple bg-brand-purple/10 rounded-lg font-medium border border-brand-purple/20">
                        <i class="fas fa-tachometer-alt w-6"></i> Overview
                    </a>
                    <a href="#" class="flex items-center px-4 py-3 text-gray-400 hover:text-white hover:bg-white/5 rounded-lg transition-colors">
                        <i class="fas fa-globe w-6"></i> Domains
                    </a>
                     <a href="#" class="flex items-center px-4 py-3 text-gray-400 hover:text-white hover:bg-white/5 rounded-lg transition-colors">
                        <i class="fas fa-users w-6"></i> Mailboxes
                    </a>
                     <a href="#" class="flex items-center px-4 py-3 text-gray-400 hover:text-white hover:bg-white/5 rounded-lg transition-colors">
                        <i class="fas fa-list w-6"></i> Queue
                    </a>
                </nav>
             </div>
        </div>
        
        <!-- Main Content Area -->
        <div class="col-span-2">
             <div class="bg-dark-card rounded-xl border border-white/5 p-6 shadow-lg h-full flex flex-col items-center justify-center text-center text-gray-500 min-h-[300px]">
                <i class="fas fa-envelope-open-text text-6xl mb-4 opacity-20"></i>
                <p>Select a menu item to manage your mail server.</p>
             </div>
        </div>
    </div>

</div>

<script>
    function mailManager() {
        return {
            loading: false,
            step: 1,
            status: { installed: false, enabled: false },
            installForm: {
                features: ['smtp', 'imap', 'rspamd'],
                hostname: ''
            },
            init() {
                // Mock status check
                // this.fetchStatus();
            },
            fetchStatus() {
                this.loading = true;
                setTimeout(() => {
                    this.loading = false;
                    // Mock response
                }, 1000);
            },
            install() {
                alert('Install wizard mock - would submit to backend now.');
                this.status.installed = true;
                this.status.enabled = true;
            }
        }
    }
</script>
@endsection
