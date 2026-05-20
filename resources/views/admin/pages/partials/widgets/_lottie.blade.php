{{--
| Widget: Lottie Animation | Type: lottie | Category: Media | Icon: fa-film
--}}
@php $widgetCategories['Media'][] = ['type'=>'lottie','label'=>'Lottie Animation','icon'=>'fa-film']; @endphp
@php
$widgetDefaults['lottie'] = function($base) {
    return array_merge($base,['url'=>'','loop'=>true,'autoplay'=>true,'height'=>300]);
};
@endphp
@php
$widgetRenders['lottie'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};height:${s.height||300}px;display:flex;align-items:center;justify-content:center;background:#f8fafc;border-radius:8px;">${s.url?`<div style="width:100%;height:100%;text-align:center;padding:20px;"><i class="fas fa-film" style="font-size:40px;color:#94a3b8;margin-bottom:8px;display:block;"></i><p style="color:#64748b;font-size:13px;">Lottie: ${s.url}</p></div>`:'<p style="color:#94a3b8;font-size:13px;">Add a Lottie JSON URL in settings</p>'}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['lottie'] = <<<'JSFN'
(field, w) => `
${field('Lottie JSON URL','url','url','https://...')}
${field('Height (px)','height','range','100,600,20')}
${field('Loop','loop','checkbox')}
${field('Autoplay','autoplay','checkbox')}
`
JSFN;
@endphp
@php $widgetIcons['lottie'] = 'fa-film'; @endphp

