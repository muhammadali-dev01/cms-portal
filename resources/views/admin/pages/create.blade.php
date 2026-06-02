<!-- {{--
|--------------------------------------------------------------------------
| CMS Pro Builder - create.blade.php  (REFACTORED SHELL)
|--------------------------------------------------------------------------
| File layout after refactoring:
|
|   resources/views/admin/pages/
|   ├── create.blade.php                ← this file (shell / layout)
|   └── partials/
|       ├── _topbar.blade.php           ← top action bar
|       ├── _panel_left.blade.php       ← widgets / styles / tree / revisions
|       ├── _panel_right.blade.php      ← settings / style / advanced / zoom
|       ├── _canvas.blade.php           ← drop canvas + widget renderer
|       ├── _modals.blade.php           ← all overlay modals
|       └── _scripts.blade.php          ← Alpine component JS
|
| Add partials one-by-one and uncomment the @include lines below.
|--------------------------------------------------------------------------
--}}
    <!DOCTYPE html>
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="page-id"    content="{{ isset($page) ? $page->id : '' }}">
  <meta name="theme-id"  content="{{ $themeId ?? '' }}">
  @if(isset($isThemeMode) && $isThemeMode)
  <meta name="theme-mode" content="true">
  @endif
  <meta name="viewport"   content="width=device-width, initial-scale=1.0">
  <title>{{ isset($page) ? $page->title : 'Create Page' }} | CMS Pro Builder</title>

  {{-- ── Vendor scripts & styles ──────────────────────────────────────── --}}
      <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
  <link  rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

  {{-- ── Tailwind config ──────────────────────────────────────────────── --}}
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            brand: { 50:'#f0f9ff', 100:'#e0f2fe', 500:'#0ea5e9', 600:'#0284c7', 700:'#0369a1' }
          }
        }
      }
    }
  </script>

  {{-- ── Global styles ────────────────────────────────────────────────── --}}
  <style>
    [x-cloak]                 { display: none !important; }
    .canvas-widget            { position: relative; }
    .canvas-widget:hover > .widget-toolbar { display: flex !important; }
    .widget-toolbar           { display: none; }
    .widget-selected          { outline: 2px solid #0ea5e9 !important; outline-offset: 2px; }
    .drop-zone-active         { background: rgba(14,165,233,0.08) !important; border: 2px dashed #0ea5e9 !important; }
    .sortable-ghost           { opacity: 0.4; background: #c8ebfb; }
    .sortable-drag            { opacity: 0.85; box-shadow: 0 8px 30px rgba(14,165,233,0.25); }
    .progress-bar-fill        { transition: width 0.6s ease; }
    .circle-progress          { transform: rotate(-90deg); }
    .before-after-slider      { position: relative; overflow: hidden; }
    .before-after-handle      { position: absolute; top:0; bottom:0; width:4px; background:white; cursor:ew-resize; }
    .tinymce-active           { min-height: 60px; }
    ::-webkit-scrollbar       { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    .dark ::-webkit-scrollbar-thumb { background: #475569; }
    .panel-tab.active         { border-bottom: 2px solid #0ea5e9; color: #0ea5e9; }
    .widget-lib-item          { cursor: grab; }
    .widget-lib-item:active   { cursor: grabbing; }
    .drag-handle              { cursor: grab; color: #94a3b8; transition: color 0.15s; }
    .drag-handle:hover        { color: #0ea5e9; }
    .drag-handle:active       { cursor: grabbing; }
    .snap-grid { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 20px 20px; }
    .dark .snap-grid { background-image: radial-gradient(circle, #374151 1px, transparent 1px); }
    .spacing-box { display:grid; grid-template-columns:1fr 1fr 1fr; grid-template-rows:1fr 1fr 1fr; gap:2px; width:140px; margin:0 auto; }
    .spacing-box input { width:100%; text-align:center; font-size:10px; padding:2px; border:1px solid #e2e8f0; border-radius:3px; background:white; }
    .dark .spacing-box input { background:#374151; border-color:#4b5563; color:#f1f5f9; }
    .a11y-warn   { outline: 2px dashed #f59e0b !important; }
    .nested-dropzone        { min-height: 60px; border: 2px dashed #94a3b8; border-radius: 4px; }
        .nested-dropzone.drag-over { background: rgba(14,165,233,0.1); border-color: #0ea5e9; }
    .col-dropzone           { min-height: 80px; flex: 1; border: 1px dashed #cbd5e1; border-radius: 4px; padding: 4px; }
    .canvas-zoom            { transform-origin: top center; }
    .resize-indicator       { position:absolute; bottom:2px; right:2px; width:10px; height:10px; cursor:se-resize; opacity:0; border-bottom:2px solid #0ea5e9; border-right:2px solid #0ea5e9; transition:opacity 0.2s; }
    .canvas-widget:hover .resize-indicator { opacity: 1; }
    [data-hover-bg]:hover   { background-color: var(--hover-bg) !important; }
    [data-hover-color]:hover{ color: var(--hover-color) !important; }
    @keyframes spin     { to { transform: rotate(360deg); } }
    @keyframes pulse    { 0%,100%{opacity:1} 50%{opacity:.5} }
    @keyframes slideIn  { from{transform:translateX(100%);opacity:0} to{transform:translateX(0);opacity:1} }
    @keyframes fadeIn   { from{opacity:0;transform:translateY(-4px)} to{opacity:1;transform:translateY(0)} }
    .animate-spin  { animation: spin  1s linear infinite; }
    .animate-pulse { animation: pulse 2s cubic-bezier(0.4,0,0.6,1) infinite; }
    .toast  { animation: slideIn 0.3s ease; }
    .fadeIn { animation: fadeIn  0.2s ease; }
  </style>
</head>

{{-- Register all widgets into the PHP Registry before rendering UI --}}
  @include('admin.pages.partials._register')

<body
  class="h-full bg-gray-100 dark:bg-gray-950 text-gray-800 dark:text-gray-100 font-sans overflow-hidden"
  x-data="pageBuilderV5"
  x-init="init()"     

    x-cloak
  @keydown.window="handleKeydown($event)"
  @beforeunload.window="handleBeforeUnload($event)">

  {{-- ── Floating overlays (toasts, modals, context menu) ────────────── --}}
  @include('admin.pages.partials._modals')

  {{-- ── Main 3-column layout ──────────────────────────────────────────── --}}
  <div class="flex flex-col h-full">

    {{-- Top Bar --}}
    @include('admin.pages.partials._topbar')

    {{-- Content area: left panel + canvas + right panel --}}
    <div class="flex flex-1 overflow-hidden">

      @include('admin.pages.partials._panel_left')

      @include('admin.pages.partials._canvas')

      @include('admin.pages.partials._panel_right')

    </div>
  </div>

  {{-- ── Alpine component logic ───────────────────────────────────────── --}}
  @include('admin.pages.partials._scripts')

</body>
</html> -->


<!DOCTYPE html>
<html lang="en" x-data="pageBuilderV5" x-init="init()" x-cloak :class="darkMode ? 'dark' : ''" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="page-id"    content="{{ isset($page) ? $page->id : '' }}">
  <meta name="theme-id"  content="{{ $themeId ?? '' }}">
  @if(isset($isThemeMode) && $isThemeMode)
  <meta name="theme-mode" content="true">
  @endif
  <meta name="viewport"   content="width=device-width, initial-scale=1.0">
  <title>{{ isset($page) ? $page->title : 'Create Page' }} | CMS Pro Builder</title>

  {{-- Vendor scripts & styles --}}
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
  <link  rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

  {{-- Tailwind config --}}
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            brand: { 50:'#f0f9ff', 100:'#e0f2fe', 500:'#0ea5e9', 600:'#0284c7', 700:'#0369a1' }
          }
        }
      }
    }
  </script>

  {{-- Global styles --}}
  <style>
    [x-cloak]                 { display: none !important; }
    .canvas-widget            { position: relative; }
    .canvas-widget:hover > .widget-toolbar,.widget-toolbar:hover { display: flex !important; }
    .widget-toolbar { display: none; position: absolute; top: -32px; right: 0; z-index: 50; max-width: min(100%, 520px); padding: 4px 8px; background: #0ea5e9; border-radius: 6px 6px 0 0; white-space: nowrap; align-items: center; gap: 4px; pointer-events: auto; }
    .widget-toolbar-label { min-width: 0; max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .widget-toolbar button { flex: 0 0 auto; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; border-radius: 4px; }
    .widget-selected          { outline: 2px solid #0ea5e9 !important; outline-offset: 2px; }
    .drop-zone-active         { background: rgba(14,165,233,0.08) !important; border: 2px dashed #0ea5e9 !important; }
    .sortable-ghost           { opacity: 0.4; background: #c8ebfb; }
    .sortable-drag            { opacity: 0.85; box-shadow: 0 8px 30px rgba(14,165,233,0.25); }
    .progress-bar-fill        { transition: width 0.6s ease; }
    .circle-progress          { transform: rotate(-90deg); }
    .before-after-slider      { position: relative; overflow: hidden; }
    .before-after-handle      { position: absolute; top:0; bottom:0; width:4px; background:white; cursor:ew-resize; }
    .tinymce-active           { min-height: 60px; }
    ::-webkit-scrollbar       { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    .dark ::-webkit-scrollbar-thumb { background: #475569; }
    .panel-tab.active         { border-bottom: 2px solid #0ea5e9; color: #0ea5e9; }
    .widget-lib-item          { cursor: grab; }
    .widget-lib-item:active   { cursor: grabbing; }
    .drag-handle              { cursor: grab; color: #94a3b8; transition: color 0.15s; }
    .drag-handle:hover        { color: #0ea5e9; }
    .drag-handle:active       { cursor: grabbing; }
    .snap-grid { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 20px 20px; }
    .dark .snap-grid { background-image: radial-gradient(circle, #374151 1px, transparent 1px); }
    .spacing-box { display:grid; grid-template-columns:1fr 1fr 1fr; grid-template-rows:1fr 1fr 1fr; gap:2px; width:140px; margin:0 auto; }
    .spacing-box input { width:100%; text-align:center; font-size:10px; padding:2px; border:1px solid #e2e8f0; border-radius:3px; background:white; }
    .dark .spacing-box input { background:#374151; border-color:#4b5563; color:#f1f5f9; }
    .a11y-warn   { outline: 2px dashed #f59e0b !important; }
    .nested-dropzone        { min-height: 60px; border: 2px dashed #94a3b8; border-radius: 4px; }
    .nested-dropzone.drag-over { background: rgba(14,165,233,0.1); border-color: #0ea5e9; }
    .col-dropzone           { min-height: 80px; flex: 1; border: 1px dashed #cbd5e1; border-radius: 4px; padding: 4px; }
    .canvas-zoom            { transform-origin: top center; }
    .resize-indicator       { position:absolute; bottom:2px; right:2px; width:10px; height:10px; cursor:se-resize; opacity:0; border-bottom:2px solid #0ea5e9; border-right:2px solid #0ea5e9; transition:opacity 0.2s; }
    .canvas-widget:hover .resize-indicator { opacity: 1; }
    [data-hover-bg]:hover   { background-color: var(--hover-bg) !important; }
    [data-hover-color]:hover{ color: var(--hover-color) !important; }
    @keyframes spin     { to { transform: rotate(360deg); } }
    @keyframes pulse    { 0%,100%{opacity:1} 50%{opacity:.5} }
    @keyframes slideIn  { from{transform:translateX(100%);opacity:0} to{transform:translateX(0);opacity:1} }
    @keyframes fadeIn   { from{opacity:0;transform:translateY(-4px)} to{opacity:1;transform:translateY(0)} }
    .animate-spin  { animation: spin  1s linear infinite; }
    .animate-pulse { animation: pulse 2s cubic-bezier(0.4,0,0.6,1) infinite; }
    .toast  { animation: slideIn 0.3s ease; }
    .fadeIn { animation: fadeIn  0.2s ease; }
  </style>
</head>

{{-- Register all widgets BEFORE body --}}
@include('admin.pages.partials._register')

<body class="h-screen bg-gray-100 dark:bg-gray-950 text-gray-800 dark:text-gray-100 font-sans overflow-hidden"
  @keydown.window="handleKeydown($event)"
  @beforeunload.window="handleBeforeUnload($event)">

  {{-- Floating overlays --}}
  @include('admin.pages.partials._modals')

  {{-- Main layout --}}
  <div class="flex flex-col h-screen">

    {{-- Top Bar --}}
    @include('admin.pages.partials._topbar')

    {{-- Content area: left panel + canvas + right panel --}}
    <div class="flex flex-1 overflow-hidden">

      @include('admin.pages.partials._panel_left')

      @include('admin.pages.partials._canvas')

      @include('admin.pages.partials._panel_right')

    </div>
  </div>

  {{-- Alpine component logic --}}
  @include('admin.pages.partials._scripts')

</body>
</html>
