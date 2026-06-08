<?php
/**
 * Widget Render Function
 * How widget looks on the page builder canvas
 */

$widgetRenders['accordion'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const itemsHtml = (s.items||[]).map((item, i) => `
    <div style="border:1px solid #e2e8f0;border-radius:8px;margin-bottom:8px;overflow:hidden;">
      <button 
        data-accordion-toggle="${i}" 
        style="width:100%;text-align:left;padding:14px 16px;background:#f8fafc;border:none;font-weight:600;cursor:pointer;display:flex;justify-content:space-between;align-items:center;">
        ${item.title} 
        <i class="fas fa-chevron-down" style="transition:transform 0.2s;${item.open?'transform:rotate(180deg)':''}"></i>
      </button>
      <div style="display:${item.open?'block':'none'};padding:16px;">
        ${item.content||''}
      </div>
    </div>
  `).join('');
  
  return `<div ${id} class="${cls}" style="${wrapStyle}" data-accordion-widget="true">${itemsHtml}</div>`;
}
JSFN;
