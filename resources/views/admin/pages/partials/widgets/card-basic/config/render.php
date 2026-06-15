<?php
$widgetRenders['card-basic'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'var(--theme-color-surface, #fff)'};border-radius:${s.borderRadius ? s.borderRadius + 'px' : 'var(--theme-card-radius, 16px)'};overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 16px 40px rgba(0,0,0,0.14)'" onmouseout="this.style.transform='';this.style.boxShadow='0 4px 20px rgba(0,0,0,0.08)'">${s.showImage!==false&&s.imageUrl?`<img src="${s.imageUrl}" style="width:100%;height:${s.imgHeight||200}px;object-fit:cover;">`:''}<div style="padding:24px;"><h3 style="font-size:18px;font-weight:700;color:var(--theme-color-text, #0f172a);margin:0 0 8px;">${s.title||'Card Title'}</h3><p style="font-size:14px;color:var(--theme-color-text-muted, #64748b);line-height:1.6;margin:0 0 20px;">${s.text||''}</p>${s.showBtn!==false&&s.btnText?`<a href="${s.btnLink||'#'}" style="display:inline-block;padding:9px 22px;background:${s.btnBg||'var(--theme-color-primary, #0ea5e9)'};color:#fff;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;">${s.btnText}</a>`:''}</div></div>`;
}
JSFN;




