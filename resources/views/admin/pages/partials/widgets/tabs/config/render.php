<?php
$widgetRenders['tabs'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const buttonsHtml = (s.items||[]).map((tab, i) => `
    <button 
      data-tab-button 
      type="button"
      style="padding:8px 16px;border:none;background:none;cursor:pointer;font-weight:600;color:${i===0?s.accentColor||'#0ea5e9':'#64748b'};border-bottom:${i===0?'2px solid '+(s.accentColor||'#0ea5e9'):'none'};margin-bottom:-2px;transition:all 0.2s ease;">
      ${tab.label||'Tab'}
    </button>
  `).join('');

  const contentHtml = (s.items||[]).map((tab, i) => `
    <div data-tab-content style="display:${i===0?'block':'none'};">
      ${tab.content||''}
    </div>
  `).join('');

  return `<div ${id} class="${cls}" style="${wrapStyle}" data-tabs-widget="true">
    <div style="display:flex;border-bottom:2px solid #e2e8f0;margin-bottom:16px;">
      ${buttonsHtml}
    </div>
    <div>
      ${contentHtml}
    </div>
  </div>`;
}
JSFN;
