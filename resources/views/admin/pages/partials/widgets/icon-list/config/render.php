<?php
$widgetRenders['icon-list'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const jus=s.alignment==='center'?'center':'flex-start';
  return `<ul ${id} class="${cls}" style="${wrapStyle};list-style:none;padding:0;margin:0;">${(s.items||[]).map(item=>`<li style="display:flex;align-items:center;gap:8px;margin-bottom:8px;justify-content:${jus};"><i class="${item.icon||'fas fa-check'}" style="color:${s.iconColor||'#0ea5e9'};font-size:${s.iconSize||16}px;flex-shrink:0;"></i><span>${item.text||'Item'}</span></li>`).join('')}</ul>`;
}
JSFN;
