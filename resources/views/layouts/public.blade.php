@php
    $themeSettings = $themeSettings ?? [];
    $themeAssets = $themeAssets ?? ['css' => [], 'js' => []];
    $themeTemplates = $themeTemplates ?? [];
    $themeColors = $themeSettings['colors'] ?? [];
    $themeFonts = $themeSettings['fonts'] ?? [];
    $themeLayout = $themeSettings['layout'] ?? [];
    $themeHeaderPath = $themeTemplates['header'] ?? null;
    $themeFooterPath = $themeTemplates['footer'] ?? null;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $siteName ?? config('app.name', 'CMS Portal'))</title>
    @hasSection('meta_description')
        <meta name="description" content="@yield('meta_description')">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --theme-primary: {{ $themeColors['primary'] ?? '#0ea5e9' }};
            --theme-secondary: {{ $themeColors['secondary'] ?? '#8b5cf6' }};
            --theme-accent: {{ $themeColors['accent'] ?? '#f59e0b' }};
            --theme-bg: {{ $themeColors['background'] ?? '#ffffff' }};
            --theme-text: {{ $themeColors['text'] ?? '#1e293b' }};
            --theme-header-bg: {{ $themeColors['header_bg'] ?? '#ffffff' }};
            --theme-footer-bg: {{ $themeColors['footer_bg'] ?? '#f8fafc' }};
            --theme-heading-font: {!! json_encode($themeFonts['heading'] ?? 'Inter, sans-serif') !!};
            --theme-body-font: {!! json_encode($themeFonts['body'] ?? 'Inter, sans-serif') !!};
            --theme-heading-weight: {{ $themeFonts['heading_weight'] ?? '700' }};
            --theme-body-size: {{ $themeFonts['body_size'] ?? '16px' }};
        }
        body {
            background: var(--theme-bg);
            color: var(--theme-text);
            font-family: var(--theme-body-font);
            font-size: var(--theme-body-size);
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--theme-heading-font);
            font-weight: var(--theme-heading-weight);
        }
        a { color: inherit; }
        .theme-link:hover { color: var(--theme-primary); }
        .theme-primary-bg { background-color: var(--theme-primary); }
        .theme-primary-text { color: var(--theme-primary); }
    </style>
    @foreach (($themeAssets['css'] ?? []) as $cssAsset)
        <link rel="stylesheet" href="{{ $cssAsset }}">
    @endforeach
    @stack('theme-styles')
</head>
<body class="min-h-screen">
    <div class="relative min-h-screen overflow-x-hidden">

    @if (!empty($headerPage))
        <header class="relative border-b border-slate-200" style="background: var(--theme-header-bg);">
            <div class="mx-auto max-w-7xl px-4 py-6">
                @include('public.partials.builder-content', ['pageModel' => $headerPage, 'wrapInCard' => false, 'showTitle' => false])
            </div>
        </header>
    @elseif ($themeHeaderPath && is_file($themeHeaderPath))
        {!! \Illuminate\Support\Facades\Blade::render(file_get_contents($themeHeaderPath), get_defined_vars()) !!}
    @else
        <header class="relative border-b border-slate-200" style="background: var(--theme-header-bg);">
            <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <a href="{{ route('public.home') }}" class="text-2xl font-semibold tracking-tight theme-primary-text">{{ $siteName ?? config('app.name', 'CMS Portal') }}</a>
                    @if (!empty($siteDescription))
                        <p class="mt-2 max-w-2xl text-sm text-slate-600">{{ $siteDescription }}</p>
                    @endif
                </div>

                <div class="rounded-full border border-slate-200 bg-white p-2">
                    <nav class="flex flex-wrap items-center gap-1 text-sm font-medium text-slate-700 lg:justify-end">
                        <a href="{{ route('public.home') }}" class="rounded-full px-4 py-2 transition hover:bg-slate-100 theme-link">Home</a>
                        <a href="{{ route('public.blog') }}" class="rounded-full px-4 py-2 transition hover:bg-slate-100 theme-link">Blog</a>
                        @foreach ($navigationPages as $navPage)
                            <a href="{{ route('public.page', $navPage->slug) }}" class="rounded-full px-4 py-2 transition hover:bg-slate-100 theme-link">{{ $navPage->title }}</a>
                        @endforeach
                    </nav>
                </div>
            </div>
        </header>
    @endif

    <main class="relative flex-1 py-8 sm:py-10">
        @yield('content')
    </main>

    @if (!empty($footerPage))
        <footer class="relative mt-8 border-t border-slate-200" style="background: var(--theme-footer-bg);">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:py-10">
                @include('public.partials.builder-content', ['pageModel' => $footerPage, 'wrapInCard' => false, 'showTitle' => false])
            </div>
        </footer>
    @elseif ($themeFooterPath && is_file($themeFooterPath))
        {!! \Illuminate\Support\Facades\Blade::render(file_get_contents($themeFooterPath), get_defined_vars()) !!}
    @else
        <footer class="relative mt-8 border-t border-slate-200 text-slate-900" style="background: var(--theme-footer-bg);">
            <div class="mx-auto max-w-7xl px-4 py-10">
                <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white/70 px-6 py-8 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-lg font-semibold text-slate-900">{{ $siteName ?? config('app.name', 'CMS Portal') }}</p>
                        <p class="mt-2 text-sm text-slate-600">{{ $siteDescription ?: 'Built with the CMS Portal publishing tools.' }}</p>
                    </div>
                    <p class="text-sm text-slate-500">All rights reserved.</p>
                </div>
            </div>
        </footer>
    @endif
</div>
@foreach (($themeAssets['js'] ?? []) as $jsAsset)
    <script src="{{ $jsAsset }}" defer></script>
@endforeach
@stack('theme-scripts')
</body>
</html>
