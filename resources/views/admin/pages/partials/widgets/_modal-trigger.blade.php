{{--
| Widget: Modal Trigger | Type: modal-trigger | Category: UI Elements | Icon: fa-window-restore
--}}
@php $widgetCategories['UI Elements'][] = ['type'=>'modal-trigger','label'=>'Modal Trigger','icon'=>'fa-window-restore']; @endphp
@php
$widgetDefaults['modal-trigger'] = function($base) {
    return array_merge($base,['triggerText'=>'Open Modal','triggerBg'=>'#0ea5e9','modalTitle'=>'Modal Title','modalContent'=>'<p>Modal content goes here.</p>','modalId'=>'m_'.substr(md5(uniqid()),0,6)]);
};
@endphp
@php
$widgetRenders['modal-trigger'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const mid=s.modalId||('m_'+comp.id.slice(-6));
  return `<div ${id} class="${cls}" style="${wrapStyle}"><button onclick="document.getElementById('modal_${mid}').style.display='flex'" style="padding:10px 24px;background:${s.triggerBg||'#0ea5e9'};color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer;">${s.triggerText||'Open Modal'}</button><div id="modal_${mid}" style="display:none;position:fixed;inset:0;z-index:9000;align-items:center;justify-content:center;background:rgba(0,0,0,0.5);" onclick="if(event.target===this)this.style.display='none'"><div style="background:#fff;border-radius:16px;padding:32px;max-width:500px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,0.2);position:relative;" onclick="event.stopPropagation()"><button onclick="document.getElementById('modal_${mid}').style.display='none'" style="position:absolute;top:12px;right:16px;background:none;border:none;font-size:22px;cursor:pointer;color:#94a3b8;">&times;</button><h3 style="font-weight:700;font-size:20px;margin:0 0 16px;">${s.modalTitle||'Modal Title'}</h3><div>${s.modalContent||''}</div></div></div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['modal-trigger'] = <<<'JSFN'
(field, w) => `
${field('Trigger Button Text','triggerText','text','Open Modal')}
${field('Button Color','triggerBg','color')}
${field('Modal Title','modalTitle','text','Modal Title')}
<div class="mb-2"><label class="text-xs text-gray-500 block mb-1">Modal Content (HTML)</label><textarea x-model="getSelectedWidget().settings.modalContent" @change="pushHistory();markDirty()" rows="4" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800 font-mono resize-none"></textarea></div>
`
JSFN;
@endphp
@php $widgetIcons['modal-trigger'] = 'fa-window-restore'; @endphp

