{{--
| Widget: Image Carousel | Type: image-carousel | Category: Media | Icon: fa-images
--}}
@php $widgetCategories['Media'][] = ['type'=>'image-carousel','label'=>'Image Carousel','icon'=>'fa-images']; @endphp
@php
$widgetDefaults['image-carousel'] = function($base) {
    return array_merge($base,['images'=>['https://picsum.photos/800/400?random=11','https://picsum.photos/800/400?random=12','https://picsum.photos/800/400?random=13'],'autoplay'=>true,'borderRadius'=>8]);
};
@endphp
@php
$widgetRenders['image-carousel'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};position:relative;overflow:hidden;border-radius:${s.borderRadius||8}px;" id="car_${comp.id}"><div style="display:flex;overflow:hidden;scroll-behavior:smooth;" id="car_track_${comp.id}">${(s.images||[]).map((img)=>`<div style="min-width:100%;"><img src="${img}" style="width:100%;display:block;aspect-ratio:16/7;object-fit:cover;"></div>`).join('')}</div><button onclick="document.getElementById('car_track_${comp.id}').scrollBy(-800,0)" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);background:rgba(0,0,0,0.5);color:#fff;border:none;border-radius:50%;width:36px;height:36px;cursor:pointer;font-size:18px;">&#8249;</button><button onclick="document.getElementById('car_track_${comp.id}').scrollBy(800,0)" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:rgba(0,0,0,0.5);color:#fff;border:none;border-radius:50%;width:36px;height:36px;cursor:pointer;font-size:18px;">&#8250;</button></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['image-carousel'] = <<<'JSFN'
(field, w) => `
<div class="mb-2"><label class="text-xs text-gray-500 block mb-1">Image URLs (one per line)</label><textarea rows="5" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800 resize-none font-mono" :value="getSelectedWidget().settings.images&&getSelectedWidget().settings.images.join('\n')" @change="getSelectedWidget().settings.images=$event.target.value.split('\n').filter(u=>u.trim());pushHistory()"></textarea></div>
${field('Autoplay','autoplay','checkbox')}
`
JSFN;
@endphp
@php $widgetIcons['image-carousel'] = 'fa-images'; @endphp

