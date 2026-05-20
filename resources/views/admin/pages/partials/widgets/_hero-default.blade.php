{{--
| Widget: Hero Default | Type: hero-default | Category: Hero | Icon: fa-flag
--}}
@php $widgetCategories['Hero'][] = ['type'=>'hero-default','label'=>'Hero Default','icon'=>'fa-flag']; @endphp
@php
$widgetDefaults['hero-default'] = function($base) {
    return array_merge($base,['headline'=>'Build Something Amazing Today','subtext'=>'A powerful platform for creators.','ctaText'=>'Get Started Free','ctaLink'=>'#','ctaSecondary'=>'Learn More','bgColor'=>'#0f172a','textColor'=>'#ffffff','ctaBg'=>'#0ea5e9','bgImage'=>'https://picsum.photos/1600/800?random=200','overlay'=>0.6,'textAlign'=>'center','pt'=>120,'pb'=>120]);
};
@endphp
@php
$widgetRenders['hero-default'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const bg=s.bgImage?`background-image:url(${s.bgImage});background-size:cover;background-position:center;`:`background:${s.bgColor||'#0f172a'};`;
  return `<section ${id} class="${cls}" style="${wrapStyle};${bg}position:relative;overflow:hidden;padding:${s.pt||120}px 40px ${s.pb||120}px;text-align:${s.textAlign||'center'};">${s.bgImage?`<div style="position:absolute;inset:0;background:${s.bgColor||'#0f172a'};opacity:${s.overlay||0.6};"></div>`:''}<div style="position:relative;z-index:1;max-width:860px;margin:0 auto;"><h1 style="font-size:clamp(36px,6vw,72px);font-weight:900;color:${s.textColor||'#fff'};line-height:1.1;margin:0 0 24px;">${(s.headline||'Headline').replace(/\n/g,'<br>')}</h1><p style="font-size:clamp(16px,2.5vw,22px);color:rgba(255,255,255,0.8);margin:0 0 40px;line-height:1.6;">${s.subtext||''}</p><div style="display:flex;gap:16px;justify-content:${s.textAlign==='left'?'flex-start':'center'};flex-wrap:wrap;">${s.ctaText?`<a href="${s.ctaLink||'#'}" style="padding:16px 36px;background:${s.ctaBg||'#0ea5e9'};color:#fff;border-radius:10px;text-decoration:none;font-size:17px;font-weight:700;">${s.ctaText}</a>`:''} ${s.ctaSecondary?`<a href="#" style="padding:16px 32px;border:2px solid rgba(255,255,255,0.4);color:#fff;border-radius:10px;text-decoration:none;font-size:17px;font-weight:600;">${s.ctaSecondary}</a>`:''}</div></div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['hero-default'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','textarea')}
${field('Subtext','subtext','textarea')}
${field('CTA Text','ctaText','text','Get Started')}
${field('CTA Link','ctaLink','url','#')}
${field('Secondary CTA','ctaSecondary','text','Learn More')}
${field('CTA Button Color','ctaBg','color')}
${field('Text Alignment','textAlign','select','<option value="center">Center</option><option value="left">Left</option>')}
${field('Text Color','textColor','color')}
${field('BG Color / Overlay','bgColor','color')}
${field('Background Image','bgImage','image')}
${field('Overlay Opacity','overlay','range','0,1,0.05')}
${field('Padding Top','pt','range','40,200,4')}
${field('Padding Bottom','pb','range','40,200,4')}
`
JSFN;
@endphp
@php $widgetIcons['hero-default'] = 'fa-flag'; @endphp

