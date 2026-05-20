{{--
| Widget: Raw HTML | Type: raw-html | Category: Forms | Icon: fa-code
--}}
@php $widgetCategories['Forms'][] = ['type'=>'raw-html','label'=>'Raw HTML','icon'=>'fa-code']; @endphp
@php
$widgetDefaults['raw-html'] = function($base) {
    return array_merge($base,['code'=>'<div style="padding:20px;background:#f0f4f8;border-radius:8px;"><p>Your custom HTML here</p></div>']);
};
@endphp
@php
$widgetRenders['raw-html'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle}">${s.code||''}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['raw-html'] = <<<'JSFN'
(field, w) => `
${field('HTML Code','code','textarea')}
`
JSFN;
@endphp
@php $widgetIcons['raw-html'] = 'fa-code'; @endphp

