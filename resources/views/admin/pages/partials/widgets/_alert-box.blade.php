{{--
| Widget: Alert Box | Type: alert-box | Category: UI Elements | Icon: fa-exclamation-circle
--}}
@php $widgetCategories['UI Elements'][] = ['type'=>'alert-box','label'=>'Alert Box','icon'=>'fa-exclamation-circle']; @endphp
@php
$widgetDefaults['alert-box'] = function($base) {
    return array_merge($base,['type'=>'info','title'=>'Notice','message'=>'This is an informational alert.','dismissible'=>true,'icon'=>true]);
};
@endphp
@php
$widgetRenders['alert-box'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const styles={info:{bg:'#eff6ff',border:'#bfdbfe',text:'#1d4ed8',icon:'fa-info-circle',acc:'#3b82f6'},success:{bg:'#f0fdf4',border:'#bbf7d0',text:'#15803d',icon:'fa-check-circle',acc:'#22c55e'},warning:{bg:'#fffbeb',border:'#fde68a',text:'#b45309',icon:'fa-exclamation-triangle',acc:'#f59e0b'},error:{bg:'#fef2f2',border:'#fecaca',text:'#dc2626',icon:'fa-times-circle',acc:'#ef4444'}};
  const t=s.type||'info',c=styles[t]||styles.info;
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${c.bg};border:1px solid ${c.border};border-left:4px solid ${c.acc};border-radius:8px;padding:12px 16px;display:flex;align-items:flex-start;gap:12px;">${s.icon!==false?`<i class="fas ${c.icon}" style="color:${c.text};margin-top:2px;flex-shrink:0;font-size:16px;"></i>`:''}<div style="flex:1;">${s.title?`<p style="font-weight:700;color:${c.text};margin:0 0 4px;">${s.title}</p>`:''}<p style="color:${c.text};margin:0;font-size:14px;">${s.message||'Alert message'}</p></div>${s.dismissible?`<button onclick="this.closest('[style]').remove()" style="background:none;border:none;cursor:pointer;color:${c.text};opacity:0.6;font-size:18px;line-height:1;padding:0;">&times;</button>`:''}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['alert-box'] = <<<'JSFN'
(field, w) => `
${field('Type','type','select','<option value="info">Info</option><option value="success">Success</option><option value="warning">Warning</option><option value="error">Error</option>')}
${field('Title','title','text','Notice')}
${field('Message','message','textarea')}
${field('Dismissible','dismissible','checkbox')}
${field('Show Icon','icon','checkbox')}
`
JSFN;
@endphp
@php $widgetIcons['alert-box'] = 'fa-exclamation-circle'; @endphp

