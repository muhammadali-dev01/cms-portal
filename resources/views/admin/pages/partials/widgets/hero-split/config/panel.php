<?php
$widgetPanels['hero-split'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','textarea')}
${field('Subtext','subtext','textarea')}
${field('CTA Text','ctaText','text')}
${field('CTA Link','ctaLink','url','#')}
${field('Secondary CTA','ctaSecondary','text')}
${field('CTA Color','ctaBg','color')}
${field('Image URL','imageUrl','image')}
${field('Image Position','imagePosition','select','<option value="right">Right</option><option value="left">Left</option>')}
${field('BG Color','bgColor','color')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','40,200,4')}
${field('Padding Bottom','pb','range','40,200,4')}
`
JSFN;
