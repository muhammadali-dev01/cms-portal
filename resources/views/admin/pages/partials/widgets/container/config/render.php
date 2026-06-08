<?php
$widgetRenders['container'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="mx-auto px-6 ${cls}" style="${wrapStyle};max-width:${s.maxWidth||'1200px'}">${self.renderChildren(comp)}</div>`;
}
JSFN;
