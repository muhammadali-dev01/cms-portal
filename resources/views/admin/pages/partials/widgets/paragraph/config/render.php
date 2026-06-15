<?php
$widgetRenders['paragraph'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};text-align:${s.alignment||'left'};font-size:${s.font_size||'var(--theme-font-size-base, 16px)'};color:var(--theme-color-text, #1e293b);font-family:var(--theme-font-body, Inter, sans-serif);">${s.content||'<p>Paragraph</p>'}</div>`;
}
JSFN;
