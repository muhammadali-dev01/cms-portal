<?php
$widgetRenders['hero-video'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};position:relative;overflow:hidden;padding:${s.pt||140}px 40px ${s.pb||140}px;text-align:center;"><video autoplay muted loop playsinline style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;" src="${s.videoUrl||''}"></video><div style="position:absolute;inset:0;background:${s.overlayColor||'#000'};opacity:${s.overlay||0.55};z-index:1;"></div><div style="position:relative;z-index:2;max-width:800px;margin:0 auto;"><h1 style="font-size:clamp(36px,6vw,72px);font-weight:900;color:${s.textColor||'var(--theme-hero-text, #fff)'};line-height:1.1;margin:0 0 24px;">${(s.headline||'Headline').replace(/\n/g,'<br>')}</h1><p style="font-size:20px;color:rgba(255,255,255,0.85);margin:0 0 36px;">${s.subtext||''}</p>${s.ctaText?`<a href="${s.ctaLink||'#'}" style="padding:16px 36px;background:#0ea5e9;color:#fff;border-radius:10px;text-decoration:none;font-size:17px;font-weight:700;">${s.ctaText}</a>`:''}</div></section>`;
}
JSFN;


