<?php
$widgetPanels['gallery-grid'] = <<<'JSFN'
(field, w) => `
${field('Columns','columns','select','<option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option>')}
${field('Gap (px)','gap','range','0,40,2')}
${field('Border Radius','borderRadius','range','0,30,2')}
${field('Lightbox on Click','lightbox','checkbox')}
<div class="mb-2 mt-2">
  <div class="flex justify-between mb-1">
    <label class="text-xs font-bold text-gray-500 uppercase">Images</label>
    <button @click="getSelectedWidget().settings.images.push('https://picsum.photos/400/400?random='+Math.floor(Math.random()*999));pushHistory()" class="text-xs text-brand-500">+ Add</button>
  </div>
  <template x-for="(img,i) in getSelectedWidget().settings.images" :key="i">
    <div class="flex gap-1 mb-1 items-center">
      <input x-model="getSelectedWidget().settings.images[i]" @change="pushHistory()" class="flex-1 border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Image URL">
      <button @click="getSelectedWidget().settings.images.splice(i,1);pushHistory()" class="text-red-400 text-xs flex-shrink-0">✕</button>
    </div>
  </template>
</div>
`
JSFN;
