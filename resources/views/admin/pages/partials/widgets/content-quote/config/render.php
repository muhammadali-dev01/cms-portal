<?php
$widgetRenders['content-quote'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'var(--theme-color-surface, #f8fafc)'};border-radius:16px;padding:36px;border-left:5px solid ${s.accentColor||'#0ea5e9'};"><i class="fas fa-quote-left" style="font-size:28px;color:${s.accentColor||'#0ea5e9'};opacity:0.35;margin-bottom:14px;display:block;"></i><p style="font-size:clamp(16px,2vw,22px);font-style:italic;color:var(--theme-color-text, #1e293b);line-height:1.65;margin:0 0 24px;">${s.quote||'Quote here.'}</p><div style="display:flex;align-items:center;gap:12px;">${s.photo&&s.showPhoto!==false?`<img src="${s.photo}" style="width:44px;height:44px;border-radius:50%;object-fit:cover;">`:''}<div>${s.author?`<p style="font-weight:700;margin:0;font-size:15px;">${s.author}</p>`:''} ${s.role?`<p style="color:var(--theme-color-text-muted, #64748b);font-size:13px;margin:0;">${s.role}</p>`:''}</div></div></div>`;
}
JSFN;


