<?php
$widgetRenders['spacer'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};height:${s.height||40}px;"></div>`;
}
JSFN;
