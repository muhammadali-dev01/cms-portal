<?php
$widgetPanels['card-basic'] = <<<'JSFN'
(field, w) => `
${field('Image URL','imageUrl','image')}
${field('Image Height (px)','imgHeight','range','80,400,10')}
${field('Show Image','showImage','checkbox')}
${field('Title','title','text')}
${field('Text','text','textarea')}
${field('Button Text','btnText','text','Learn More')}
${field('Button Link','btnLink','url','#')}
${field('Button Color','btnBg','color')}
${field('Show Button','showBtn','checkbox')}
${field('BG Color','bgColor','color')}
${field('Border Radius','borderRadius','range','0,40,2')}
`
JSFN;
