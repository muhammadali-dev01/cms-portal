<?php
$widgetPanels['card-testimonial'] = <<<'JSFN'
(field, w) => `
${field('Quote Text','quote','textarea')}
${field('Author Name','author','text')}
${field('Author Role','role','text')}
${field('Author Photo','photo','image')}
${field('Rating (1-5)','rating','range','1,5,1')}
${field('Star Color','accentColor','color')}
${field('BG Color','bgColor','color')}
`
JSFN;
