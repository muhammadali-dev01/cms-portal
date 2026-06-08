<?php
$widgetRenders['paragraph'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};text-align:${s.alignment||'left'};font-size:${s.font_size||'16px'};">${s.content||'<p>Paragraph</p>'}</div>`;
}
JSFN;
