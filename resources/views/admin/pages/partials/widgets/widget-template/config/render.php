<?php
$widgetRenders['my-widget'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle}">
    <h3 style="color:${s.color||'#0ea5e9'};">${s.title||'My Widget'}</h3>
    <p>${s.text||''}</p>
  </div>`;
}
JSFN;
