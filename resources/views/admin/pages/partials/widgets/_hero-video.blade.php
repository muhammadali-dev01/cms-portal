{{--
| Widget: Hero Video BG | Type: hero-video | Category: Hero | Icon: fa-video
--}}
@php $widgetCategories['Hero'][] = ['type'=>'hero-video','label'=>'Hero Video BG','icon'=>'fa-video']; @endphp
@php
$widgetDefaults['hero-video'] = function($base) {
    return array_merge($base,['headline'=>'Experience the Future','subtext'=>'A cinematic journey.','ctaText'=>'Get Started','ctaLink'=>'#','videoUrl'=>'https://www.w3schools.com/html/mov_bbb.mp4','overlay'=>0.55,'overlayColor'=>'#000000','textColor'=>'#ffffff','pt'=>140,'pb'=>140]);
};
@endphp
@php
$widgetRenders['hero-video'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};position:relative;overflow:hidden;padding:${s.pt||140}px 40px ${s.pb||140}px;text-align:center;"><video autoplay muted loop playsinline style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;" src="${s.videoUrl||''}"></video><div style="position:absolute;inset:0;background:${s.overlayColor||'#000'};opacity:${s.overlay||0.55};z-index:1;"></div><div style="position:relative;z-index:2;max-width:800px;margin:0 auto;"><h1 style="font-size:clamp(36px,6vw,72px);font-weight:900;color:${s.textColor||'#fff'};line-height:1.1;margin:0 0 24px;">${(s.headline||'Headline').replace(/\n/g,'<br>')}</h1><p style="font-size:20px;color:rgba(255,255,255,0.85);margin:0 0 36px;">${s.subtext||''}</p>${s.ctaText?`<a href="${s.ctaLink||'#'}" style="padding:16px 36px;background:#0ea5e9;color:#fff;border-radius:10px;text-decoration:none;font-size:17px;font-weight:700;">${s.ctaText}</a>`:''}</div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['hero-video'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','textarea')}
${field('Subtext','subtext','textarea')}
${field('CTA Text','ctaText','text')}
${field('CTA Link','ctaLink','url','#')}
${field('Video URL (mp4)','videoUrl','url','https://...')}
${field('Overlay Color','overlayColor','color')}
${field('Overlay Opacity','overlay','range','0,1,0.05')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','60,240,4')}
${field('Padding Bottom','pb','range','60,240,4')}
`
JSFN;
@endphp
@php $widgetIcons['hero-video'] = 'fa-video'; @endphp

