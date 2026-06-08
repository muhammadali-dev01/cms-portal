<?php
$widgetPanels['table'] = <<<'JSFN'
(field, w) => `
<div class="mb-2"><label class="text-xs text-gray-500 font-bold uppercase block mb-1">Headers (comma-separated)</label><input type="text" :value="getSelectedWidget().settings.headers&&getSelectedWidget().settings.headers.join(',')" @change="getSelectedWidget().settings.headers=$event.target.value.split(',').map(h=>h.trim());pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800"></div><div class="mb-2"><label class="text-xs text-gray-500 font-bold uppercase block mb-1">Rows (one per line, cells comma-separated)</label><textarea rows="5" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800 font-mono resize-none" :value="getSelectedWidget().settings.rows&&getSelectedWidget().settings.rows.map(r=>r.join(',')).join('\n')" @change="getSelectedWidget().settings.rows=$event.target.value.split('\n').filter(l=>l.trim()).map(l=>l.split(',').map(c=>c.trim()));pushHistory()"></textarea></div>
${field('Striped Rows','striped','checkbox')}
${field('Bordered','bordered','checkbox')}
`
JSFN;
