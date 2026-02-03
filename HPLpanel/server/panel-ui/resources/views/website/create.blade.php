@extends('layouts.app')

@section('title', 'Create Website')
@section('header', 'Create Website')

@section('content')
<div x-data="websiteWizard()" class="max-w-3xl mx-auto">
    
    <!-- Steps Indicator -->
    <div class="mb-8">
        <div class="flex items-center justify-between relative">
            <div class="absolute left-0 top-1/2 transform -translate-y-1/2 w-full h-1 bg-slate-200 -z-10"></div>
            <div class="flex flex-col items-center bg-white px-2">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium transition-colors"
                    :class="step >= 1 ? 'bg-green-600 text-white' : 'bg-slate-200 text-slate-500'">1</div>
                <span class="text-xs mt-1 font-medium" :class="step >= 1 ? 'text-green-600' : 'text-slate-500'">Basic</span>
            </div>
            <div class="flex flex-col items-center bg-white px-2">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium transition-colors"
                    :class="step >= 2 ? 'bg-green-600 text-white' : 'bg-slate-200 text-slate-500'">2</div>
                <span class="text-xs mt-1 font-medium" :class="step >= 2 ? 'text-green-600' : 'text-slate-500'">Stack</span>
            </div>
            <div class="flex flex-col items-center bg-white px-2">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-medium transition-colors"
                    :class="step >= 3 ? 'bg-green-600 text-white' : 'bg-slate-200 text-slate-500'">3</div>
                <span class="text-xs mt-1 font-medium" :class="step >= 3 ? 'text-green-600' : 'text-slate-500'">Review</span>
            </div>
        </div>
    </div>

    <form action="{{ route('website.store') }}" method="POST" @submit.prevent="submitForm">
        @csrf
        
        <!-- Step 1: Basic Info -->
        <div x-show="step === 1" class="bg-white rounded shadow-sm border border-slate-200 p-6 space-y-6">
            <h2 class="text-lg font-medium text-slate-800 border-b pb-2">Basic Information</h2>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Domain Name <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input type="text" x-model="form.domain" @blur="validateDomain" 
                        class="w-full border-slate-300 rounded shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm" 
                        placeholder="example.com">
                    <div x-show="checkingDomain" class="absolute right-3 top-2.5 text-slate-400">
                        <i class="fas fa-spinner fa-spin"></i>
                    </div>
                    <div x-show="!checkingDomain && domainValid === true" class="absolute right-3 top-2.5 text-green-500">
                        <i class="fas fa-check"></i>
                    </div>
                    <div x-show="!checkingDomain && domainValid === false" class="absolute right-3 top-2.5 text-red-500">
                        <i class="fas fa-times"></i>
                    </div>
                </div>
                <p x-show="domainError" class="mt-1 text-xs text-red-500" x-text="domainError"></p>
                <p class="mt-1 text-xs text-slate-500">The primary domain for the website.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tenant User <span class="text-red-500">*</span></label>
                <!-- Ideally fetch tenants from API, hardcoded for demo or simple input -->
                <input type="text" x-model="form.tenant" 
                    class="w-full border-slate-300 rounded shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm" 
                    placeholder="e.g. admin or client1">
                <p class="mt-1 text-xs text-slate-500">The Linux user that will own the files.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Root Directory</label>
                <input type="text" x-model="form.root_path" 
                    class="w-full border-slate-300 rounded shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm" 
                    placeholder="Default: /srv/tenants/{user}/{domain}/public">
                <p class="mt-1 text-xs text-slate-500">Leave empty to use default standard path.</p>
            </div>
        </div>

        <!-- Step 2: Stack Settings -->
        <div x-show="step === 2" class="bg-white rounded shadow-sm border border-slate-200 p-6 space-y-6" style="display: none;">
            <h2 class="text-lg font-medium text-slate-800 border-b pb-2">Stack Settings</h2>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">PHP Version</label>
                <select x-model="form.php_version" class="w-full border-slate-300 rounded shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm">
                    <option value="">Static (HTML only)</option>
                    <option value="8.2">PHP 8.2 (Recommended)</option>
                    <option value="8.1">PHP 8.1</option>
                    <option value="8.0">PHP 8.0</option>
                    <option value="7.4">PHP 7.4</option>
                </select>
            </div>

            <div x-show="form.php_version" class="space-y-4 border-l-2 border-green-500 pl-4 bg-green-50 p-4 rounded-r">
                <h3 class="text-sm font-medium text-green-800">PHP Options</h3>
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" class="rounded border-slate-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50" checked disabled>
                        <span class="ml-2 text-sm text-slate-600">Dedicated PHP-FPM Pool (Auto-created)</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Step 3: Review -->
        <div x-show="step === 3" class="bg-white rounded shadow-sm border border-slate-200 p-6 space-y-6" style="display: none;">
            <h2 class="text-lg font-medium text-slate-800 border-b pb-2">Review & Create</h2>

            <div class="bg-slate-50 p-4 rounded border border-slate-200">
                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-slate-500">Domain</dt>
                        <dd class="mt-1 text-sm text-slate-900" x-text="form.domain"></dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-slate-500">Tenant</dt>
                        <dd class="mt-1 text-sm text-slate-900" x-text="form.tenant"></dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-slate-500">Root Path</dt>
                        <dd class="mt-1 text-sm text-slate-900" x-text="form.root_path || 'Default'"></dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-slate-500">Stack</dt>
                        <dd class="mt-1 text-sm text-slate-900" x-text="form.php_version ? 'PHP ' + form.php_version : 'Static HTML'"></dd>
                    </div>
                </dl>
            </div>

            <div class="flex items-start gap-2 p-4 bg-blue-50 text-blue-700 rounded text-sm">
                <i class="fas fa-info-circle mt-0.5"></i>
                <p>Upon creation, Nginx configuration will be generated, SSL certificates will be attempted (if enabled later), and the directory structure will be provisioned.</p>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="mt-6 flex justify-between">
            <button type="button" @click="prevStep" x-show="step > 1" 
                class="px-4 py-2 border border-slate-300 rounded text-sm font-medium text-slate-700 hover:bg-slate-50">
                Back
            </button>
            <a href="{{ route('website.index') }}" x-show="step === 1" 
                class="px-4 py-2 border border-slate-300 rounded text-sm font-medium text-slate-700 hover:bg-slate-50">
                Cancel
            </a>
            
            <button type="button" @click="nextStep" x-show="step < 3" 
                class="ml-auto px-4 py-2 bg-green-600 text-white rounded text-sm font-medium hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed"
                :disabled="!canProceed">
                Next
            </button>
            <button type="submit" x-show="step === 3" 
                class="ml-auto px-4 py-2 bg-green-600 text-white rounded text-sm font-medium hover:bg-green-700">
                Create Website
            </button>
        </div>
    </form>
</div>

<script>
    function websiteWizard() {
        return {
            step: 1,
            form: {
                domain: '',
                tenant: '',
                root_path: '',
                php_version: '8.2',
                _token: document.querySelector('input[name="_token"]').value
            },
            checkingDomain: false,
            domainValid: null,
            domainError: '',

            get canProceed() {
                if (this.step === 1) {
                    return this.form.domain && this.form.tenant && this.domainValid === true;
                }
                return true;
            },

            nextStep() {
                if (this.step < 3) this.step++;
            },

            prevStep() {
                if (this.step > 1) this.step--;
            },

            async validateDomain() {
                if (!this.form.domain) {
                    this.domainValid = null;
                    this.domainError = '';
                    return;
                }
                
                this.checkingDomain = true;
                this.domainError = '';
                
                try {
                    const response = await fetch('{{ route("website.validate_domain") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.form._token
                        },
                        body: JSON.stringify({ domain: this.form.domain })
                    });
                    
                    const data = await response.json();
                    
                    if (data.valid) {
                        this.domainValid = true;
                    } else {
                        this.domainValid = false;
                        this.domainError = data.message || 'Domain is invalid or taken.';
                    }
                } catch (e) {
                    this.domainValid = false;
                    this.domainError = 'Validation failed.';
                } finally {
                    this.checkingDomain = false;
                }
            },

            submitForm(e) {
                const form = e.target;
                // Create hidden inputs for the form data
                Object.keys(this.form).forEach(key => {
                    if (key === '_token') return;
                    if (!form.querySelector(`input[name="${key}"]`)) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = key;
                        input.value = this.form[key];
                        form.appendChild(input);
                    }
                });
                form.submit();
            }
        }
    }
</script>
@endsection
