<?php
$widgetRenders['search-form'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};display:flex;max-width:480px;border-radius:8px;overflow:hidden;border:1px solid #e2e8f0;"><input type="text" placeholder="${s.placeholder||'Search...'}" style="flex:1;padding:12px 16px;border:none;font-size:14px;outline:none;"><button style="padding:12px 20px;background:${s.buttonBg||'#0ea5e9'};color:#fff;border:none;font-size:14px;font-weight:600;cursor:pointer;">${s.buttonText||'Search'}</button></div>`;
}
JSFN;
