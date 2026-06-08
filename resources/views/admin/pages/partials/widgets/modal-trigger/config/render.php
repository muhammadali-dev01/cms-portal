<?php
$widgetRenders['modal-trigger'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const mid=s.modalId||('m_'+comp.id.slice(-6));
  return `<div ${id} class="${cls}" style="${wrapStyle}"><button onclick="document.getElementById('modal_${mid}').style.display='flex'" style="padding:10px 24px;background:${s.triggerBg||'#0ea5e9'};color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer;">${s.triggerText||'Open Modal'}</button><div id="modal_${mid}" style="display:none;position:fixed;inset:0;z-index:9000;align-items:center;justify-content:center;background:rgba(0,0,0,0.5);" onclick="if(event.target===this)this.style.display='none'"><div style="background:#fff;border-radius:16px;padding:32px;max-width:500px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,0.2);position:relative;" onclick="event.stopPropagation()"><button onclick="document.getElementById('modal_${mid}').style.display='none'" style="position:absolute;top:12px;right:16px;background:none;border:none;font-size:22px;cursor:pointer;color:#94a3b8;">&times;</button><h3 style="font-weight:700;font-size:20px;margin:0 0 16px;">${s.modalTitle||'Modal Title'}</h3><div>${s.modalContent||''}</div></div></div></div>`;
}
JSFN;
