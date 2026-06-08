<?php
$widgetPanels['google-maps'] = <<<'JSFN'
(field, w) => `
${field('Address','address','text','New York, NY')}
${field('Height (px)','height','range','200,600,20')}
`
JSFN;
