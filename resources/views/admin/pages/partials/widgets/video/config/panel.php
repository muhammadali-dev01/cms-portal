<?php
$widgetPanels['video'] = <<<'JSFN'
(field, w) => `
${field('Embed URL','url','url','YouTube/Vimeo embed URL')}
${field('Aspect Ratio','ratio','select','<option value="16/9">16:9</option><option value="4/3">4:3</option><option value="1/1">1:1</option>')}
${field('Autoplay','autoplay','checkbox')}
`
JSFN;
