@include('admin.pages.create', [
    'page' => $page,
    'editMode' => true,
    'headerTemplates' => $headerTemplates ?? collect(),
    'footerTemplates' => $footerTemplates ?? collect(),
    'menus' => $menus ?? collect(),
])
