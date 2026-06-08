<?php
$widgetPanels['divider'] = <<<'JSFN'
(field, w) => `
${field('Style','style','select','<option value="solid">Solid</option><option value="dashed">Dashed</option><option value="dotted">Dotted</option>')}
${field('Color','color','color')}
${field('Width (%)','width','range','10,100,5')}
${field('Thickness','thickness','range','1,10,1')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
`
JSFN;
