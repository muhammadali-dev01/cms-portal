{{--
|--------------------------------------------------------------------------
| Partial: _scripts.blade.php  (REFACTORED — Slim Core)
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
|     getWidgetIcon() all read from those JS constants — zero
|     hardcoded widget data remains in this file.
|
|  TO ADD A NEW WIDGET:
|     1. Create resources/views/admin/pages/partials/widgets/_my-widget.blade.php
|     2. Add @include('...widgets._my-widget') in _register.blade.php
|     Done.
|--------------------------------------------------------------------------
--}}

{{-- ── Collect PHP arrays populated by _register.blade.php ──────────── --}}
@php
// Safety defaults so the file works even without _register.blade.php
$widgetCategories = $widgetCategories ?? [];
$widgetDefaults   = $widgetDefaults   ?? [];
$widgetRenders    = $widgetRenders    ?? [];
$widgetPanels     = $widgetPanels     ?? [];
$widgetIcons      = $widgetIcons      ?? [];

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
@endphp

<script>
// ── Widget data injected from PHP widget files ──────────────────────────────
const __WB_CATEGORIES = @json($jsCats);
const __WB_DEFAULTS   = @json($jsDefaults);
const __WB_RENDERS    = @json($widgetRenders);   // type => 'JS function string'
const __WB_PANELS     = @json($widgetPanels);    // type => 'HTML string'
const __WB_ICONS      = @json($widgetIcons);     // type => 'fa-icon'

// ── Safe function executor (avoids eval CSP issues) ────────────────────────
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
      <strong>⚠ Render Error [${comp.type}]:</strong> ${e.message}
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

// ── Main Alpine.js component ────────────────────────────────────────────────
function pageBuilderV5() {
  return {

    // =========================================================================
    // STATE
    // =========================================================================
    components: [],
    selectedId: null,
    darkMode: false,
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

    // ── Loaded from PHP widget files ─────────────────────────────────────────
    widgetCategories: __WB_CATEGORIES,

    // =========================================================================
    // INIT
    // =========================================================================
    init() {
      this.darkMode = localStorage.getItem('builder_dark') === 'true';
      this.snapGrid = localStorage.getItem('builder_snap') === 'true';
      this.loadFromStorage();
      this.loadTemplates();
      this.loadRevisions();
      this.loadVersions();
      setInterval(() => this.autoSave(), 30000);
      setInterval(() => this.saveRevision('Auto-snapshot'), 300000);
      this.$watch('snapGrid', v => localStorage.setItem('builder_snap', v));
      this.$nextTick(() => this.initSortable());
    },

    initSortable() {
      const el = document.getElementById('sortable-canvas');
      if (!el || !window.Sortable) return;
      Sortable.create(el, {
        animation: 150,
        ghostClass: 'sortable-ghost',
        dragClass: 'sortable-drag',
        handle: '.canvas-widget',
        onEnd: (evt) => {
          const moved = this.components.splice(evt.oldIndex, 1)[0];
          this.components.splice(evt.newIndex, 0, moved);
          this.pushHistory();
          this.markDirty();
        }
      });
    },

    // =========================================================================
    // WIDGET DEFAULTS  ← loaded from __WB_DEFAULTS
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
    // WIDGET RENDERING  ← render functions loaded from __WB_RENDERS
    // =========================================================================
    renderWidget(comp) {
      const s = comp.settings;

      // ── Build wrapStyle ───────────────────────────────────────────────────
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

      // ── Look up render function from widget files ─────────────────────────
      const fnStr = __WB_RENDERS[comp.type];
      if (fnStr) {
        return __execRender(fnStr, comp, id, cls, wrapStyle, s, this);
      }

      // ── Fallback placeholder ──────────────────────────────────────────────
      return `<div style="padding:24px;background:#f8fafc;border:2px dashed #e2e8f0;border-radius:10px;text-align:center;color:#94a3b8;">
        <i class="fas fa-puzzle-piece" style="font-size:28px;margin-bottom:8px;display:block;"></i>
        <p style="margin:0;font-size:13px;font-weight:600;">${comp.type}</p>
        <p style="margin:4px 0 0;font-size:11px;">Render function not found. Check widget file.</p>
      </div>`;
    },

    renderChildren(comp) {
      if (!comp.children || comp.children.length === 0) return '';
      return comp.children.map(c => this.renderWidget(c)).join('');
    },

    // =========================================================================
    // SETTINGS PANEL  ← panels loaded from __WB_PANELS
    // =========================================================================
    renderSettingsPanel(w) {
      if (!w) return '';

      // ── field() helper — generates form inputs ────────────────────────────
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

      // ── Standard Style Tab ────────────────────────────────────────────────
      const styleTab = `
        <div class="space-y-1 pb-2">
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-1 pb-1">📐 Size</p>
          ${field('Width','width','text','e.g. 100%, 600px, auto')}
          ${field('Min Height','height','text','e.g. 400px, 50vh')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">📦 Padding</p>
          <div class="grid grid-cols-2 gap-x-2">${field('Top','pt','range','0,160,2')}${field('Right','pr','range','0,160,2')}${field('Bottom','pb','range','0,160,2')}${field('Left','pl','range','0,160,2')}</div>
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">📐 Margin</p>
          <div class="grid grid-cols-2 gap-x-2">${field('Top','mt','range','0,120,2')}${field('Bottom','mb','range','0,120,2')}</div>
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">🎨 Background</p>
          ${field('BG Color','bgColor','color')}
          ${field('Gradient From','bgGradientFrom','color')}
          ${field('Gradient To','bgGradientTo','color')}
          ${field('BG Image','bgImage','image')}
          ${field('Overlay Opacity','overlayOpacity','range','0,1,0.05')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">🔲 Border</p>
          ${field('Border Width','borderWidth','range','0,10,1')}
          ${field('Border Style','borderStyle','select','<option value="solid">Solid</option><option value="dashed">Dashed</option><option value="dotted">Dotted</option><option value="double">Double</option>')}
          ${field('Border Color','borderColor','color')}
          ${field('Radius (all)','borderRadius','range','0,80,1')}
          <div class="grid grid-cols-2 gap-x-2">
            ${field('TL','borderRadiusTL','range','0,80,1')}${field('TR','borderRadiusTR','range','0,80,1')}${field('BR','borderRadiusBR','range','0,80,1')}${field('BL','borderRadiusBL','range','0,80,1')}
          </div>
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">🌑 Shadow</p>
          ${field('Shadow','shadow','select','<option value="">None</option><option value="0 1px 4px rgba(0,0,0,0.08)">XS</option><option value="0 4px 16px rgba(0,0,0,0.12)">Small</option><option value="0 8px 32px rgba(0,0,0,0.15)">Medium</option><option value="0 16px 48px rgba(0,0,0,0.2)">Large</option><option value="0 25px 60px rgba(0,0,0,0.3)">XL</option>')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">✍️ Typography</p>
          ${field('Font Family','fontFamily','text','Inter, sans-serif')}
          ${field('Font Size','fontSize','range','10,96,1')}
          ${field('Font Weight','fontWeight','select','<option value="">Default</option><option value="300">Light</option><option value="400">Normal</option><option value="500">Medium</option><option value="600">SemiBold</option><option value="700">Bold</option><option value="900">Black</option>')}
          ${field('Text Color','textColor','color')}
          ${field('Line Height','lineHeight','range','1,3,0.1')}
          ${field('Letter Spacing','letterSpacing','range','-2,8,0.1')}
          ${field('Text Transform','textTransform','select','<option value="">None</option><option value="uppercase">UPPERCASE</option><option value="lowercase">lowercase</option><option value="capitalize">Capitalize</option>')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">📊 Display / Flex</p>
          ${field('Display','display','select','<option value="">Default</option><option value="block">Block</option><option value="flex">Flex</option><option value="inline-flex">Inline Flex</option><option value="grid">Grid</option><option value="none">Hidden</option>')}
          ${field('Flex Direction','flexDir','select','<option value="row">Row</option><option value="column">Column</option><option value="row-reverse">Row Reverse</option><option value="column-reverse">Col Reverse</option>')}
          ${field('Justify','justifyContent','select','<option value="">Default</option><option value="flex-start">Start</option><option value="center">Center</option><option value="flex-end">End</option><option value="space-between">Space Between</option><option value="space-around">Space Around</option>')}
          ${field('Align Items','alignItems','select','<option value="">Default</option><option value="flex-start">Start</option><option value="center">Center</option><option value="flex-end">End</option><option value="stretch">Stretch</option>')}
          ${field('Gap','flexGap','range','0,80,2')}
          ${field('Flex Wrap','flexWrap','checkbox')}
        </div>`;

      // ── Standard Advanced Tab ─────────────────────────────────────────────
      const advancedTab = `
        <div class="space-y-1 pb-2">
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-1 pb-1">🆔 Identity</p>
          ${field('CSS ID','elementId','text','my-section')}
          ${field('CSS Classes','cssClasses','text','my-class extra')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">✨ Animation</p>
          ${field('Animation','animation','select','<option value="">None</option><option value="fadeIn">Fade In</option><option value="slideInUp">Slide Up</option><option value="slideInDown">Slide Down</option><option value="zoomIn">Zoom In</option><option value="bounceIn">Bounce</option>')}
          ${field('Duration (ms)','animDuration','range','100,2000,100')}
          ${field('Delay (ms)','animDelay','range','0,2000,50')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">🖱️ Hover Effects</p>
          ${field('Hover BG Color','hoverBg','color')}
          ${field('Hover Text Color','hoverColor','color')}
          ${field('Hover Shadow','hoverShadow','select','<option value="">None</option><option value="0 4px 16px rgba(0,0,0,0.15)">Medium</option><option value="0 12px 40px rgba(0,0,0,0.25)">Large</option>')}
          ${field('Hover Scale','hoverScale','range','0.8,1.3,0.01')}
          ${field('Transition (s)','transition','range','0,1,0.1')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">📱 Responsive</p>
          ${field('Hide on Desktop','hideDesktop','checkbox')}
          ${field('Hide on Tablet','hideTablet','checkbox')}
          ${field('Hide on Mobile','hideMobile','checkbox')}
          <p class="text-xs font-bold text-gray-400 uppercase tracking-wider pt-2 pb-1">⚙️ Advanced</p>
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

      // ── Tab switcher (Content / Style / Advanced) ─────────────────────────
      const panelFnStr = __WB_PANELS[w.type];
      const contentHtml = panelFnStr
        ? __execPanel(panelFnStr, field, w)
        : `<p class="text-xs text-gray-400 text-center py-4 italic">No content settings for "${w.type}"</p>`;

      return `
        <div>
          <!-- Tab bar -->
          <div class="flex border-b dark:border-gray-700 mb-3 sticky top-0 bg-white dark:bg-gray-900 z-10">
            <button @click="rightTab='content'" :class="rightTab==='content'?'border-brand-500 text-brand-600 dark:text-brand-400':'border-transparent text-gray-500'" class="flex-1 py-2 text-xs font-semibold border-b-2 transition-colors">
              <i class="fas fa-sliders-h mr-1"></i>Content
            </button>
            <button @click="rightTab='style'" :class="rightTab==='style'?'border-brand-500 text-brand-600 dark:text-brand-400':'border-transparent text-gray-500'" class="flex-1 py-2 text-xs font-semibold border-b-2 transition-colors">
              <i class="fas fa-paint-brush mr-1"></i>Style
            </button>
            <button @click="rightTab='advanced'" :class="rightTab==='advanced'?'border-brand-500 text-brand-600 dark:text-brand-400':'border-transparent text-gray-500'" class="flex-1 py-2 text-xs font-semibold border-b-2 transition-colors">
              <i class="fas fa-code mr-1"></i>Advanced
            </button>
          </div>
          <!-- Content Tab -->
          <div x-show="rightTab==='content'" class="space-y-1">
            ${contentHtml}
          </div>
          <!-- Style Tab -->
          <div x-show="rightTab==='style'">
            ${styleTab}
          </div>
          <!-- Advanced Tab -->
          <div x-show="rightTab==='advanced'">
            ${advancedTab}
          </div>
        </div>`;
    },

    // =========================================================================
    // WIDGET ICON HELPER  ← loaded from __WB_ICONS
    // =========================================================================
    getWidgetIcon(type) {
      return __WB_ICONS[type] || 'fa-puzzle-piece';
    },

    // =========================================================================
    // CORE OPERATIONS
    // =========================================================================
    generateId() {
      return 'w_' + Math.random().toString(36).substr(2, 9);
    },

    createWidget(type) {
      return {
        id: this.generateId(),
        type,
        settings: this.getDefaultSettings(type),
        children: ['section','container'].includes(type) ? [] : undefined,
      };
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
      this.components = this.removeFromList(id, this.components);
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
      clone.id = this.generateId();
      const idx = this.components.findIndex(c => c.id === id);
      if (idx >= 0) this.components.splice(idx + 1, 0, clone);
      else this.components.push(clone);
      this.selectedId = clone.id;
      this.markDirty();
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
      this.pushHistory();
      const idx = this.components.findIndex(c => c.id === id);
      if (idx > 0) { [this.components[idx-1], this.components[idx]] = [this.components[idx], this.components[idx-1]]; this.markDirty(); }
    },

    moveWidgetDown(id) {
      this.pushHistory();
      const idx = this.components.findIndex(c => c.id === id);
      if (idx < this.components.length-1) { [this.components[idx], this.components[idx+1]] = [this.components[idx+1], this.components[idx]]; this.markDirty(); }
    },

    // =========================================================================
    // DRAG & DROP
    // =========================================================================
    startDragFromLibrary(e, type) {
      this.dragWidget = type;
      e.dataTransfer.setData('text/plain', type);
      e.dataTransfer.effectAllowed = 'copy';
    },

    onCanvasDragOver(e) { e.preventDefault(); e.dataTransfer.dropEffect = 'copy'; },

    dropOnCanvas(e) {
      e.preventDefault();
      const type = e.dataTransfer.getData('text/plain') || this.dragWidget;
      if (type) { this.addWidgetToCanvas(type); this.dragWidget = null; }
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
      this.components = JSON.parse(this.undoStack.pop());
      this.markDirty();
    },

    redo() {
      if (!this.redoStack.length) return;
      this.undoStack.push(JSON.stringify(this.components));
      this.components = JSON.parse(this.redoStack.pop());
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
        testimonial: '"This product has completely transformed how our team works. Highly recommended!" — Sarah Johnson, Marketing Director',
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
      this.components = JSON.parse(JSON.stringify(tpl.components));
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
      this.components = JSON.parse(JSON.stringify(this.revisions[i].components));
      this.showRevisionsModal = false; this.markDirty();
      this.showToast('Revision restored!', 'success');
    },

    loadRevisions()         { try { this.revisions = JSON.parse(localStorage.getItem('cms_revisions') || '[]'); } catch(e) {} },
    saveRevisionsToStorage(){ localStorage.setItem('cms_revisions', JSON.stringify(this.revisions)); },

    // =========================================================================
    // SAVE / LOAD / AUTO-SAVE / EXPORT
    // =========================================================================
    savePage() {
      this.saveRevision('Manual save');
      localStorage.setItem('cms_components',   JSON.stringify(this.components));
      localStorage.setItem('cms_globalStyles', JSON.stringify(this.globalStyles));
      localStorage.setItem('cms_seo',          JSON.stringify(this.seoData));
      this.isDirty = false;
      this.showToast('Page saved!', 'success');
    },

    loadFromStorage() {
      try {
        const c = localStorage.getItem('cms_components');
        const g = localStorage.getItem('cms_globalStyles');
        const s = localStorage.getItem('cms_seo');
        if (c) this.components   = JSON.parse(c);
        if (g) this.globalStyles = { ...this.globalStyles, ...JSON.parse(g) };
        if (s) this.seoData      = { ...this.seoData, ...JSON.parse(s) };
      } catch(e) {}
    },

    autoSave() {
      if (!this.isDirty) return;
      this.autoSaveIndicator = true;
      localStorage.setItem('cms_components', JSON.stringify(this.components));
      setTimeout(() => this.autoSaveIndicator = false, 2000);
    },

    publishPage() {
      this.savePage();
      this.showToast('Page published! 🎉', 'success');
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
          if (data.components) this.components = data.components;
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
      if ((e.ctrlKey||e.metaKey) && e.key === 's') { e.preventDefault(); this.savePage(); return; }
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
    toggleDarkMode() { this.darkMode = !this.darkMode; localStorage.setItem('builder_dark', this.darkMode); },

    // =========================================================================
    // CANVAS STYLES
    // =========================================================================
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
      this.components = JSON.parse(JSON.stringify(this.pageVersions[i].components));
      this.globalStyles = { ...this.globalStyles, ...this.pageVersions[i].globalStyles };
      this.showVersionsModal = false; this.markDirty();
      this.showToast('Version loaded!', 'success');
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
