<?php
$widgetPanels['card-pricing'] = <<<'JSFN'
(field, w) => `
${field('Plan Title','title','text','Pro')}
${field('Currency','currency','text','$')}
${field('Price','price','text','29')}
${field('Period','period','text','/month')}
${field('Description','description','text')}
${field('Button Text','btnText','text','Get Started')}
${field('Button Link','btnLink','url','#')}
${field('Featured','highlighted','checkbox')}
${field('Ribbon Label','ribbon','text','Most Popular')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
<div class="mb-3 mt-2"><div class="flex justify-between mb-1"><label class="text-xs font-bold text-gray-500 uppercase">Features</label><button @click="getSelectedWidget().settings.features.push('New feature');pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(f,i) in getSelectedWidget().settings.features" :key="i"><div class="flex gap-1 mb-1"><input x-model="getSelectedWidget().settings.features[i]" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800"><button @click="getSelectedWidget().settings.features.splice(i,1);pushHistory()" class="text-red-400 text-xs">✕</button></div></template></div>
`
JSFN;
