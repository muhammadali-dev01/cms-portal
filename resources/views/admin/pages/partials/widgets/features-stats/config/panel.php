<?php
$widgetPanels['features-stats'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('BG Color','bgColor','color')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','40,160,4')}
${field('Padding Bottom','pb','range','40,160,4')}
<div class="mb-3 mt-2"><div class="flex justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Stats</label><button @click="getSelectedWidget().settings.stats.push({value:'0',label:'Label'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(stat,i) in getSelectedWidget().settings.stats" :key="i"><div class="flex gap-1 mb-1 items-center"><input x-model="stat.value" @change="pushHistory()" class="w-20 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="50K+"><input x-model="stat.label" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Users"><button @click="getSelectedWidget().settings.stats.splice(i,1);pushHistory()" class="text-red-400 text-xs">✕</button></div></template></div>
`
JSFN;
