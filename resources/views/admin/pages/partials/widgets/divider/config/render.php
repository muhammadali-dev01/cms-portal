<?php
$widgetRenders['divider'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const jus=s.alignment==='center'?'center':s.alignment==='right'?'flex-end':'flex-start';
  return `<div ${id} class="flex ${cls}" style="${wrapStyle};justify-content:${jus};"><hr style="border:none;border-top:${s.thickness||1}px ${s.style||'solid'} ${s.color||'var(--theme-color-border, #e2e8f0)'};width:${s.width||100}%;margin:0;"></div>`;
}
JSFN;
