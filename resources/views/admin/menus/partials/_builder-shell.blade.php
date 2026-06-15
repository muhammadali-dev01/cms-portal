@php
    $builderMode = $builderMode ?? 'create';
    $pageTitle = $pageTitle ?? 'Create Menu';
    $headline = $headline ?? 'Build a menu with submenus';
    $subheadline = $subheadline ?? 'Create navigation, breadcrumb, and page-specific menus with nested submenu support.';
    $submitLabel = $submitLabel ?? 'Save Menu';
    $isEdit = isset($menu);
    $isRootEmpty = empty($initialMenuItems);
@endphp

<div class="min-h-screen bg-[#0b1220] text-slate-100" x-data="menuBuilder(
    @js($pages),
    @js($initialMenuItems),
    @js(old('kind', $isEdit ? $menu->kind : 'navigation')),
    @js(old('scope', $isEdit ? $menu->scope : 'static')),
    @js(old('page_id', $isEdit ? $menu->page_id : '')),
    @js((bool) old('is_default', $isEdit ? $menu->is_default : false))
)" x-init="init()">
    <header class="border-b border-white/10 bg-[#10192d]">
        <div class="mx-auto flex max-w-[1600px] items-center gap-4 px-4 py-3 lg:px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-white">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold tracking-wide text-white">CMS Pro Builder</p>
                    <p class="text-xs text-slate-400">Menu Builder</p>
                </div>
            </div>

            <div class="hidden h-7 w-px bg-white/10 lg:block"></div>

            <div class="hidden items-center gap-2 lg:flex">
                <button type="button" class="rounded-xl bg-white/5 px-3 py-2 text-sm text-slate-300 hover:bg-white/10">Undo</button>
                <button type="button" class="rounded-xl bg-white/5 px-3 py-2 text-sm text-slate-300 hover:bg-white/10">Redo</button>
            </div>

            <div class="hidden h-7 w-px bg-white/10 lg:block"></div>

            <div class="ml-auto flex items-center gap-2">
                <a href="{{ route('admin.menus.index') }}" class="rounded-xl bg-white/5 px-4 py-2 text-sm font-medium text-slate-200 hover:bg-white/10">Back</a>
                <button type="button" class="rounded-xl bg-white/5 px-4 py-2 text-sm font-medium text-slate-200 hover:bg-white/10" @click="activeItem = null">Preview</button>
                <button form="menu-builder-form" type="submit" class="rounded-xl bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-white">{{ $submitLabel }}</button>
            </div>
        </div>
    </header>

    <form id="menu-builder-form" action="{{ $formAction }}" method="POST">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="mx-auto grid max-w-[1600px] grid-cols-1 lg:grid-cols-[320px_minmax(0,1fr)_360px]">
            <aside class="border-b border-white/10 bg-[#0f1729] lg:min-h-[calc(100vh-73px)] lg:border-b-0 lg:border-r">
                <div class="border-b border-white/10 px-4 py-4">
                    <div class="flex items-center gap-6 text-sm font-semibold">
                        <button type="button" class="border-b-2 border-white pb-2 text-white">Widgets</button>
                        <button type="button" class="pb-2 text-slate-400">Tree</button>
                        <button type="button" class="pb-2 text-slate-400">Rev.</button>
                    </div>
                </div>

                <div class="space-y-4 px-3 py-4">
                    <div class="rounded-2xl border border-white/10 bg-[#121c31] p-3">
                        <label class="flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2">
                            <i class="fa-solid fa-search text-slate-400"></i>
                            <input type="text" placeholder="Search widgets..." class="w-full bg-transparent text-sm text-slate-200 placeholder:text-slate-500 focus:outline-none">
                        </label>
                    </div>

                    <div class="space-y-3">
                        <template x-for="widget in widgetLibrary" :key="widget.type">
                            <button
                                type="button"
                                class="flex w-full items-start gap-3 rounded-2xl border border-white/10 bg-[#121c31] p-4 text-left hover:border-sky-500/60 hover:bg-[#17233b]"
                                draggable="true"
                                @dragstart="startWidgetDrag(widget.type)"
                                @click="addWidget(widget.type)"
                            >
                                <div class="mt-0.5 flex h-10 w-10 items-center justify-center rounded-xl bg-white/5 text-sky-300">
                                    <i class="fa-solid" :class="widget.icon"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-medium text-slate-100" x-text="widget.label"></span>
                                        <span class="rounded-full bg-white/5 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400" x-text="widget.badge"></span>
                                    </div>
                                    <p class="mt-1 text-sm text-slate-400" x-text="widget.description"></p>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>
            </aside>

            <main class="bg-[#121b2d] px-4 py-5 lg:px-5">
                <div class="overflow-hidden rounded-[28px] border border-white/10 bg-[#0d1425] shadow-2xl">
                    <div class="grid gap-6 p-6 xl:grid-cols-[1fr_360px] xl:p-8">
                        <div class="space-y-4">
                            <div class="inline-flex rounded-full bg-white/5 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.22em] text-sky-200">
                                Menu Builder
                            </div>
                            <h1 class="text-4xl font-semibold tracking-tight text-white">{{ $headline }}</h1>
                            <p class="max-w-3xl text-lg leading-8 text-slate-300">{{ $subheadline }}</p>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-sky-200">Static</p>
                                <p class="mt-2 text-sm leading-6 text-slate-300">Use the same menu across every page.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-sky-200">Dynamic</p>
                                <p class="mt-2 text-sm leading-6 text-slate-300">Attach a menu to one page or section.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-sky-200">Submenus</p>
                                <p class="mt-2 text-sm leading-6 text-slate-300">Parents can contain children and deeper nesting.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-sky-200">Structure</p>
                                <p class="mt-2 text-sm leading-6 text-slate-300">{{ $totalItems }} items and {{ $submenuParents }} submenu parents.</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4 border-t border-white/10 xl:grid-cols-[minmax(0,1fr)_360px]">
                        <section class="min-h-[820px] bg-[#f7f9fc] px-4 py-5">
                            <div class="mb-4 flex items-center justify-between gap-3">
                                <div>
                                    <h2 class="text-xl font-semibold text-slate-900">Menu Tree</h2>
                                    <p class="mt-1 text-sm text-slate-500">Drop widgets here to build links and submenus.</p>
                                </div>
                                <button
                                    type="button"
                                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:border-sky-300 hover:text-sky-700"
                                    @click="addWidget('link')"
                                >
                                    <i class="fa-solid fa-plus mr-2"></i>Add item
                                </button>
                            </div>

                            <div
                                class="min-h-[720px] rounded-[22px] border-2 border-dashed border-slate-300 bg-white p-4 shadow-sm"
                                @dragover.prevent
                                @drop.prevent="dropWidget(null)"
                            >
                                <div x-show="items.length === 0" class="flex min-h-[640px] flex-col items-center justify-center text-center">
                                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-slate-900 text-3xl text-white">
                                        <i class="fa-solid fa-bars-staggered"></i>
                                    </div>
                                    <h3 class="mt-5 text-xl font-semibold text-slate-900">Start building your menu</h3>
                                    <p class="mt-3 max-w-lg text-sm leading-7 text-slate-500">Click a widget on the left or drag it into this canvas to create a menu item or dropdown parent.</p>
                                </div>

                                <div x-show="items.length > 0" class="space-y-4">
                                    <template x-for="(item, index) in items" :key="item.id">
                                        <div
                                            class="rounded-2xl border border-slate-200 bg-white shadow-sm transition"
                                            :class="activeItem && activeItem.id === item.id ? 'ring-2 ring-sky-500' : ''"
                                        >
                                            <div class="flex items-start gap-3 p-4">
                                                <div class="mt-1 flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-500">
                                                    <i class="fa-solid" :class="item.widget_type === 'group' ? 'fa-folder-tree' : (item.widget_type === 'page' ? 'fa-file-lines' : 'fa-link')"></i>
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <button type="button" class="text-left text-base font-semibold text-slate-900 hover:text-sky-700" @click="selectItem(item)" x-text="item.label || 'Untitled item'"></button>
                                                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500" x-text="item.widget_type"></span>
                                                    </div>
                                                    <p class="mt-1 text-sm text-slate-500" x-text="item.url || (item.page_id ? pageLabel(item.page_id) : 'No URL set yet')"></p>
                                                </div>
                                                <div class="flex items-center gap-1">
                                                    <button type="button" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" @click="addWidget('link', item)" title="Add submenu item"><i class="fa-solid fa-plus"></i></button>
                                                    <button type="button" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" @click="moveUp(items, index)" title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
                                                    <button type="button" class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" @click="moveDown(items, index)" title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
                                                    <button type="button" class="rounded-lg p-2 text-slate-400 transition hover:bg-red-50 hover:text-red-600" @click="removeItem(items, index)" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                                </div>
                                            </div>

                                            <div class="border-t border-slate-100 px-4 pb-4">
                                                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-500" @dragover.prevent @drop.prevent="dropWidget(item)">
                                                    Drop a widget here to make a submenu.
                                                </div>

                                                <div x-show="item.children && item.children.length" class="mt-4 space-y-3 border-l-2 border-slate-200 pl-4">
                                                    <template x-for="(child, childIndex) in item.children" :key="child.id">
                                                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 transition" :class="activeItem && activeItem.id === child.id ? 'ring-2 ring-sky-400' : ''">
                                                            <div class="flex items-start gap-3">
                                                                <div class="mt-1 flex h-8 w-8 items-center justify-center rounded-lg bg-white text-slate-500">
                                                                    <i class="fa-solid" :class="child.widget_type === 'page' ? 'fa-file-lines' : 'fa-link'"></i>
                                                                </div>
                                                                <div class="min-w-0 flex-1">
                                                                    <button type="button" class="text-left text-sm font-semibold text-slate-900 hover:text-sky-700" @click="selectItem(child)" x-text="child.label || 'Untitled submenu'"></button>
                                                                    <p class="mt-0.5 text-xs text-slate-500" x-text="child.url || (child.page_id ? pageLabel(child.page_id) : 'No URL set yet')"></p>
                                                                </div>
                                                                <div class="flex items-center gap-1">
                                                                    <button type="button" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-white hover:text-sky-700" @click="addWidget('link', child)" title="Add child submenu"><i class="fa-solid fa-plus"></i></button>
                                                                    <button type="button" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-white hover:text-slate-700" @click="moveUp(item.children, childIndex)" title="Move up"><i class="fa-solid fa-arrow-up"></i></button>
                                                                    <button type="button" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-white hover:text-slate-700" @click="moveDown(item.children, childIndex)" title="Move down"><i class="fa-solid fa-arrow-down"></i></button>
                                                                    <button type="button" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-red-50 hover:text-red-600" @click="removeChild(item, childIndex)" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </section>

                        <aside class="bg-[#0f1729] border-t border-white/10 xl:border-t-0 xl:border-l">
                            <div class="border-b border-white/10 px-4 py-4">
                                <p class="text-lg font-semibold text-white">Menu Settings</p>
                                <p class="mt-1 text-sm text-slate-400">Inspector and publishing details.</p>
                            </div>

                            <div class="space-y-5 px-4 py-4">
                                <div class="rounded-2xl border border-white/10 bg-[#121c31] p-4">
                                    <div class="flex items-center justify-between gap-3">
                                        <div>
                                            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-400">Inspector</h3>
                                            <p class="mt-1 text-xs text-slate-500">Edit the selected menu item.</p>
                                        </div>
                                        <span class="rounded-full bg-white/5 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400" x-text="activeItem ? 'Editing item' : 'No item selected'"></span>
                                    </div>

                                    <div x-show="activeItem" x-cloak class="mt-4 space-y-4">
                                        <div>
                                            <label class="mb-1 block text-sm text-slate-300">Label</label>
                                            <input type="text" x-model="activeItem.label" class="w-full rounded-xl border border-white/10 bg-[#0d1425] px-4 py-2.5 text-slate-100 placeholder:text-slate-500 focus:border-sky-400 focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="mb-1 block text-sm text-slate-300">Widget Type</label>
                                            <select x-model="activeItem.widget_type" @change="handleWidgetTypeChange(activeItem)" class="w-full rounded-xl border border-white/10 bg-[#0d1425] px-4 py-2.5 text-slate-100 focus:border-sky-400 focus:outline-none">
                                                <option value="link">Custom Link</option>
                                                <option value="page">Page Link</option>
                                                <option value="group">Dropdown</option>
                                            </select>
                                        </div>
                                        <div x-show="activeItem.widget_type !== 'group'">
                                            <label class="mb-1 block text-sm text-slate-300">URL</label>
                                            <input type="text" x-model="activeItem.url" class="w-full rounded-xl border border-white/10 bg-[#0d1425] px-4 py-2.5 text-slate-100 placeholder:text-slate-500 focus:border-sky-400 focus:outline-none" placeholder="/pages/about or https://example.com">
                                        </div>
                                        <div x-show="activeItem.widget_type === 'page'">
                                            <label class="mb-1 block text-sm text-slate-300">Page Target</label>
                                            <select x-model="activeItem.page_id" @change="syncPageLink(activeItem)" class="w-full rounded-xl border border-white/10 bg-[#0d1425] px-4 py-2.5 text-slate-100 focus:border-sky-400 focus:outline-none">
                                                <option value="">Choose a page</option>
                                                <template x-for="page in pages" :key="page.id">
                                                    <option :value="page.id" x-text="page.title"></option>
                                                </template>
                                            </select>
                                        </div>
                                        <div class="rounded-2xl bg-white/5 p-4">
                                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Quick Actions</p>
                                            <div class="mt-3 flex flex-wrap gap-2">
                                                <button type="button" class="rounded-xl bg-sky-500 px-3 py-2 text-sm font-medium text-white hover:bg-sky-400" @click="addChildToActive()">Add submenu</button>
                                                <button type="button" class="rounded-xl border border-white/10 px-3 py-2 text-sm font-medium text-slate-200 hover:bg-white/5" @click="duplicateActive()">Duplicate</button>
                                                <button type="button" class="rounded-xl border border-red-400/40 px-3 py-2 text-sm font-medium text-red-300 hover:bg-red-500/10" @click="removeActive()">Delete</button>
                                            </div>
                                        </div>
                                    </div>

                                    <div x-show="!activeItem" x-cloak class="mt-4 rounded-2xl border border-dashed border-white/10 bg-[#0d1425] p-5 text-sm leading-6 text-slate-400">
                                        Click any item in the tree to edit its label, URL, page target, or turn it into a submenu parent.
                                    </div>
                                </div>

                                <div class="rounded-2xl border border-white/10 bg-[#121c31] p-4">
                                    <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-400">Publish Settings</h3>
                                    <div class="mt-4 space-y-4">
                                        <div>
                                            <label for="name" class="mb-1 block text-sm text-slate-300">Menu Name</label>
                                            <input type="text" name="name" id="name" value="{{ old('name', $menu->name ?? '') }}" class="w-full rounded-xl border border-white/10 bg-[#0d1425] px-4 py-2.5 text-slate-100 placeholder:text-slate-500 focus:border-sky-400 focus:outline-none" placeholder="Main Menu, Footer Menu, Department Menu" required>
                                        </div>

                                        <div>
                                            <label for="kind" class="mb-1 block text-sm text-slate-300">Menu Type</label>
                                            <select name="kind" id="kind" x-model="kind" class="w-full rounded-xl border border-white/10 bg-[#0d1425] px-4 py-2.5 text-slate-100 focus:border-sky-400 focus:outline-none">
                                                <option value="navigation">Navigation</option>
                                                <option value="breadcrumb">Breadcrumb</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label for="scope" class="mb-1 block text-sm text-slate-300">Scope</label>
                                            <select name="scope" id="scope" x-model="scope" class="w-full rounded-xl border border-white/10 bg-[#0d1425] px-4 py-2.5 text-slate-100 focus:border-sky-400 focus:outline-none">
                                                <option value="static">Static</option>
                                                <option value="dynamic">Dynamic</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label for="page_id" class="mb-1 block text-sm text-slate-300">Page Context</label>
                                            <select name="page_id" id="page_id" x-model="pageId" :disabled="scope === 'static'" class="w-full rounded-xl border border-white/10 bg-[#0d1425] px-4 py-2.5 text-slate-100 disabled:cursor-not-allowed disabled:opacity-60 focus:border-sky-400 focus:outline-none">
                                                <option value="">Use as a shared static menu</option>
                                                <template x-for="page in pages" :key="page.id">
                                                    <option :value="page.id" x-text="page.title"></option>
                                                </template>
                                            </select>
                                        </div>

                                        <label class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">
                                            <input type="checkbox" name="is_default" value="1" x-model="isDefault" class="mt-1 rounded border-white/20 bg-[#0d1425] text-sky-500 focus:ring-sky-400">
                                            <span>
                                                <span class="block text-sm font-medium text-slate-200">Set as default for this menu type</span>
                                                <span class="block text-xs text-slate-400">Only one default navigation menu and one default breadcrumb menu can exist at a time.</span>
                                            </span>
                                        </label>
                                    </div>

                                    <input type="hidden" name="items" :value="itemsJson">

                                    <div class="mt-5 flex flex-wrap justify-end gap-3">
                                        <a href="{{ route('admin.menus.index') }}" class="rounded-xl border border-white/10 px-4 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/5">Cancel</a>
                                        <button type="submit" class="rounded-xl bg-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-900 hover:bg-white">{{ $submitLabel }}</button>
                                    </div>
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
            </main>
        </div>
    </form>
</div>

@push('scripts')
    @include('admin.menus.partials._builder-script')
@endpush
