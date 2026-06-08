<?php
$widgetPanels['hero-default'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','textarea')}
${field('Subtext','subtext','textarea')}
${field('CTA Text','ctaText','text','Get Started')}
${field('CTA Link','ctaLink','url','#')}
${field('Secondary CTA','ctaSecondary','text','Learn More')}
${field('CTA Button Color','ctaBg','color')}
${field('Text Alignment','textAlign','select','<option value="center">Center</option><option value="left">Left</option>')}
${field('Text Color','textColor','color')}
${field('BG Color / Overlay','bgColor','color')}
${field('Background Image','bgImage','image')}
${field('Overlay Opacity','overlay','range','0,1,0.05')}
${field('Padding Top','pt','range','40,200,4')}
${field('Padding Bottom','pb','range','40,200,4')}
`
JSFN;
