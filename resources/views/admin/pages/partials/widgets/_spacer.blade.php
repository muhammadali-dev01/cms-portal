{{--
| Widget: Spacer | Type: spacer | Category: Layout | Icon: fa-arrows-alt-v
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Layout'][] = ['type'=>'spacer','label'=>'Spacer','icon'=>'fa-arrows-alt-v']; @endphp
@php
$widgetDefaults['spacer'] = function($base) {
    return array_merge($base,['height'=>40]);
};
@endphp
@php
$widgetRenders['spacer'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};height:${s.height||40}px;"></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['spacer'] = <<<'JSFN'
(field, w) => `
${field('Height (px)','height','range','0,300,4')}
`
JSFN;
@endphp
@php $widgetIcons['spacer'] = 'fa-arrows-alt-v'; @endphp

