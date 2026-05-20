{{--
| Widget: Pricing Table | Type: pricing-table | Category: Content | Icon: fa-table
--}}
@php $widgetCategories['Content'][] = ['type'=>'pricing-table','label'=>'Pricing Table','icon'=>'fa-table']; @endphp
@php
$widgetDefaults['pricing-table'] = function($base) {
    return array_merge($base,['headline'=>'Simple, Transparent Pricing','subtext'=>'No hidden fees. Cancel anytime.','bgColor'=>'#f8fafc','accentColor'=>'#0ea5e9','pt'=>80,'pb'=>80,'plans'=>[['name'=>'Free','price'=>'0','period'=>'/mo','cta'=>'Get Started','highlight'=>false,'features'=>'3 Projects,1GB Storage,Community Support'],['name'=>'Pro','price'=>'29','period'=>'/mo','cta'=>'Start Trial','highlight'=>true,'features'=>'Unlimited Projects,50GB Storage,Priority Support,Analytics'],['name'=>'Enterprise','price'=>'99','period'=>'/mo','cta'=>'Contact Sales','highlight'=>false,'features'=>'Everything in Pro,SSO,99.9% SLA,Dedicated Manager']]]);
};
@endphp
@php
$widgetRenders['pricing-table'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#f8fafc'};padding:${s.pt||80}px 40px ${s.pb||80}px;text-align:center;"><div style="max-width:1060px;margin:0 auto;"><h2 style="font-size:clamp(28px,4vw,44px);font-weight:900;color:#0f172a;margin:0 0 14px;">${s.headline||'Pricing'}</h2><p style="color:#64748b;font-size:17px;margin:0 0 52px;">${s.subtext||''}</p><div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;align-items:stretch;">${(s.plans||[]).map(plan=>`<div style="background:#fff;border-radius:20px;padding:36px 28px;border:${plan.highlight?'2px solid '+(s.accentColor||'#0ea5e9'):'1px solid #f1f5f9'};position:relative;${plan.highlight?'transform:scale(1.04);':''}"> ${plan.highlight?`<div style="position:absolute;top:-14px;left:50%;transform:translateX(-50%);background:${s.accentColor||'#0ea5e9'};color:#fff;padding:5px 18px;border-radius:20px;font-size:12px;font-weight:700;">MOST POPULAR</div>`:''}<h3 style="font-size:17px;font-weight:700;color:#0f172a;margin:0 0 16px;">${plan.name}</h3><div style="font-size:52px;font-weight:900;color:${plan.highlight?s.accentColor||'#0ea5e9':'#0f172a'};line-height:1;">$${plan.price}<span style="font-size:16px;font-weight:400;color:#94a3b8;">${plan.period}</span></div><ul style="list-style:none;padding:0;margin:24px 0;text-align:left;">${(plan.features||'').split(',').map(f=>`<li style="display:flex;align-items:center;gap:8px;padding:6px 0;font-size:14px;color:#475569;border-bottom:1px solid #f1f5f9;"><i class="fas fa-check-circle" style="color:#22c55e;flex-shrink:0;"></i>${f.trim()}</li>`).join('')}</ul><a href="#" style="display:block;padding:12px;background:${plan.highlight?s.accentColor||'#0ea5e9':'transparent'};color:${plan.highlight?'#fff':s.accentColor||'#0ea5e9'};border:2px solid ${s.accentColor||'#0ea5e9'};border-radius:10px;text-decoration:none;font-size:15px;font-weight:700;">${plan.cta}</a></div>`).join('')}</div></div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['pricing-table'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Subtext','subtext','text')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','40,160,4')}
${field('Padding Bottom','pb','range','40,160,4')}
<p class="text-xs text-gray-400 mt-2 p-2 bg-gray-50 dark:bg-gray-800 rounded">Edit plans in source. Features comma-separated.</p>
`
JSFN;
@endphp
@php $widgetIcons['pricing-table'] = 'fa-table'; @endphp

