<?php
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
