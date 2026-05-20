{{--
| Widget: Subscribe Form | Type: subscribe-form | Category: Forms | Icon: fa-bell
--}}
@php $widgetCategories['Forms'][] = ['type'=>'subscribe-form','label'=>'Subscribe Form','icon'=>'fa-bell']; @endphp
@php
$widgetDefaults['subscribe-form'] = function($base) {
    return array_merge($base,['placeholder'=>'Enter your email','buttonText'=>'Subscribe','buttonBg'=>'#0ea5e9']);
};
@endphp
@php
$widgetRenders['subscribe-form'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};display:flex;gap:0;max-width:480px;border-radius:10px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.08);"><input type="email" placeholder="${s.placeholder||'Enter your email'}" style="flex:1;padding:13px 16px;border:1px solid #e2e8f0;border-right:none;font-size:15px;outline:none;"><button style="padding:13px 24px;background:${s.buttonBg||'#0ea5e9'};color:#fff;border:none;font-size:15px;font-weight:700;cursor:pointer;white-space:nowrap;">${s.buttonText||'Subscribe'}</button></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['subscribe-form'] = <<<'JSFN'
(field, w) => `
${field('Placeholder','placeholder','text','Enter email')}
${field('Button Text','buttonText','text','Subscribe')}
${field('Button Color','buttonBg','color')}
`
JSFN;
@endphp
@php $widgetIcons['subscribe-form'] = 'fa-bell'; @endphp

