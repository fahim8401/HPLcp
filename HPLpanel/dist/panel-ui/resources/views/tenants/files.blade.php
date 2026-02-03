@extends('layouts.app')

@section('header')
    {{ __('File Manager') }} - {{ $tenant->domain ?? 'System' }}
@endsection

@section('content')
    @php
        $isSystem = ($tenant->id === 0);
        $routePrefix = $isSystem ? 'admin.files' : 'files';
        $baseParams = $isSystem ? [] : ['tenant' => $tenant->id];
    @endphp
    <div x-data="fileManager()" class="space-y-6">
        <div class="bg-dark-card rounded-xl border border-white/5 shadow-xl overflow-hidden">
            <div class="p-6 border-b border-white/5 bg-white/5">
                
                <!-- Toolbar -->
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex items-center w-full md:w-auto overflow-x-auto">
                        <!-- Breadcrumbs -->
                        <nav class="flex text-gray-400 text-sm font-mono whitespace-nowrap">
                            <a href="{{ route($routePrefix . '.index', $baseParams + ['path' => '/']) }}" class="hover:text-brand-cyan transition-colors flex items-center">
                                <i class="fas fa-home mr-1"></i>
                            </a>
                            @php
                                $parts = array_filter(explode('/', $path));
                                $currentPath = '';
                            @endphp
                            @foreach($parts as $part)
                                @php $currentPath .= '/' . $part; @endphp
                                <span class="mx-2 text-gray-600">/</span>
                                <a href="{{ route($routePrefix . '.index', $baseParams + ['path' => $currentPath]) }}" class="hover:text-brand-cyan transition-colors">{{ $part }}</a>
                            @endforeach
                        </nav>
                    </div>
                    <div class="flex space-x-2 shrink-0">
                        <button @click="openUploadModal" class="px-4 py-2 bg-brand-blue/20 text-brand-blue border border-brand-blue/30 rounded-lg hover:bg-brand-blue/30 transition-colors text-sm font-medium flex items-center">
                            <i class="fas fa-cloud-upload-alt mr-2"></i> Upload
                        </button>
                        <button @click="openCreateFolderModal" class="px-4 py-2 bg-white/5 text-gray-300 border border-white/10 rounded-lg hover:bg-white/10 transition-colors text-sm font-medium flex items-center">
                            <i class="fas fa-folder-plus mr-2"></i> New Folder
                        </button>
                    </div>
                </div>
            </div>

            <!-- File List -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-white/5 text-sm">
                    <thead class="bg-white/5 text-gray-400 font-medium uppercase tracking-wider text-xs">
                        <tr>
                            <th class="px-6 py-4 text-left">Name</th>
                            <th class="px-6 py-4 text-left">Size</th>
                            <th class="px-6 py-4 text-left">Permissions</th>
                            <th class="px-6 py-4 text-left">Modified</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @if($path !== '/' && $path !== '')
                            <tr class="hover:bg-white/5 transition-colors">
                                <td colspan="5" class="px-6 py-3 whitespace-nowrap">
                                    <a href="{{ route($routePrefix . '.index', $baseParams + ['path' => dirname($path)]) }}" class="text-brand-cyan hover:underline font-bold flex items-center gap-2">
                                        <i class="fas fa-level-up-alt"></i> Parent Directory
                                    </a>
                                </td>
                            </tr>
                        @endif

                        @foreach($files['entries'] ?? [] as $file)
                            <tr class="hover:bg-white/5 transition-colors group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span class="mr-3 text-lg w-6 text-center">
                                            @if($file['type'] === 'dir')
                                                <i class="fas fa-folder text-yellow-500"></i>
                                            @else
                                                <i class="fas fa-file-alt text-gray-500"></i>
                                            @endif
                                        </span>
                                        @if($file['type'] === 'dir')
                                            <a href="{{ route($routePrefix . '.index', $baseParams + ['path' => rtrim($path, '/') . '/' . $file['name']]) }}" class="text-brand-cyan hover:text-white font-medium transition-colors">
                                                {{ $file['name'] }}
                                            </a>
                                        @else
                                            <span class="text-gray-300">{{ $file['name'] }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-400 font-mono text-xs">
                                    {{ $file['type'] === 'dir' ? '-' : number_format($file['size'] / 1024, 2) . ' KB' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500 font-mono text-xs">
                                    {{ $file['perms'] }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-500 text-xs">
                                    {{ \Carbon\Carbon::parse($file['mod_time'])->format('M d H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-3 opacity-50 group-hover:opacity-100 transition-opacity">
                                        @if($file['type'] !== 'dir')
                                            <a href="{{ route($routePrefix . '.edit', $baseParams + ['path' => rtrim($path, '/') . '/' . $file['name']]) }}" class="text-brand-blue hover:text-white transition-colors" title="Edit"><i class="fas fa-edit"></i></a>
                                            <a href="{{ route($routePrefix . '.download', $baseParams + ['path' => rtrim($path, '/') . '/' . $file['name']]) }}" class="text-brand-green hover:text-white transition-colors" title="Download"><i class="fas fa-download"></i></a>
                                        @endif
                                        <button @click="openRenameModal('{{ $file['name'] }}')" class="text-yellow-500 hover:text-white transition-colors" title="Rename"><i class="fas fa-pen"></i></button>
                                        <button @click="openChmodModal('{{ $file['name'] }}', '{{ $file['perms'] }}')" class="text-purple-500 hover:text-white transition-colors" title="Permissions"><i class="fas fa-key"></i></button>
                                        <form action="{{ route($routePrefix . '.delete', $baseParams) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            <input type="hidden" name="path" value="{{ rtrim($path, '/') . '/' . $file['name'] }}">
                                            <button type="submit" class="text-red-500 hover:text-red-400 transition-colors" title="Delete"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Create Folder Modal -->
        <div x-show="isCreateFolderModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" style="display: none;">
            <div class="bg-dark-card rounded-xl border border-white/10 shadow-2xl p-6 w-full max-w-md neon-glow">
                <h3 class="text-lg font-bold text-white mb-4">Create New Folder</h3>
                <form action="{{ route($routePrefix . '.mkdir', $baseParams) }}" method="POST">
                    @csrf
                    <input type="hidden" name="path" value="{{ $path }}">
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Folder Name</label>
                        <input type="text" name="name" class="w-full bg-dark-bg text-white rounded-lg border border-white/10 p-2.5 focus:border-brand-cyan focus:ring-1 focus:ring-brand-cyan outline-none" placeholder="new_folder" required>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="closeCreateFolderModal" class="px-4 py-2 text-gray-400 hover:text-white transition-colors">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-brand-cyan text-black font-bold rounded-lg hover:bg-brand-cyan/90 transition-colors">Create</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Upload Modal (Simplified) -->
        <div x-show="isUploadModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" style="display: none;">
             <div class="bg-dark-card rounded-xl border border-white/10 shadow-2xl p-6 w-full max-w-md neon-glow">
                <h3 class="text-lg font-bold text-white mb-4">Upload File</h3>
                <form action="{{ route($routePrefix . '.upload', $baseParams) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="path" value="{{ $path }}">
                    <div class="mb-4">
                         <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Select File</label>
                        <input type="file" name="file" class="w-full text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand-cyan/10 file:text-brand-cyan hover:file:bg-brand-cyan/20">
                    </div>
                     <div class="flex justify-end gap-2">
                        <button type="button" @click="closeUploadModal" class="px-4 py-2 text-gray-400 hover:text-white transition-colors">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-brand-cyan text-black font-bold rounded-lg hover:bg-brand-cyan/90 transition-colors">Upload</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        function fileManager() {
            return {
                isCreateFolderModalOpen: false,
                isUploadModalOpen: false,
                openCreateFolderModal() { this.isCreateFolderModalOpen = true; },
                closeCreateFolderModal() { this.isCreateFolderModalOpen = false; },
                openUploadModal() { this.isUploadModalOpen = true; },
                closeUploadModal() { this.isUploadModalOpen = false; },
                openRenameModal(name) {
                    const newName = prompt('Enter new name:', name);
                    if (newName && newName !== name) {
                        // Implement rename form submission dynamically or redirect
                        // For simplicity in this mockup, we'd need a form or AJAX
                        alert('Rename not fully implemented in this mock view (needs dynamic form)');
                    }
                },
                openChmodModal(name, perms) {
                     alert('Chmod not fully implemented in this mock view');
                }
            }
        }
    </script>
@endsection
