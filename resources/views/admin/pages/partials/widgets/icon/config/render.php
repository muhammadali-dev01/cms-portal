<?php
$widgetRenders['icon'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const jus=s.alignment==='center'?'center':s.alignment==='right'?'flex-end':'flex-start';
  const i=`<i class="${s.iconClass||'fas fa-star'}" style="font-size:${s.size||40}px;color:${s.color||'var(--theme-color-primary, #0ea5e9)'};"></i>`;
  return `<div ${id} class="${cls}" style="${wrapStyle};display:flex;justify-content:${jus};">${s.link?`<a href="${s.link}">${i}</a>`:i}</div>`;
}
JSFN;
