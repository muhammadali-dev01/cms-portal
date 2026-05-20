{{--
| Widget: Video | Type: video | Category: Basic | Icon: fa-video
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Basic'][] = ['type'=>'video','label'=>'Video','icon'=>'fa-video']; @endphp
@php
$widgetDefaults['video'] = function($base) {
    return array_merge($base,['url'=>'https://www.youtube.com/embed/dQw4w9WgXcQ','ratio'=>'16/9','autoplay'=>false,'borderRadius'=>8]);
};
@endphp
@php
$widgetRenders['video'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const pad=s.ratio==='4/3'?'75%':s.ratio==='1/1'?'100%':'56.25%';
  return `<div ${id} class="${cls}" style="${wrapStyle}"><div style="position:relative;padding-bottom:${pad};height:0;overflow:hidden;border-radius:${s.borderRadius||8}px;"><iframe src="${s.url||''}" style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;" allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture" allowfullscreen></iframe></div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['video'] = <<<'JSFN'
(field, w) => `
${field('Embed URL','url','url','YouTube/Vimeo embed URL')}
${field('Aspect Ratio','ratio','select','<option value="16/9">16:9</option><option value="4/3">4:3</option><option value="1/1">1:1</option>')}
${field('Autoplay','autoplay','checkbox')}
`
JSFN;
@endphp
@php $widgetIcons['video'] = 'fa-video'; @endphp

