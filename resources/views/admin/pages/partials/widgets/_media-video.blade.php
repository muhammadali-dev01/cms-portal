{{--
| Widget: Video Embed | Type: media-video | Category: Media | Icon: fa-play-circle
--}}
@php $widgetCategories['Media'][] = ['type'=>'media-video','label'=>'Video Embed','icon'=>'fa-play-circle']; @endphp
@php
$widgetDefaults['media-video'] = function($base) {
    return array_merge($base,['url'=>'https://www.youtube.com/embed/dQw4w9WgXcQ','ratio'=>'16/9','autoplay'=>false,'muted'=>true,'borderRadius'=>12]);
};
@endphp
@php
$widgetRenders['media-video'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const pad=s.ratio==='4/3'?'75%':s.ratio==='1/1'?'100%':'56.25%';
  return `<div ${id} class="${cls}" style="${wrapStyle};border-radius:${s.borderRadius||12}px;overflow:hidden;"><div style="position:relative;padding-bottom:${pad};height:0;overflow:hidden;"><iframe src="${s.url||''}${s.autoplay?'?autoplay=1':''}${s.muted?'&mute=1':''}" style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;" allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture" allowfullscreen></iframe></div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['media-video'] = <<<'JSFN'
(field, w) => `
${field('Embed URL','url','url','YouTube/Vimeo embed URL')}
${field('Aspect Ratio','ratio','select','<option value="16/9">16:9</option><option value="4/3">4:3</option><option value="1/1">1:1</option>')}
${field('Autoplay','autoplay','checkbox')}
${field('Muted','muted','checkbox')}
${field('Border Radius','borderRadius','range','0,40,2')}
`
JSFN;
@endphp
@php $widgetIcons['media-video'] = 'fa-play-circle'; @endphp

