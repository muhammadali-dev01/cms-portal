<?php
$widgetRenders['card-testimonial'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'var(--theme-color-surface, #fff)'};border-radius:16px;padding:28px;box-shadow:0 4px 20px rgba(0,0,0,0.07);"><div style="display:flex;gap:3px;margin-bottom:14px;">${Array(5).fill('').map((_,i)=>`<i class="fas fa-star" style="font-size:14px;color:${i<(s.rating||5)?s.accentColor||'#f59e0b':'#e2e8f0'};"></i>`).join('')}</div><p style="font-size:15px;color:#374151;line-height:1.65;margin:0 0 20px;">&quot;${s.quote||'Testimonial text.'}&quot;</p><div style="display:flex;align-items:center;gap:10px;"><img src="${s.photo||'https://i.pravatar.cc/80'}" style="width:44px;height:44px;border-radius:50%;object-fit:cover;"><div><p style="font-weight:700;font-size:14px;margin:0;color:var(--theme-color-text, #0f172a);">${s.author||'Author'}</p><p style="font-size:12px;color:#94a3b8;margin:0;">${s.role||'Role'}</p></div></div></div>`;
}
JSFN;


