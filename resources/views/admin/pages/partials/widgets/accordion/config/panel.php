<?php
/**
 * Widget Settings Panel
 * Controls shown in the right sidebar editor
 */

$widgetPanels['accordion'] = <<<'JSFN'
(field, w) => `
<div class="mb-3">
  <div class="flex items-center justify-between mb-2">
    <label class="text-xs font-bold text-gray-500 uppercase">Items</label>
    <button @click="addAccordionItem()" class="text-xs text-brand-500">+ Add</button>
  </div>
  <template x-for="(item,i) in getSelectedWidget().settings.items" :key="i">
    <div class="border dark:border-gray-700 rounded-lg p-2 mb-2 space-y-1.5">
      <input x-model="item.title" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Title">
      <textarea x-model="item.content" @change="pushHistory()" rows="2" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800 resize-none" placeholder="Content..."></textarea>
      <div class="flex justify-between">
        <label class="flex items-center gap-1 text-xs">
          <input type="checkbox" x-model="item.open" @change="pushHistory()"> Open
        </label>
        <button @click="getSelectedWidget().settings.items.splice(i,1);pushHistory()" class="text-xs text-red-400">Remove</button>
      </div>
    </div>
  </template>
</div>
`
JSFN;
