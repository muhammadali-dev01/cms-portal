<?php
$widgetRenders['logo-cloud'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};padding:${s.pt||56}px 40px ${s.pb||56}px;text-align:center;">${s.headline?`<p style="font-size:12px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:#94a3b8;margin:0 0 28px;">${s.headline}</p>`:''}<div style="display:flex;gap:40px;align-items:center;justify-content:center;flex-wrap:wrap;">${(s.logos||[]).map(logo=>`<div style="font-size:20px;font-weight:900;color:${s.textColor||'#cbd5e1'};letter-spacing:-1px;transition:color 0.2s;cursor:default;" onmouseover="this.style.color='#64748b'" onmouseout="this.style.color='${s.textColor||'#cbd5e1'}'"> ${logo}</div>`).join('')}</div></section>`;
}
JSFN;
