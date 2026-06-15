<?php
$widgetRenders['content-faq'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'var(--theme-color-surface, #fff)'};padding:${s.pt||80}px 40px ${s.pb||80}px;"><div style="max-width:720px;margin:0 auto;text-align:center;"><h2 style="font-size:clamp(28px,4vw,44px);font-weight:900;color:var(--theme-color-text, #0f172a);margin:0 0 12px;">${s.headline||'FAQ'}</h2><p style="color:var(--theme-color-text-muted, #64748b);font-size:16px;margin:0 0 48px;">${s.subtext||''}</p><div style="text-align:left;">${(s.items||[]).map((item,i)=>`<div style="border-bottom:1px solid #f1f5f9;"><button onclick="const c=this.nextElementSibling;c.style.display=c.style.display==='block'?'none':'block';this.querySelector('i').style.transform=c.style.display==='block'?'rotate(45deg)':''" style="width:100%;text-align:left;padding:18px 0;background:none;border:none;font-size:16px;font-weight:600;color:var(--theme-color-text, #0f172a);cursor:pointer;display:flex;justify-content:space-between;align-items:center;">${item.q} <i class="fas fa-plus" style="color:${s.accentColor||'#0ea5e9'};font-size:14px;transition:transform 0.2s;"></i></button><div style="display:${i===0?'block':'none'};padding-bottom:18px;font-size:15px;color:var(--theme-color-text-muted, #64748b);line-height:1.7;">${item.a}</div></div>`).join('')}</div></div></section>`;
}
JSFN;


