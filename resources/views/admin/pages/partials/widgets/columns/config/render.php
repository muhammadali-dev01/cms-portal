<?php
$widgetRenders['columns'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const count=parseInt(s.columnCount)||2;
  const cols=Array.from({length:count},(_,i)=>(s.columns&&s.columns[i])?s.columns[i]:(s.columns? s.columns[i]=[] : []));
  return `<div ${id} class="flex flex-wrap ${cls}" style="${wrapStyle};gap:${s.gap||20}px;color:var(--theme-color-text, #1e293b);">${cols.slice(0,count).map((col,i)=>`<div class="col-dropzone flex-1 min-w-0" data-col="${comp.id}-${i}" style="min-height:60px;">${self.renderCanvasList(col, `columns:${comp.id}:${i}`)}</div>`).join('')}</div>`;
}
JSFN;
