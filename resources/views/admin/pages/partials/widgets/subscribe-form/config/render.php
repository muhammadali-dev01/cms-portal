<?php
$widgetRenders['subscribe-form'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};display:flex;gap:0;max-width:480px;border-radius:10px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.08);"><input type="email" placeholder="${s.placeholder||'Enter your email'}" style="flex:1;padding:13px 16px;border:1px solid #e2e8f0;border-right:none;font-size:15px;outline:none;"><button style="padding:13px 24px;background:${s.buttonBg||'#0ea5e9'};color:#fff;border:none;font-size:15px;font-weight:700;cursor:pointer;white-space:nowrap;">${s.buttonText||'Subscribe'}</button></div>`;
}
JSFN;
