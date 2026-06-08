<?php
$widgetRenders['breadcrumbs'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<nav ${id} class="${cls}" style="${wrapStyle}" aria-label="Breadcrumb"><ol style="display:flex;align-items:center;gap:4px;list-style:none;padding:0;margin:0;font-size:14px;flex-wrap:wrap;">${(s.items||[]).map((item,i)=>`<li style="display:flex;align-items:center;gap:4px;">${i>0?`<span style="color:#94a3b8;margin-right:4px;">${s.separator||'/'}</span>`:''} ${item.link&&i<(s.items.length-1)?`<a href="${item.link}" style="color:#0ea5e9;text-decoration:none;">${item.label}</a>`:`<span style="${i===(s.items.length-1)?'color:#64748b;font-weight:600':''}">${item.label}</span>`}</li>`).join('')}</ol></nav>`;
}
JSFN;
