{{--
| Widget: Container | Type: container | Category: Layout | Icon: fa-box
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Layout'][] = ['type'=>'container','label'=>'Container','icon'=>'fa-box']; @endphp
@php
$widgetDefaults['container'] = function($base) {
    return array_merge($base,['maxWidth'=>'1200px','bgColor'=>'transparent']);
};
@endphp
@php
$widgetRenders['container'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="mx-auto px-6 ${cls}" style="${wrapStyle};max-width:${s.maxWidth||'1200px'}">${self.renderChildren(comp)}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['container'] = <<<'JSFN'
(field, w) => `
${field('Max Width','maxWidth','text','1200px')}
`
JSFN;
@endphp
@php $widgetIcons['container'] = 'fa-box'; @endphp
@php $widgetLayouts['container'] = ['supportsChildren'=>true,'allowedChildren'=>[],'layoutControls'=>['flex','grid','spacing']]; @endphp

