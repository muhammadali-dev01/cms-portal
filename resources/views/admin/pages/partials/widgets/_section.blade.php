{{--
| Widget: Section | Type: section | Category: Layout | Icon: fa-square
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Layout'][] = ['type'=>'section','label'=>'Section','icon'=>'fa-square']; @endphp
@php
$widgetDefaults['section'] = function($base) {
    return array_merge($base,['bgColor'=>'#f8fafc','pt'=>60,'pb'=>60,'bgImage'=>'','bgSize'=>'cover']);
};
@endphp
@php
$widgetRenders['section'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const bg=s.bgImage?`background-image:url(${s.bgImage});background-size:${s.bgSize||'cover'};background-position:center;`:`background:${s.bgColor||'#f8fafc'};`;
  return `<div ${id} class="w-full ${cls}" style="${wrapStyle};${bg}min-height:60px;"><div class="mx-auto max-w-6xl px-6">${self.renderChildren(comp)}</div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['section'] = <<<'JSFN'
(field, w) => `
${field('Background Color','bgColor','color')}
${field('Background Image','bgImage','image')}
${field('BG Size','bgSize','select','<option value="cover">Cover</option><option value="contain">Contain</option><option value="auto">Auto</option>')}
${field('Padding Top','pt','range','0,200,4')}
${field('Padding Bottom','pb','range','0,200,4')}
`
JSFN;
@endphp
@php $widgetIcons['section'] = 'fa-square'; @endphp
@php $widgetLayouts['section'] = ['supportsChildren'=>true,'allowedChildren'=>[],'layoutControls'=>['flex','grid','spacing']]; @endphp

