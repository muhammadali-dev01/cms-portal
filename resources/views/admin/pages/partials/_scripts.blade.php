window._HEADER_CREATE_MODE = false;
{{--
|--------------------------------------------------------------------------
| Partial: _scripts.blade.php  (REFACTORED ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â Slim Core)
| Path:    resources/views/admin/pages/partials/_scripts.blade.php
|--------------------------------------------------------------------------
| HOW THE PLUG & PLAY SYSTEM WORKS:
|
|  1. _register.blade.php runs BEFORE this file.
|     Each widget file sets these PHP arrays:
|       $widgetCategories['Category'][] = [...];
|       $widgetDefaults['type']  = function($base){...};
|       $widgetRenders['type']   = 'JS arrow function string';
|       $widgetPanels['type']    = 'HTML string';
|       $widgetIcons['type']     = 'fa-icon-name';
|
|  2. This file serialises them via @json() into JS constants.
|
|  3. renderWidget(), renderSettingsPanel(), getDefaultSettings(),
|     getWidgetIcon() all read from those JS constants ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â zero
|     hardcoded widget data remains in this file.
|
|  TO ADD A NEW WIDGET:
|     1. Create resources/views/admin/pages/partials/widgets/_my-widget.blade.php
|     2. Add @include('...widgets._my-widget') in _register.blade.php
|     Done.
|--------------------------------------------------------------------------
--}}

{{-- ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Collect PHP arrays populated by _register.blade.php ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ --}}
@php
// Safety defaults so the file works even without _register.blade.php
$widgetCategories = $widgetCategories ?? [];
$widgetDefaults   = $widgetDefaults   ?? [];
$widgetRenders    = $widgetRenders    ?? [];
$widgetPanels     = $widgetPanels     ?? [];
$widgetIcons      = $widgetIcons      ?? [];
$widgetLayouts    = $widgetLayouts    ?? [];

$registry = \App\Services\WidgetRegistry::getAll();
if (! empty($registry['categories'])) {
    $widgetCategories = $registry['categories'];
    $widgetDefaults = $registry['defaults'];
    $widgetRenders = $registry['renders'];
    $widgetPanels = $registry['panels'];
    $widgetIcons = $registry['icons'];
    $widgetLayouts = $registry['layouts'];
}

// Build flat JS-safe widgetCategories array
$jsCats = [];
foreach ($widgetCategories as $catName => $widgets) {
    $jsCats[] = [
        'name'    => $catName,
        'open'    => in_array($catName, ['Layout','Basic','Hero','New Widgets']),
        'widgets' => $widgets,
    ];
}

// Build defaults map: type => plain PHP array (call the closures)
$base = [
    'pt'=>0,'pr'=>0,'pb'=>0,'pl'=>0,'mt'=>0,'mr'=>0,'mb'=>0,'ml'=>0,
    'bgColor'=>'transparent','bgGradient'=>'','borderRadius'=>0,
    'borderWidth'=>0,'borderStyle'=>'solid','borderColor'=>'#000000',
    'shadow'=>'','customCss'=>'','elementId'=>'','cssClasses'=>'',
    'hideDesktop'=>false,'hideTablet'=>false,'hideMobile'=>false,
    'animation'=>'','animDuration'=>400,'animDelay'=>0,
    'width'=>'','height'=>'','display'=>'','flexDir'=>'row',
    'justifyContent'=>'','alignItems'=>'','flexGap'=>0,'flexWrap'=>false,
    'fontWeight'=>'','textColor'=>'','lineHeight'=>1.5,'letterSpacing'=>0,
    'textTransform'=>'','hoverBg'=>'','hoverColor'=>'','hoverShadow'=>'',
    'transition'=>0.3,'opacity'=>1,'rotate'=>0,'scale'=>1,'zIndex'=>0,
    'position'=>'','overflow'=>'','label'=>'',
];
$jsDefaults = [];
foreach ($widgetDefaults as $type => $fn) {
    $jsDefaults[$type] = is_callable($fn) ? $fn($base) : $fn;
}

$initialPage = null;
if (isset($page) && $page) {
    $initialPage = [
        'id' => $page->id,
        'title' => $page->title,
        'slug' => $page->slug,
        'content' => $page->content,
        'status' => $page->status,
        'template' => $page->template,
        'meta_title' => $page->meta_title,
        'meta_description' => $page->meta_description,
    ];
}
@endphp

<script>
// ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Widget data injected from PHP widget files ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
const __WB_CATEGORIES = @json($jsCats);
const __WB_DEFAULTS   = @json($jsDefaults);
const __WB_RENDERS    = @json($widgetRenders);   // type => 'JS function string'
const __WB_PANELS     = @json($widgetPanels);    // type => 'HTML string'
const __WB_ICONS      = @json($widgetIcons);     // type => 'fa-icon'
const __WB_LAYOUTS    = @json($widgetLayouts);   // type => layout schema
const __WB_INITIAL_PAGE = @json($initialPage);
const __WB_ROUTES = {
  store: @json(route('admin.pages.store')),
  updateBase: @json(url('/admin/pages')),
};

// ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Safe function executor (avoids eval CSP issues) ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
function __execRender(fnStr, comp, id, cls, wrapStyle, s, self) {
  try {
    // fnStr is like: `(comp, id, cls, wrapStyle, s, self) => \`...\``
    const fn = new Function(
      'comp','id','cls','wrapStyle','s','self',
      `"use strict"; return (${fnStr})(comp, id, cls, wrapStyle, s, self);`
    );
    return fn(comp, id, cls, wrapStyle, s, self);
  } catch(e) {
    return `<div style="padding:16px;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;color:#dc2626;font-size:13px;">
      <strong>ÃƒÂ¢Ã…Â¡Ã‚Â  Render Error [${comp.type}]:</strong> ${e.message}
    </div>`;
  }
}

function __execPanel(fnStr, field, w) {
  try {
    const fn = new Function(
      'field','w',
      `"use strict"; return (${fnStr})(field, w);`
    );
    return fn(field, w);
  } catch(e) {
    return `<p class="text-xs text-red-400 p-2">Panel Error [${w?.type}]: ${e.message}</p>`;
  }
}

/**
 * Register with alpine:init to ensure the component is available 
 * regardless of when defered scripts load.
 */
document.addEventListener('alpine:init', () => {
  Alpine.data('pageBuilderV5', () => pageBuilderV5());
});

/**
 * Main Alpine.js component logic
 */
function pageBuilderV5() {
  return {

    // =========================================================================
    // STATE
    // =========================================================================
    components: [],
    selectedId: null,
    builderMode: 'page',
    headerName: 'New Header',
    darkMode: localStorage.getItem('builder_dark') === 'true',
    previewMode: 'desktop',
    livePreview: false,
    canvasZoom: 100,
    leftTab: 'widgets',
    rightTab: 'content',
    widgetSearch: '',
    isDirty: false,
    autoSaveIndicator: false,
    dragWidget: null,
    clipboard: null,
    snapGrid: false,
    isMobile: false,
    featuresText: '',

    // Modals
    showMediaLibrary: false,
    showAIModal: false,
    showTemplatesModal: false,
    showRevisionsModal: false,
    showShortcutsModal: false,
    showA11yModal: false,
    showVersionsModal: false,
    mediaCallback: null,
    selectedMedia: null,
    mediaUrlInput: '',
    aiPrompt: '',
    aiResult: '',
    aiLoading: false,
    aiTargetWidget: null,
    newTemplateName: '',
    newVersionName: '',

    // Collections
    templates: [],
    revisions: [],
    toasts: [],
    undoStack: [],
    redoStack: [],
    a11yIssues: [],
    pageVersions: [],
    contextMenu: { show: false, x: 0, y: 0, widgetId: null },

    mediaImages: [
      'https://picsum.photos/400/300?random=1','https://picsum.photos/400/300?random=2',
      'https://picsum.photos/400/300?random=3','https://picsum.photos/400/300?random=4',
      'https://picsum.photos/400/300?random=5','https://picsum.photos/400/300?random=6',
      'https://picsum.photos/800/400?random=7','https://picsum.photos/400/400?random=8',
    ],

    seoData: { title: 'My Page', meta: '' },
    pageId: __WB_INITIAL_PAGE?.id || null,
    pageSlug: __WB_INITIAL_PAGE?.slug || '',
    pageStatus: __WB_INITIAL_PAGE?.status || 'draft',
    pageTemplate: __WB_INITIAL_PAGE?.template || '',
    themeMode: document.querySelector('meta[name="theme-mode"]')?.content === 'true',
    themeId: document.querySelector('meta[name="theme-id"]')?.content || null,
    themeSettings: {},
    saving: false,

    globalStyles: {
      primaryColor: '#0ea5e9', secondaryColor: '#8b5cf6', accentColor: '#f59e0b',
      fontFamily: 'Inter, sans-serif', bgColor: '#ffffff', bgImage: '', bgSize: 'cover',
    },

    shortcuts: [
      { key:'Ctrl+S', desc:'Save Page' },{ key:'Ctrl+Z', desc:'Undo' },
      { key:'Ctrl+Y', desc:'Redo' },    { key:'Ctrl+C', desc:'Copy Widget' },
      { key:'Ctrl+V', desc:'Paste Widget' },{ key:'Delete', desc:'Delete Widget' },
      { key:'Ctrl+D', desc:'Duplicate Widget' },{ key:'Ctrl+P', desc:'Toggle Preview' },
      { key:'?',      desc:'Show Shortcuts' },
    ],
    
    addWidgetToGridCell(gridId, columnIndex, widgetType) {
      const grid = this.findWidget(gridId, this.components);
      if (!grid) return;

      grid.settings.cells = grid.settings.cells || [];
      grid.settings.cells[columnIndex] = grid.settings.cells[columnIndex] || [];

      const newWidget = this.createWidget(widgetType);
      grid.settings.cells[columnIndex].push(newWidget);
      this.pushHistory();
      this.markDirty();
      this.showToast(`Added ${widgetType} to column ${columnIndex + 1}`, 'success');
    },

    normalizeGridWidths(widths, fallback = ['1fr', '1fr']) {
      if (Array.isArray(widths)) return [...widths];
      if (typeof widths === 'string' && widths.trim()) {
        return widths.split(',').map(v => v.trim()).filter(Boolean);
      }
      return [...fallback];
    },

    applyGridHeaderPreset(gridId) {
      const grid = this.findWidget(gridId, this.components);
      if (!grid) return;

      this.pushHistory();
      const settings = grid.settings || {};
      const layout = settings.headerLayout || 'logo-nav-cta';
      const twoColumn = layout === 'logo-nav-plus-cta';

      const logo = this.createWidget('heading');
      logo.settings = {
        ...logo.settings,
        text: 'CMS Portal',
        tag: 'div',
        alignment: 'left',
        color: 'var(--theme-color-text, #1e293b)',
        fontSize: 24,
        fontWeight: '800',
        pt: 0,
        pb: 0,
        mt: 0,
        mb: 0,
      };

      const nav = this.createWidget('raw-html');
      nav.settings = {
        ...nav.settings,
        code: '<nav class="grid-header-nav" style="display:flex;align-items:center;justify-content:center;gap:24px;font-size:15px;font-weight:600;"><a href="#home" style="text-decoration:none;color:inherit;">Home</a><a href="#about" style="text-decoration:none;color:inherit;">About</a><a href="#services" style="text-decoration:none;color:inherit;">Services</a><a href="#contact" style="text-decoration:none;color:inherit;">Contact</a></nav>',
        pt: 0,
        pb: 0,
        mt: 0,
        mb: 0,
      };

      const cta = this.createWidget('button');
      cta.settings = {
        ...cta.settings,
        text: 'Get Started',
        link: '#get-started',
        bgColor: 'var(--theme-color-primary, #6366f1)',
        textColor: '#ffffff',
        borderRadius: 8,
        size: 'md',
        alignment: 'right',
        pt: 0,
        pb: 0,
        mt: 0,
        mb: 0,
      };

      Object.assign(settings, {
        mode: 'header',
        preset: 'header',
        headerLayout: layout,
        columns: twoColumn ? 2 : 3,
        columnWidths: twoColumn ? ['1fr', 'auto'] : ['auto', '1fr', 'auto'],
        cells: twoColumn ? [[logo, nav], [cta]] : [[logo], [nav], [cta]],
        desktopCols: twoColumn ? 2 : 3,
        tabletCols: 1,
        mobileCols: 1,
        alignItems: 'center',
        gap: settings.headerGap || 24,
        rowGap: 12,
        minHeight: 64,
        equalHeight: false,
        bgColor: 'transparent',
        pt: 0,
        pb: 0,
        pl: 0,
        pr: 0,
      });

      grid.settings = settings;
      this.selectedId = grid.id;
      this.markDirty();
      this.showToast('Header preset applied to Grid Widget', 'success');
    },

    addGridColumn(gridId) {
      const grid = this.findWidget(gridId, this.components);
      if (!grid) return;

      const newColumns = (parseInt(grid.settings.columns) || 2) + 1;
      if (newColumns > 6) {
        this.showToast('Maximum 6 columns allowed', 'warning');
        return;
      }

      grid.settings.columns = newColumns;
      grid.settings.cells = grid.settings.cells || [];
      grid.settings.cells.push([]);

      const currentWidths = this.normalizeGridWidths(grid.settings.columnWidths);
      currentWidths.push('1fr');
      grid.settings.columnWidths = currentWidths;

      if ((parseInt(grid.settings.desktopCols) || 0) < newColumns) grid.settings.desktopCols = newColumns;

      this.pushHistory();
      this.markDirty();
      this.showToast('Column added', 'success');
    },

    removeGridColumn(gridId) {
      const grid = this.findWidget(gridId, this.components);
      if (!grid || grid.settings.columns <= 1) return;

      grid.settings.columns--;
      grid.settings.cells = grid.settings.cells || [];
      grid.settings.cells.pop();

      const currentWidths = this.normalizeGridWidths(grid.settings.columnWidths);
      currentWidths.pop();
      grid.settings.columnWidths = currentWidths.length ? currentWidths : ['1fr'];

      this.pushHistory();
      this.markDirty();
      this.showToast('Column removed', 'success');
    },    // Update column widths
    const currentWidths = (grid.settings.columnWidths || "1fr,1fr").split(",");
    currentWidths.push("1fr");
    grid.settings.columnWidths = currentWidths.join(",");
    
    // Update responsive defaults
    if (grid.settings.desktopCols < newColumns) grid.settings.desktopCols = newColumns;
    
    this.pushHistory();
    this.markDirty();
    this.showToast('Column added', 'success');
},

removeGridColumn(gridId) {
    const grid = this.findWidget(gridId, this.components);
    if (!grid || grid.settings.columns <= 1) return;
    
    grid.settings.columns--;
    grid.settings.cells.pop();
    
    // Update column widths
    const currentWidths = (grid.settings.columnWidths || "1fr,1fr").split(",");
    currentWidths.pop();
    grid.settings.columnWidths = currentWidths.join(",");
    
    this.pushHistory();
    this.markDirty();
    this.showToast('Column removed', 'success');
   },
    // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Loaded from PHP widget files ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
    widgetCategories: __WB_CATEGORIES,
    widgetLayouts: __WB_LAYOUTS,

    // =========================================================================
    // INIT
    // =========================================================================
    activeWidgetInstances: {}, // Stores active widget instances by ID
    init(options = {}) {
      this.darkMode = localStorage.getItem('builder_dark') === 'true';
      this.snapGrid = localStorage.getItem('builder_snap') === 'true';
      this.autoInitWidgets();
      
      // Load initial data
      if (__WB_INITIAL_PAGE) {
        this.initEdit(__WB_INITIAL_PAGE.content);
      } else if (options.loadLocal !== false) {
        this.loadFromStorage();
      }

      this.loadTemplates();
      this.loadRevisions();
      this.loadVersions();
      
      // Setup Auto-save to LocalStorage as a fallback
      setInterval(() => this.autoSave(), 30000);
      setInterval(() => this.saveRevision('Auto-snapshot'), 300000);

      this.$watch('snapGrid', v => localStorage.setItem('builder_snap', v));
      this.$nextTick(() => this.initSortable());
    },

    autoInitWidgets() {
        this.$nextTick(() => {
            const elements = document.querySelectorAll('[data-initialized="false"]');
            elements.forEach(el => {
                for (const attr of el.attributes) {
                    if (attr.name.startsWith('data-') && attr.name.endsWith('-widget') && attr.value === "true") {
                        const widgetType = attr.name.replace('data-', '').replace('-widget', '');
                        const settings = el.dataset.settings ? JSON.parse(el.dataset.settings) : {};
                        this.initializeWidget(widgetType, el, settings);
                        el.dataset.initialized = "true";
                    }
                }
            });
        });
    },

    initializeWidget(type, element, settings) {
        const name = type.split('-').map(s => s.charAt(0).toUpperCase() + s.slice(1)).join('');
        const initFn = window['init' + name];
        if (typeof initFn === 'function') {
            try {
                initFn(element, settings);
            } catch (e) {
                console.error(`Failed to init widget [${type}]:`, e);
            }
        }
    },

    capitalizeStr(str) {
        return str.split('-').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join('');
    },

    initEdit(savedData = null) {
      const page = __WB_INITIAL_PAGE || {};
      this.pageId = page.id || this.pageId;
      this.pageSlug = page.slug || this.pageSlug;
      this.pageStatus = page.status || this.pageStatus;
      this.pageTemplate = page.template || this.pageTemplate;
      this.seoData = {
        ...this.seoData,
        title: page.meta_title || page.title || this.seoData.title,
        meta: page.meta_description || this.seoData.meta,
      };

      const parsed = this.normalizeSavedData(savedData ?? page.content);
      if (parsed.components) this.components = parsed.components;
      if (parsed.globalStyles) this.globalStyles = { ...this.globalStyles, ...parsed.globalStyles };
      if (parsed.seoData) this.seoData = { ...this.seoData, ...parsed.seoData };
      this.isDirty = false;
    },

    normalizeSavedData(savedData) {
      if (!savedData) return {};
      let data = savedData;
      if (typeof data === 'string') {
        try { data = JSON.parse(data); } catch(e) { return {}; }
      }
      if (Array.isArray(data)) return { components: this.normalizeComponentTypes(data) };
      if (Array.isArray(data.components)) {
        data.components = this.normalizeComponentTypes(data.components);
        return data;
      }
      return {};
    },

    normalizeWidgetType(type) {
      const raw = String(type || '').trim();
      if (__WB_RENDERS[raw] || __WB_DEFAULTS[raw] || __WB_ICONS[raw]) return raw;

      const lower = raw.toLowerCase();
      for (const known of Object.keys(__WB_RENDERS)) {
        if (lower === known || lower.includes(`unknown widget: ${known}`)) return known;
      }

      const firstToken = lower.split(/\s+/)[0];
      if (__WB_RENDERS[firstToken] || __WB_DEFAULTS[firstToken] || __WB_ICONS[firstToken]) return firstToken;

      return raw;
    },

    normalizeComponentTypes(list) {
      return (list || []).map(comp => {
        if (!comp || typeof comp !== 'object') return comp;

        comp.type = this.normalizeWidgetType(comp.type);
        comp.settings = {
          ...this.getDefaultSettings(comp.type),
          ...(comp.settings && typeof comp.settings === 'object' ? comp.settings : {}),
        };

        if (Array.isArray(comp.children)) {
          comp.children = this.normalizeComponentTypes(comp.children);
        }
        if (Array.isArray(comp.settings.columns)) {
          comp.settings.columns = comp.settings.columns.map(col => this.normalizeComponentTypes(col));
        }
        if (Array.isArray(comp.settings.cells)) {
          comp.settings.cells = comp.settings.cells.map(cell => Array.isArray(cell) ? this.normalizeComponentTypes(cell) : cell);
        }

        return comp;
      });
    },

    initSortable() {
      // Canvas drag/drop is event-delegated so generated nested widget markup
      // works even though it is rendered through x-html.
      return;
    },

    // =========================================================================
    // WIDGET DEFAULTS  ÃƒÂ¢Ã¢â‚¬Â Ã‚Â loaded from __WB_DEFAULTS
    // =========================================================================
    getDefaultSettings(type) {
      // Base defaults (always applied)
      const base = {
        pt:0, pr:0, pb:0, pl:0, mt:0, mr:0, mb:0, ml:0,
        bgColor:'transparent', bgGradient:'', borderRadius:0,
        borderWidth:0, borderStyle:'solid', borderColor:'#000000',
        shadow:'', customCss:'', elementId:'', cssClasses:'',
        hideDesktop:false, hideTablet:false, hideMobile:false,
        animation:'', animDuration:400, animDelay:0,
        width:'', height:'', display:'', flexDir:'row',
        justifyContent:'', alignItems:'', flexGap:0, flexWrap:false,
        fontWeight:'', textColor:'', lineHeight:1.5, letterSpacing:0,
        textTransform:'', hoverBg:'', hoverColor:'', hoverShadow:'',
        transition:0.3, opacity:1, rotate:0, scale:1,
        zIndex:0, position:'', overflow:'', label:'',
      };
      // Widget-specific defaults from PHP widget files
      const specific = __WB_DEFAULTS[type];
      return specific ? { ...base, ...specific } : base;
    },

    // =========================================================================
    // WIDGET RENDERING  ÃƒÂ¢Ã¢â‚¬Â Ã‚Â render functions loaded from __WB_RENDERS
    // =========================================================================
    renderCanvasList(list, listPath) {
      const items = (list || []).map((comp, index) => this.renderCanvasWidget(comp, listPath, index)).join('');
      const empty = list?.length ? '' : `<div class="builder-dropzone nested-dropzone" data-drop-list="${listPath}" data-drop-index="0">Drop widget here</div>`;
      return `${items}${empty}`;
    },

    renderCanvasWidget(comp, listPath, index) {
      comp.type = this.normalizeWidgetType(comp.type);
      const selected = this.selectedId === comp.id && !this.livePreview ? ' widget-selected' : '';
      const toolbar = this.livePreview ? '' : `
        <div class="widget-toolbar text-white text-xs">
          <span class="drag-handle cursor-grab text-white/70 flex-none" title="Drag to reorder"><i class="fas fa-grip-lines"></i></span>
          <span class="widget-toolbar-label mr-1 opacity-80 font-mono" title="${comp.type}">${comp.type}</span>
          <button data-action="move-up" data-widget-id="${comp.id}" title="Move Up" class="hover:bg-brand-600"><i class="fas fa-arrow-up"></i></button>
          <button data-action="move-down" data-widget-id="${comp.id}" title="Move Down" class="hover:bg-brand-600"><i class="fas fa-arrow-down"></i></button>
          <button data-action="duplicate" data-widget-id="${comp.id}" title="Duplicate" class="hover:bg-brand-600"><i class="fas fa-copy"></i></button>
          <button data-action="delete" data-widget-id="${comp.id}" title="Delete" class="hover:bg-red-500"><i class="fas fa-trash"></i></button>
        </div>`;

      return `<div class="canvas-widget relative${selected}" draggable="${!this.livePreview}" data-widget-id="${comp.id}" data-list-path="${listPath}" data-index="${index}">
        ${toolbar}
        <div class="builder-drop-indicator builder-drop-before" data-drop-list="${listPath}" data-drop-index="${index}"></div>
        <div class="w-full">${this.renderWidget(comp)}</div>
        <div class="builder-drop-indicator builder-drop-after" data-drop-list="${listPath}" data-drop-index="${index + 1}"></div>
        ${!this.livePreview && this.selectedId === comp.id ? '<div class="resize-indicator" style="opacity:1"></div>' : ''}
      </div>`;
    },

    renderWidget(comp) {
      comp.type = this.normalizeWidgetType(comp.type);
      const s = comp.settings;

      // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Build wrapStyle ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
      const pt = s.pt !== undefined ? s.pt : (s.paddingTop||0);
      const pb = s.pb !== undefined ? s.pb : (s.paddingBottom||0);
      const pl = s.pl !== undefined ? s.pl : 0;
      const pr = s.pr !== undefined ? s.pr : 0;
      const mt = s.mt !== undefined ? s.mt : (s.marginTop||0);
      const mb = s.mb !== undefined ? s.mb : (s.marginBottom||0);
      const ml = s.ml !== undefined ? s.ml : 0;
      const mr = s.mr !== undefined ? s.mr : 0;
      const bg = s.bgGradient ? s.bgGradient : (s.bgColor||'transparent');
      const borderS  = s.borderWidth > 0 ? `border:${s.borderWidth}px ${s.borderStyle||'solid'} ${s.borderColor};` : '';
      const shadowS  = s.shadow    ? `box-shadow:${s.shadow};`    : '';
      const widthS   = s.width     ? `width:${s.width};`          : '';
      const heightS  = s.height    ? `height:${s.height};`        : '';
      const displayS = s.display   ? `display:${s.display};`      : '';
      const flexS    = (s.display==='flex'||s.display==='inline-flex')
        ? `flex-direction:${s.flexDir||'row'};${s.justifyContent?'justify-content:'+s.justifyContent+';':''}${s.alignItems?'align-items:'+s.alignItems+';':''}${s.flexGap?'gap:'+s.flexGap+'px;':''}${s.flexWrap?'flex-wrap:wrap;':''}`
        : '';
      const gridS = s.display==='grid'
        ? `${s.gridCols?'grid-template-columns:'+s.gridCols+';':''}${s.gridRows?'grid-template-rows:'+s.gridRows+';':''}${s.gridGap?'gap:'+s.gridGap+'px;':''}`
        : '';
      const typoS = `${s.fontWeight?'font-weight:'+s.fontWeight+';':''}${s.textColor?'color:'+s.textColor+';':''}${s.lineHeight&&s.lineHeight!==1.5?'line-height:'+s.lineHeight+';':''}${s.letterSpacing?'letter-spacing:'+s.letterSpacing+'em;':''}${s.textTransform&&s.textTransform!=='none'?'text-transform:'+s.textTransform+';':''}`;
      const hoverS = (s.hoverBg||s.hoverColor||s.hoverShadow) ? `--hover-bg:${s.hoverBg||''};--hover-color:${s.hoverColor||''};transition:all ${s.transition||0.3}s ease;` : '';
      const transS = `${s.opacity!==undefined&&s.opacity!==1?'opacity:'+s.opacity+';':''}${(s.rotate||s.scale)?'transform:'+(s.rotate?'rotate('+s.rotate+'deg) ':'')+((s.scale&&s.scale!==1)?'scale('+s.scale+')':'')+';':''}`;
      const animS  = s.animation ? `animation:${s.animation} ${s.animDuration||400}ms ease ${s.animDelay||0}ms both;` : '';
      const posS   = s.position  ? `position:${s.position};` : '';
      const overS  = s.overflow  ? `overflow:${s.overflow};` : '';
      const zS     = s.zIndex    ? `z-index:${s.zIndex};`    : '';
      const respS  = (s.hideDesktop&&!this.isMobile) || (s.hideMobile&&this.isMobile) ? 'display:none!important;' : '';

      const wrapStyle = `padding:${pt}px ${pr}px ${pb}px ${pl}px;margin:${mt}px ${mr}px ${mb}px ${ml}px;background:${bg};border-radius:${s.borderRadius||0}px;${borderS}${shadowS}${widthS}${heightS}${displayS}${flexS}${gridS}${typoS}${hoverS}${transS}${animS}${posS}${overS}${zS}${respS}${s.customCss||''}`;

      const id  = s.elementId ? `id="${s.elementId}"` : '';
      const cls = s.cssClasses || '';

      // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Look up render function from widget files ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
      const fnStr = __WB_RENDERS[comp.type];
      if (fnStr) {
        return __execRender(fnStr, comp, id, cls, wrapStyle, s, this);
      }

      // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Fallback placeholder ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
      return `<div style="padding:24px;background:#f8fafc;border:2px dashed #e2e8f0;border-radius:10px;text-align:center;color:#94a3b8;">
        <i class="fas fa-puzzle-piece" style="font-size:28px;margin-bottom:8px;display:block;"></i>
        <p style="margin:0;font-size:13px;font-weight:600;">${comp.type}</p>
        <p style="margin:4px 0 0;font-size:11px;">Render function not found. Check widget file.</p>
      </div>`;
    },

    renderChildren(comp) {
      comp.children ||= [];
      return this.renderCanvasList(comp.children, `children:${comp.id}`);
    },

    supportsChildren(type) {
      return !!this.widgetLayouts[type]?.supportsChildren;
    },

    getPath(id, list = this.components, path = 'root') {
      for (let i = 0; i < (list || []).length; i++) {
        const c = list[i];
        if (c.id === id) return { listPath: path, index: i };
        if (c.children) {
          const found = this.getPath(id, c.children, `children:${c.id}`);
          if (found) return found;
        }
        if (c.settings?.columns) {
          for (let col = 0; col < c.settings.columns.length; col++) {
            const found = this.getPath(id, c.settings.columns[col], `columns:${c.id}:${col}`);
            if (found) return found;
          }
        }
        if (c.settings?.cells) {
          for (let cell = 0; cell < c.settings.cells.length; cell++) {
            const found = this.getPath(id, c.settings.cells[cell], `cells:${c.id}:${cell}`);
            if (found) return found;
          }
        }
      }
      return null;
    },

    getListByPath(path) {
      if (!path || path === 'root') return this.components;
      const [kind, parentId, rawIndex] = path.split(':');
      const parent = this.findWidget(parentId, this.components);
      const index = parseInt(rawIndex, 10) || 0;
      if (!parent) return this.components;
      if (kind === 'children') {
        parent.children ||= [];
        return parent.children;
      }
      if (kind === 'columns') {
        parent.settings.columns ||= [];
        parent.settings.columns[index] ||= [];
        return parent.settings.columns[index];
      }
      if (kind === 'cells') {
        parent.settings.cells ||= [];
        parent.settings.cells[index] ||= [];
        return parent.settings.cells[index];
      }
      return this.components;
    },

    // =========================================================================
    // SETTINGS PANEL  ÃƒÂ¢Ã¢â‚¬Â Ã‚Â panels loaded from __WB_PANELS
    // =========================================================================
    renderSettingsPanel(w = null) {
      w = w || this.selectedWidget();
      if (!w) return '';
      w.type = this.normalizeWidgetType(w.type);

      // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ field() helper ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â generates form inputs ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
      const field = (label, key, type, opts = '') => {
        if (type === 'color') {
          return `<div class="mb-2">
            <label class="text-xs text-gray-500 flex justify-between mb-1">
              <span>${label}</span>
              <span x-text="getSelectedWidget().settings.${key}||''" class="font-mono opacity-60"></span>
            </label>
            <div class="flex gap-2 items-center">
              <input type="color" x-model="getSelectedWidget().settings.${key}" @change="pushHistory();markDirty()" class="w-8 h-7 rounded cursor-pointer border dark:border-gray-600">
              <input type="text" x-model="getSelectedWidget().settings.${key}" @change="pushHistory();markDirty()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800 font-mono">
            </div>
          </div>`;
        }
        if (type === 'image') {
          return `<div class="mb-2">
            <label class="text-xs text-gray-500 block mb-1">${label}</label>
            <div class="flex gap-1">
              <input type="text" x-model="getSelectedWidget().settings.${key}" @change="pushHistory();markDirty()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800" placeholder="URL or upload">
              <button @click="openMediaLibrary('${key}')" class="px-2 py-1 bg-brand-500 text-white rounded text-xs hover:bg-brand-600"><i class="fas fa-photo-video"></i></button>
            </div>
            <div x-show="getSelectedWidget().settings.${key}" class="mt-1 rounded overflow-hidden h-16 bg-gray-100 dark:bg-gray-700">
              <img :src="getSelectedWidget().settings.${key}" class="w-full h-full object-cover">
            </div>
          </div>`;
        }
        if (type === 'checkbox') {
          return `<div class="mb-2">
            <label class="flex items-center gap-2 cursor-pointer">
              <input type="checkbox" x-model="getSelectedWidget().settings.${key}" @change="pushHistory();markDirty()" class="rounded accent-brand-500">
              <span class="text-xs text-gray-600 dark:text-gray-400">${label}</span>
            </label>
          </div>`;
        }
        if (type === 'select') {
          return `<div class="mb-2">
            <label class="text-xs text-gray-500 block mb-1">${label}</label>
            <select x-model="getSelectedWidget().settings.${key}" @change="pushHistory();markDirty()" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800">${opts}</select>
          </div>`;
        }
        if (type === 'textarea') {
          return `<div class="mb-2">
            <label class="text-xs text-gray-500 block mb-1">${label}</label>
            <textarea x-model="getSelectedWidget().settings.${key}" @change="pushHistory();markDirty()" rows="3" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800 resize-none"></textarea>
          </div>`;
        }
        if (type === 'number') {
          return `<div class="mb-2">
            <label class="text-xs text-gray-500 block mb-1">${label}</label>
            <input type="number" ${opts} x-model.number="getSelectedWidget().settings.${key}" @change="pushHistory();markDirty()" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800">
          </div>`;
        }
        if (type === 'range') {
          const [min,max,step] = (opts||'0,100,1').split(',');
          return `<div class="mb-2">
            <label class="text-xs text-gray-500 flex justify-between mb-1">
              <span>${label}</span>
              <span x-text="getSelectedWidget().settings.${key}" class="font-mono text-brand-500"></span>
            </label>
            <input type="range" min="${min||0}" max="${max||100}" step="${step||1}" x-model.number="getSelectedWidget().settings.${key}" @change="pushHistory();markDirty()" class="w-full accent-brand-500">
          </div>`;
        }
        return `<div class="mb-2">
          <label class="text-xs text-gray-500 block mb-1">${label}</label>
          <input type="${type}" x-model="getSelectedWidget().settings.${key}" @change="pushHistory();markDirty()" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800" placeholder="${opts}">
        </div>`;
      };

      // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Standard Style Tab ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
      const styleTab = `
        <div class="space-y-1 pb-2">
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-1 pb-1">ÃƒÂ°Ã…Â¸Ã¢â‚¬Å“Ã‚Â Size</p>
          ${field('Width','width','text','e.g. 100%, 600px, auto')}
          ${field('Min Height','height','text','e.g. 400px, 50vh')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">ÃƒÂ°Ã…Â¸Ã¢â‚¬Å“Ã‚Â¦ Padding</p>
          <div class="grid grid-cols-2 gap-x-2">${field('Top','pt','range','0,160,2')}${field('Right','pr','range','0,160,2')}${field('Bottom','pb','range','0,160,2')}${field('Left','pl','range','0,160,2')}</div>
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">ÃƒÂ°Ã…Â¸Ã¢â‚¬Å“Ã‚Â Margin</p>
          <div class="grid grid-cols-2 gap-x-2">${field('Top','mt','range','0,120,2')}${field('Bottom','mb','range','0,120,2')}</div>
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">ÃƒÂ°Ã…Â¸Ã…Â½Ã‚Â¨ Background</p>
          ${field('BG Color','bgColor','color')}
          ${field('Gradient From','bgGradientFrom','color')}
          ${field('Gradient To','bgGradientTo','color')}
          ${field('BG Image','bgImage','image')}
          ${field('Overlay Opacity','overlayOpacity','range','0,1,0.05')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">ÃƒÂ°Ã…Â¸Ã¢â‚¬ÂÃ‚Â² Border</p>
          ${field('Border Width','borderWidth','range','0,10,1')}
          ${field('Border Style','borderStyle','select','<option value="solid">Solid</option><option value="dashed">Dashed</option><option value="dotted">Dotted</option><option value="double">Double</option>')}
          ${field('Border Color','borderColor','color')}
          ${field('Radius (all)','borderRadius','range','0,80,1')}
          <div class="grid grid-cols-2 gap-x-2">
            ${field('TL','borderRadiusTL','range','0,80,1')}${field('TR','borderRadiusTR','range','0,80,1')}${field('BR','borderRadiusBR','range','0,80,1')}${field('BL','borderRadiusBL','range','0,80,1')}
          </div>
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">ÃƒÂ°Ã…Â¸Ã…â€™Ã¢â‚¬Ëœ Shadow</p>
          ${field('Shadow','shadow','select','<option value="">None</option><option value="0 1px 4px rgba(0,0,0,0.08)">XS</option><option value="0 4px 16px rgba(0,0,0,0.12)">Small</option><option value="0 8px 32px rgba(0,0,0,0.15)">Medium</option><option value="0 16px 48px rgba(0,0,0,0.2)">Large</option><option value="0 25px 60px rgba(0,0,0,0.3)">XL</option>')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">ÃƒÂ¢Ã…â€œÃ‚ÂÃƒÂ¯Ã‚Â¸Ã‚Â Typography</p>
          ${field('Font Family','fontFamily','text','Inter, sans-serif')}
          ${field('Font Size','fontSize','range','10,96,1')}
          ${field('Font Weight','fontWeight','select','<option value="">Default</option><option value="300">Light</option><option value="400">Normal</option><option value="500">Medium</option><option value="600">SemiBold</option><option value="700">Bold</option><option value="900">Black</option>')}
          ${field('Text Color','textColor','color')}
          ${field('Line Height','lineHeight','range','1,3,0.1')}
          ${field('Letter Spacing','letterSpacing','range','-2,8,0.1')}
          ${field('Text Transform','textTransform','select','<option value="">None</option><option value="uppercase">UPPERCASE</option><option value="lowercase">lowercase</option><option value="capitalize">Capitalize</option>')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">ÃƒÂ°Ã…Â¸Ã¢â‚¬Å“Ã…Â  Display / Flex</p>
          ${field('Display','display','select','<option value="">Default</option><option value="block">Block</option><option value="flex">Flex</option><option value="inline-flex">Inline Flex</option><option value="grid">Grid</option><option value="none">Hidden</option>')}
          ${field('Flex Direction','flexDir','select','<option value="row">Row</option><option value="column">Column</option><option value="row-reverse">Row Reverse</option><option value="column-reverse">Col Reverse</option>')}
          ${field('Justify','justifyContent','select','<option value="">Default</option><option value="flex-start">Start</option><option value="center">Center</option><option value="flex-end">End</option><option value="space-between">Space Between</option><option value="space-around">Space Around</option>')}
          ${field('Align Items','alignItems','select','<option value="">Default</option><option value="flex-start">Start</option><option value="center">Center</option><option value="flex-end">End</option><option value="stretch">Stretch</option>')}
          ${field('Gap','flexGap','range','0,80,2')}
          ${field('Flex Wrap','flexWrap','checkbox')}
        </div>`;

      // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Standard Advanced Tab ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
      const advancedTab = `
        <div class="space-y-1 pb-2">
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-1 pb-1">ÃƒÂ°Ã…Â¸Ã¢â‚¬Â Ã¢â‚¬Â Identity</p>
          ${field('CSS ID','elementId','text','my-section')}
          ${field('CSS Classes','cssClasses','text','my-class extra')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">ÃƒÂ¢Ã…â€œÃ‚Â¨ Animation</p>
          ${field('Animation','animation','select','<option value="">None</option><option value="fadeIn">Fade In</option><option value="slideInUp">Slide Up</option><option value="slideInDown">Slide Down</option><option value="zoomIn">Zoom In</option><option value="bounceIn">Bounce</option>')}
          ${field('Duration (ms)','animDuration','range','100,2000,100')}
          ${field('Delay (ms)','animDelay','range','0,2000,50')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">ÃƒÂ°Ã…Â¸Ã¢â‚¬â€œÃ‚Â±ÃƒÂ¯Ã‚Â¸Ã‚Â Hover Effects</p>
          ${field('Hover BG Color','hoverBg','color')}
          ${field('Hover Text Color','hoverColor','color')}
          ${field('Hover Shadow','hoverShadow','select','<option value="">None</option><option value="0 4px 16px rgba(0,0,0,0.15)">Medium</option><option value="0 12px 40px rgba(0,0,0,0.25)">Large</option>')}
          ${field('Hover Scale','hoverScale','range','0.8,1.3,0.01')}
          ${field('Transition (s)','transition','range','0,1,0.1')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">ÃƒÂ°Ã…Â¸Ã¢â‚¬Å“Ã‚Â± Responsive</p>
          ${field('Hide on Desktop','hideDesktop','checkbox')}
          ${field('Hide on Tablet','hideTablet','checkbox')}
          ${field('Hide on Mobile','hideMobile','checkbox')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">ÃƒÂ¢Ã…Â¡Ã¢â€žÂ¢ÃƒÂ¯Ã‚Â¸Ã‚Â Advanced</p>
          ${field('Opacity','opacity','range','0,1,0.05')}
          ${field('Z-Index','zIndex','range','0,100,1')}
          ${field('Rotate (deg)','rotate','range','-180,180,1')}
          ${field('Scale','scale','range','0.5,2,0.01')}
          ${field('Overflow','overflow','select','<option value="">Default</option><option value="hidden">Hidden</option><option value="auto">Auto</option><option value="visible">Visible</option>')}
          ${field('Position','position','select','<option value="">Static</option><option value="relative">Relative</option><option value="absolute">Absolute</option><option value="fixed">Fixed</option><option value="sticky">Sticky</option>')}
          <div class="mb-2">
            <label class="text-xs text-gray-500 block mb-1">Custom CSS</label>
            <textarea x-model="getSelectedWidget().settings.customCss" @change="pushHistory();markDirty()" rows="4" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800 font-mono resize-none" placeholder=".selector { color: red; }"></textarea>
          </div>
        </div>`;

      // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ Tab switcher (Content / Style / Advanced) ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
      const panelFnStr = __WB_PANELS[w.type];
      const contentHtml = panelFnStr
        ? __execPanel(panelFnStr, field, w)
        : `<div class="p-8 text-center text-gray-400"><i class="fas fa-cog fa-2x mb-2 opacity-20"></i><p class="text-xs italic">No settings for "${w.type}"</p></div>`;

      return contentHtml;
    },

    renderLayoutPanel(w = null) {
      w = w || this.selectedWidget();
      if (!w) return '';
      const canNest = this.supportsChildren(w.type);
      return `
        <div class="space-y-3 text-xs">
          <div>
            <label class="text-gray-500 uppercase tracking-wide font-bold block mb-1">Display</label>
            <select x-model="selectedWidget().settings.display" @change="pushHistory();markDirty()" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 dark:bg-gray-800">
              <option value="">Default</option>
              <option value="block">Block</option>
              <option value="inline-block">Inline Block</option>
              <option value="flex">Flex</option>
              <option value="inline-flex">Inline Flex</option>
              <option value="grid">Grid</option>
            </select>
          </div>
          <div class="grid grid-cols-2 gap-2">
            <div>${this.panelField('Width','width','text','100%')}</div>
            <div>${this.panelField('Height','height','text','auto')}</div>
          </div>
          <div>
            <label class="text-gray-500 uppercase tracking-wide font-bold block mb-1">Flex</label>
            ${this.panelField('Direction','flexDir','select','<option value="row">Row</option><option value="column">Column</option><option value="row-reverse">Row Reverse</option><option value="column-reverse">Column Reverse</option>')}
            ${this.panelField('Justify','justifyContent','select','<option value="">Default</option><option value="flex-start">Start</option><option value="center">Center</option><option value="flex-end">End</option><option value="space-between">Space Between</option><option value="space-around">Space Around</option>')}
            ${this.panelField('Align','alignItems','select','<option value="">Default</option><option value="flex-start">Start</option><option value="center">Center</option><option value="flex-end">End</option><option value="stretch">Stretch</option>')}
            ${this.panelField('Gap','flexGap','range','0,80,2')}
          </div>
          <div>
            <label class="text-gray-500 uppercase tracking-wide font-bold block mb-1">Grid</label>
            ${this.panelField('Grid Columns','gridCols','text','repeat(3, 1fr)')}
            ${this.panelField('Grid Rows','gridRows','text','auto')}
            ${this.panelField('Grid Gap','gridGap','range','0,80,2')}
          </div>
          ${canNest ? `<div class="rounded border dark:border-gray-700 p-2 bg-gray-50 dark:bg-gray-800">
            <p class="font-semibold mb-1">Children</p>
            <p class="text-gray-500 mb-2">This widget accepts nested widgets.</p>
            <button @click="addChildWidget('${w.id}', 'heading')" class="w-full py-1.5 bg-brand-500 text-white rounded text-xs">Add Heading Child</button>
          </div>` : ''}
        </div>`;
    },

    panelField(label, key, type, opts = '') {
      if (type === 'select') return `<div class="mb-2"><label class="text-xs text-gray-500 block mb-1">${label}</label><select x-model="selectedWidget().settings.${key}" @change="pushHistory();markDirty()" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800">${opts}</select></div>`;
      if (type === 'range') { const [min,max,step] = opts.split(','); return `<div class="mb-2"><label class="text-xs text-gray-500 flex justify-between mb-1"><span>${label}</span><span x-text="selectedWidget().settings.${key}||0"></span></label><input type="range" min="${min}" max="${max}" step="${step}" x-model.number="selectedWidget().settings.${key}" @change="pushHistory();markDirty()" class="w-full accent-brand-500"></div>`; }
      return `<div class="mb-2"><label class="text-xs text-gray-500 block mb-1">${label}</label><input type="${type}" x-model="selectedWidget().settings.${key}" @change="pushHistory();markDirty()" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800" placeholder="${opts}"></div>`;
    },

    // =========================================================================
    // WIDGET ICON HELPER  ÃƒÂ¢Ã¢â‚¬Â Ã‚Â loaded from __WB_ICONS
    // =========================================================================
    getWidgetIcon(type) {
      type = this.normalizeWidgetType(type);
      return __WB_ICONS[type] || 'fa-puzzle-piece';
    },

    // =========================================================================
    // CORE OPERATIONS
    // =========================================================================
    generateId() {
      return 'w_' + Math.random().toString(36).substr(2, 9);
    },

    generateSlug(title) {
      const slug = String(title || 'page')
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
      return slug || 'page';
    },

    createWidget(type) {
      const widget = {
        id: this.generateId(),
        type,
        settings: this.getDefaultSettings(type),
      };
      if (this.supportsChildren(type)) widget.children = [];
      return widget;
    },

    addWidgetToCanvas(type) {
      this.pushHistory();
      const w = this.createWidget(type);
      this.components.push(w);
      this.selectedId = w.id;
      this.markDirty();
      this.$nextTick(() => this.initSortable());
      this.showToast(`${type} added`, 'success');
    },

    selectWidget(id) { this.selectedId = id; this.rightTab = 'content'; },
    selectedWidget() { return this.findWidget(this.selectedId, this.components); },
    getSelectedWidget() { return this.selectedWidget(); },

    findWidget(id, list) {
      if (!id || !list) return null;
      for (const c of list) {
        if (c.id === id) return c;
        if (c.children) {
          const f = this.findWidget(id, c.children);
          if (f) return f;
        }
        if (c.settings?.columns) {
          for (const col of c.settings.columns) {
            const f = this.findWidget(id, col);
            if (f) return f;
          }
        }
        if (c.settings?.cells) {
          for (const cell of c.settings.cells) {
            if (Array.isArray(cell)) {
              const f = this.findWidget(id, cell);
              if (f) return f;
            }
          }
        }
      }
      return null;
    },

    deleteWidget(id) {
      this.pushHistory();
      const path = this.getPath(id);
      if (path) {
        this.getListByPath(path.listPath).splice(path.index, 1);
      } else {
        this.components = this.removeFromList(id, this.components);
        this.destroyWidgetInstance(id); // Destroy instance when widget is removed
      }
      if (this.selectedId === id) this.selectedId = null;
      this.markDirty();
    },

    removeFromList(id, list) {
      return list.filter(c => {
        if (c.id === id) return false;
        if (c.children) c.children = this.removeFromList(id, c.children);
        return true;
      });
    },

    duplicateWidget(id) {
      this.pushHistory();
      const w = this.findWidget(id, this.components);
      if (!w) return;
      const clone = JSON.parse(JSON.stringify(w));
      this.rekeyWidget(clone);
      const path = this.getPath(id);
      const list = path ? this.getListByPath(path.listPath) : this.components;
      const idx = path ? path.index : list.findIndex(c => c.id === id);
      list.splice(idx + 1, 0, clone);
      this.selectedId = clone.id;
      this.markDirty();
    },

    rekeyWidget(widget) {
      widget.id = this.generateId();
      (widget.children || []).forEach(child => this.rekeyWidget(child));
      (widget.settings?.columns || []).flat().forEach(child => this.rekeyWidget(child));
      (widget.settings?.cells || []).flat().forEach(child => this.rekeyWidget(child));
    },

    copyWidget(id) {
      const w = this.findWidget(id, this.components);
      if (w) { this.clipboard = JSON.parse(JSON.stringify(w)); this.showToast('Copied!', 'info'); }
    },

    pasteWidget() {
      if (!this.clipboard) return;
      this.pushHistory();
      const clone = JSON.parse(JSON.stringify(this.clipboard));
      clone.id = this.generateId();
      this.components.push(clone);
      this.selectedId = clone.id;
      this.markDirty();
      this.showToast('Pasted!', 'success');
    },

    moveWidgetUp(id) {
      const path = this.getPath(id);
      if (!path || path.index <= 0) return;
      this.pushHistory();
      const list = this.getListByPath(path.listPath);
      [list[path.index - 1], list[path.index]] = [list[path.index], list[path.index - 1]];
      this.markDirty();
    },

    moveWidgetDown(id) {
      const path = this.getPath(id);
      if (!path) return;
      const list = this.getListByPath(path.listPath);
      if (path.index >= list.length - 1) return;
      this.pushHistory();
      [list[path.index], list[path.index + 1]] = [list[path.index + 1], list[path.index]];
      this.markDirty();
    },

    // =========================================================================
    // DRAG & DROP
    // =========================================================================
    startDragFromLibrary(e, type) {
      this.dragWidget = type;
      e.dataTransfer.setData('application/x-widget-source', 'library');
      e.dataTransfer.setData('application/x-widget-type', type);
      e.dataTransfer.setData('text/plain', type);
      e.dataTransfer.effectAllowed = 'copy';
    },

    onCanvasDragOver(e) {
      e.preventDefault();
      const source = e.dataTransfer?.getData('application/x-widget-source');
      e.dataTransfer.dropEffect = source === 'canvas' ? 'move' : 'copy';
    },

    dropOnCanvas(e) {
      e.preventDefault();
      // The delegated handler below owns all canvas drops so root and nested
      // targets share the same move-vs-copy rules.
    },

    handleCanvasClick(e) {
      const action = e.target.closest('[data-action]');
      if (action) {
        e.preventDefault();
        e.stopPropagation();
        const id = action.dataset.widgetId;
        if (action.dataset.action === 'delete') this.deleteWidget(id);
        if (action.dataset.action === 'duplicate') this.duplicateWidget(id);
        if (action.dataset.action === 'move-up') this.moveWidgetUp(id);
        if (action.dataset.action === 'move-down') this.moveWidgetDown(id);
        return;
      }

      const widget = e.target.closest('.canvas-widget');
      if (widget && !this.livePreview) {
        e.stopPropagation();
        this.selectWidget(widget.dataset.widgetId);
      }
    },

    handleCanvasDragStart(e) {
      const widget = e.target.closest('.canvas-widget');
      if (!widget || this.livePreview) return;
      this.dragWidget = null;
      e.dataTransfer.setData('application/x-widget-source', 'canvas');
      e.dataTransfer.setData('application/x-widget-id', widget.dataset.widgetId);
      e.dataTransfer.effectAllowed = 'move';
    },

    handleCanvasDragOver(e) {
      e.preventDefault();
      const source = e.dataTransfer?.getData('application/x-widget-source');
      e.dataTransfer.dropEffect = source === 'canvas' ? 'move' : 'copy';
    },

    handleCanvasDrop(e) {
      e.preventDefault();
      const dropZone = e.target.closest('[data-drop-list]');
      const widgetTarget = e.target.closest('.canvas-widget');
      const listPath = dropZone?.dataset.dropList || widgetTarget?.dataset.listPath || 'root';
      let index = dropZone ? parseInt(dropZone.dataset.dropIndex, 10) : this.getListByPath(listPath).length;

      if (!dropZone && widgetTarget) {
        const rect = widgetTarget.getBoundingClientRect();
        const targetIndex = parseInt(widgetTarget.dataset.index, 10) || 0;
        index = e.clientY > rect.top + rect.height / 2 ? targetIndex + 1 : targetIndex;
      }

      const source = e.dataTransfer.getData('application/x-widget-source');
      if (source === 'canvas') {
        this.moveExistingWidget(e.dataTransfer.getData('application/x-widget-id'), listPath, index);
      } else {
        const type = e.dataTransfer.getData('application/x-widget-type') || e.dataTransfer.getData('text/plain') || this.dragWidget;
        if (type) this.insertNewWidget(type, listPath, index);
      }
      this.dragWidget = null;
    },

    handleCanvasDragEnd() {
      this.dragWidget = null;
    },

    insertNewWidget(type, listPath, index) {
      this.pushHistory();
      const list = this.getListByPath(listPath);
      const widget = this.createWidget(type);
      list.splice(Math.max(0, Math.min(index, list.length)), 0, widget);
      // The manageWidgetInstance call in renderWidget will pick this up
      this.selectedId = widget.id;
      this.markDirty();
    },

    addChildWidget(parentId, type = 'heading') {
      const parent = this.findWidget(parentId, this.components);
      if (!parent || !this.supportsChildren(parent.type)) return;
      this.insertNewWidget(type, `children:${parentId}`, parent.children?.length || 0);
    },

    moveExistingWidget(id, targetListPath, targetIndex) {
      if (targetListPath.includes(`:${id}`)) return;
      const sourcePath = this.getPath(id);
      if (!sourcePath) return;
      const sourceList = this.getListByPath(sourcePath.listPath);
      const targetList = this.getListByPath(targetListPath);
      this.pushHistory();
      const [widget] = sourceList.splice(sourcePath.index, 1);
      if (!widget) return;
      if (sourceList === targetList && sourcePath.index < targetIndex) targetIndex -= 1;
      targetList.splice(Math.max(0, Math.min(targetIndex, targetList.length)), 0, widget);
      this.selectedId = id;
      this.markDirty();
    },

    // =========================================================================
    // UNDO / REDO
    // =========================================================================
    pushHistory() {
      const state = JSON.stringify(this.components);
      if (!this.undoStack.length || this.undoStack[this.undoStack.length-1] !== state) {
        this.undoStack.push(state);
        if (this.undoStack.length > 50) this.undoStack.shift();
        this.redoStack = [];
      }
    },

    undo() {
      if (!this.undoStack.length) return;
      this.redoStack.push(JSON.stringify(this.components));
      this.components = this.normalizeComponentTypes(JSON.parse(this.undoStack.pop()));
      this.markDirty();
    },

    redo() {
      if (!this.redoStack.length) return;
      this.undoStack.push(JSON.stringify(this.components));
      this.components = this.normalizeComponentTypes(JSON.parse(this.redoStack.pop()));
      this.markDirty();
    },

    // =========================================================================
    // CONTEXT MENU
    // =========================================================================
    openContextMenu(e, widgetId) {
      this.contextMenu = { show: true, x: e.clientX, y: e.clientY, widgetId };
      this.selectWidget(widgetId);
    },

    showCanvasContextMenu(e) {
      if (e.target.closest('.canvas-widget')) return;
      this.contextMenu = { show: true, x: e.clientX, y: e.clientY, widgetId: null };
    },

    // =========================================================================
    // MEDIA LIBRARY
    // =========================================================================
    openMediaLibrary(settingsKey) {
      this.selectedMedia = null;
      this.mediaCallback = settingsKey;
      this.showMediaLibrary = true;
    },

    confirmMedia() {
      if (this.selectedMedia && this.mediaCallback) {
        const w = this.selectedWidget();
        if (w) { w.settings[this.mediaCallback] = this.selectedMedia; this.pushHistory(); this.markDirty(); }
      }
      this.showMediaLibrary = false;
    },

    uploadMediaImage(e) {
      const file = e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = ev => { this.mediaImages.push(ev.target.result); this.selectedMedia = ev.target.result; };
      reader.readAsDataURL(file);
    },

    addMediaUrl() {
      if (this.mediaUrlInput) { this.mediaImages.push(this.mediaUrlInput); this.selectedMedia = this.mediaUrlInput; this.mediaUrlInput = ''; }
    },

    // =========================================================================
    // AI ASSISTANT
    // =========================================================================
    openAIForWidget() { this.aiTargetWidget = this.selectedId; this.aiResult = ''; this.aiPrompt = ''; this.showAIModal = true; },

    async generateAIText() {
      if (!this.aiPrompt) return;
      this.aiLoading = true; this.aiResult = '';
      await new Promise(r => setTimeout(r, 1500));
      const responses = {
        product:     'Experience the future of productivity with our cutting-edge solution. Designed for professionals who demand excellence.',
        hero:        "Transform Your Digital Presence\n\nDiscover a smarter way to build, grow, and scale your online business.",
        testimonial: '"This product has completely transformed how our team works. Highly recommended!" ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â Sarah Johnson, Marketing Director',
        cta:         'Ready to take your business to the next level? Join our growing community today!',
      };
      const key = Object.keys(responses).find(k => this.aiPrompt.toLowerCase().includes(k)) || 'product';
      this.aiResult = responses[key];
      this.aiLoading = false;
    },

    insertAIText() {
      const w = this.findWidget(this.aiTargetWidget, this.components);
      if (w) {
        if      (w.type === 'heading')   w.settings.text    = this.aiResult;
        else if (w.type === 'paragraph') w.settings.content = `<p>${this.aiResult}</p>`;
        else if (w.settings.text    !== undefined) w.settings.text    = this.aiResult;
        else if (w.settings.content !== undefined) w.settings.content = `<p>${this.aiResult}</p>`;
        this.pushHistory(); this.markDirty();
        this.showToast('AI text inserted!', 'success');
      }
      this.showAIModal = false;
    },

    // =========================================================================
    // TEMPLATES
    // =========================================================================
    saveTemplate() {
      if (!this.newTemplateName.trim()) { this.showToast('Enter a template name', 'warning'); return; }
      this.templates.push({ name: this.newTemplateName, date: Date.now(), components: JSON.parse(JSON.stringify(this.components)), globalStyles: JSON.parse(JSON.stringify(this.globalStyles)) });
      this.saveTemplatesToStorage(); this.newTemplateName = '';
      this.showToast('Template saved!', 'success');
    },

    loadTemplate(i) {
      this.pushHistory();
      const tpl = this.templates[i];
      this.components = this.normalizeComponentTypes(JSON.parse(JSON.stringify(tpl.components)));
      this.globalStyles = { ...this.globalStyles, ...tpl.globalStyles };
      this.showTemplatesModal = false; this.markDirty();
      this.showToast('Template loaded!', 'success');
    },

    deleteTemplate(i) { this.templates.splice(i, 1); this.saveTemplatesToStorage(); this.showToast('Template deleted', 'info'); },
    loadTemplates()        { try { this.templates = JSON.parse(localStorage.getItem('cms_templates') || '[]'); } catch(e) {} },
    saveTemplatesToStorage(){ localStorage.setItem('cms_templates', JSON.stringify(this.templates)); },

    // =========================================================================
    // REVISIONS
    // =========================================================================
    saveRevision(name) {
      const rev = { name: name || new Date().toLocaleString(), date: Date.now(), components: JSON.parse(JSON.stringify(this.components)) };
      this.revisions.unshift(rev);
      if (this.revisions.length > 20) this.revisions.pop();
      this.saveRevisionsToStorage();
    },

    restoreRevision(i) {
      this.pushHistory();
      this.components = this.normalizeComponentTypes(JSON.parse(JSON.stringify(this.revisions[i].components)));
      this.showRevisionsModal = false; this.markDirty();
      this.showToast('Revision restored!', 'success');
    },

    loadRevisions()         { try { this.revisions = JSON.parse(localStorage.getItem('cms_revisions') || '[]'); } catch(e) {} },
    saveRevisionsToStorage(){ localStorage.setItem('cms_revisions', JSON.stringify(this.revisions)); },

    // =========================================================================
    // SAVE / LOAD / AUTO-SAVE / EXPORT
    // =========================================================================
    async savePage(status = null) {
      this.saveRevision('Manual save');
      localStorage.setItem('cms_components',   JSON.stringify(this.components));
      localStorage.setItem('cms_globalStyles', JSON.stringify(this.globalStyles));
      localStorage.setItem('cms_seo',          JSON.stringify(this.seoData));
      const title = (this.seoData.title || 'Untitled Page').trim();
      const payload = {
        title,
        slug: this.pageSlug || this.generateSlug(title),
        content: JSON.stringify({
          components: this.components,
          globalStyles: this.globalStyles,
          seoData: this.seoData,
        }),
        status: status || this.pageStatus || 'draft',
        template: this.pageTemplate || '',
        meta_title: this.seoData.title || title,
        meta_description: this.seoData.meta || '',
      };

      try {
        const url = this.pageId ? `${__WB_ROUTES.updateBase}/${this.pageId}` : __WB_ROUTES.store;
        const response = await fetch(url, {
          method: this.pageId ? 'PUT' : 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
          },
          body: JSON.stringify(payload),
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok || data.success === false) {
          const message = data.message || Object.values(data.errors || {})?.flat()?.[0] || 'Unable to save page.';
          throw new Error(message);
        }
        if (data.page_id) {
          this.pageId = data.page_id;
          document.querySelector('meta[name="page-id"]')?.setAttribute('content', data.page_id);
        }
        this.pageSlug = payload.slug;
        this.pageStatus = payload.status;
        this.isDirty = false;
        this.showToast(status === 'published' ? 'Page published!' : 'Page saved!', 'success');
      } catch(e) {
        this.showToast(e.message || 'Unable to save page.', 'error');
      }
    },

    loadFromStorage() {
      try {
        // Skip localStorage for header create mode to avoid stale page builder state
        if (typeof _HEADER_CREATE_MODE !== 'undefined' && _HEADER_CREATE_MODE) {
          return;
        }
        const raw = localStorage.getItem('cms_page_data');
        if (raw) {
          const data = JSON.parse(raw);
          this.components   = this.normalizeComponentTypes(data.components || []);
          if (data.globalStyles) this.globalStyles = { ...this.globalStyles, ...data.globalStyles };
          if (data.seoData)      this.seoData      = { ...this.seoData,      ...data.seoData };
        }
      } catch(e) {}
    },

    autoSave() {
      if (!this.isDirty) return;
      this.autoSaveIndicator = true;
      localStorage.setItem('cms_components', JSON.stringify(this.components));
      setTimeout(() => this.autoSaveIndicator = false, 2000);
    },

    publishPage() {
      this.savePage('published');
    },

    async saveThemeContent() {
      if (!this.themeMode || !this.themeId) return;
      this.saving = true;
      try {
        const payload = {
          config: {
            components: this.components,
            globalStyles: this.globalStyles,
            settings: this.themeSettings ?? {},
          },
        };
        const res = await fetch(`/admin/themes/${this.themeId}/save-draft`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json',
          },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (data.success) {
          this.isDirty = false;
          this.showToast('Draft saved', 'success');
        } else {
          this.showToast('Save failed', 'error');
        }
      } catch (e) {
        this.showToast('Network error', 'error');
      } finally {
        this.saving = false;
      }
    },

    async publishTheme() {
      if (!this.themeMode || !this.themeId) return;
      this.saving = true;
      try {
        const draftRes = await fetch(`/admin/themes/${this.themeId}/save-draft`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json',
          },
          body: JSON.stringify({
            config: { components: this.components, globalStyles: this.globalStyles, settings: this.themeSettings ?? {} },
          }),
        });
        if (!draftRes.ok) throw new Error('Draft save failed');
        const res = await fetch(`/admin/themes/${this.themeId}/publish`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json',
          },
          body: JSON.stringify({}),
        });
        const data = await res.json();
        if (data.success) {
          this.showToast(`Published at ${new Date(data.published_at).toLocaleTimeString()}`, 'success');
        } else {
          this.showToast('Publish failed', 'error');
        }
      } catch (e) {
        this.showToast('Network error', 'error');
      } finally {
        this.saving = false;
      }
    },

    markDirty() { this.isDirty = true; },

    exportJSON() {
      const data = JSON.stringify({ components: this.components, globalStyles: this.globalStyles, seoData: this.seoData }, null, 2);
      const a = document.createElement('a');
      a.href = 'data:application/json;charset=utf-8,' + encodeURIComponent(data);
      a.download = 'page-export.json';
      a.click();
    },

    importJSON(e) {
      const file = e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = ev => {
        try {
          const data = JSON.parse(ev.target.result);
          this.pushHistory();
          if (data.components) this.components = this.normalizeComponentTypes(data.components);
          if (data.globalStyles) this.globalStyles = { ...this.globalStyles, ...data.globalStyles };
          this.markDirty();
          this.showToast('Imported!', 'success');
        } catch(e) { this.showToast('Invalid JSON', 'error'); }
      };
      reader.readAsText(file);
    },

    // =========================================================================
    // KEYBOARD SHORTCUTS
    // =========================================================================
    handleKeydown(e) {
      const inField = e.target.matches('input,textarea,select,[contenteditable]');
      if ((e.ctrlKey||e.metaKey) && e.key === 's') { e.preventDefault(); this.themeMode ? this.saveThemeContent() : this.savePage(); return; }
      if ((e.ctrlKey||e.metaKey) && e.key === 'z') { e.preventDefault(); this.undo(); return; }
      if ((e.ctrlKey||e.metaKey) && e.key === 'y') { e.preventDefault(); this.redo(); return; }
      if ((e.ctrlKey||e.metaKey) && e.key === 'p') { e.preventDefault(); this.livePreview = !this.livePreview; return; }
      if (!inField && this.selectedId) {
        if ((e.ctrlKey||e.metaKey) && e.key === 'c') { this.copyWidget(this.selectedId); return; }
        if ((e.ctrlKey||e.metaKey) && e.key === 'v') { this.pasteWidget(); return; }
        if ((e.ctrlKey||e.metaKey) && e.key === 'd') { e.preventDefault(); this.duplicateWidget(this.selectedId); return; }
        if (e.key === '?') { this.showShortcutsModal = true; return; }
        if (e.key === 'ArrowUp'   && e.altKey) { e.preventDefault(); this.moveWidgetUp(this.selectedId); return; }
        if (e.key === 'ArrowDown' && e.altKey) { e.preventDefault(); this.moveWidgetDown(this.selectedId); return; }
        if (e.key === 'Escape') { this.selectedId = null; return; }
        if (e.key === 'Delete' || e.key === 'Backspace') { e.preventDefault(); this.deleteWidget(this.selectedId); return; }
      }
    },

    handleBeforeUnload(e) {
      if (this.isDirty) { e.preventDefault(); e.returnValue = 'You have unsaved changes.'; }
    },

    // =========================================================================
   // DARK MODE
    // =========================================================================
    initDarkMode() {
        if (this.darkMode) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    },
    toggleDarkMode() { 
        this.darkMode = !this.darkMode; 
        localStorage.setItem('builder_dark', this.darkMode);
        
        if (this.darkMode) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    },
        // =========================================================================
    // CANVAS STYLES
    // ========================================================== ===============
    canvasContainerStyle() {
      const widths = { desktop: '100%', tablet: '800px', mobile: '420px' };
      return `max-width:${widths[this.previewMode]||'100%'};`;
    },

    getPageBgStyle() {
      let s = `background-color:${this.globalStyles.bgColor};`;
      if (this.globalStyles.bgImage) s += `background-image:url(${this.globalStyles.bgImage});background-size:${this.globalStyles.bgSize};background-position:center;`;
      return s;
    },

    // =========================================================================
    // SEO HELPERS
    // =========================================================================
    countImages()   { return this.components.filter(c => c.type==='image'||c.type==='image-carousel').length; },
    countHeadings() { return this.components.filter(c => c.type==='heading').length; },

    // =========================================================================
    // ACCESSIBILITY CHECK
    // =========================================================================
    runA11yCheck() {
      const issues = [];
      let id = 0;
      this.components.forEach(c => {
        if (c.type==='image' && !c.settings.alt) issues.push({id:id++,level:'error',title:'Image missing alt text',desc:`Widget "${c.id}" has no alt attribute.`});
        if (c.type==='heading' && c.settings.tag==='h1' && this.components.filter(x=>x.type==='heading'&&x.settings.tag==='h1').length > 1) issues.push({id:id++,level:'error',title:'Multiple H1 headings',desc:'Page should have only one H1.'});
        if (c.type==='button' && !c.settings.text) issues.push({id:id++,level:'error',title:'Button has no text',desc:'Buttons need text for accessibility.'});
        if (c.type==='video') issues.push({id:id++,level:'warning',title:'Video: add captions',desc:'Ensure videos have closed captions.'});
      });
      if (!this.components.some(c=>c.type==='heading'&&c.settings.tag==='h1') && this.components.length > 0) issues.push({id:id++,level:'warning',title:'No H1 heading',desc:'Add an H1 heading for SEO.'});
      if (!this.seoData.title || this.seoData.title.length < 10) issues.push({id:id++,level:'warning',title:'SEO title too short',desc:'Title should be at least 10 characters.'});
      this.a11yIssues = issues;
    },

    // =========================================================================
    // PAGE VERSIONS
    // =========================================================================
    saveVersion() {
      if (!this.newVersionName.trim()) { this.showToast('Enter a version name', 'warning'); return; }
      this.pageVersions.unshift({ name: this.newVersionName, date: Date.now(), components: JSON.parse(JSON.stringify(this.components)), globalStyles: JSON.parse(JSON.stringify(this.globalStyles)) });
      if (this.pageVersions.length > 10) this.pageVersions.pop();
      this.saveVersionsToStorage(); this.newVersionName = '';
      this.showToast('Version saved!', 'success');
    },

    loadVersion(i) {
      this.pushHistory();
      this.components = this.normalizeComponentTypes(JSON.parse(JSON.stringify(this.pageVersions[i].components)));
      this.globalStyles = { ...this.globalStyles, ...this.pageVersions[i].globalStyles };
      this.showVersionsModal = false; this.markDirty();
      this.showToast('Version loaded!', 'success');
      // Reopen modal to show updated active version after load
      this.$nextTick(() => {
        setTimeout(() => this.showVersionsModal = true, 100);
      });
    },

    loadVersions()         { try { this.pageVersions = JSON.parse(localStorage.getItem('cms_versions') || '[]'); } catch(e) {} },
    saveVersionsToStorage(){ localStorage.setItem('cms_versions', JSON.stringify(this.pageVersions)); },

    // =========================================================================
    // WIDGET LIBRARY FILTER
    // =========================================================================
    filteredWidgetCategories() {
      if (!this.widgetSearch) return this.widgetCategories;
      const q = this.widgetSearch.toLowerCase();
      return this.widgetCategories
        .map(cat => ({ ...cat, open: true, widgets: cat.widgets.filter(w => w.label.toLowerCase().includes(q) || w.type.includes(q)) }))
        .filter(cat => cat.widgets.length > 0);
    },

    // =========================================================================
    // WIDGET-SPECIFIC HELPERS
    // =========================================================================
    addAccordionItem() {
      const w = this.selectedWidget();
      if (w?.settings.items) { w.settings.items.push({ title: 'New Section', content: '<p>New content</p>', open: false }); this.pushHistory(); }
    },

    addTabItem() {
      const w = this.selectedWidget();
      if (w?.settings.items) { w.settings.items.push({ label: 'New Tab', content: '<p>Tab content</p>' }); this.pushHistory(); }
    },

    updateFeatures() {
      const w = this.selectedWidget();
      if (w && this.featuresText !== undefined) { w.settings.features = this.featuresText.split('\n').filter(f => f.trim()); this.pushHistory(); }
    },

    // =========================================================================
    // TOAST NOTIFICATIONS
    // =========================================================================
    showToast(message, type = 'info') {
      const id = Date.now();
      this.toasts.push({ id, message, type });
      setTimeout(() => this.removeToast(id), 4000);
    },

    removeToast(id) { this.toasts = this.toasts.filter(t => t.id !== id); },

  }; // end return
}
</script>

{{-- Per-widget JavaScript modules (pushed from individual widget files) --}}
@stack('widget-scripts')
