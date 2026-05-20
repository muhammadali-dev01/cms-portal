{{--
| Widget: Counter | Type: counter | Category: Content | Icon: fa-sort-numeric-up
--}}
@php $widgetCategories['Content'][] = ['type'=>'counter','label'=>'Counter','icon'=>'fa-sort-numeric-up']; @endphp
@php
$widgetDefaults['counter'] = function($base) {
    return array_merge($base,['start'=>0,'end'=>100,'prefix'=>'','suffix'=>'+','label'=>'Happy Clients','color'=>'#0ea5e9','fontSize'=>48]);
};
@endphp
@php
$widgetRenders['counter'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="text-center ${cls}" style="${wrapStyle}"><div style="font-size:${s.fontSize||48}px;font-weight:900;color:${s.color||'#0ea5e9'};">${s.prefix||''}${s.end||100}${s.suffix||'+'}</div><p style="margin:4px 0 0;color:#64748b;">${s.label||'Counter'}</p></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['counter'] = <<<'JSFN'
(field, w) => `
${field('End Number','end','number','min=0')}
${field('Prefix','prefix','text','e.g. $')}
${field('Suffix','suffix','text','e.g. +')}
${field('Label','label','text','Happy Clients')}
${field('Color','color','color')}
${field('Font Size','fontSize','range','20,80,2')}
`
JSFN;
@endphp
@php $widgetIcons['counter'] = 'fa-sort-numeric-up'; @endphp

