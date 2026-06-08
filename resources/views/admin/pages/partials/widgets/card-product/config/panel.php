<?php
$widgetPanels['card-product'] = <<<'JSFN'
(field, w) => `
${field('Image URL','imageUrl','image')}
${field('Product Title','title','text')}
${field('Currency','currency','text','$')}
${field('Price','price','text','99.99')}
${field('Original Price','originalPrice','text','149.99')}
${field('Rating (1-5)','rating','range','1,5,0.5')}
${field('Review Count','reviews','number','min=0')}
${field('Badge Label','badge','text','Sale')}
${field('Badge Color','badgeColor','color')}
${field('Button Text','btnText','text','Add to Cart')}
${field('BG Color','bgColor','color')}
`
JSFN;
