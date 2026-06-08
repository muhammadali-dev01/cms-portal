<?php
$widgetRenders['countdown'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const target=new Date(s.targetDate||Date.now()).getTime();
  const diff=Math.max(0,target-Date.now());
  const d=Math.floor(diff/86400000),h=Math.floor((diff%86400000)/3600000),m=Math.floor((diff%3600000)/60000),sec=Math.floor((diff%60000)/1000);
  return `<div ${id} class="flex gap-4 justify-center flex-wrap ${cls}" style="${wrapStyle}">${[{v:d,l:s.labelsDay||'Days'},{v:h,l:s.labelsHour||'Hours'},{v:m,l:s.labelsMin||'Min'},{v:sec,l:s.labelsSec||'Sec'}].map(x=>`<div style="text-align:center;background:${s.bgColor||'#f8fafc'};border-radius:12px;padding:16px 24px;min-width:70px;"><div style="font-size:40px;font-weight:900;color:${s.color||'#0ea5e9'};line-height:1;">${String(x.v).padStart(2,'0')}</div><p style="margin:4px 0 0;font-size:12px;color:#64748b;text-transform:uppercase;">${x.l}</p></div>`).join('')}</div>`;
}
JSFN;
