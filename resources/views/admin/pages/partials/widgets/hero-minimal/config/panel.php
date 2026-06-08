<?php
$widgetPanels['hero-minimal'] = <<<'JSFN'
(field, w) => `
${field('Eyebrow Label','eyebrow','text','Welcome')}
${field('Headline','headline','textarea')}
${field('Subtext','subtext','textarea')}
${field('CTA Text','ctaText','text')}
${field('CTA Link','ctaLink','url','#')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','60,240,4')}
${field('Padding Bottom','pb','range','60,240,4')}
`
JSFN;
