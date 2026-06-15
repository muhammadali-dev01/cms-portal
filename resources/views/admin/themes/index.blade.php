@extends('layouts.admin')

@section('title', 'Themes')

@section('content')
<div class="p-6" x-data="themeManager()">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Themes</h1>
            <p class="text-sm text-gray-500 mt-1">WordPress-style theme management - install, customize, and publish</p>
        </div>
        <div class="flex gap-2">
            <button @click="importModal = true" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 text-sm font-medium">
                <i class="fas fa-file-import mr-1"></i> Import
            </button>
            <a href="{{ route('admin.themes.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium">
                <i class="fas fa-plus mr-1"></i> Install New Theme
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
    @endif

    {{-- Active Theme Card --}}
    @if($active)
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6 mb-8">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex gap-4">
                    <div class="w-32 h-24 bg-white rounded-lg border border-blue-100 overflow-hidden flex-shrink-0">
                        @if($active->screenshot && file_exists(public_path($active->screenshot)))
                            <img src="{{ asset($active->screenshot) }}" alt="{{ $active->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, {{ $active->getSetting('colors.primary', '#0ea5e9') }}, {{ $active->getSetting('colors.secondary', '#8b5cf6') }})">
                                <span class="text-white font-bold text-lg">{{ Str::limit($active->name, 8) }}</span>
                            </div>
                        @endif
                    </div>
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wide text-blue-600">Active Theme</span>
                        <h2 class="text-xl font-bold text-gray-900 mt-1">{{ $active->name }}</h2>
                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($active->description, 120) }}</p>
                        <div class="flex flex-wrap gap-2 mt-3">
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">v{{ $active->version }}</span>
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">{{ $active->author }}</span>
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full capitalize">{{ $active->status }}</span>
                            @if($active->last_published_at)
                                <span class="text-xs text-gray-500" title="Last published">Published {{ $active->last_published_at->diffForHumans() }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.themes.customize', $active->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm">
                        <i class="fas fa-paint-brush mr-1"></i> Customize
                    </a>
                    <a href="{{ route('admin.themes.customize', $active->id) }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 text-sm">
                        <i class="fas fa-th-large mr-1"></i> Page Builder
                    </a>
                    <a href="{{ route('admin.themes.preview', $active->id) }}" class="border border-gray-300 bg-white px-4 py-2 rounded-lg hover:bg-gray-50 text-sm">
                        <i class="fas fa-eye mr-1"></i> Preview
                    </a>
                    <button @click="exportTheme({{ $active->id }})" class="border border-gray-300 bg-white px-4 py-2 rounded-lg hover:bg-gray-50 text-sm">
                        <i class="fas fa-download mr-1"></i> Export
                    </button>
                </div>
            </div>
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6 text-yellow-800">
            <i class="fas fa-exclamation-triangle mr-2"></i> No active theme. Activate a built-in theme below.
        </div>
    @endif

    {{-- Tabs --}}
    <div class="border-b border-gray-200 mb-6">
        <nav class="flex gap-6">
            <button @click="tab = 'builtin'" :class="tab === 'builtin' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 border-b-2 text-sm font-medium">
                Built-in Themes <span class="ml-1 text-xs bg-gray-100 px-2 py-0.5 rounded-full">{{ $builtin->count() }}</span>
            </button>
            <button @click="tab = 'imported'" :class="tab === 'imported' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 border-b-2 text-sm font-medium">
                Imported Themes <span class="ml-1 text-xs bg-gray-100 px-2 py-0.5 rounded-full">{{ $imported->count() }}</span>
            </button>
            <button @click="tab = 'versions'; if (versionThemeId) loadVersions(versionThemeId)" :class="tab === 'versions' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 border-b-2 text-sm font-medium">
                Version History
            </button>
        </nav>
    </div>

    {{-- Built-in Tab --}}
    <div x-show="tab === 'builtin'" x-cloak>
        @include('admin.themes.partials.theme-grid', ['themeList' => $builtin])
    </div>

    {{-- Imported Tab --}}
    <div x-show="tab === 'imported'" x-cloak>
        @if($imported->isEmpty())
            <div class="text-center py-16 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                <i class="fas fa-file-archive text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-600 font-medium">No imported themes yet</p>
                <p class="text-sm text-gray-400 mt-1">Upload a ZIP file to install a custom theme</p>
                <button @click="importModal = true" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">Import Theme</button>
            </div>
        @else
            @include('admin.themes.partials.theme-grid', ['themeList' => $imported, 'showDelete' => true])
        @endif
    </div>

    {{-- Version History Tab --}}
    <div x-show="tab === 'versions'" x-cloak>
        <div class="mb-4 flex flex-wrap items-end gap-3">
            <label class="block">
                <span class="mb-1 block text-xs font-medium text-gray-600">Theme</span>
                <select x-model="versionThemeId" @change="loadVersions(versionThemeId)" class="rounded-lg border border-gray-300 px-3 py-2 text-sm min-w-[220px]">
                    <option value="">Select a theme...</option>
                    @foreach($themes as $themeOption)
                        <option value="{{ $themeOption->id }}">{{ $themeOption->name }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <template x-if="!versionThemeId">
            <div class="text-center py-12 text-gray-500">
                <p>Select a theme to view its version history.</p>
            </div>
        </template>
        <template x-if="versionThemeId && !loadingVersions && !versions.length">
            <div class="text-center py-12 text-gray-500">
                <p>No versions yet. Publish a theme to create version snapshots.</p>
            </div>
        </template>
        <div x-show="loadingVersions" class="text-center py-12 text-gray-500">
            <p><i class="fas fa-spinner fa-spin mr-2"></i> Loading versions...</p>
        </div>
        <div class="space-y-3" x-show="versions.length && !loadingVersions">
            <template x-for="v in versions" :key="v.id">
                <div class="flex items-center justify-between bg-white border border-gray-200 rounded-lg p-4">
                    <div>
                        <span class="font-medium text-gray-900" x-text="'Version ' + v.version_number"></span>
                        <span class="ml-2 text-xs px-2 py-0.5 rounded-full capitalize"
                              :class="v.status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'"
                              x-text="v.status"></span>
                        <p class="text-sm text-gray-500 mt-1" x-text="v.change_note || 'No note'"></p>
                        <p class="text-xs text-gray-400 mt-1" x-text="new Date(v.created_at).toLocaleString()"></p>
                    </div>
                    <form method="POST" :action="`/admin/themes/${versionThemeId}/versions/${v.id}/restore`" @submit="if (!confirm('Restore this version? It will be published immediately.')) $event.preventDefault()">
                        @csrf
                        <button type="submit" class="px-3 py-2 border border-indigo-300 text-indigo-700 rounded-lg text-sm hover:bg-indigo-50">
                            <i class="fas fa-undo mr-1"></i> Restore
                        </button>
                    </form>
                </div>
            </template>
        </div>
    </div>

    {{-- Import Modal --}}
    <div x-show="importModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @keydown.escape.window="importModal = false">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-lg mx-4 p-6" @click.outside="importModal = false">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold">Import Theme</h3>
                <button @click="importModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
            </div>
            <form action="{{ route('admin.themes.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div @dragover.prevent="dragOver = true" @dragleave.prevent="dragOver = false" @drop.prevent="handleDrop($event)"
                     :class="dragOver ? 'border-blue-500 bg-blue-50' : 'border-gray-300'"
                     class="border-2 border-dashed rounded-lg p-8 text-center mb-4">
                    <input type="file" name="theme_zip" accept=".zip" required class="hidden" id="modalThemeFile" @change="file = $event.target.files[0]">
                    <label for="modalThemeFile" class="cursor-pointer">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2 block"></i>
                        <p class="text-gray-600">Drop a theme ZIP here or click to browse</p>
                        <p class="text-xs text-gray-400 mt-1">Max {{ config('themes.upload_max_mb', 100) }}MB - must include theme.json</p>
                        <p x-show="file" class="mt-2 text-sm text-blue-600 font-medium" x-text="file?.name"></p>
                    </label>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">If slug already exists</label>
                    <select name="import_strategy" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        <option value="fail">Cancel import (default)</option>
                        <option value="rename">Install with renamed slug</option>
                        <option value="overwrite">Overwrite existing theme</option>
                    </select>
                </div>
                <ul class="text-xs text-gray-500 space-y-1 mb-4 ml-4 list-disc">
                    <li>HTML / Bootstrap / Tailwind themes supported</li>
                    <li>WordPress-style theme.json metadata</li>
                    <li>PHP and executable files are blocked</li>
                </ul>
                <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-lg hover:bg-blue-700 font-medium">
                    <i class="fas fa-upload mr-2"></i> Install Theme
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('themeManager', () => ({
        tab: 'builtin',
        importModal: false,
        dragOver: false,
        file: null,
        loading: false,
        loadingVersions: false,
        versionThemeId: {{ $active?->id ?? 'null' }},
        versions: [],
        async activateTheme(id) {
            if (!confirm('Activate this theme? It will be published on your site immediately.')) return;
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const res = await fetch(`/admin/themes/${id}/activate`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Content-Type': 'application/json', 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) window.location.reload();
            else alert('Error: ' + (data.message || 'Activation failed'));
        },
        async deleteTheme(id, name) {
            if (!confirm(`Delete "${name}"? This cannot be undone.`)) return;
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const res = await fetch(`/admin/themes/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) window.location.reload();
            else alert('Error: ' + (data.message || 'Delete failed'));
        },
        async loadVersions(themeId) {
            if (!themeId) { this.versions = []; return; }
            this.loadingVersions = true;
            try {
                const res = await fetch(`/admin/themes/${themeId}/versions`);
                this.versions = await res.json();
            } catch(e) { this.versions = []; }
            this.loadingVersions = false;
        },
        async exportTheme(id) {
            window.location.href = `/admin/themes/${id}/export`;
        },
        handleDrop(e) {
            this.dragOver = false;
            const input = document.getElementById('modalThemeFile');
            if (e.dataTransfer.files.length && input) {
                input.files = e.dataTransfer.files;
                this.file = e.dataTransfer.files[0];
            }
        }
    }));
});
</script>
@endsection
