{{--
| Widget: Before/After | Type: before-after | Category: Media | Icon: fa-adjust
--}}
@php $widgetCategories['Media'][] = ['type'=>'before-after','label'=>'Before/After','icon'=>'fa-adjust']; @endphp
@php
$widgetDefaults['before-after'] = function($base) {
    return array_merge($base,['beforeUrl'=>'https://picsum.photos/800/400?random=14','afterUrl'=>'https://picsum.photos/800/400?random=15']);
};
@endphp
@php
$widgetRenders['before-after'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};position:relative;overflow:hidden;user-select:none;cursor:ew-resize;" onmousedown="this.dataset.drag='1'" onmouseup="delete this.dataset.drag" onmousemove="if(this.dataset.drag){const r=this.getBoundingClientRect();const pct=Math.max(0,Math.min(100,((event.clientX-r.left)/r.width)*100)).toFixed(1);this.querySelector('.ba-after').style.clipPath='inset(0 0 0 '+pct+'%)';this.querySelector('.ba-handle').style.left=pct+'%'}"><img src="${s.beforeUrl||''}" style="width:100%;display:block;"><div class="ba-after" style="position:absolute;top:0;left:0;right:0;bottom:0;clip-path:inset(0 0 0 50%);"><img src="${s.afterUrl||''}" style="width:100%;display:block;"></div><div class="ba-handle" style="position:absolute;top:0;bottom:0;left:50%;width:4px;background:white;transform:translateX(-50%);"><div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:32px;height:32px;background:white;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.3);">&#x27FA;</div></div><div style="position:absolute;top:12px;left:12px;background:rgba(0,0,0,0.6);color:#fff;padding:4px 10px;border-radius:4px;font-size:12px;">Before</div><div style="position:absolute;top:12px;right:12px;background:rgba(0,0,0,0.6);color:#fff;padding:4px 10px;border-radius:4px;font-size:12px;">After</div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['before-after'] = <<<'JSFN'
(field, w) => `
${field('Before Image','beforeUrl','image')}
${field('After Image','afterUrl','image')}
`
JSFN;
@endphp
@php $widgetIcons['before-after'] = 'fa-adjust'; @endphp

