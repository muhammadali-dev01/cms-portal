<?php
$widgetPanels['progress-bar'] = <<<'JSFN'
(field, w) => `
${field('Label','label','text','Skill name')}
${field('Percentage','percentage','range','0,100,1')}
${field('Color','color','color')}
${field('Height (px)','height','range','4,40,2')}
${field('Striped','striped','checkbox')}
`
JSFN;
