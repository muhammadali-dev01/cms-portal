{{--
| Widget: Heading | Type: heading | Category: Basic | Icon: fa-heading
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Basic'][] = ['type'=>'heading','label'=>'Heading','icon'=>'fa-heading']; @endphp
@php
$widgetDefaults['heading'] = function($base) {
    return array_merge($base,['text'=>'Your Heading Here','tag'=>'h2','alignment'=>'left','color'=>'#1e293b','fontSize'=>36,'fontWeight'=>'700']);
};
@endphp
@php
$widgetRenders['heading'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const tag=s.tag||'h2';
  return `<${tag} ${id} class="w-full ${cls}" style="${wrapStyle};text-align:${s.alignment||'left'};color:${s.color||'#1e293b'};font-size:${s.fontSize||36}px;font-weight:${s.fontWeight||700};">${s.text||'Heading'}</${tag}>`;
}
JSFN;
@endphp
@php
$widgetPanels['heading'] = <<<'JSFN'
(field, w) => `
${field('Text','text','text','Heading text')}
${field('Tag','tag','select','<option value="h1">H1</option><option value="h2">H2</option><option value="h3">H3</option><option value="h4">H4</option><option value="h5">H5</option><option value="h6">H6</option>')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
${field('Color','color','color')}
${field('Font Size','fontSize','range','12,96,1')}
${field('Font Weight','fontWeight','select','<option value="400">Normal</option><option value="600">Semi-Bold</option><option value="700">Bold</option><option value="900">Black</option>')}
`
JSFN;
@endphp
@php $widgetIcons['heading'] = 'fa-heading'; @endphp

