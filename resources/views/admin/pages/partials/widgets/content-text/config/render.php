<?php
$widgetRenders['content-text'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};padding:${s.pt||40}px 40px ${s.pb||40}px;"><div style="max-width:${s.maxWidth||'720px'};margin:0 auto;text-align:${s.alignment||'left'};line-height:1.7;">${s.content||'<p>Double-click to edit.</p>'}</div></div>`;
}
JSFN;


