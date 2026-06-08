<?php
$widgetPanels['logo-cloud'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text','Trusted by teams at')}
${field('Text Color','textColor','color')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','24,120,4')}
${field('Padding Bottom','pb','range','24,120,4')}
<div class="mb-2 mt-2"><div class="flex justify-between mb-1"><label class="text-xs font-bold text-gray-500 uppercase">Logos</label><button @click="getSelectedWidget().settings.logos.push('Brand');pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(logo,i) in getSelectedWidget().settings.logos" :key="i"><div class="flex gap-1 mb-1"><input x-model="getSelectedWidget().settings.logos[i]" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Brand name"><button @click="getSelectedWidget().settings.logos.splice(i,1);pushHistory()" class="text-red-400 text-xs">✕</button></div></template></div>
`
JSFN;
