{{--
| Widget: Accordion | Type: accordion | Category: Content | Icon: fa-layer-group
--}}
@php $widgetCategories['Content'][] = ['type'=>'accordion','label'=>'Accordion','icon'=>'fa-layer-group']; @endphp
@php
$widgetDefaults['accordion'] = function($base) {
    return array_merge($base,['items'=>[['title'=>'Section 1','content'=>'<p>Content here</p>','open'=>true],['title'=>'Section 2','content'=>'<p>More content</p>','open'=>false]],'accentColor'=>'#0ea5e9']);
};
@endphp
@php
$widgetRenders['accordion'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle}">${(s.items||[]).map((item,i)=>`<div style="border:1px solid #e2e8f0;border-radius:8px;margin-bottom:8px;overflow:hidden;"><button onclick="const c=this.nextElementSibling;c.style.display=c.style.display==='block'?'none':'block';this.querySelector('i').style.transform=c.style.display==='block'?'rotate(180deg)':'rotate(0deg)'" style="width:100%;text-align:left;padding:14px 16px;background:#f8fafc;border:none;font-weight:600;cursor:pointer;display:flex;justify-content:space-between;align-items:center;">${item.title} <i class="fas fa-chevron-down" style="transition:transform 0.2s;${item.open?'transform:rotate(180deg)':''}"></i></button><div style="display:${item.open?'block':'none'};padding:16px;">${item.content||''}</div></div>`).join('')}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['accordion'] = <<<'JSFN'
(field, w) => `
<div class="mb-3"><div class="flex items-center justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Items</label><button @click="addAccordionItem()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(item,i) in getSelectedWidget().settings.items" :key="i"><div class="border dark:border-gray-700 rounded-lg p-2 mb-2 space-y-1.5"><input x-model="item.title" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Title"><textarea x-model="item.content" @change="pushHistory()" rows="2" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800 resize-none" placeholder="Content..."></textarea><div class="flex justify-between"><label class="flex items-center gap-1 text-xs"><input type="checkbox" x-model="item.open" @change="pushHistory()"> Open</label><button @click="getSelectedWidget().settings.items.splice(i,1);pushHistory()" class="text-xs text-red-400">Remove</button></div></div></template></div>
`
JSFN;
@endphp
@php $widgetIcons['accordion'] = 'fa-layer-group'; @endphp

