<?php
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
      ? `border-left:1px solid ${s.colBorderColor || 'var(--theme-color-border, #e2e8f0)'}; padding-left:${gap}px;`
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
