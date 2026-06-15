<?php
$widgetRenders['features-stats'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#0ea5e9'};padding:${s.pt||70}px 40px ${s.pb||70}px;text-align:center;"><div style="max-width:1000px;margin:0 auto;">${s.headline?`<h2 style="font-size:32px;font-weight:800;color:${s.textColor||'var(--theme-hero-text, #fff)'};margin:0 0 48px;">${s.headline}</h2>`:''}<div style="display:flex;justify-content:center;flex-wrap:wrap;">${(s.stats||[]).map((stat,i)=>`<div style="flex:1;min-width:160px;padding:20px;${i>0?'border-left:1px solid rgba(255,255,255,0.2);':''}"><div style="font-size:52px;font-weight:900;color:${s.textColor||'var(--theme-hero-text, #fff)'};line-height:1;">${stat.value}</div><p style="font-size:14px;color:rgba(255,255,255,0.78);margin:10px 0 0;font-weight:500;">${stat.label}</p></div>`).join('')}</div></div></section>`;
}
JSFN;


