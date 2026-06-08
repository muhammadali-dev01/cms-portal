<?php
$widgetPanels['process-steps'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Subtext','subtext','text')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','40,160,4')}
${field('Padding Bottom','pb','range','40,160,4')}
<div class="mb-3 mt-2"><div class="flex justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Steps</label><button @click="getSelectedWidget().settings.steps.push({number:String(getSelectedWidget().settings.steps.length+1).padStart(2,'0'),title:'New Step',text:'Description.',icon:'fa-circle'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(step,i) in getSelectedWidget().settings.steps" :key="i"><div class="border dark:border-gray-700 rounded-lg p-2 mb-2 space-y-1"><input x-model="step.title" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Step title"><input x-model="step.icon" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="fa-rocket"><textarea x-model="step.text" @change="pushHistory()" rows="2" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800 resize-none" placeholder="Description..."></textarea><button @click="getSelectedWidget().settings.steps.splice(i,1);pushHistory()" class="text-xs text-red-400">Remove</button></div></template></div>
`
JSFN;
