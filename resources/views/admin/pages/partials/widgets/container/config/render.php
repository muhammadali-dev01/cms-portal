<?php
$widgetRenders['container'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="mx-auto px-6 ${cls}" style="${wrapStyle};max-width:${s.maxWidth||'var(--theme-max-width, 1280px)'};color:var(--theme-color-text, #1e293b);">${self.renderChildren(comp)}</div>`;
}
JSFN;
