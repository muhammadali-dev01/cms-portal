@props(['menuId' => null, 'currentPageId' => null])

@php
    $menu = \App\Models\Menu::with('menuItems.children')->find($menuId);
    $currentPage = $currentPageId ? \App\Models\Page::find($currentPageId) : null;
@endphp

@if($menu)
    @if($menu->kind === 'breadcrumb')
        {!! $menu->renderBreadcrumbs($currentPage) !!}
    @else
        {!! $menu->renderNavigation($currentPage) !!}
    @endif
@endif
