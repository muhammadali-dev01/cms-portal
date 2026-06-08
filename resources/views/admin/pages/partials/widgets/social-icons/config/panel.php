<?php
$widgetPanels['social-icons'] = <<<'JSFN'
(field, w) => `
${field('Size (px)','size','range','24,72,4')}
${field('Shape','style','select','<option value="circle">Circle</option><option value="rounded">Rounded</option><option value="square">Square</option>')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
<div class="mb-3 mt-2"><div class="flex justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Social Links</label><button @click="getSelectedWidget().settings.items.push({platform:'twitter',url:'#',color:'#1da1f2'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(item,i) in getSelectedWidget().settings.items" :key="i"><div class="border dark:border-gray-700 rounded p-2 mb-2 space-y-1"><input x-model="item.platform" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="twitter, instagram, linkedin..."><input x-model="item.url" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="https://..."><div class="flex gap-2 items-center"><label class="text-xs text-gray-500">Color:</label><input type="color" x-model="item.color" @change="pushHistory()" class="w-8 h-6 rounded cursor-pointer"><button @click="getSelectedWidget().settings.items.splice(i,1);pushHistory()" class="text-red-400 text-xs ml-auto">✕</button></div></div></template></div>
`
JSFN;
