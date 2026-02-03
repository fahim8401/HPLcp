@extends('layouts.app')

@section('title', 'Security Center')
@section('header', 'Security Center')

@section('content')
<div x-data="securityDashboard()" x-init="init()" class="space-y-6">

    <!-- Security Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- System Status -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 flex flex-col justify-between">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-full flex items-center justify-center bg-blue-100 text-blue-600">
                    <i class="fas fa-shield-alt text-lg"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-800">System Status</h3>
                    <p class="text-xs text-slate-500">Overall Security Posture</p>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-2xl font-bold" :class="secureScore > 80 ? 'text-green-600' : 'text-orange-600'" x-text="secureScore > 80 ? 'Secure' : 'Attention'">Loading...</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2">
                    <div class="h-1.5 rounded-full transition-all duration-1000" :class="secureScore > 80 ? 'bg-green-500' : 'bg-orange-500'" :style="'width: ' + secureScore + '%'"></div>
                </div>
            </div>
        </div>

        <!-- Firewall Status -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center" :class="status.firewall.enabled ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'">
                        <i class="fas fa-fire text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800">Firewall</h3>
                        <p class="text-xs text-slate-500" x-text="status.firewall.enabled ? 'Active & Protecting' : 'Disabled'">Checking...</p>
                    </div>
                </div>
                <div class="relative inline-block w-10 mr-2 align-middle select-none transition duration-200 ease-in">
                    <input type="checkbox" name="toggle" id="firewall-toggle" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer" :checked="status.firewall.enabled" @click.prevent="toggleFirewall(!status.firewall.enabled)"/>
                    <label for="firewall-toggle" class="toggle-label block overflow-hidden h-5 rounded-full bg-slate-300 cursor-pointer" :class="{'bg-green-500': status.firewall.enabled}"></label>
                </div>
            </div>
            <p class="text-sm text-slate-600 mt-2">
                <span x-text="status.firewall.rules ? status.firewall.rules.length : 0">0</span> active rules.
                <button @click="tab = 'firewall'" class="text-blue-600 hover:text-blue-700 text-xs font-medium ml-1">Manage Rules</button>
            </p>
        </div>

        <!-- Fail2Ban -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
             <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full flex items-center justify-center" :class="status.fail2ban.enabled ? 'bg-purple-100 text-purple-600' : 'bg-slate-100 text-slate-400'">
                    <i class="fas fa-ban text-lg"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-800">Intrusion Prevention</h3>
                    <p class="text-xs text-slate-500" x-text="status.fail2ban.enabled ? 'Fail2Ban Active' : 'Fail2Ban Inactive'">Checking...</p>
                </div>
            </div>
            <div class="flex gap-4 text-sm">
                <div>
                    <span class="block font-bold text-slate-800" x-text="status.fail2ban.jails ? status.fail2ban.jails.length : 0">0</span>
                    <span class="text-xs text-slate-500">Active Jails</span>
                </div>
                <div>
                    <span class="block font-bold text-slate-800" x-text="status.fail2ban.banned_count || 0">0</span>
                    <span class="text-xs text-slate-500">Banned IPs</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Tabs -->
    <div x-data="{ tab: 'firewall' }" class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="border-b border-slate-200 bg-slate-50">
            <nav class="flex -mb-px">
                <button @click="tab = 'firewall'" :class="{'border-blue-500 text-blue-600': tab === 'firewall', 'border-transparent text-slate-500 hover:text-slate-700': tab !== 'firewall'}" class="px-6 py-4 text-sm font-medium border-b-2">
                    Firewall Rules
                </button>
                <button @click="tab = 'ssh'" :class="{'border-blue-500 text-blue-600': tab === 'ssh', 'border-transparent text-slate-500 hover:text-slate-700': tab !== 'ssh'}" class="px-6 py-4 text-sm font-medium border-b-2">
                    SSH Hardening
                </button>
            </nav>
        </div>

        <!-- Firewall Tab -->
        <div x-show="tab === 'firewall'" class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-slate-800">Active Rules</h3>
                <div class="flex gap-2">
                     <button @click="applyProfile('web')" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 px-3 py-1.5 rounded text-sm font-medium transition-colors shadow-sm">
                        <i class="fas fa-layer-group mr-1"></i> Web Profile
                    </button>
                    <button @click="addRuleModal = true" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium transition-colors shadow-sm flex items-center gap-2">
                        <i class="fas fa-plus"></i> Add Rule
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto border rounded-lg">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-medium border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3">Rule</th>
                            <th class="px-6 py-3">Action</th>
                            <th class="px-6 py-3">From</th>
                            <th class="px-6 py-3 text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="rule in status.firewall.rules">
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3 font-mono text-xs" x-text="rule"></td>
                                <td class="px-6 py-3">
                                    <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-700" x-show="rule.includes('ALLOW')">ALLOW</span>
                                    <span class="px-2 py-1 rounded text-xs bg-red-100 text-red-700" x-show="!rule.includes('ALLOW')">DENY</span>
                                </td>
                                <td class="px-6 py-3 text-slate-500">Anywhere</td>
                                <td class="px-6 py-3 text-right">
                                    <button class="text-slate-400 hover:text-red-600" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="!status.firewall.rules || status.firewall.rules.length === 0">
                            <td colspan="4" class="px-6 py-8 text-center text-slate-400">No active rules found.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SSH Tab -->
        <div x-show="tab === 'ssh'" class="p-6 space-y-6" style="display: none;">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- SSH Port -->
                <div class="bg-slate-50 p-5 rounded-lg border border-slate-200">
                    <h4 class="font-medium text-slate-800 mb-2">SSH Port</h4>
                    <p class="text-sm text-slate-500 mb-4">Current port for SSH connections.</p>
                    <div class="flex gap-2">
                        <input type="number" x-model="sshForm.port" class="w-24 border-slate-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                        <button @click="updateSSH('port')" class="bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 px-3 py-1.5 rounded text-sm font-medium shadow-sm">
                            Change
                        </button>
                    </div>
                </div>

                <!-- Root Login -->
                <div class="bg-slate-50 p-5 rounded-lg border border-slate-200 flex justify-between items-center">
                    <div>
                        <h4 class="font-medium text-slate-800 mb-1">Root Login</h4>
                        <p class="text-sm text-slate-500">Allow root user to login via SSH.</p>
                    </div>
                    <div class="relative inline-block w-10 align-middle select-none transition duration-200 ease-in">
                        <input type="checkbox" id="root-toggle" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer" :checked="status.ssh.root_login" @click.prevent="updateSSH('root_login')"/>
                        <label for="root-toggle" class="toggle-label block overflow-hidden h-5 rounded-full bg-slate-300 cursor-pointer" :class="{'bg-green-500': status.ssh.root_login}"></label>
                    </div>
                </div>

                <!-- Password Auth -->
                <div class="bg-slate-50 p-5 rounded-lg border border-slate-200 flex justify-between items-center">
                    <div>
                        <h4 class="font-medium text-slate-800 mb-1">Password Authentication</h4>
                        <p class="text-sm text-slate-500">Allow logging in with passwords (disable for key-only).</p>
                    </div>
                    <div class="relative inline-block w-10 align-middle select-none transition duration-200 ease-in">
                        <input type="checkbox" id="pass-toggle" class="toggle-checkbox absolute block w-5 h-5 rounded-full bg-white border-4 appearance-none cursor-pointer" :checked="status.ssh.password_auth" @click.prevent="updateSSH('password_auth')"/>
                        <label for="pass-toggle" class="toggle-label block overflow-hidden h-5 rounded-full bg-slate-300 cursor-pointer" :class="{'bg-green-500': status.ssh.password_auth}"></label>
                    </div>
                </div>
            </div>
            
            <div class="bg-blue-50 border border-blue-100 text-blue-700 px-4 py-3 rounded-lg text-sm flex gap-3">
                <i class="fas fa-info-circle mt-0.5"></i>
                <p>Changes to SSH configuration will restart the SSH service. Ensure you have alternative access or verified the new settings to avoid lockout.</p>
            </div>
        </div>

    </div>

    <!-- Add Rule Modal -->
    <div x-show="addRuleModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true" @click="addRuleModal = false">
                <div class="absolute inset-0 bg-slate-900 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-slate-900 mb-4">Add Firewall Rule</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Action</label>
                            <select x-model="newRule.action" class="w-full border-slate-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                <option value="allow">Allow</option>
                                <option value="deny">Deny</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Port</label>
                                <input type="number" x-model="newRule.port" placeholder="e.g. 8080" class="w-full border-slate-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Protocol</label>
                                <select x-model="newRule.proto" class="w-full border-slate-300 rounded shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <option value="tcp">TCP</option>
                                    <option value="udp">UDP</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="addRule" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">Add Rule</button>
                    <button type="button" @click="addRuleModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Cancel</button>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function securityDashboard() {
        return {
            loading: false,
            addRuleModal: false,
            secureScore: 50,
            status: {
                firewall: { enabled: false, rules: [] },
                ssh: { port: '22', root_login: true, password_auth: true },
                fail2ban: { enabled: false, jails: [], banned_count: 0 }
            },
            newRule: { action: 'allow', port: '', proto: 'tcp' },
            sshForm: { port: '22' },

            init() {
                this.fetchStatus();
            },

            async fetchStatus() {
                this.loading = true;
                try {
                    const response = await fetch('{{ route("security.api.status") }}');
                    const data = await response.json();
                    
                    if (data.error) {
                        console.error('Error:', data.error);
                    } else {
                        this.status = data;
                        this.sshForm.port = data.ssh.port;
                        this.calculateScore();
                    }
                } catch (e) {
                    console.error('Fetch error:', e);
                } finally {
                    this.loading = false;
                }
            },

            calculateScore() {
                let score = 0;
                if (this.status.firewall.enabled) score += 40;
                if (!this.status.ssh.root_login) score += 20;
                if (!this.status.ssh.password_auth) score += 20;
                if (this.status.fail2ban.enabled) score += 20;
                this.secureScore = score;
            },

            async toggleFirewall(enable) {
                if (!confirm(enable ? 'Enable Firewall?' : 'Disable Firewall? This is insecure!')) return;
                
                await this.sendRequest('{{ route("security.firewall.manage") }}', {
                    action: enable ? 'enable' : 'disable'
                });
                this.fetchStatus();
            },

            async addRule() {
                if (!this.newRule.port) return;
                
                await this.sendRequest('{{ route("security.firewall.manage") }}', {
                    action: 'add_rule',
                    ...this.newRule
                });
                
                this.addRuleModal = false;
                this.newRule.port = '';
                this.fetchStatus();
            },

            async updateSSH(setting) {
                let value = '';
                if (setting === 'port') value = this.sshForm.port;
                if (setting === 'root_login') value = !this.status.ssh.root_login ? 'yes' : 'no'; // Toggle logic inverse
                if (setting === 'password_auth') value = !this.status.ssh.password_auth ? 'yes' : 'no';

                if (!confirm(`Change SSH ${setting} to ${value}?`)) return;

                await this.sendRequest('{{ route("security.ssh.manage") }}', {
                    setting: setting,
                    value: value
                });
                
                this.fetchStatus();
            },

            async sendRequest(url, body) {
                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify(body)
                    });
                    const data = await response.json();
                    if (data.error) alert('Error: ' + data.error);
                    return data;
                } catch (e) {
                    alert('Request failed');
                    console.error(e);
                }
            }
        }
    }
</script>

<style>
.toggle-checkbox:checked {
    right: 0;
    border-color: #68D391;
}
.toggle-checkbox:checked + .toggle-label {
    background-color: #68D391;
}
</style>
@endsection
