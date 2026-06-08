<?php
$widgetPanels['counter'] = <<<'JSFN'
(field, w) => `
${field('Start Number','start','number','0')}
${field('End Number','end','number','100')}
${field('Prefix','prefix','text','e.g. $')}
${field('Suffix','suffix','text','e.g. +')}
${field('Label','label','text','Happy Clients')}
${field('Animation Duration (ms)','duration','range','500,5000,100')}
${field('Color','color','color')}
${field('Font Size','fontSize','range','20,80,2')}
`
JSFN;
