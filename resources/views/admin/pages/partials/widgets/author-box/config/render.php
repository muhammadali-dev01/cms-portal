<?php
$widgetRenders['author-box'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#f8fafc'};border-radius:12px;padding:24px;display:flex;gap:20px;align-items:flex-start;"><img src="${s.photo||'https://i.pravatar.cc/100'}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;flex-shrink:0;"><div><h4 style="font-weight:700;margin:0 0 4px;">${s.name||'Author Name'}</h4><p style="color:#64748b;font-size:14px;margin:0;">${s.bio||'Author bio'}</p></div></div>`;
}
JSFN;
