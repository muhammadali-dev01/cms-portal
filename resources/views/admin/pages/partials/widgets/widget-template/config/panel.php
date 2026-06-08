<?php
$widgetPanels['my-widget'] = <<<'JSFN'
(field, w) => `
${field('Title','title','text','My Widget Title')}
${field('Text','text','textarea')}
${field('Color','color','color')}
`
JSFN;
