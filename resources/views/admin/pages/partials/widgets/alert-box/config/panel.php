<?php
$widgetPanels['alert-box'] = <<<'JSFN'
(field, w) => `
${field('Type','type','select','<option value="info">Info</option><option value="success">Success</option><option value="warning">Warning</option><option value="error">Error</option>')}
${field('Title','title','text','Notice')}
${field('Message','message','textarea')}
${field('Dismissible','dismissible','checkbox')}
${field('Show Icon','icon','checkbox')}
`
JSFN;
