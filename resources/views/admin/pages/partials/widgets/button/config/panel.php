<?php
/**
 * Widget Settings Panel
 * Controls shown in the right sidebar editor
 */

$widgetPanels['button'] = <<<'JSFN'
(field, w) => `
${field('Text','text','text','Button text')}
${field('Link URL','link','url','https://')}
${field('Background','bgColor','color')}
${field('Text Color','textColor','color')}
${field('Border Radius','borderRadius','range','0,40,1')}
${field('Size','size','select','<option value="sm">Small</option><option value="md">Medium</option><option value="lg">Large</option>')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
`
JSFN;
