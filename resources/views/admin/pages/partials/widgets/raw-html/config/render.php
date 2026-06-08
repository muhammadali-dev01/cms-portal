<?php
$widgetRenders['raw-html'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle}">${s.code||''}</div>`;
}
JSFN;
