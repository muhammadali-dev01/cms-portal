<?php
$widgetPanels['card-overlay'] = <<<'JSFN'
(field, w) => `
${field('Image URL','imageUrl','image')}
${field('Title','title','text')}
${field('Category','category','text')}
${field('Description','text','textarea')}
${field('Link URL','link','url','#')}
${field('Card Height (px)','height','range','200,600,10')}
`
JSFN;
