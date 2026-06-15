<?php
$widgetRenders['section'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const bg=s.bgImage?`background-image:url(${s.bgImage});background-size:${s.bgSize||'cover'};background-position:center;`:`background:${s.bgColor||'var(--theme-color-surface, #f8fafc)'};`;
  return `<div ${id} class="w-full ${cls}" style="${wrapStyle};${bg}min-height:60px;"><div class="mx-auto max-w-6xl px-6">${self.renderChildren(comp)}</div></div>`;
}
JSFN;
