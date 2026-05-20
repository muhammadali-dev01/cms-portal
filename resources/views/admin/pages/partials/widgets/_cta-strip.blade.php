{{--
| Widget: CTA Strip | Type: cta-strip | Category: CTA | Icon: fa-hand-point-right
--}}
@php $widgetCategories['CTA'][] = ['type'=>'cta-strip','label'=>'CTA Strip','icon'=>'fa-hand-point-right']; @endphp
@php
$widgetDefaults['cta-strip'] = function($base) {
    return array_merge($base,['headline'=>'Ready to Get Started?','subtext'=>'Join 50,000+ businesses growing with us.','ctaText'=>'Start Free Trial','ctaLink'=>'#','ctaSecondary'=>'Talk to Sales','bgColor'=>'#0ea5e9','textColor'=>'#ffffff','pt'=>64,'pb'=>64]);
};
@endphp
@php
$widgetRenders['cta-strip'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#0ea5e9'};padding:${s.pt||64}px 40px ${s.pb||64}px;text-align:center;"><div style="max-width:700px;margin:0 auto;"><h2 style="font-size:clamp(26px,4vw,42px);font-weight:900;color:${s.textColor||'#fff'};margin:0 0 14px;">${s.headline||'Ready?'}</h2><p style="font-size:17px;color:rgba(255,255,255,0.85);margin:0 0 32px;">${s.subtext||''}</p><div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">${s.ctaText?`<a href="${s.ctaLink||'#'}" style="padding:14px 34px;background:#fff;color:${s.bgColor||'#0ea5e9'};border-radius:10px;text-decoration:none;font-size:16px;font-weight:800;">${s.ctaText}</a>`:''} ${s.ctaSecondary?`<a href="#" style="padding:14px 30px;border:2px solid rgba(255,255,255,0.45);color:#fff;border-radius:10px;text-decoration:none;font-size:16px;font-weight:600;">${s.ctaSecondary}</a>`:''}</div></div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['cta-strip'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Subtext','subtext','text')}
${field('CTA Text','ctaText','text','Start Free Trial')}
${field('CTA Link','ctaLink','url','#')}
${field('Secondary CTA','ctaSecondary','text')}
${field('BG Color','bgColor','color')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','32,160,4')}
${field('Padding Bottom','pb','range','32,160,4')}
`
JSFN;
@endphp
@php $widgetIcons['cta-strip'] = 'fa-hand-point-right'; @endphp

