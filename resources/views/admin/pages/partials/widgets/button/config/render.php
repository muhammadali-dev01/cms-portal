<?php
/**
 * Widget Render Function
 * How widget looks on the page builder canvas
 */

$widgetRenders['button'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const pad = s.size === 'sm' ? '8px 16px' : s.size === 'lg' ? '14px 32px' : '10px 24px';
  const fz = s.size === 'sm' ? '14px' : s.size === 'lg' ? '18px' : '16px';
  const jus = s.alignment === 'center' ? 'center' : s.alignment === 'right' ? 'flex-end' : 'flex-start';
  
  return `<div ${id} class="${cls}" style="${wrapStyle};display:flex;justify-content:${jus};">
    <a href="${s.link || '#'}" style="padding:${pad};background:${s.bgColor || 'var(--theme-color-primary, #0ea5e9)'};color:${s.textColor || '#fff'};border-radius:${s.borderRadius ? s.borderRadius + 'px' : 'var(--theme-button-radius, 8px)'};font-size:${fz};font-weight:600;text-decoration:none;display:inline-block;transition:all 0.3s ease;cursor:pointer;" 
       onmouseover="this.style.opacity='0.85'" 
       onmouseout="this.style.opacity='1'">
      ${s.text || 'Button'}
    </a>
  </div>`;
}
JSFN;




