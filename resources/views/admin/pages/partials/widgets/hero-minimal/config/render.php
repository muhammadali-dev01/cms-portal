<?php
$widgetRenders['hero-minimal'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'var(--theme-color-surface, #fff)'};padding:${s.pt||120}px 40px ${s.pb||120}px;"><div style="max-width:700px;">${s.eyebrow?`<p style="font-size:12px;font-weight:700;letter-spacing:0.15em;text-transform:uppercase;color:${s.accentColor||'#0ea5e9'};margin:0 0 16px;">${s.eyebrow}</p>`:''}<h1 style="font-size:clamp(42px,6vw,80px);font-weight:900;color:${s.textColor||'#0f172a'};line-height:1.05;margin:0 0 20px;">${(s.headline||'Headline').replace(/\n/g,'<br>')}</h1><p style="font-size:19px;color:var(--theme-color-text-muted, #64748b);margin:0 0 36px;">${s.subtext||''}</p>${s.ctaText?`<a href="${s.ctaLink||'#'}" style="padding:14px 32px;background:${s.accentColor||'#0ea5e9'};color:#fff;border-radius:8px;text-decoration:none;font-size:16px;font-weight:700;">${s.ctaText} &rarr;</a>`:''}</div></section>`;
}
JSFN;


