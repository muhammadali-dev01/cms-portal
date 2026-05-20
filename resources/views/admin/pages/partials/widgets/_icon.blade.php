{{--
| Widget: Icon | Type: icon | Category: Basic | Icon: fa-star
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Basic'][] = ['type'=>'icon','label'=>'Icon','icon'=>'fa-star']; @endphp
@php
$widgetDefaults['icon'] = function($base) {
    return array_merge($base,['iconClass'=>'fas fa-star','size'=>40,'color'=>'#0ea5e9','link'=>'','alignment'=>'center']);
};
@endphp
@php
$widgetRenders['icon'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const jus=s.alignment==='center'?'center':s.alignment==='right'?'flex-end':'flex-start';
  const i=`<i class="${s.iconClass||'fas fa-star'}" style="font-size:${s.size||40}px;color:${s.color||'#0ea5e9'};"></i>`;
  return `<div ${id} class="${cls}" style="${wrapStyle};display:flex;justify-content:${jus};">${s.link?`<a href="${s.link}">${i}</a>`:i}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['icon'] = <<<'JSFN'
(field, w) => `
${field('Icon Class','iconClass','text','fas fa-star')}
${field('Size (px)','size','range','12,120,4')}
${field('Color','color','color')}
${field('Link URL','link','url','https://')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
`
JSFN;
@endphp
@php $widgetIcons['icon'] = 'fa-star'; @endphp

