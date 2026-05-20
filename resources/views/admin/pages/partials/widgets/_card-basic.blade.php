{{--
| Widget: Card Basic | Type: card-basic | Category: Cards | Icon: fa-id-card
--}}
@php $widgetCategories['Cards'][] = ['type'=>'card-basic','label'=>'Card Basic','icon'=>'fa-id-card']; @endphp
@php
$widgetDefaults['card-basic'] = function($base) {
    return array_merge($base,['imageUrl'=>'https://picsum.photos/400/250?random=230','title'=>'Card Title','text'=>'A short description.','btnText'=>'Learn More','btnLink'=>'#','btnBg'=>'#0ea5e9','bgColor'=>'#ffffff','showImage'=>true,'showBtn'=>true,'imgHeight'=>200,'borderRadius'=>16]);
};
@endphp
@php
$widgetRenders['card-basic'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};border-radius:${s.borderRadius||16}px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 16px 40px rgba(0,0,0,0.14)'" onmouseout="this.style.transform='';this.style.boxShadow='0 4px 20px rgba(0,0,0,0.08)'">${s.showImage!==false&&s.imageUrl?`<img src="${s.imageUrl}" style="width:100%;height:${s.imgHeight||200}px;object-fit:cover;">`:''}<div style="padding:24px;"><h3 style="font-size:18px;font-weight:700;color:#0f172a;margin:0 0 8px;">${s.title||'Card Title'}</h3><p style="font-size:14px;color:#64748b;line-height:1.6;margin:0 0 20px;">${s.text||''}</p>${s.showBtn!==false&&s.btnText?`<a href="${s.btnLink||'#'}" style="display:inline-block;padding:9px 22px;background:${s.btnBg||'#0ea5e9'};color:#fff;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;">${s.btnText}</a>`:''}</div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['card-basic'] = <<<'JSFN'
(field, w) => `
${field('Image URL','imageUrl','image')}
${field('Image Height (px)','imgHeight','range','80,400,10')}
${field('Show Image','showImage','checkbox')}
${field('Title','title','text')}
${field('Text','text','textarea')}
${field('Button Text','btnText','text','Learn More')}
${field('Button Link','btnLink','url','#')}
${field('Button Color','btnBg','color')}
${field('Show Button','showBtn','checkbox')}
${field('BG Color','bgColor','color')}
${field('Border Radius','borderRadius','range','0,40,2')}
`
JSFN;
@endphp
@php $widgetIcons['card-basic'] = 'fa-id-card'; @endphp

