{{--
| Widget: Divider | Type: divider | Category: Layout | Icon: fa-minus
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Layout'][] = ['type'=>'divider','label'=>'Divider','icon'=>'fa-minus']; @endphp
@php
$widgetDefaults['divider'] = function($base) {
    return array_merge($base,['style'=>'solid','color'=>'#e2e8f0','width'=>100,'thickness'=>1,'alignment'=>'center']);
};
@endphp
@php
$widgetRenders['divider'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const jus=s.alignment==='center'?'center':s.alignment==='right'?'flex-end':'flex-start';
  return `<div ${id} class="flex ${cls}" style="${wrapStyle};justify-content:${jus};"><hr style="border:none;border-top:${s.thickness||1}px ${s.style||'solid'} ${s.color||'#e2e8f0'};width:${s.width||100}%;margin:0;"></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['divider'] = <<<'JSFN'
(field, w) => `
${field('Style','style','select','<option value="solid">Solid</option><option value="dashed">Dashed</option><option value="dotted">Dotted</option>')}
${field('Color','color','color')}
${field('Width (%)','width','range','10,100,5')}
${field('Thickness','thickness','range','1,10,1')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
`
JSFN;
@endphp
@php $widgetIcons['divider'] = 'fa-minus'; @endphp

