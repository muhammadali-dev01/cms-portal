{{--
| Widget: Image | Type: image | Category: Basic | Icon: fa-image
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Basic'][] = ['type'=>'image','label'=>'Image','icon'=>'fa-image']; @endphp
@php
$widgetDefaults['image'] = function($base) {
    return array_merge($base,['url'=>'https://picsum.photos/800/400?random=10','alt'=>'Image','width'=>100,'alignment'=>'center','link'=>'','borderRadius'=>0]);
};
@endphp
@php
$widgetRenders['image'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const jus=s.alignment==='center'?'center':s.alignment==='right'?'flex-end':'flex-start';
  const img=`<img src="${s.url||'https://picsum.photos/800/400'}" alt="${s.alt||''}" style="width:${s.width||100}%;max-width:100%;border-radius:${s.borderRadius||0}px;">`;
  return `<div ${id} class="${cls}" style="${wrapStyle};display:flex;justify-content:${jus};">${s.link?`<a href="${s.link}">${img}</a>`:img}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['image'] = <<<'JSFN'
(field, w) => `
${field('Image URL','url','image')}
${field('Alt Text','alt','text','Description')}
${field('Width %','width','range','10,100,5')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
${field('Link URL','link','url','https://')}
`
JSFN;
@endphp
@php $widgetIcons['image'] = 'fa-image'; @endphp

