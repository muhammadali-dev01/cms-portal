<?php
$widgetPanels['testimonial'] = <<<'JSFN'
(field, w) => `
${field('Quote Text','text','textarea')}
${field('Author Name','author','text','Jane Smith')}
${field('Role/Company','role','text','CEO, Company')}
${field('Photo URL','photo','image')}
${field('Rating (1-5)','rating','range','1,5,1')}
${field('Star Color','accentColor','color')}
${field('BG Color','bgColor','color')}
`
JSFN;
