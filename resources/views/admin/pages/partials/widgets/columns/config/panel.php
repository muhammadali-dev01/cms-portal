<?php
$widgetPanels['columns'] = <<<'JSFN'
(field, w) => `
${field('Columns','columnCount','select','<option value="2">2 Columns</option><option value="3">3 Columns</option><option value="4">4 Columns</option>')}
${field('Gap (px)','gap','range','0,80,4')}
`
JSFN;
