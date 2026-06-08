<?php
$widgetRenders['lottie'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};height:${s.height||300}px;display:flex;align-items:center;justify-content:center;background:#f8fafc;border-radius:8px;">${s.url?`<div style="width:100%;height:100%;text-align:center;padding:20px;"><i class="fas fa-film" style="font-size:40px;color:#94a3b8;margin-bottom:8px;display:block;"></i><p style="color:#64748b;font-size:13px;">Lottie: ${s.url}</p></div>`:'<p style="color:#94a3b8;font-size:13px;">Add a Lottie JSON URL in settings</p>'}</div>`;
}
JSFN;
