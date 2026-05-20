{{--
| Widget: Google Maps | Type: google-maps | Category: Media | Icon: fa-map-marker-alt
--}}
@php $widgetCategories['Media'][] = ['type'=>'google-maps','label'=>'Google Maps','icon'=>'fa-map-marker-alt']; @endphp
@php
$widgetDefaults['google-maps'] = function($base) {
    return array_merge($base,['address'=>'New York, NY','height'=>400,'borderRadius'=>8]);
};
@endphp
@php
$widgetRenders['google-maps'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};border-radius:${s.borderRadius||8}px;overflow:hidden;"><iframe width="100%" height="${s.height||400}" frameborder="0" style="border:0;display:block;" src="https://maps.google.com/maps?q=${encodeURIComponent(s.address||'New York')}&output=embed&hl=en" allowfullscreen></iframe></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['google-maps'] = <<<'JSFN'
(field, w) => `
${field('Address','address','text','New York, NY')}
${field('Height (px)','height','range','200,600,20')}
`
JSFN;
@endphp
@php $widgetIcons['google-maps'] = 'fa-map-marker-alt'; @endphp

