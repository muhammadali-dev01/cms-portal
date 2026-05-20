{{--
| Widget: Button | Type: button | Category: Basic | Icon: fa-hand-pointer
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Basic'][] = ['type'=>'button','label'=>'Button','icon'=>'fa-hand-pointer']; @endphp
@php
$widgetDefaults['button'] = function($base) {
    return array_merge($base,['text'=>'Click Me','link'=>'#','bgColor'=>'#0ea5e9','textColor'=>'#ffffff','borderRadius'=>8,'size'=>'md','alignment'=>'left']);
};
@endphp
@php
$widgetRenders['button'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const pad=s.size==='sm'?'8px 16px':s.size==='lg'?'14px 32px':'10px 24px';
  const fz=s.size==='sm'?'14px':s.size==='lg'?'18px':'16px';
  const jus=s.alignment==='center'?'center':s.alignment==='right'?'flex-end':'flex-start';
  return `<div ${id} class="${cls}" style="${wrapStyle};display:flex;justify-content:${jus};"><a href="${s.link||'#'}" style="padding:${pad};background:${s.bgColor||'#0ea5e9'};color:${s.textColor||'#fff'};border-radius:${s.borderRadius||8}px;font-size:${fz};font-weight:600;text-decoration:none;display:inline-block;">${s.text||'Button'}</a></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['button'] = <<<'JSFN'
(field, w) => `
${field('Text','text','text','Button text')}
${field('Link URL','link','url','https://')}
${field('Background','bgColor','color')}
${field('Text Color','textColor','color')}
${field('Border Radius','borderRadius','range','0,40,1')}
${field('Size','size','select','<option value="sm">Small</option><option value="md">Medium</option><option value="lg">Large</option>')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
`
JSFN;
@endphp
@php $widgetIcons['button'] = 'fa-hand-pointer'; @endphp

