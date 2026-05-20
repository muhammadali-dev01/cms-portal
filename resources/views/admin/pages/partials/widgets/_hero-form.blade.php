{{--
| Widget: Hero + Form | Type: hero-form | Category: Hero | Icon: fa-envelope-open
--}}
@php $widgetCategories['Hero'][] = ['type'=>'hero-form','label'=>'Hero + Form','icon'=>'fa-envelope-open']; @endphp
@php
$widgetDefaults['hero-form'] = function($base) {
    return array_merge($base,['headline'=>'Start Your Free Trial Today','subtext'=>'Join 50,000+ businesses growing with us.','bgColor'=>'#0f172a','textColor'=>'#ffffff','placeholder'=>'Enter your email address','buttonText'=>'Start Free →','buttonBg'=>'#0ea5e9','disclaimer'=>'No credit card required. Cancel anytime.','pt'=>100,'pb'=>100]);
};
@endphp
@php
$widgetRenders['hero-form'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#0f172a'};padding:${s.pt||100}px 40px ${s.pb||100}px;text-align:center;"><div style="max-width:620px;margin:0 auto;"><h1 style="font-size:clamp(32px,5vw,60px);font-weight:900;color:${s.textColor||'#fff'};line-height:1.15;margin:0 0 18px;">${(s.headline||'Headline').replace(/\n/g,'<br>')}</h1><p style="font-size:18px;color:rgba(255,255,255,0.75);margin:0 0 36px;">${s.subtext||''}</p><div style="display:flex;max-width:500px;margin:0 auto 14px;border-radius:12px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,0.2);"><input type="email" placeholder="${s.placeholder||'Enter email'}" style="flex:1;padding:16px 20px;border:none;font-size:16px;outline:none;"><button style="padding:16px 28px;background:${s.buttonBg||'#0ea5e9'};color:#fff;border:none;font-size:16px;font-weight:700;cursor:pointer;white-space:nowrap;">${s.buttonText||'Start Free'}</button></div>${s.disclaimer?`<p style="font-size:13px;color:rgba(255,255,255,0.45);">${s.disclaimer}</p>`:''}</div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['hero-form'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','textarea')}
${field('Subtext','subtext','textarea')}
${field('Email Placeholder','placeholder','text','Enter your email')}
${field('Button Text','buttonText','text','Start Free →')}
${field('Button Color','buttonBg','color')}
${field('Disclaimer','disclaimer','text','No credit card required.')}
${field('BG Color','bgColor','color')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','60,200,4')}
${field('Padding Bottom','pb','range','60,200,4')}
`
JSFN;
@endphp
@php $widgetIcons['hero-form'] = 'fa-envelope-open'; @endphp

