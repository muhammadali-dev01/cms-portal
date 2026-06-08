<?php
$widgetRenders['testimonials-grid'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const itemsHtml = (s.items||[]).map(item => `
    <div data-testimonial-card style="background:#fff;border-radius:16px;padding:28px;box-shadow:0 2px 12px rgba(0,0,0,0.06);text-align:left;transition:all 0.3s ease;">
      <div style="display:flex;gap:3px;margin-bottom:14px;">
        ${Array(5).fill('').map((_,i) => `
          <i class="fas fa-star" style="font-size:13px;color:${i<(item.rating||5)?'#f59e0b':'#e2e8f0'};"></i>
        `).join('')}
      </div>
      <p style="font-size:15px;color:#374151;line-height:1.65;margin:0 0 20px;">&quot;${item.quote}&quot;</p>
      <div style="display:flex;align-items:center;gap:10px;">
        <img src="${item.photo||'https://i.pravatar.cc/80'}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
        <div>
          <p style="font-weight:700;font-size:14px;margin:0;">${item.author}</p>
          <p style="font-size:12px;color:#94a3b8;margin:0;">${item.role}</p>
        </div>
      </div>
    </div>
  `).join('');

  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#f8fafc'};padding:${s.pt||80}px 40px ${s.pb||80}px;" data-testimonials-grid-widget="true">
    <div style="max-width:1140px;margin:0 auto;text-align:center;">
      <h2 style="font-size:clamp(28px,4vw,44px);font-weight:900;color:#0f172a;margin:0 0 12px;">
        ${s.headline||'Testimonials'}
      </h2>
      <p style="color:#64748b;font-size:17px;margin:0 0 52px;">
        ${s.subtext||''}
      </p>
      <div style="display:grid;grid-template-columns:repeat(${s.columns||3},1fr);gap:24px;">
        ${itemsHtml}
      </div>
    </div>
  </section>`;
}
JSFN;
