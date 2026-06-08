<?php
$widgetRenders['social-icons'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const jus=s.alignment==='center'?'center':s.alignment==='right'?'flex-end':'flex-start';
  return `<div ${id} class="${cls}" style="${wrapStyle};display:flex;gap:12px;justify-content:${jus};flex-wrap:wrap;">${(s.items||[]).map(item=>`<a href="${item.url||'#'}" target="_blank" rel="noopener" style="width:${s.size||40}px;height:${s.size||40}px;border-radius:${s.style==='circle'?'50%':s.style==='rounded'?'10px':'6px'};background:${item.color||'#64748b'};display:flex;align-items:center;justify-content:center;color:#fff;text-decoration:none;font-size:${Math.round((s.size||40)*0.45)}px;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform=''"><i class="fab fa-${item.platform}"></i></a>`).join('')}</div>`;
}
JSFN;
