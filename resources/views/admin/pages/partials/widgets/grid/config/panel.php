<?php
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
