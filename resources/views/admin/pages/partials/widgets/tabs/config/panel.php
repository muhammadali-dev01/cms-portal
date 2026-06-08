<?php
$widgetPanels['tabs'] = <<<'JSFN'
(field, w) => `
<div class="mb-3">
  <div class="flex items-center justify-between mb-2">
    <label class="text-xs font-bold text-gray-500 uppercase">Tabs</label>
    <button @click="addTabItem()" class="text-xs text-brand-500">+ Add</button>
  </div>
  <template x-for="(item,i) in getSelectedWidget().settings.items" :key="i">
    <div class="border dark:border-gray-700 rounded-lg p-2 mb-2 space-y-1">
      <input x-model="item.label" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Tab label">
      <textarea x-model="item.content" @change="pushHistory()" rows="2" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800 resize-none" placeholder="Content..."></textarea>
      <button @click="getSelectedWidget().settings.items.splice(i,1);pushHistory()" class="text-xs text-red-400">Remove</button>
    </div>
  </template>
</div>
${field('Accent Color','accentColor','color')}
`
JSFN;
