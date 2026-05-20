{{--
| Widget: Features Grid | Type: features-grid | Category: Features | Icon: fa-th
--}}
@php $widgetCategories['Features'][] = ['type'=>'features-grid','label'=>'Features Grid','icon'=>'fa-th']; @endphp
@php
$widgetDefaults['features-grid'] = function($base) {
    return array_merge($base,['headline'=>'Everything You Need','subtext'=>'Built for modern teams.','columns'=>3,'bgColor'=>'#ffffff','pt'=>80,'pb'=>80,'items'=>[['icon'=>'fa-rocket','title'=>'Fast Deploy','text'=>'Ship in minutes.','color'=>'#0ea5e9'],['icon'=>'fa-shield-alt','title'=>'Secure','text'=>'Enterprise security.','color'=>'#8b5cf6'],['icon'=>'fa-chart-line','title'=>'Analytics','text'=>'Deep insights.','color'=>'#f59e0b'],['icon'=>'fa-users','title'=>'Team Ready','text'=>'Built for collaboration.','color'=>'#22c55e'],['icon'=>'fa-plug','title'=>'Integrations','text'=>'100+ integrations.','color'=>'#ef4444'],['icon'=>'fa-headset','title'=>'24/7 Support','text'=>'Always available.','color'=>'#06b6d4']]]);
};
@endphp
@php
$widgetRenders['features-grid'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};padding:${s.pt||80}px 40px ${s.pb||80}px;"><div style="max-width:1140px;margin:0 auto;"><div style="text-align:center;margin-bottom:56px;"><h2 style="font-size:clamp(28px,4vw,44px);font-weight:900;color:#0f172a;margin:0 0 12px;">${s.headline||'Features'}</h2><p style="font-size:17px;color:#64748b;">${s.subtext||''}</p></div><div style="display:grid;grid-template-columns:repeat(${s.columns||3},1fr);gap:28px;">${(s.items||[]).map(item=>`<div style="padding:28px;border:1px solid #f1f5f9;border-radius:16px;border-top:4px solid ${item.color||'#0ea5e9'};transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 8px 32px rgba(0,0,0,0.09)'" onmouseout="this.style.boxShadow='none'"><div style="width:52px;height:52px;background:${item.color||'#0ea5e9'}18;border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:18px;"><i class="fas ${item.icon||'fa-star'}" style="font-size:22px;color:${item.color||'#0ea5e9'};"></i></div><h3 style="font-size:17px;font-weight:700;color:#0f172a;margin:0 0 8px;">${item.title}</h3><p style="font-size:14px;color:#64748b;margin:0;line-height:1.6;">${item.text}</p></div>`).join('')}</div></div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['features-grid'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Subtext','subtext','text')}
${field('Columns','columns','select','<option value="2">2</option><option value="3">3</option><option value="4">4</option>')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','40,160,4')}
${field('Padding Bottom','pb','range','40,160,4')}
<div class="mb-3 mt-2"><div class="flex justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Feature Items</label><button @click="getSelectedWidget().settings.items.push({icon:'fa-star',title:'Feature',text:'Description',color:'#0ea5e9'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(item,i) in getSelectedWidget().settings.items" :key="i"><div class="border dark:border-gray-700 rounded-lg p-2 mb-2 space-y-1"><input x-model="item.title" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Title"><input x-model="item.text" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Description"><div class="flex gap-2"><input x-model="item.icon" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="fa-rocket"><input type="color" x-model="item.color" @change="pushHistory()" class="w-8 h-7 rounded cursor-pointer"><button @click="getSelectedWidget().settings.items.splice(i,1);pushHistory()" class="text-red-400 text-xs">✕</button></div></div></template></div>
`
JSFN;
@endphp
@php $widgetIcons['features-grid'] = 'fa-th'; @endphp

