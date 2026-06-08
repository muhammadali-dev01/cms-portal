<?php
$widgetPanels['modal-trigger'] = <<<'JSFN'
(field, w) => `
${field('Trigger Button Text','triggerText','text','Open Modal')}
${field('Button Color','triggerBg','color')}
${field('Modal Title','modalTitle','text','Modal Title')}
<div class="mb-2"><label class="text-xs text-gray-500 block mb-1">Modal Content (HTML)</label><textarea x-model="getSelectedWidget().settings.modalContent" @change="pushHistory();markDirty()" rows="4" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800 font-mono resize-none"></textarea></div>
`
JSFN;
