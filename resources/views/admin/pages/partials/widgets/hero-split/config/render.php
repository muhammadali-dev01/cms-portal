<?php
$widgetRenders['hero-split'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const imgLeft=s.imagePosition==='left';
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'var(--theme-color-surface, #f8fafc)'};padding:${s.pt||80}px 40px ${s.pb||80}px;"><div style="max-width:1140px;margin:0 auto;display:flex;align-items:center;gap:60px;flex-wrap:wrap;${imgLeft?'flex-direction:row-reverse;':''}"><div style="flex:1;min-width:280px;"><h1 style="font-size:clamp(32px,4vw,56px);font-weight:900;color:${s.textColor||'#0f172a'};line-height:1.1;margin:0 0 20px;">${(s.headline||'Headline').replace(/\n/g,'<br>')}</h1><p style="font-size:17px;color:var(--theme-color-text-muted, #64748b);line-height:1.7;margin:0 0 32px;">${s.subtext||''}</p><div style="display:flex;gap:12px;flex-wrap:wrap;">${s.ctaText?`<a href="${s.ctaLink||'#'}" style="padding:14px 30px;background:${s.ctaBg||'var(--theme-color-primary, #0ea5e9)'};color:#fff;border-radius:9px;text-decoration:none;font-size:16px;font-weight:700;">${s.ctaText}</a>`:''} ${s.ctaSecondary?`<a href="#" style="padding:14px 26px;border:2px solid #e2e8f0;color:#475569;border-radius:9px;text-decoration:none;font-size:16px;font-weight:600;">${s.ctaSecondary}</a>`:''}</div></div><div style="flex:1;min-width:280px;"><img src="${s.imageUrl||'https://picsum.photos/600/500'}" style="width:100%;border-radius:20px;box-shadow:0 20px 60px rgba(0,0,0,0.12);"></div></div></section>`;
}
JSFN;


