<?php
$widgetPanels['heading'] = <<<'JSFN'
(field, w) => `
${field('Text','text','text','Heading text')}
${field('Tag','tag','select','<option value="h1">H1</option><option value="h2">H2</option><option value="h3">H3</option><option value="h4">H4</option><option value="h5">H5</option><option value="h6">H6</option>')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
${field('Color','color','color')}
${field('Font Size','fontSize','range','12,96,1')}
${field('Font Weight','fontWeight','select','<option value="400">Normal</option><option value="600">Semi-Bold</option><option value="700">Bold</option><option value="900">Black</option>')}
`
JSFN;
