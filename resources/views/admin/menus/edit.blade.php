@php
    $isEdit = true;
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
    $formAction = route('admin.menus.update', $menu);
    $pageTitle = 'Edit Menu - ' . $menu->name;
    $headline = 'Edit menu structure';
    $subheadline = 'Adjust links, dropdowns, page targets, and submenu nesting without touching code.';
    $submitLabel = 'Save Menu';
@endphp

@extends('layouts.admin')

@section('title', $pageTitle)

@section('content')
    @include('admin.menus.partials._builder-shell')
@endsection
