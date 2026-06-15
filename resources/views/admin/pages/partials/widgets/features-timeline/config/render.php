<?php
$widgetRenders['features-timeline'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'var(--theme-color-surface, #f8fafc)'};padding:${s.pt||80}px 40px ${s.pb||80}px;"><div style="max-width:700px;margin:0 auto;text-align:center;"><h2 style="font-size:clamp(28px,4vw,44px);font-weight:900;color:var(--theme-color-text, #0f172a);margin:0 0 56px;">${s.headline||'Timeline'}</h2><div style="position:relative;"><div style="position:absolute;left:50%;transform:translateX(-50%);top:0;bottom:0;width:2px;background:#e2e8f0;"></div>${(s.events||[]).map((ev,i)=>`<div style="display:flex;gap:28px;align-items:flex-start;margin-bottom:40px;flex-direction:${i%2===0?'row':'row-reverse'};"><div style="flex:1;text-align:${i%2===0?'right':'left'};"><span style="font-size:11px;font-weight:700;color:${s.accentColor||'#0ea5e9'};letter-spacing:0.07em;">${ev.year}</span><h3 style="font-size:17px;font-weight:700;color:var(--theme-color-text, #0f172a);margin:4px 0 6px;">${ev.title}</h3><p style="font-size:14px;color:var(--theme-color-text-muted, #64748b);margin:0;">${ev.text}</p></div><div style="width:16px;height:16px;background:${s.accentColor||'#0ea5e9'};border-radius:50%;flex-shrink:0;margin-top:18px;position:relative;z-index:1;box-shadow:0 0 0 4px #fff;"></div><div style="flex:1;"></div></div>`).join('')}</div></div></section>`;
}
JSFN;


