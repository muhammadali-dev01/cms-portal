<?php
$widgetPanels['icon'] = <<<'JSFN'
(field, w) => `
${field('Icon Class','iconClass','text','fas fa-star')}
${field('Size (px)','size','range','12,120,4')}
${field('Color','color','color')}
${field('Link URL','link','url','https://')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
`
JSFN;
