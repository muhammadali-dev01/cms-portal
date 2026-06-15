<?php
$widgetRenders['card-overlay'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};border-radius:16px;overflow:hidden;position:relative;height:${s.height||380}px;cursor:pointer;" onmouseover="this.querySelector('.ov-inner').style.opacity='1';this.querySelector('img').style.transform='scale(1.05)'" onmouseout="this.querySelector('.ov-inner').style.opacity='0';this.querySelector('img').style.transform=''"><img src="${s.imageUrl||'https://picsum.photos/400/500'}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s;"><div class="ov-inner" style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,0.85) 0%,transparent 60%);opacity:0;transition:opacity 0.3s;display:flex;flex-direction:column;justify-content:flex-end;padding:24px;">${s.category?`<span style="font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;margin-bottom:8px;">${s.category}</span>`:''}<h3 style="font-size:18px;font-weight:700;color:#fff;margin:0 0 8px;">${s.title||'Title'}</h3><p style="font-size:13px;color:rgba(255,255,255,0.8);margin:0 0 14px;">${s.text||''}</p><a href="${s.link||'#'}" style="font-size:13px;color:#60a5fa;font-weight:600;text-decoration:none;">View &rarr;</a></div></div>`;
}
JSFN;


