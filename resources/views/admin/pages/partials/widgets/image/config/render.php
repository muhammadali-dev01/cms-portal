<?php
$widgetRenders['image'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const jus=s.alignment==='center'?'center':s.alignment==='right'?'flex-end':'flex-start';
  const img=`<img src="${s.url||'https://picsum.photos/800/400'}" alt="${s.alt||''}" style="width:${s.width||100}%;max-width:100%;border-radius:${s.borderRadius||'var(--theme-border-radius, 8px)'};">`;
  return `<div ${id} class="${cls}" style="${wrapStyle};display:flex;justify-content:${jus};">${s.link?`<a href="${s.link}">${img}</a>`:img}</div>`;
}
JSFN;
