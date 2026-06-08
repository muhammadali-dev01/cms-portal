<?php
$widgetRenders['google-maps'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};border-radius:${s.borderRadius||8}px;overflow:hidden;"><iframe width="100%" height="${s.height||400}" frameborder="0" style="border:0;display:block;" src="https://maps.google.com/maps?q=${encodeURIComponent(s.address||'New York')}&output=embed&hl=en" allowfullscreen></iframe></div>`;
}
JSFN;
