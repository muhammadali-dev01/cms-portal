<?php
$widgetRenders['table'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};overflow-x:auto;"><table style="width:100%;border-collapse:collapse;font-size:14px;${s.bordered?'border:1px solid #e2e8f0;':''}"><thead><tr style="background:#f1f5f9;">${(s.headers||[]).map(h=>`<th style="padding:10px 14px;text-align:left;font-weight:700;color:#475569;${s.bordered?'border:1px solid #e2e8f0;':''}">${h}</th>`).join('')}</tr></thead><tbody>${(s.rows||[]).map((row,ri)=>`<tr style="${s.striped&&ri%2===1?'background:#f8fafc;':''}">${row.map(cell=>`<td style="padding:10px 14px;${s.bordered?'border:1px solid #e2e8f0;':'border-bottom:1px solid #f1f5f9;'}color:#374151;">${cell}</td>`).join('')}</tr>`).join('')}</tbody></table></div>`;
}
JSFN;
