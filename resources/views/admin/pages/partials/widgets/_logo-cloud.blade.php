{{--
| Widget: Logo Cloud | Type: logo-cloud | Category: Content | Icon: fa-building
--}}
@php $widgetCategories['Content'][] = ['type'=>'logo-cloud','label'=>'Logo Cloud','icon'=>'fa-building']; @endphp
@php
$widgetDefaults['logo-cloud'] = function($base) {
    return array_merge($base,['headline'=>'Trusted by teams at','logos'=>['Google','Microsoft','Stripe','Shopify','Notion','Figma','Vercel','Netlify'],'bgColor'=>'#ffffff','textColor'=>'#cbd5e1','pt'=>56,'pb'=>56]);
};
@endphp
@php
$widgetRenders['logo-cloud'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};padding:${s.pt||56}px 40px ${s.pb||56}px;text-align:center;">${s.headline?`<p style="font-size:12px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:#94a3b8;margin:0 0 28px;">${s.headline}</p>`:''}<div style="display:flex;gap:40px;align-items:center;justify-content:center;flex-wrap:wrap;">${(s.logos||[]).map(logo=>`<div style="font-size:20px;font-weight:900;color:${s.textColor||'#cbd5e1'};letter-spacing:-1px;transition:color 0.2s;cursor:default;" onmouseover="this.style.color='#64748b'" onmouseout="this.style.color='${s.textColor||'#cbd5e1'}'"> ${logo}</div>`).join('')}</div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['logo-cloud'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text','Trusted by teams at')}
${field('Text Color','textColor','color')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','24,120,4')}
${field('Padding Bottom','pb','range','24,120,4')}
<div class="mb-2 mt-2"><div class="flex justify-between mb-1"><label class="text-xs font-bold text-gray-500 uppercase">Logos</label><button @click="getSelectedWidget().settings.logos.push('Brand');pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(logo,i) in getSelectedWidget().settings.logos" :key="i"><div class="flex gap-1 mb-1"><input x-model="getSelectedWidget().settings.logos[i]" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Brand name"><button @click="getSelectedWidget().settings.logos.splice(i,1);pushHistory()" class="text-red-400 text-xs">✕</button></div></template></div>
`
JSFN;
@endphp
@php $widgetIcons['logo-cloud'] = 'fa-building'; @endphp

