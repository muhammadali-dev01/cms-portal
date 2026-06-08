<?php
$widgetPanels['lottie'] = <<<'JSFN'
(field, w) => `
${field('Lottie JSON URL','url','url','https://...')}
${field('Height (px)','height','range','100,600,20')}
${field('Loop','loop','checkbox')}
${field('Autoplay','autoplay','checkbox')}
`
JSFN;
