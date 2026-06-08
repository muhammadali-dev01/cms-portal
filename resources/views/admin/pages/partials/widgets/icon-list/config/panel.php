<?php
$widgetPanels['icon-list'] = <<<'JSFN'
(field, w) => `
<div class="mb-3"><div class="flex items-center justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Items</label><button @click="getSelectedWidget().settings.items.push({icon:'fas fa-check',text:'New item'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(item,i) in getSelectedWidget().settings.items" :key="i"><div class="flex gap-2 items-center mb-1"><input x-model="item.icon" @change="pushHistory()" class="w-28 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="fas fa-check"><input x-model="item.text" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Item text"><button @click="getSelectedWidget().settings.items.splice(i,1);pushHistory()" class="text-red-400 text-xs">✕</button></div></template></div>
${field('Icon Color','iconColor','color')}
${field('Icon Size','iconSize','range','10,40,2')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
`
JSFN;
