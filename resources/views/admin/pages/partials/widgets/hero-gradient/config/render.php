<?php
$widgetRenders['hero-gradient'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:linear-gradient(${s.gradientDir||'135deg'},${s.gradientFrom||'#667eea'},${s.gradientTo||'#764ba2'});padding:${s.pt||110}px 40px ${s.pb||110}px;text-align:center;"><div style="max-width:760px;margin:0 auto;"><h1 style="font-size:clamp(36px,6vw,68px);font-weight:900;color:${s.textColor||'var(--theme-hero-text, #fff)'};line-height:1.1;margin:0 0 24px;">${(s.headline||'Headline').replace(/\n/g,'<br>')}</h1><p style="font-size:19px;color:rgba(255,255,255,0.88);margin:0 0 40px;line-height:1.65;">${s.subtext||''}</p><div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">${s.ctaText?`<a href="${s.ctaLink||'#'}" style="padding:15px 34px;background:rgba(255,255,255,0.95);color:#6c63ff;border-radius:10px;text-decoration:none;font-size:17px;font-weight:800;">${s.ctaText}</a>`:''} ${s.ctaSecondary?`<a href="#" style="padding:15px 30px;border:2px solid rgba(255,255,255,0.5);color:#fff;border-radius:10px;text-decoration:none;font-size:17px;font-weight:600;">${s.ctaSecondary}</a>`:''}</div></div></section>`;
}
JSFN;


