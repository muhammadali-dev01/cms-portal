{{--
| Widget: Pricing Card | Type: pricing | Category: Content | Icon: fa-tag
--}}
@php $widgetCategories['Content'][] = ['type'=>'pricing','label'=>'Pricing Card','icon'=>'fa-tag']; @endphp
@php
$widgetDefaults['pricing'] = function($base) {
    return array_merge($base,['title'=>'Pro Plan','price'=>'29','currency'=>'$','period'=>'/month','features'=>['10 Projects','50GB Storage','Priority Support'],'buttonText'=>'Get Started','highlighted'=>false,'accentColor'=>'#0ea5e9']);
};
@endphp
@php
$widgetRenders['pricing'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.highlighted?s.accentColor||'#0ea5e9':'#fff'};border-radius:20px;padding:36px 28px;box-shadow:0 4px 20px rgba(0,0,0,0.08);${s.highlighted?'transform:scale(1.03);':''}"><h3 style="font-size:16px;font-weight:700;color:${s.highlighted?'rgba(255,255,255,0.85)':'#64748b'};margin:0 0 16px;">${s.title||'Plan'}</h3><div style="font-size:52px;font-weight:900;color:${s.highlighted?'#fff':'#0f172a'};line-height:1;">${s.currency||'$'}${s.price||'0'}<span style="font-size:16px;font-weight:400;color:${s.highlighted?'rgba(255,255,255,0.7)':'#94a3b8'};">${s.period||'/mo'}</span></div><ul style="list-style:none;padding:0;margin:24px 0;">${(s.features||[]).map(f=>`<li style="display:flex;align-items:center;gap:10px;padding:7px 0;font-size:14px;color:${s.highlighted?'rgba(255,255,255,0.9)':'#475569'};border-bottom:1px solid ${s.highlighted?'rgba(255,255,255,0.12)':'#f1f5f9'};"><i class="fas fa-check-circle" style="color:${s.highlighted?'#fff':'#22c55e'};"></i>${f}</li>`).join('')}</ul><a href="#" style="display:block;text-align:center;padding:13px;background:${s.highlighted?'rgba(255,255,255,0.2)':'#0ea5e9'};color:#fff;border-radius:10px;text-decoration:none;font-size:15px;font-weight:700;">${s.buttonText||'Get Started'}</a></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['pricing'] = <<<'JSFN'
(field, w) => `
${field('Plan Title','title','text','Pro Plan')}
${field('Currency','currency','text','$')}
${field('Price','price','text','29')}
${field('Period','period','text','/month')}
${field('Button Text','buttonText','text','Get Started')}
${field('Featured','highlighted','checkbox')}
${field('Accent Color','accentColor','color')}
<div class="mb-3 mt-2"><div class="flex justify-between mb-1"><label class="text-xs font-bold text-gray-500 uppercase">Features</label><button @click="getSelectedWidget().settings.features.push('New feature');pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(f,i) in getSelectedWidget().settings.features" :key="i"><div class="flex gap-1 mb-1"><input x-model="getSelectedWidget().settings.features[i]" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800"><button @click="getSelectedWidget().settings.features.splice(i,1);pushHistory()" class="text-red-400 text-xs">✕</button></div></template></div>
`
JSFN;
@endphp
@php $widgetIcons['pricing'] = 'fa-tag'; @endphp

