{{--
| Widget: Timeline | Type: features-timeline | Category: Features | Icon: fa-stream
--}}
@php $widgetCategories['Features'][] = ['type'=>'features-timeline','label'=>'Timeline','icon'=>'fa-stream']; @endphp
@php
$widgetDefaults['features-timeline'] = function($base) {
    return array_merge($base,['headline'=>'Our Journey','bgColor'=>'#f8fafc','accentColor'=>'#0ea5e9','pt'=>80,'pb'=>80,'events'=>[['year'=>'2020','title'=>'Founded','text'=>'Started with a big vision.'],['year'=>'2021','title'=>'1K Users','text'=>'First major milestone.'],['year'=>'2022','title'=>'Series A','text'=>'Raised $5M to grow.'],['year'=>'2023','title'=>'Global','text'=>'Launched in 50+ countries.'],['year'=>'2024','title'=>'100K Users','text'=>'Six-figure user mark.']]]);
};
@endphp
@php
$widgetRenders['features-timeline'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#f8fafc'};padding:${s.pt||80}px 40px ${s.pb||80}px;"><div style="max-width:700px;margin:0 auto;text-align:center;"><h2 style="font-size:clamp(28px,4vw,44px);font-weight:900;color:#0f172a;margin:0 0 56px;">${s.headline||'Timeline'}</h2><div style="position:relative;"><div style="position:absolute;left:50%;transform:translateX(-50%);top:0;bottom:0;width:2px;background:#e2e8f0;"></div>${(s.events||[]).map((ev,i)=>`<div style="display:flex;gap:28px;align-items:flex-start;margin-bottom:40px;flex-direction:${i%2===0?'row':'row-reverse'};"><div style="flex:1;text-align:${i%2===0?'right':'left'};"><span style="font-size:11px;font-weight:700;color:${s.accentColor||'#0ea5e9'};letter-spacing:0.07em;">${ev.year}</span><h3 style="font-size:17px;font-weight:700;color:#0f172a;margin:4px 0 6px;">${ev.title}</h3><p style="font-size:14px;color:#64748b;margin:0;">${ev.text}</p></div><div style="width:16px;height:16px;background:${s.accentColor||'#0ea5e9'};border-radius:50%;flex-shrink:0;margin-top:18px;position:relative;z-index:1;box-shadow:0 0 0 4px #fff;"></div><div style="flex:1;"></div></div>`).join('')}</div></div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['features-timeline'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','40,160,4')}
${field('Padding Bottom','pb','range','40,160,4')}
<div class="mb-3 mt-2"><div class="flex justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Events</label><button @click="getSelectedWidget().settings.events.push({year:'2025',title:'Milestone',text:'Description.'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(ev,i) in getSelectedWidget().settings.events" :key="i"><div class="border dark:border-gray-700 rounded-lg p-2 mb-2 space-y-1"><div class="flex gap-1"><input x-model="ev.year" @change="pushHistory()" class="w-16 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="2025"><input x-model="ev.title" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Title"></div><textarea x-model="ev.text" @change="pushHistory()" rows="2" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800 resize-none" placeholder="Description..."></textarea><button @click="getSelectedWidget().settings.events.splice(i,1);pushHistory()" class="text-xs text-red-400">Remove</button></div></template></div>
`
JSFN;
@endphp
@php $widgetIcons['features-timeline'] = 'fa-stream'; @endphp

