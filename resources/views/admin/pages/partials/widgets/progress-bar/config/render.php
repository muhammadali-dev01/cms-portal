<?php
$widgetRenders['progress-bar'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle}"><div style="display:flex;justify-content:space-between;margin-bottom:6px;"><span style="font-weight:600;">${s.label||'Skill'}</span><span style="color:#64748b;">${s.percentage||75}%</span></div><div style="background:#e2e8f0;border-radius:${s.height||12}px;height:${s.height||12}px;overflow:hidden;"><div style="width:${s.percentage||75}%;height:100%;background:${s.color||'#0ea5e9'};border-radius:${s.height||12}px;${s.striped?'background-image:linear-gradient(45deg,rgba(255,255,255,.15) 25%,transparent 25%,transparent 50%,rgba(255,255,255,.15) 50%,rgba(255,255,255,.15) 75%,transparent 75%,transparent);background-size:1rem 1rem;':''}transition:width 0.6s ease;"></div></div></div>`;
}
JSFN;
