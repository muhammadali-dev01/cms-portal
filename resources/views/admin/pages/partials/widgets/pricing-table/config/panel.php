<?php
$widgetPanels['pricing-table'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Subtext','subtext','text')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','40,160,4')}
${field('Padding Bottom','pb','range','40,160,4')}
<p class="text-xs text-gray-400 mt-2 p-2 bg-gray-50 dark:bg-gray-800 rounded">Edit plans in source. Features comma-separated.</p>
`
JSFN;
