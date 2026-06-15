<?php
$widgetRenders['hero-centered'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'var(--theme-color-surface, #fff)'};padding:${s.pt||100}px 40px ${s.pb||100}px;text-align:center;"><div style="max-width:780px;margin:0 auto;">${s.badge&&s.showBadge?`<span style="display:inline-block;background:#eff6ff;color:#0ea5e9;border:1px solid #bfdbfe;padding:6px 18px;border-radius:999px;font-size:13px;font-weight:600;margin-bottom:24px;">${s.badge}</span>`:''}<h1 style="font-size:clamp(36px,5.5vw,68px);font-weight:900;color:${s.textColor||'#0f172a'};line-height:1.1;margin:0 0 22px;">${(s.headline||'Headline').replace(/\n/g,'<br>')}</h1><p style="font-size:clamp(16px,2vw,20px);color:var(--theme-color-text-muted, #64748b);margin:0 0 40px;line-height:1.7;">${s.subtext||''}</p><div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">${s.ctaText?`<a href="${s.ctaLink||'#'}" style="padding:15px 34px;background:${s.ctaBg||'var(--theme-color-primary, #0ea5e9)'};color:#fff;border-radius:10px;text-decoration:none;font-size:17px;font-weight:700;">${s.ctaText}</a>`:''} ${s.ctaSecondary?`<a href="#" style="padding:15px 30px;border:2px solid #e2e8f0;color:#475569;border-radius:10px;text-decoration:none;font-size:17px;font-weight:600;">${s.ctaSecondary}</a>`:''}</div></div></section>`;
}
JSFN;


