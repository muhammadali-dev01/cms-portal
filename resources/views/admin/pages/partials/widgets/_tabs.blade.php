{{--
| Widget: Tabs | Type: tabs | Category: Content | Icon: fa-folder
--}}
@php $widgetCategories['Content'][] = ['type'=>'tabs','label'=>'Tabs','icon'=>'fa-folder']; @endphp
@php
$widgetDefaults['tabs'] = function($base) {
    return array_merge($base,['activeTab'=>0,'accentColor'=>'#0ea5e9','items'=>[['label'=>'Tab 1','content'=>'<p>Content for tab 1</p>'],['label'=>'Tab 2','content'=>'<p>Content for tab 2</p>']]]);
};
@endphp
@php
$widgetRenders['tabs'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle}"><div style="display:flex;border-bottom:2px solid #e2e8f0;margin-bottom:16px;">${(s.items||[]).map((tab,i)=>`<button onclick="Array.from(this.parentElement.nextElementSibling.children).forEach((c,ci)=>c.style.display=ci===parseInt(this.dataset.idx)?'block':'none');Array.from(this.parentElement.querySelectorAll('button')).forEach((b,bi)=>{b.style.color=bi===parseInt(this.dataset.idx)?'${s.accentColor||'#0ea5e9'}':'#64748b';b.style.borderBottom=bi===parseInt(this.dataset.idx)?'2px solid ${s.accentColor||'#0ea5e9'}':'none';})" data-idx="${i}" style="padding:8px 16px;border:none;background:none;cursor:pointer;font-weight:600;color:${i===0?s.accentColor||'#0ea5e9':'#64748b'};border-bottom:${i===0?'2px solid '+(s.accentColor||'#0ea5e9'):'none'};margin-bottom:-2px;">${tab.label||'Tab'}</button>`).join('')}</div><div>${(s.items||[]).map((tab,i)=>`<div style="display:${i===0?'block':'none'};">${tab.content||''}</div>`).join('')}</div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['tabs'] = <<<'JSFN'
(field, w) => `
<div class="mb-3"><div class="flex items-center justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Tabs</label><button @click="addTabItem()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(item,i) in getSelectedWidget().settings.items" :key="i"><div class="border dark:border-gray-700 rounded-lg p-2 mb-2 space-y-1"><input x-model="item.label" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Tab label"><textarea x-model="item.content" @change="pushHistory()" rows="2" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800 resize-none" placeholder="Content..."></textarea><button @click="getSelectedWidget().settings.items.splice(i,1);pushHistory()" class="text-xs text-red-400">Remove</button></div></template></div>
${field('Accent Color','accentColor','color')}
`
JSFN;
@endphp
@php $widgetIcons['tabs'] = 'fa-folder'; @endphp

