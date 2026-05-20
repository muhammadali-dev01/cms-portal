{{--
| Widget: Hero Centered | Type: hero-centered | Category: Hero | Icon: fa-align-center
--}}
@php $widgetCategories['Hero'][] = ['type'=>'hero-centered','label'=>'Hero Centered','icon'=>'fa-align-center']; @endphp
@php
$widgetDefaults['hero-centered'] = function($base) {
    return array_merge($base,['badge'=>'🚀 New Launch','showBadge'=>true,'headline'=>"The Future of Web Design\nIs Here Today",'subtext'=>'Create stunning websites without writing code.','ctaText'=>'Get Started Free','ctaLink'=>'#','ctaSecondary'=>'See How It Works','bgColor'=>'#ffffff','textColor'=>'#0f172a','ctaBg'=>'#0ea5e9','pt'=>100,'pb'=>100]);
};
@endphp
@php
$widgetRenders['hero-centered'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};padding:${s.pt||100}px 40px ${s.pb||100}px;text-align:center;"><div style="max-width:780px;margin:0 auto;">${s.badge&&s.showBadge?`<span style="display:inline-block;background:#eff6ff;color:#0ea5e9;border:1px solid #bfdbfe;padding:6px 18px;border-radius:999px;font-size:13px;font-weight:600;margin-bottom:24px;">${s.badge}</span>`:''}<h1 style="font-size:clamp(36px,5.5vw,68px);font-weight:900;color:${s.textColor||'#0f172a'};line-height:1.1;margin:0 0 22px;">${(s.headline||'Headline').replace(/\n/g,'<br>')}</h1><p style="font-size:clamp(16px,2vw,20px);color:#64748b;margin:0 0 40px;line-height:1.7;">${s.subtext||''}</p><div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">${s.ctaText?`<a href="${s.ctaLink||'#'}" style="padding:15px 34px;background:${s.ctaBg||'#0ea5e9'};color:#fff;border-radius:10px;text-decoration:none;font-size:17px;font-weight:700;">${s.ctaText}</a>`:''} ${s.ctaSecondary?`<a href="#" style="padding:15px 30px;border:2px solid #e2e8f0;color:#475569;border-radius:10px;text-decoration:none;font-size:17px;font-weight:600;">${s.ctaSecondary}</a>`:''}</div></div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['hero-centered'] = <<<'JSFN'
(field, w) => `
${field('Badge Text','badge','text','🚀 New Launch')}
${field('Show Badge','showBadge','checkbox')}
${field('Headline','headline','textarea')}
${field('Subtext','subtext','textarea')}
${field('CTA Text','ctaText','text')}
${field('CTA Link','ctaLink','url','#')}
${field('Secondary CTA','ctaSecondary','text')}
${field('CTA Color','ctaBg','color')}
${field('BG Color','bgColor','color')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','40,200,4')}
${field('Padding Bottom','pb','range','40,200,4')}
`
JSFN;
@endphp
@php $widgetIcons['hero-centered'] = 'fa-align-center'; @endphp

