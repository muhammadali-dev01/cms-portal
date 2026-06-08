<?php
$widgetPanels['circle-progress'] = <<<'JSFN'
(field, w) => `
${field('Percentage','percentage','range','0,100,1')}
${field('Size (px)','size','range','60,300,10')}
${field('Stroke Width','strokeWidth','range','2,30,2')}
${field('Color','color','color')}
${field('Label','label','text','75%')}
`
JSFN;
