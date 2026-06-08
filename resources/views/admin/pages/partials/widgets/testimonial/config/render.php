<?php
$widgetRenders['testimonial'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#f8fafc'};border-radius:12px;padding:24px;"><div style="display:flex;gap:4px;margin-bottom:12px;">${Array(5).fill('').map((_,i)=>`<i class="fas fa-star" style="color:${i<(s.rating||5)?s.accentColor||'#f59e0b':'#e2e8f0'};font-size:15px;"></i>`).join('')}</div><p style="font-style:italic;margin:0 0 16px;color:#475569;line-height:1.65;">&quot;${s.text||'Testimonial text'}&quot;</p><div style="display:flex;align-items:center;gap:12px;"><img src="${s.photo||'https://i.pravatar.cc/80'}" style="width:48px;height:48px;border-radius:50%;object-fit:cover;"><div><p style="font-weight:700;margin:0;">${s.author||'Author'}</p><p style="color:#64748b;font-size:13px;margin:0;">${s.role||'Role'}</p></div></div></div>`;
}
JSFN;
