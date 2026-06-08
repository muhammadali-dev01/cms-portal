<?php
$widgetPanels['subscribe-form'] = <<<'JSFN'
(field, w) => `
${field('Placeholder','placeholder','text','Enter email')}
${field('Button Text','buttonText','text','Subscribe')}
${field('Button Color','buttonBg','color')}
`
JSFN;
