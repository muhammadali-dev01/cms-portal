<?php
$widgetPanels['features-timeline'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','40,160,4')}
${field('Padding Bottom','pb','range','40,160,4')}
<div class="mb-3 mt-2"><div class="flex justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Events</label><button @click="getSelectedWidget().settings.events.push({year:'2025',title:'Milestone',text:'Description.'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(ev,i) in getSelectedWidget().settings.events" :key="i"><div class="border dark:border-gray-700 rounded-lg p-2 mb-2 space-y-1"><div class="flex gap-1"><input x-model="ev.year" @change="pushHistory()" class="w-16 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="2025"><input x-model="ev.title" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Title"></div><textarea x-model="ev.text" @change="pushHistory()" rows="2" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800 resize-none" placeholder="Description..."></textarea><button @click="getSelectedWidget().settings.events.splice(i,1);pushHistory()" class="text-xs text-red-400">Remove</button></div></template></div>
`
JSFN;
