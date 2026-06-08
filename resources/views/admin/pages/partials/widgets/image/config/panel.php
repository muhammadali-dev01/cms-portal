<?php
$widgetPanels['image'] = <<<'JSFN'
(field, w) => `
${field('Image URL','url','image')}
${field('Alt Text','alt','text','Description')}
${field('Width %','width','range','10,100,5')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
${field('Link URL','link','url','https://')}
`
JSFN;
