<?php
$widgetRenders['hero-form'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'var(--theme-hero-bg, #0f172a)'};padding:${s.pt||100}px 40px ${s.pb||100}px;text-align:center;"><div style="max-width:620px;margin:0 auto;"><h1 style="font-size:clamp(32px,5vw,60px);font-weight:900;color:${s.textColor||'var(--theme-hero-text, #fff)'};line-height:1.15;margin:0 0 18px;">${(s.headline||'Headline').replace(/\n/g,'<br>')}</h1><p style="font-size:18px;color:rgba(255,255,255,0.75);margin:0 0 36px;">${s.subtext||''}</p><div style="display:flex;max-width:500px;margin:0 auto 14px;border-radius:12px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,0.2);"><input type="email" placeholder="${s.placeholder||'Enter email'}" style="flex:1;padding:16px 20px;border:none;font-size:16px;outline:none;"><button style="padding:16px 28px;background:${s.buttonBg||'#0ea5e9'};color:#fff;border:none;font-size:16px;font-weight:700;cursor:pointer;white-space:nowrap;">${s.buttonText||'Start Free'}</button></div>${s.disclaimer?`<p style="font-size:13px;color:rgba(255,255,255,0.45);">${s.disclaimer}</p>`:''}</div></section>`;
}
JSFN;


