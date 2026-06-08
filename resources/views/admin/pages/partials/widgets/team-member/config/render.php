<?php
$widgetRenders['team-member'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="text-center ${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};border-radius:16px;padding:28px;box-shadow:0 2px 12px rgba(0,0,0,0.07);"><img src="${s.photo||'https://i.pravatar.cc/200'}" style="width:90px;height:90px;border-radius:50%;object-fit:cover;margin:0 auto 14px;border:4px solid ${s.accentColor||'#0ea5e9'}22;"><h4 style="font-weight:700;font-size:18px;margin:0 0 4px;">${s.name||'Name'}</h4><p style="color:${s.accentColor||'#0ea5e9'};font-size:13px;font-weight:600;margin:0 0 10px;">${s.role||'Role'}</p><p style="color:#64748b;font-size:13px;line-height:1.55;">${s.bio||'Bio'}</p></div>`;
}
JSFN;
