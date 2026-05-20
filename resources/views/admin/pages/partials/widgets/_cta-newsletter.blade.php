{{--
| Widget: Newsletter CTA | Type: cta-newsletter | Category: CTA | Icon: fa-at
--}}
@php $widgetCategories['CTA'][] = ['type'=>'cta-newsletter','label'=>'Newsletter CTA','icon'=>'fa-at']; @endphp
@php
$widgetDefaults['cta-newsletter'] = function($base) {
    return array_merge($base,['headline'=>'Stay in the Loop','subtext'=>'Get updates delivered to your inbox.','placeholder'=>'Enter your email','buttonText'=>'Subscribe →','buttonBg'=>'#0ea5e9','disclaimer'=>'No spam. Unsubscribe anytime.','bgColor'=>'#f8fafc','pt'=>72,'pb'=>72]);
};
@endphp
@php
$widgetRenders['cta-newsletter'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#f8fafc'};padding:${s.pt||72}px 40px ${s.pb||72}px;text-align:center;"><div style="max-width:540px;margin:0 auto;"><h2 style="font-size:clamp(24px,4vw,38px);font-weight:900;color:#0f172a;margin:0 0 10px;">${s.headline||'Subscribe'}</h2><p style="color:#64748b;font-size:16px;margin:0 0 28px;">${s.subtext||''}</p><div style="display:flex;max-width:440px;margin:0 auto;border-radius:12px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,0.1);"><input type="email" placeholder="${s.placeholder||'Enter email'}" style="flex:1;padding:14px 18px;border:1px solid #e2e8f0;border-right:none;border-radius:12px 0 0 12px;font-size:15px;outline:none;background:#fff;"><button style="padding:14px 24px;background:${s.buttonBg||'#0ea5e9'};color:#fff;border:none;font-size:15px;font-weight:700;cursor:pointer;white-space:nowrap;">${s.buttonText||'Subscribe'}</button></div>${s.disclaimer?`<p style="font-size:12px;color:#94a3b8;margin:14px 0 0;">${s.disclaimer}</p>`:''}</div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['cta-newsletter'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Subtext','subtext','text')}
${field('Placeholder','placeholder','text','Enter email')}
${field('Button Text','buttonText','text','Subscribe')}
${field('Button Color','buttonBg','color')}
${field('Disclaimer','disclaimer','text')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','32,160,4')}
${field('Padding Bottom','pb','range','32,160,4')}
`
JSFN;
@endphp
@php $widgetIcons['cta-newsletter'] = 'fa-at'; @endphp

