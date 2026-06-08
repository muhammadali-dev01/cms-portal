<?php
$widgetRenders['custom-field'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};padding:12px;background:#f8fafc;border-radius:8px;display:flex;gap:8px;"><span style="font-weight:600;color:#64748b;">${s.fieldKey||'Key'}:</span><span>${s.fieldValue||'Value'}</span></div>`;
}
JSFN;
