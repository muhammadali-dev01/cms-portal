<?php
$widgetPanels['content-quote'] = <<<'JSFN'
(field, w) => `
${field('Quote Text','quote','textarea')}
${field('Author Name','author','text')}
${field('Author Role','role','text')}
${field('Author Photo','photo','image')}
${field('Show Photo','showPhoto','checkbox')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
`
JSFN;
