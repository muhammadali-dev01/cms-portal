<?php
$widgetPanels['team-member'] = <<<'JSFN'
(field, w) => `
${field('Photo URL','photo','image')}
${field('Name','name','text','Full Name')}
${field('Role','role','text','Job Title')}
${field('Bio','bio','textarea')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
`
JSFN;
