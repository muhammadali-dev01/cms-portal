{{--
| Widget: Image Gallery | Type: gallery-grid | Category: Gallery | Icon: fa-images
--}}
@php $widgetCategories['Gallery'][] = ['type'=>'gallery-grid','label'=>'Image Gallery','icon'=>'fa-images']; @endphp
@php
$widgetDefaults['gallery-grid'] = function($base) {
    return array_merge($base,['images'=>['https://picsum.photos/400/400?random=300','https://picsum.photos/600/400?random=301','https://picsum.photos/400/600?random=302','https://picsum.photos/400/400?random=303','https://picsum.photos/600/400?random=304','https://picsum.photos/400/400?random=305'],'columns'=>3,'gap'=>12,'borderRadius'=>10,'lightbox'=>true]);
};
@endphp
@php
$widgetRenders['gallery-grid'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};columns:${s.columns||3};gap:${s.gap||12}px;">${(s.images||[]).map((img)=>`<div style="break-inside:avoid;margin-bottom:${s.gap||12}px;border-radius:${s.borderRadius||10}px;overflow:hidden;cursor:${s.lightbox?'pointer':'default'};" ${s.lightbox?`onclick="const o=document.createElement('div');o.style.cssText='position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.92);display:flex;align-items:center;justify-content:center;cursor:zoom-out;';const im=document.createElement('img');im.src='${img}';im.style.cssText='max-width:90vw;max-height:90vh;border-radius:8px;';o.appendChild(im);o.onclick=()=>o.remove();document.body.appendChild(o);"`:''} ><img src="${img}" style="width:100%;display:block;transition:transform 0.3s;" onmouseover="this.style.transform='scale(1.04)'" onmouseout="this.style.transform=''"></div>`).join('')}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['gallery-grid'] = <<<'JSFN'
(field, w) => `
${field('Columns','columns','select','<option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option>')}
${field('Gap (px)','gap','range','0,40,2')}
${field('Border Radius','borderRadius','range','0,30,2')}
${field('Lightbox on Click','lightbox','checkbox')}
<div class="mb-2 mt-2"><div class="flex justify-between mb-1"><label class="text-xs font-bold text-gray-500 uppercase">Images</label><button @click="getSelectedWidget().settings.images.push('https://picsum.photos/400/400?random='+Math.floor(Math.random()*999));pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(img,i) in getSelectedWidget().settings.images" :key="i"><div class="flex gap-1 mb-1 items-center"><input x-model="getSelectedWidget().settings.images[i]" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Image URL"><button @click="getSelectedWidget().settings.images.splice(i,1);pushHistory()" class="text-red-400 text-xs flex-shrink-0">✕</button></div></template></div>
`
JSFN;
@endphp
@php $widgetIcons['gallery-grid'] = 'fa-images'; @endphp

