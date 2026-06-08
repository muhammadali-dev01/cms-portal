<?php
$widgetPanels['cta-strip'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Subtext','subtext','text')}
${field('CTA Text','ctaText','text','Start Free Trial')}
${field('CTA Link','ctaLink','url','#')}
${field('Secondary CTA','ctaSecondary','text')}
${field('BG Color','bgColor','color')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','32,160,4')}
${field('Padding Bottom','pb','range','32,160,4')}
`
JSFN;
