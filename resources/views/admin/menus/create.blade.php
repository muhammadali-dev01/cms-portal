@php
    $isEdit = isset($menu);
    $initialMenuItems = old('items')
        ? json_decode(old('items'), true)
        : $menuItems;
    $totalItems = 0;
    $submenuParents = 0;

    $countItems = function ($items) use (&$countItems, &$totalItems, &$submenuParents) {
        foreach (($items ?? []) as $item) {
            $totalItems++;
            if (!empty($item['children'] ?? [])) {
                $submenuParents++;
                $countItems($item['children']);
            }
        }
    };

    $countItems($initialMenuItems);
    $formAction = $isEdit ? route('admin.menus.update', $menu) : route('admin.menus.store');
    $pageTitle = $isEdit ? 'Edit Menu - ' . $menu->name : 'Create Menu';
    $headline = $isEdit ? 'Edit menu structure' : 'Build a menu with submenus';
    $subheadline = $isEdit
        ? 'Adjust links, dropdowns, page targets, and submenu nesting without touching code.'
        : 'Create navigation, breadcrumb, and page-specific menus with nested submenu support.';
    $submitLabel = $isEdit ? 'Save Menu' : 'Create Menu';
@endphp

@extends('layouts.admin')

@section('title', $pageTitle)

@section('content')
    @include('admin.menus.partials._builder-shell')
@endsection
