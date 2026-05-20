{{--
| Widget: Stats Row | Type: features-stats | Category: Features | Icon: fa-chart-bar
--}}
@php $widgetCategories['Features'][] = ['type'=>'features-stats','label'=>'Stats Row','icon'=>'fa-chart-bar']; @endphp
@php
$widgetDefaults['features-stats'] = function($base) {
    return array_merge($base,['headline'=>'Trusted by Teams Worldwide','bgColor'=>'#0ea5e9','textColor'=>'#ffffff','pt'=>70,'pb'=>70,'stats'=>[['value'=>'50K+','label'=>'Active Users'],['value'=>'98%','label'=>'Uptime SLA'],['value'=>'4.9★','label'=>'Average Rating'],['value'=>'150+','label'=>'Countries']]]);
};
@endphp
@php
$widgetRenders['features-stats'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#0ea5e9'};padding:${s.pt||70}px 40px ${s.pb||70}px;text-align:center;"><div style="max-width:1000px;margin:0 auto;">${s.headline?`<h2 style="font-size:32px;font-weight:800;color:${s.textColor||'#fff'};margin:0 0 48px;">${s.headline}</h2>`:''}<div style="display:flex;justify-content:center;flex-wrap:wrap;">${(s.stats||[]).map((stat,i)=>`<div style="flex:1;min-width:160px;padding:20px;${i>0?'border-left:1px solid rgba(255,255,255,0.2);':''}"><div style="font-size:52px;font-weight:900;color:${s.textColor||'#fff'};line-height:1;">${stat.value}</div><p style="font-size:14px;color:rgba(255,255,255,0.78);margin:10px 0 0;font-weight:500;">${stat.label}</p></div>`).join('')}</div></div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['features-stats'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('BG Color','bgColor','color')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','40,160,4')}
${field('Padding Bottom','pb','range','40,160,4')}
<div class="mb-3 mt-2"><div class="flex justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Stats</label><button @click="getSelectedWidget().settings.stats.push({value:'0',label:'Label'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(stat,i) in getSelectedWidget().settings.stats" :key="i"><div class="flex gap-1 mb-1 items-center"><input x-model="stat.value" @change="pushHistory()" class="w-20 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="50K+"><input x-model="stat.label" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Users"><button @click="getSelectedWidget().settings.stats.splice(i,1);pushHistory()" class="text-red-400 text-xs">✕</button></div></template></div>
`
JSFN;
@endphp
@php $widgetIcons['features-stats'] = 'fa-chart-bar'; @endphp

