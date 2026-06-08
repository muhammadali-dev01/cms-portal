<?php
$widgetPanels['section'] = <<<'JSFN'
(field, w) => `
${field('Background Color','bgColor','color')}
${field('Background Image','bgImage','image')}
${field('BG Size','bgSize','select','<option value="cover">Cover</option><option value="contain">Contain</option><option value="auto">Auto</option>')}
${field('Padding Top','pt','range','0,200,4')}
${field('Padding Bottom','pb','range','0,200,4')}
`
JSFN;
