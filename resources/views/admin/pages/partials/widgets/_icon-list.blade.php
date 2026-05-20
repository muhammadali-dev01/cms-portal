{{--
| Widget: Icon List | Type: icon-list | Category: Basic | Icon: fa-list-ul
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Basic'][] = ['type'=>'icon-list','label'=>'Icon List','icon'=>'fa-list-ul']; @endphp
@php
$widgetDefaults['icon-list'] = function($base) {
    return array_merge($base,['items'=>[['icon'=>'fas fa-check','text'=>'Feature one'],['icon'=>'fas fa-check','text'=>'Feature two'],['icon'=>'fas fa-check','text'=>'Feature three']],'iconColor'=>'#0ea5e9','iconSize'=>16,'alignment'=>'left']);
};
@endphp
@php
$widgetRenders['icon-list'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const jus=s.alignment==='center'?'center':'flex-start';
  return `<ul ${id} class="${cls}" style="${wrapStyle};list-style:none;padding:0;margin:0;">${(s.items||[]).map(item=>`<li style="display:flex;align-items:center;gap:8px;margin-bottom:8px;justify-content:${jus};"><i class="${item.icon||'fas fa-check'}" style="color:${s.iconColor||'#0ea5e9'};font-size:${s.iconSize||16}px;flex-shrink:0;"></i><span>${item.text||'Item'}</span></li>`).join('')}</ul>`;
}
JSFN;
@endphp
@php
$widgetPanels['icon-list'] = <<<'JSFN'
(field, w) => `
<div class="mb-3"><div class="flex items-center justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Items</label><button @click="getSelectedWidget().settings.items.push({icon:'fas fa-check',text:'New item'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(item,i) in getSelectedWidget().settings.items" :key="i"><div class="flex gap-2 items-center mb-1"><input x-model="item.icon" @change="pushHistory()" class="w-28 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="fas fa-check"><input x-model="item.text" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Item text"><button @click="getSelectedWidget().settings.items.splice(i,1);pushHistory()" class="text-red-400 text-xs">✕</button></div></template></div>
${field('Icon Color','iconColor','color')}
${field('Icon Size','iconSize','range','10,40,2')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
`
JSFN;
@endphp
@php $widgetIcons['icon-list'] = 'fa-list-ul'; @endphp

