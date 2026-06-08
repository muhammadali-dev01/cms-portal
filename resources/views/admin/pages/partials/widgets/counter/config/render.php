<?php
$widgetRenders['counter'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="text-center ${cls}" style="${wrapStyle}" data-counter-widget="true">
    <div data-counter-number style="font-size:${s.fontSize||48}px;font-weight:900;color:${s.color||'#0ea5e9'};">
      ${s.prefix||''}${s.end||100}${s.suffix||'+'}
    </div>
    <p style="margin:4px 0 0;color:#64748b;font-size:16px;font-weight:500;">
      ${s.label||'Counter'}
    </p>
  </div>`;
}
JSFN;
