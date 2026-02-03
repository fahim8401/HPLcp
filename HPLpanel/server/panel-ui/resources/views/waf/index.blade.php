@extends('layouts.app')

@section('title', 'Web Application Firewall')

@section('content')
<div class="p-6" x-data="wafManager()">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-shield-alt text-brand-orange"></i> Web Application Firewall
            </h1>
            <p class="text-gray-500 mt-1">Protect your websites from malicious traffic and attacks.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-medium"
                 :class="status.enabled ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'">
                <div class="w-2 h-2 rounded-full" :class="status.enabled ? 'bg-green-500' : 'bg-gray-400'"></div>
                <span x-text="status.enabled ? 'WAF Active' : 'WAF Disabled'"></span>
            </div>
            <button @click="fetchStatus()" class="p-2 text-gray-400 hover:text-brand-orange transition-colors" title="Refresh Status">
                <i class="fas fa-sync-alt" :class="loading ? 'animate-spin' : ''"></i>
            </button>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="border-b border-gray-200 mb-6">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <template x-for="tabItem in ['overview', 'global', 'sites', 'logs']">
                <button 
                    @click="tab = tabItem"
                    :class="tab === tabItem 
                        ? 'border-brand-orange text-brand-orange' 
                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm capitalize transition-colors"
                    x-text="tabItem === 'sites' ? 'Per-Site Control' : tabItem + (tabItem === 'global' ? ' Settings' : '')"
                ></button>
            </template>
        </nav>
    </div>

    <!-- Content Area -->
    <div class="min-h-[400px]">
        
        <!-- OVERVIEW TAB -->
        <div x-show="tab === 'overview'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-medium text-gray-500">Blocked (24h)</h3>
                        <i class="fas fa-hand-paper text-brand-orange bg-orange-50 p-2 rounded-lg"></i>
                    </div>
                    <p class="text-2xl font-bold text-gray-800" x-text="status.blocked_24h || 0"></p>
                    <p class="text-xs text-gray-400 mt-1">Requests denied</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-medium text-gray-500">Blocked (7d)</h3>
                        <i class="fas fa-chart-bar text-blue-500 bg-blue-50 p-2 rounded-lg"></i>
                    </div>
                    <p class="text-2xl font-bold text-gray-800" x-text="status.blocked_7d || 0"></p>
                    <p class="text-xs text-gray-400 mt-1">Requests denied</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-medium text-gray-500">Active Sites</h3>
                        <i class="fas fa-globe text-green-500 bg-green-50 p-2 rounded-lg"></i>
                    </div>
                    <p class="text-2xl font-bold text-gray-800" x-text="status.active_sites || 0"></p>
                    <p class="text-xs text-gray-400 mt-1">Protected by WAF</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-sm font-medium text-gray-500">Engine Mode</h3>
                        <i class="fas fa-cogs text-purple-500 bg-purple-50 p-2 rounded-lg"></i>
                    </div>
                    <p class="text-lg font-bold text-gray-800 capitalize" x-text="status.mode || 'Unknown'"></p>
                    <p class="text-xs text-gray-400 mt-1" x-text="status.rule_set || 'OWASP CRS'"></p>
                </div>
            </div>

            <!-- Top Rules & Safety -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Top Triggered Rules -->
                <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center">
                        <h3 class="font-semibold text-gray-800">Top Triggered Rules</h3>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">Last 24h</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 text-gray-500 font-medium">
                                <tr>
                                    <th class="px-6 py-3">Rule ID</th>
                                    <th class="px-6 py-3">Description</th>
                                    <th class="px-6 py-3 text-right">Count</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="rule in status.top_rules || []">
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-3 font-mono text-brand-orange" x-text="rule.id"></td>
                                        <td class="px-6 py-3 text-gray-600" x-text="rule.desc"></td>
                                        <td class="px-6 py-3 text-right font-medium text-gray-800" x-text="rule.count"></td>
                                    </tr>
                                </template>
                                <tr x-show="!status.top_rules?.length">
                                    <td colspan="3" class="px-6 py-8 text-center text-gray-400">No recent rule triggers found.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Performance & Health -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Performance & Safety</h3>
                    
                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-600">Estimated Overhead</span>
                                <span class="text-green-600 font-medium" x-text="status.overhead || 'Low (< 2ms)'"></span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 15%"></div>
                            </div>
                        </div>

                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4">
                            <div class="flex gap-3">
                                <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                                <div>
                                    <h4 class="text-sm font-medium text-blue-800">Safe Presets Active</h4>
                                    <p class="text-xs text-blue-600 mt-1">
                                        Auto-disable on 5xx spikes is <span class="font-semibold">active</span>.
                                        <span x-show="status.safety_breaker" class="text-red-600 font-bold block mt-1">
                                            <i class="fas fa-exclamation-triangle"></i> Safety Breaker Tripped! WAF disabled for some sites.
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100">
                             <div class="flex justify-between text-sm text-gray-500">
                                <span>Last Config Change:</span>
                                <span x-text="formatDate(status.last_config_change)"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- GLOBAL SETTINGS TAB -->
        <div x-show="tab === 'global'" x-cloak>
            <div class="bg-white rounded-lg shadow-sm border border-gray-100 max-w-3xl">
                <div class="px-6 py-4 border-b border-gray-50">
                    <h3 class="font-semibold text-gray-800">Global WAF Configuration</h3>
                    <p class="text-sm text-gray-500">Settings here apply as defaults for all sites.</p>
                </div>
                <div class="p-6 space-y-6">
                    <!-- Enable/Disable -->
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <div>
                            <label class="font-medium text-gray-800">Enable WAF Globally</label>
                            <p class="text-sm text-gray-500">Master switch for the Web Application Firewall.</p>
                        </div>
                        <button 
                            @click="globalForm.enabled = !globalForm.enabled"
                            class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-brand-orange focus:ring-offset-2"
                            :class="globalForm.enabled ? 'bg-brand-orange' : 'bg-gray-200'"
                        >
                            <span class="sr-only">Enable WAF</span>
                            <span 
                                class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"
                                :class="globalForm.enabled ? 'translate-x-6' : 'translate-x-1'"
                            ></span>
                        </button>
                    </div>

                    <!-- Engine Mode -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Engine Mode</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="relative flex cursor-pointer rounded-lg border p-4 shadow-sm focus:outline-none"
                                :class="globalForm.mode === 'detection' ? 'border-brand-orange ring-1 ring-brand-orange bg-orange-50' : 'border-gray-200 hover:bg-gray-50'">
                                <input type="radio" name="mode" value="detection" x-model="globalForm.mode" class="sr-only">
                                <span class="flex flex-1">
                                    <span class="flex flex-col">
                                        <span class="block text-sm font-medium text-gray-900">Detection Only</span>
                                        <span class="mt-1 flex items-center text-sm text-gray-500">Logs attacks but does not block requests. Best for testing.</span>
                                    </span>
                                </span>
                                <i x-show="globalForm.mode === 'detection'" class="fas fa-check-circle text-brand-orange absolute top-4 right-4"></i>
                            </label>

                            <label class="relative flex cursor-pointer rounded-lg border p-4 shadow-sm focus:outline-none"
                                :class="globalForm.mode === 'blocking' ? 'border-brand-orange ring-1 ring-brand-orange bg-orange-50' : 'border-gray-200 hover:bg-gray-50'">
                                <input type="radio" name="mode" value="blocking" x-model="globalForm.mode" class="sr-only">
                                <span class="flex flex-1">
                                    <span class="flex flex-col">
                                        <span class="block text-sm font-medium text-gray-900">Blocking Mode</span>
                                        <span class="mt-1 flex items-center text-sm text-gray-500">Actively blocks malicious requests based on rules.</span>
                                    </span>
                                </span>
                                <i x-show="globalForm.mode === 'blocking'" class="fas fa-check-circle text-brand-orange absolute top-4 right-4"></i>
                            </label>
                        </div>
                    </div>

                    <!-- Rule Set -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rule Set</label>
                            <select x-model="globalForm.rule_set" class="w-full rounded-md border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange">
                                <option value="OWASP CRS v3.3.4">OWASP CRS v3.3.4 (Recommended)</option>
                                <option value="OWASP CRS v3.3.2">OWASP CRS v3.3.2</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Anomaly Threshold</label>
                            <select x-model="globalForm.anomaly_threshold" class="w-full rounded-md border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange">
                                <option value="Low">Low (Sensitive)</option>
                                <option value="Medium">Medium (Balanced)</option>
                                <option value="High">High (Permissive)</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Higher thresholds reduce false positives but may miss subtle attacks.</p>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button @click="saveGlobalSettings()" class="bg-brand-orange text-white px-4 py-2 rounded-md hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-orange transition-colors" :disabled="loading">
                            <span x-show="!loading">Save Changes</span>
                            <span x-show="loading"><i class="fas fa-spinner fa-spin"></i> Saving...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- PER-SITE CONTROL TAB -->
        <div x-show="tab === 'sites'" x-cloak>
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Site Selector -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 h-fit">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Website</label>
                    <div class="relative">
                        <input type="text" placeholder="Search sites..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm mb-2">
                    </div>
                    <ul class="space-y-1 max-h-[400px] overflow-y-auto">
                        <li 
                            @click="selectSite('example.com')"
                            class="px-3 py-2 rounded-md cursor-pointer text-sm flex items-center justify-between"
                            :class="selectedSite === 'example.com' ? 'bg-orange-50 text-brand-orange font-medium' : 'text-gray-600 hover:bg-gray-50'"
                        >
                            <span>example.com</span>
                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        </li>
                         <li 
                            @click="selectSite('shop.example.org')"
                            class="px-3 py-2 rounded-md cursor-pointer text-sm flex items-center justify-between"
                            :class="selectedSite === 'shop.example.org' ? 'bg-orange-50 text-brand-orange font-medium' : 'text-gray-600 hover:bg-gray-50'"
                        >
                            <span>shop.example.org</span>
                            <span class="w-2 h-2 rounded-full bg-gray-300"></span>
                        </li>
                    </ul>
                </div>

                <!-- Site Config Form -->
                <div class="lg:col-span-3">
                    <div x-show="!selectedSite" class="bg-white rounded-lg shadow-sm border border-gray-100 p-12 text-center">
                        <i class="fas fa-globe text-gray-300 text-4xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900">Select a website</h3>
                        <p class="text-gray-500">Choose a website from the list to configure its WAF settings.</p>
                    </div>

                    <div x-show="selectedSite" class="bg-white rounded-lg shadow-sm border border-gray-100">
                        <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center">
                            <h3 class="font-semibold text-gray-800" x-text="selectedSite + ' Configuration'"></h3>
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">Nginx</span>
                        </div>
                        <div class="p-6 space-y-6">
                            <!-- Site Toggle -->
                             <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                                <div>
                                    <label class="font-medium text-gray-800">Enable WAF for this site</label>
                                    <p class="text-sm text-gray-500">Overrides global setting if disabled.</p>
                                </div>
                                <button 
                                    @click="siteForm.enabled = !siteForm.enabled"
                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-brand-orange focus:ring-offset-2"
                                    :class="siteForm.enabled ? 'bg-brand-orange' : 'bg-gray-200'"
                                >
                                    <span class="sr-only">Enable Site WAF</span>
                                    <span 
                                        class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"
                                        :class="siteForm.enabled ? 'translate-x-6' : 'translate-x-1'"
                                    ></span>
                                </button>
                            </div>

                            <!-- Mode Override -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Engine Mode</label>
                                    <select x-model="siteForm.mode" class="w-full rounded-md border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange">
                                        <option value="inherit">Inherit Global Setting</option>
                                        <option value="detection">Detection Only</option>
                                        <option value="blocking">Blocking Mode</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Application Profile</label>
                                    <select x-model="siteForm.profile" class="w-full rounded-md border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange">
                                        <option value="default">Default (Generic)</option>
                                        <option value="wordpress">WordPress / phpNuxBill</option>
                                        <option value="api">API Service (JSON/XML)</option>
                                        <option value="drupal">Drupal</option>
                                    </select>
                                    <p class="text-xs text-gray-500 mt-1">Adjusts rules to reduce false positives for specific apps.</p>
                                </div>
                            </div>

                            <!-- Rule Exclusions -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Rule Exclusions (Safelist)</label>
                                <div class="bg-gray-50 rounded-md border border-gray-200 p-2 mb-2">
                                    <template x-for="(exclusion, index) in siteForm.exclusions || []">
                                        <div class="flex items-center justify-between p-2 bg-white rounded border border-gray-100 mb-1 last:mb-0">
                                            <span class="font-mono text-xs text-gray-600" x-text="exclusion"></span>
                                            <button @click="siteForm.exclusions.splice(index, 1)" class="text-red-400 hover:text-red-600">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </template>
                                    <div class="text-center text-sm text-gray-400 py-2" x-show="!siteForm.exclusions?.length">
                                        No active exclusions.
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <input type="text" x-model="newExclusion" placeholder="Rule ID (e.g. 942100) or Path" class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-brand-orange focus:ring-brand-orange text-sm">
                                    <button @click="addExclusion()" class="bg-gray-100 text-gray-700 px-3 py-2 rounded-md hover:bg-gray-200 border border-gray-300 text-sm font-medium">Add</button>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Enter Rule ID to disable a specific rule, or a path to exclude URI.</p>
                            </div>

                            <div class="pt-4 flex justify-end">
                                <button @click="saveSiteSettings()" class="bg-brand-orange text-white px-4 py-2 rounded-md hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-orange transition-colors" :disabled="loading">
                                    <span x-show="!loading">Save Site Configuration</span>
                                    <span x-show="loading"><i class="fas fa-spinner fa-spin"></i> Saving...</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- LOGS TAB -->
        <div x-show="tab === 'logs'" x-cloak>
            <div class="bg-white rounded-lg shadow-sm border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <h3 class="font-semibold text-gray-800">Attack Logs</h3>
                    <div class="flex gap-2">
                        <select class="rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-orange focus:ring-brand-orange">
                            <option>All Sites</option>
                            <option>example.com</option>
                        </select>
                        <input type="text" placeholder="Search logs..." class="rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-orange focus:ring-brand-orange">
                        <button @click="fetchLogs()" class="text-gray-500 hover:text-brand-orange p-2"><i class="fas fa-sync-alt"></i></button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500 font-medium">
                            <tr>
                                <th class="px-6 py-3">Time</th>
                                <th class="px-6 py-3">Site</th>
                                <th class="px-6 py-3">Client IP</th>
                                <th class="px-6 py-3">Rule ID</th>
                                <th class="px-6 py-3">Action</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <template x-for="log in logs">
                                <tr class="hover:bg-gray-50 transition-colors group">
                                    <td class="px-6 py-3 text-gray-600 whitespace-nowrap" x-text="formatDate(log.timestamp)"></td>
                                    <td class="px-6 py-3 text-gray-800 font-medium" x-text="log.site"></td>
                                    <td class="px-6 py-3 font-mono text-gray-600" x-text="log.client_ip"></td>
                                    <td class="px-6 py-3 font-mono text-brand-orange" x-text="log.rule_id"></td>
                                    <td class="px-6 py-3">
                                        <span class="px-2 py-1 rounded text-xs font-medium"
                                              :class="log.action === 'Blocked' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700'"
                                              x-text="log.action"></span>
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <button @click="inspectLog(log)" class="text-brand-orange hover:text-orange-700 font-medium text-xs border border-brand-orange/30 px-3 py-1 rounded hover:bg-orange-50">
                                            Analyze
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="!logs.length">
                                <td colspan="6" class="px-6 py-8 text-center text-gray-400">No logs found matching current filters.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-100 flex justify-between items-center text-xs text-gray-500">
                    <span>Showing 1-10 of 124 results</span>
                    <div class="flex gap-1">
                        <button class="px-3 py-1 border rounded hover:bg-gray-50" disabled>Prev</button>
                        <button class="px-3 py-1 border rounded hover:bg-gray-50">Next</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Inspector Modal -->
    <div x-show="inspectorModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="inspectorModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="inspectorModal = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="inspectorModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-shield-alt text-red-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Threat Analysis</h3>
                            <div class="mt-4 space-y-4">
                                <div class="bg-gray-50 p-4 rounded text-sm font-mono text-gray-700 break-all">
                                    <p class="font-bold text-gray-900 mb-1">Message:</p>
                                    <p x-text="selectedLog?.message"></p>
                                </div>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="block text-gray-500">Rule ID</span>
                                        <span class="font-medium text-gray-900" x-text="selectedLog?.rule_id"></span>
                                    </div>
                                    <div>
                                        <span class="block text-gray-500">Client IP</span>
                                        <span class="font-medium text-gray-900" x-text="selectedLog?.client_ip"></span>
                                    </div>
                                    <div>
                                        <span class="block text-gray-500">URI</span>
                                        <span class="font-medium text-gray-900 break-all" x-text="selectedLog?.uri"></span>
                                    </div>
                                     <div>
                                        <span class="block text-gray-500">Severity</span>
                                        <span class="font-medium text-red-600" x-text="selectedLog?.severity"></span>
                                    </div>
                                </div>
                                
                                <div class="border-t border-gray-100 pt-4">
                                    <h4 class="text-sm font-medium text-gray-900 mb-2">False Positive? Whitelist Actions</h4>
                                    <div class="flex gap-3">
                                        <button @click="whitelistRule(selectedLog.rule_id, '1h')" class="flex-1 bg-white border border-gray-300 text-gray-700 px-3 py-2 rounded hover:bg-gray-50 text-sm">
                                            Allow for 1 Hour
                                        </button>
                                        <button @click="whitelistRule(selectedLog.rule_id, 'permanent')" class="flex-1 bg-white border border-gray-300 text-gray-700 px-3 py-2 rounded hover:bg-gray-50 text-sm">
                                            Allow Permanently
                                        </button>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-2">Allows this Rule ID for this site only.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="inspectorModal = false">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function wafManager() {
        return {
            tab: 'overview',
            status: {},
            globalForm: {
                enabled: false,
                mode: 'detection',
                rule_set: '',
                anomaly_threshold: ''
            },
            siteForm: {
                enabled: false,
                mode: 'inherit',
                profile: 'default',
                exclusions: []
            },
            logs: [],
            selectedSite: '',
            newExclusion: '',
            loading: false,
            inspectorModal: false,
            selectedLog: null,

            init() {
                this.fetchStatus();
                this.fetchLogs();
            },

            formatDate(dateStr) {
                if (!dateStr) return '-';
                const date = new Date(dateStr);
                return date.toLocaleString();
            },

            async fetchStatus() {
                this.loading = true;
                try {
                    const response = await fetch('/waf/api/status');
                    const data = await response.json();
                    this.status = data;
                    // Sync global form
                    this.globalForm = {
                        enabled: data.enabled,
                        mode: data.mode,
                        rule_set: data.rule_set,
                        anomaly_threshold: data.anomaly_threshold
                    };
                } catch (error) {
                    console.error('Error fetching status:', error);
                } finally {
                    this.loading = false;
                }
            },

            async saveGlobalSettings() {
                this.loading = true;
                try {
                    const response = await fetch('/waf/api/global', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(this.globalForm)
                    });
                    const result = await response.json();
                    if (result.status === 'updated') {
                        // Show success notification (mock)
                        this.fetchStatus();
                    }
                } catch (error) {
                    console.error('Error saving global settings:', error);
                } finally {
                    this.loading = false;
                }
            },

            async selectSite(domain) {
                this.selectedSite = domain;
                this.loading = true;
                try {
                    const response = await fetch(`/waf/api/site?domain=${domain}`);
                    const data = await response.json();
                    this.siteForm = data;
                } catch (error) {
                    console.error('Error fetching site config:', error);
                } finally {
                    this.loading = false;
                }
            },

            async saveSiteSettings() {
                if (!this.selectedSite) return;
                this.loading = true;
                try {
                    const response = await fetch('/waf/api/site', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(this.siteForm)
                    });
                    const result = await response.json();
                    // Show success
                } catch (error) {
                    console.error('Error saving site settings:', error);
                } finally {
                    this.loading = false;
                }
            },

            addExclusion() {
                if (this.newExclusion) {
                    if (!this.siteForm.exclusions) this.siteForm.exclusions = [];
                    this.siteForm.exclusions.push(this.newExclusion);
                    this.newExclusion = '';
                }
            },

            async fetchLogs() {
                try {
                    const response = await fetch('/waf/api/logs');
                    this.logs = await response.json();
                } catch (error) {
                    console.error('Error fetching logs:', error);
                }
            },

            inspectLog(log) {
                this.selectedLog = log;
                this.inspectorModal = true;
            },

            async whitelistRule(ruleId, duration) {
                if (!confirm(`Are you sure you want to whitelist rule ${ruleId} for ${duration}?`)) return;
                
                try {
                    const response = await fetch('/waf/api/whitelist', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            rule_id: ruleId,
                            duration: duration,
                            scope: 'site',
                            site: this.selectedLog?.site || this.selectedSite
                        })
                    });
                    const result = await response.json();
                    alert(result.message);
                    this.inspectorModal = false;
                } catch (error) {
                    console.error('Error whitelisting:', error);
                }
            }
        }
    }
</script>
@endsection
