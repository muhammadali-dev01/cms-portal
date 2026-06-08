<?php
$widgetPanels['breadcrumbs'] = <<<'JSFN'
(field, w) => `
<div class="mb-2"><div class="flex items-center justify-between mb-1"><label class="text-xs text-gray-500 font-bold uppercase">Items</label><button @click="getSelectedWidget().settings.items.push({label:'Page',link:'#'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(item,i) in getSelectedWidget().settings.items" :key="i"><div class="flex gap-1 items-center mb-1"><input x-model="item.label" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Label"><input x-model="item.link" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Link"><button @click="getSelectedWidget().settings.items.splice(i,1);pushHistory()" class="text-red-400 text-xs">✕</button></div></template></div>
${field('Separator','separator','text','/')}
`
JSFN;
