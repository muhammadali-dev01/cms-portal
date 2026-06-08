<?php
$widgetPanels['before-after'] = <<<'JSFN'
(field, w) => `
${field('Before Image','beforeUrl','image')}
${field('After Image','afterUrl','image')}
`
JSFN;
