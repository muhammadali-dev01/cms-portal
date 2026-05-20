{{--
| Widget: Breadcrumbs | Type: breadcrumbs | Category: UI Elements | Icon: fa-chevron-right
--}}
@php $widgetCategories['UI Elements'][] = ['type'=>'breadcrumbs','label'=>'Breadcrumbs','icon'=>'fa-chevron-right']; @endphp
@php
$widgetDefaults['breadcrumbs'] = function($base) {
    return array_merge($base,['items'=>[['label'=>'Home','link'=>'#'],['label'=>'Products','link'=>'#'],['label'=>'Current Page','link'=>'']],'separator'=>'/']);
};
@endphp
@php
$widgetRenders['breadcrumbs'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<nav ${id} class="${cls}" style="${wrapStyle}" aria-label="Breadcrumb"><ol style="display:flex;align-items:center;gap:4px;list-style:none;padding:0;margin:0;font-size:14px;flex-wrap:wrap;">${(s.items||[]).map((item,i)=>`<li style="display:flex;align-items:center;gap:4px;">${i>0?`<span style="color:#94a3b8;margin-right:4px;">${s.separator||'/'}</span>`:''} ${item.link&&i<(s.items.length-1)?`<a href="${item.link}" style="color:#0ea5e9;text-decoration:none;">${item.label}</a>`:`<span style="${i===(s.items.length-1)?'color:#64748b;font-weight:600':''}">${item.label}</span>`}</li>`).join('')}</ol></nav>`;
}
JSFN;
@endphp
@php
$widgetPanels['breadcrumbs'] = <<<'JSFN'
(field, w) => `
<div class="mb-2"><div class="flex items-center justify-between mb-1"><label class="text-xs text-gray-500 font-bold uppercase">Items</label><button @click="getSelectedWidget().settings.items.push({label:'Page',link:'#'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(item,i) in getSelectedWidget().settings.items" :key="i"><div class="flex gap-1 items-center mb-1"><input x-model="item.label" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Label"><input x-model="item.link" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Link"><button @click="getSelectedWidget().settings.items.splice(i,1);pushHistory()" class="text-red-400 text-xs">✕</button></div></template></div>
${field('Separator','separator','text','/')}
`
JSFN;
@endphp
@php $widgetIcons['breadcrumbs'] = 'fa-chevron-right'; @endphp

