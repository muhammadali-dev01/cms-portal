<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($themeList as $theme)
        <div class="bg-white rounded-lg border {{ $theme->is_active ? 'border-blue-400 ring-2 ring-blue-100' : 'border-gray-200' }} overflow-hidden hover:shadow-lg transition">
            <div class="h-44 bg-gray-100 flex items-center justify-center overflow-hidden relative">
                @if($theme->screenshot && file_exists(public_path($theme->screenshot)))
                    <img src="{{ asset($theme->screenshot) }}" alt="{{ $theme->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, {{ $theme->getSetting('colors.primary', '#0ea5e9') }}, {{ $theme->getSetting('colors.secondary', '#8b5cf6') }})">
                        <span class="text-white font-bold text-2xl">{{ $theme->name }}</span>
                    </div>
                @endif
                @if($theme->is_active)
                    <span class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full font-medium">Active</span>
                @endif
                <span class="absolute top-2 left-2 text-xs px-2 py-1 rounded-full font-medium {{ $theme->source_type === 'builtin' ? 'bg-indigo-100 text-indigo-700' : 'bg-orange-100 text-orange-700' }}">
                    {{ ucfirst($theme->source_type) }}
                </span>
            </div>
            <div class="p-4">
                <div class="flex items-start justify-between gap-2">
                    <h3 class="font-bold text-gray-900">{{ $theme->name }}</h3>
                    <span class="text-xs px-2 py-0.5 rounded-full capitalize {{ $theme->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ $theme->status }}</span>
                </div>
                <p class="text-xs text-gray-500 mt-1">v{{ $theme->version }} by {{ $theme->author }}</p>
                <p class="text-sm text-gray-600 mt-2 mb-4">{{ Str::limit($theme->description, 80) }}</p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.themes.preview', $theme->id) }}" class="flex-1 text-center px-3 py-2 border border-gray-300 rounded text-sm hover:bg-gray-50">
                        <i class="fas fa-eye mr-1"></i> Preview
                    </a>
                    <a href="{{ route('admin.themes.customize', $theme->id) }}" class="flex-1 text-center px-3 py-2 bg-purple-600 text-white rounded text-sm hover:bg-purple-700">
                        <i class="fas fa-paint-brush mr-1"></i> Customize
                    </a>
                    @if(!$theme->is_active)
                        <button @click="activateTheme({{ $theme->id }})" class="w-full px-3 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700 font-medium">
                            <i class="fas fa-check-circle mr-1"></i> Activate
                        </button>
                    @endif
                    @if(!empty($showDelete) && !$theme->is_builtin && !$theme->is_active)
                        <button @click="deleteTheme({{ $theme->id }}, '{{ addslashes($theme->name) }}')" class="w-full px-3 py-2 border border-red-300 text-red-600 rounded text-sm hover:bg-red-50">
                            <i class="fas fa-trash mr-1"></i> Delete
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12 text-gray-500">No themes in this category.</div>
    @endforelse
</div>
