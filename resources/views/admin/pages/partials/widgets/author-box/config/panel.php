<?php
$widgetPanels['author-box'] = <<<'JSFN'
(field, w) => `
${field('Photo','photo','image')}
${field('Name','name','text','Author')}
${field('Bio','bio','textarea')}
${field('BG Color','bgColor','color')}
`
JSFN;
