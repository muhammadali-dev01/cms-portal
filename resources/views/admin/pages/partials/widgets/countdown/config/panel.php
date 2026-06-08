<?php
$widgetPanels['countdown'] = <<<'JSFN'
(field, w) => `
${field('Target Date/Time','targetDate','datetime-local')}
${field('Color','color','color')}
${field('BG Color','bgColor','color')}
${field('Label: Days','labelsDay','text','Days')}
${field('Label: Hours','labelsHour','text','Hours')}
${field('Label: Min','labelsMin','text','Minutes')}
${field('Label: Sec','labelsSec','text','Seconds')}
`
JSFN;
