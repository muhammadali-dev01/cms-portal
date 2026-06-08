<?php
$widgetPanels['custom-field'] = <<<'JSFN'
(field, w) => `
${field('Key','fieldKey','text','field_name')}
${field('Value','fieldValue','text','Field value')}
`
JSFN;
