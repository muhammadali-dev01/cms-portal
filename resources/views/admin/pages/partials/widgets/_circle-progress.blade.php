{{--
| Widget: Circle Progress | Type: circle-progress | Category: Content | Icon: fa-circle-notch
--}}
@php $widgetCategories['Content'][] = ['type'=>'circle-progress','label'=>'Circle Progress','icon'=>'fa-circle-notch']; @endphp
@php
$widgetDefaults['circle-progress'] = function($base) {
    return array_merge($base,['percentage'=>75,'size'=>120,'strokeWidth'=>10,'color'=>'#0ea5e9','label'=>'75%']);
};
@endphp
@php
$widgetRenders['circle-progress'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const r=(s.size||120)/2-(s.strokeWidth||10);
  const circ=2*Math.PI*r;
  const dash=circ*(s.percentage||75)/100;
  const cx=(s.size||120)/2;
  return `<div ${id} class="flex flex-col items-center ${cls}" style="${wrapStyle}"><svg width="${s.size||120}" height="${s.size||120}" viewBox="0 0 ${s.size||120} ${s.size||120}" style="transform:rotate(-90deg)"><circle cx="${cx}" cy="${cx}" r="${r}" fill="none" stroke="#e2e8f0" stroke-width="${s.strokeWidth||10}"/><circle cx="${cx}" cy="${cx}" r="${r}" fill="none" stroke="${s.color||'#0ea5e9'}" stroke-width="${s.strokeWidth||10}" stroke-dasharray="${dash} ${circ}" stroke-linecap="round"/></svg><p style="font-weight:700;font-size:18px;margin:8px 0 0;">${s.label||s.percentage+'%'}</p></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['circle-progress'] = <<<'JSFN'
(field, w) => `
${field('Percentage','percentage','range','0,100,1')}
${field('Size (px)','size','range','60,300,10')}
${field('Stroke Width','strokeWidth','range','2,30,2')}
${field('Color','color','color')}
${field('Label','label','text','75%')}
`
JSFN;
@endphp
@php $widgetIcons['circle-progress'] = 'fa-circle-notch'; @endphp

