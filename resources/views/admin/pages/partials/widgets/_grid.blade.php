{{--
| Widget: Grid / Row | Type: grid | Category: Layout | Icon: fa-th-large
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Layout'][] = ['type'=>'grid','label'=>'Grid / Row','icon'=>'fa-th-large']; @endphp

@php
$widgetDefaults['grid'] = function($base) {
    return array_merge($base, [
        'columns'      => 2,
        'columnWidths' => ['1fr', '1fr'],   // array, one entry per column
        'gap'          => 24,
        'rowGap'       => 24,
        'alignItems'   => 'stretch',
        'cells'        => [[], []],
        'showColBorder'=> false,
        'colBorderColor'=> '#e2e8f0',
        'desktopCols'  => 2,
        'tabletCols'   => 1,
        'mobileCols'   => 1,
        'minHeight'    => 120,
        'equalHeight'  => true,
    ]);
};
@endphp

@php
$widgetRenders['grid'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const cols        = Math.max(1, parseInt(s.columns) || 2);
  const desktopCols = Math.max(1, parseInt(s.desktopCols) || cols);
  const tabletCols  = Math.max(1, parseInt(s.tabletCols)  || Math.min(desktopCols, 2));
  const mobileCols  = Math.max(1, parseInt(s.mobileCols)  || 1);
  const gap         = parseInt(s.gap)    >= 0 ? parseInt(s.gap)    : 24;
  const rowGap      = parseInt(s.rowGap) >= 0 ? parseInt(s.rowGap) : gap;
  const minHeight   = parseInt(s.minHeight) || 120;
  const equalHeight = s.equalHeight !== false;
  const alignItems  = s.alignItems || 'stretch';

  // Build grid-template-columns from the widths array (or fall back gracefully)
  const widthsArr = Array.isArray(s.columnWidths)
    ? s.columnWidths
    : (s.columnWidths || '').split(',').map(w => w.trim());
  const tmpl = Array.from({ length: cols }, (_, i) => widthsArr[i] || '1fr').join(' ');

  const responsiveStyle = `
    <style>
      .grid-${comp.id} {
        display: grid;
        grid-template-columns: ${tmpl};
        column-gap: ${gap}px;
        row-gap: ${rowGap}px;
        align-items: ${alignItems};
      }
      @media (max-width: 1024px) {
        .grid-${comp.id} {
          grid-template-columns: repeat(${tabletCols}, 1fr);
        }
      }
      @media (max-width: 640px) {
        .grid-${comp.id} {
          grid-template-columns: repeat(${mobileCols}, 1fr);
        }
      }
      ${equalHeight ? `
      .grid-${comp.id} > .grid-cell-dropzone {
        display: flex;
        flex-direction: column;
        height: 100%;
      }
      .grid-${comp.id} > .grid-cell-dropzone > .canvas-widget {
        flex: 1;
      }
      ` : ''}
      .grid-cell-dropzone {
        min-height: ${minHeight}px;
        background: rgba(0,0,0,0.02);
        border-radius: 8px;
        transition: background 0.2s ease;
      }
      .grid-cell-dropzone:hover {
        background: rgba(0,0,0,0.04);
      }
    </style>
  `;

  // Build cells array without mutating s.cells during render
  const cells = Array.from({ length: cols }, (_, i) =>
    (s.cells && Array.isArray(s.cells[i])) ? s.cells[i] : []
  );

  const isEditing = self.isEditMode ? self.isEditMode() : false;

  const cellsHtml = cells.map((cell, i) => {
    const cellContent = self.renderCanvasList(cell, `cells:${comp.id}:${i}`);
    const borderStyle = (s.showColBorder && i > 0)
      ? `border-left:1px solid ${s.colBorderColor || '#e2e8f0'}; padding-left:${gap}px;`
      : '';

    const quickAddButtons = isEditing ? `
      <div class="absolute -top-5 right-0 opacity-0 group-hover:opacity-100 transition-opacity z-10 flex gap-1">
        <button type="button" @click="addWidgetToGridCell('${comp.id}', ${i}, 'heading')"
                class="text-xs bg-brand-500 text-white px-1.5 py-0.5 rounded hover:bg-brand-600" title="Add heading">
          <i class="fas fa-heading text-[9px]"></i> H
        </button>
        <button type="button" @click="addWidgetToGridCell('${comp.id}', ${i}, 'button')"
                class="text-xs bg-brand-500 text-white px-1.5 py-0.5 rounded hover:bg-brand-600" title="Add button">
          <i class="fas fa-square text-[9px]"></i> B
        </button>
        <button type="button" @click="addWidgetToGridCell('${comp.id}', ${i}, 'image')"
                class="text-xs bg-brand-500 text-white px-1.5 py-0.5 rounded hover:bg-brand-600" title="Add image">
          <i class="fas fa-image text-[9px]"></i> I
        </button>
      </div>
    ` : '';

    return `
      <div class="grid-cell-dropzone relative group"
           data-grid="${comp.id}-${i}"
           style="min-height:${minHeight}px; ${borderStyle}">
        ${quickAddButtons}
        ${cellContent}
      </div>
    `;
  }).join('');

  return `${responsiveStyle}<div ${id} class="${cls}" style="${wrapStyle}"><div class="grid-${comp.id}">${cellsHtml}</div></div>`;
}
JSFN;
@endphp

@php
$widgetPanels['grid'] = <<<'JSFN'
(field, w) => {
  const cols    = parseInt(w.settings.columns) || 2;
  const widths  = Array.isArray(w.settings.columnWidths)
    ? w.settings.columnWidths
    : (w.settings.columnWidths || '').split(',').map(v => v.trim());

  // Ensure the widths array is always in sync with the column count
  while (widths.length < cols) widths.push('1fr');

  // Per-column width inputs — each bound to its own array index
  let columnWidthsHtml = '';
  for (let i = 0; i < cols; i++) {
    columnWidthsHtml += `
      <div class="flex items-center gap-2 mb-1">
        <span class="text-xs text-gray-500 w-12">Col ${i + 1}:</span>
        <input type="text"
               :value="(Array.isArray(w.settings.columnWidths) ? w.settings.columnWidths : w.settings.columnWidths.split(','))[${i}] || '1fr'"
               @change="e => {
                 const arr = Array.isArray(w.settings.columnWidths)
                   ? [...w.settings.columnWidths]
                   : w.settings.columnWidths.split(',').map(v => v.trim());
                 arr[${i}] = e.target.value.trim() || '1fr';
                 w.settings.columnWidths = arr;
                 self.pushHistory();
                 self.markDirty();
               }"
               class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800 font-mono"
               placeholder="1fr">
      </div>
    `;
  }

  return `
    <div class="space-y-3">
      <div class="bg-brand-50 dark:bg-brand-900/30 p-2 rounded-lg text-center">
        <p class="text-xs text-brand-600 dark:text-brand-400">
          <i class="fas fa-arrows-alt"></i> Drag widgets from left into grid cells
        </p>
      </div>

      <div class="grid grid-cols-2 gap-2">
        ${field('Columns',    'columns',   'select', '<option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option>')}
        ${field('Min Height', 'minHeight', 'range',  '80,400,20')}
      </div>

      <div>
        <label class="text-xs text-gray-500 block mb-1">Align Items</label>
        ${field('', 'alignItems', 'select', '<option value="stretch">Stretch</option><option value="start">Start</option><option value="center">Center</option><option value="end">End</option>')}
      </div>

      <div class="border-t dark:border-gray-700 my-1"></div>

      <div>
        <label class="text-xs text-gray-500 block mb-1">Column Widths</label>
        <div class="space-y-1">${columnWidthsHtml}</div>
      </div>

      <div class="grid grid-cols-2 gap-2">
        ${field('Column Gap', 'gap',    'range', '0,80,4')}
        ${field('Row Gap',    'rowGap', 'range', '0,80,4')}
      </div>

      <div class="border-t dark:border-gray-700 my-1"></div>

      <div class="grid grid-cols-3 gap-2">
        ${field('Desktop', 'desktopCols', 'range', '1,6,1')}
        ${field('Tablet',  'tabletCols',  'range', '1,4,1')}
        ${field('Mobile',  'mobileCols',  'range', '1,2,1')}
      </div>

      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          ${field('Equal Height', 'equalHeight', 'checkbox')}
        </div>
        <div class="flex items-center gap-2">
          ${field('Column Divider', 'showColBorder', 'checkbox')}
          <div x-show="w.settings.showColBorder">
            ${field('Color', 'colBorderColor', 'color')}
          </div>
        </div>
      </div>

      <div class="flex gap-2 pt-2">
        <button type="button" @click="addGridColumn('${w.id}')"
                class="flex-1 py-1.5 bg-brand-500 text-white rounded text-xs hover:bg-brand-600">
          <i class="fas fa-plus mr-1"></i> Add Column
        </button>
        <button type="button" @click="removeGridColumn('${w.id}')"
                class="flex-1 py-1.5 bg-red-500 text-white rounded text-xs hover:bg-red-600"
                x-show="w.settings.columns > 1">
          <i class="fas fa-minus mr-1"></i> Remove Column
        </button>
      </div>
    </div>
  `;
}
JSFN;
@endphp

@php $widgetIcons['grid']   = 'fa-th-large'; @endphp
@php $widgetLayouts['grid'] = ['supportsChildren' => true, 'allowedChildren' => [], 'layoutControls' => ['grid', 'spacing']]; @endphp