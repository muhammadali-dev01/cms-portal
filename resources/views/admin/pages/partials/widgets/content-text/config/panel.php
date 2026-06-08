<?php
$widgetPanels['content-text'] = <<<'JSFN'
(field, w) => `
<div class="mb-2"><label class="text-xs text-gray-500 block mb-1">Content <span class="text-gray-400">(double-click canvas to edit)</span></label><div x-html="getSelectedWidget().settings.content" class="text-xs p-2 bg-gray-50 dark:bg-gray-800 rounded border dark:border-gray-700 min-h-[60px]"></div></div>
${field('Max Width','maxWidth','text','720px')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
${field('Padding Top','pt','range','0,120,4')}
${field('Padding Bottom','pb','range','0,120,4')}
`
JSFN;
