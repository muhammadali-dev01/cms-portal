<?php
$widgetPanels['search-form'] = <<<'JSFN'
(field, w) => `
${field('Placeholder','placeholder','text','Search...')}
${field('Button Text','buttonText','text','Search')}
${field('Button Color','buttonBg','color')}
`
JSFN;
