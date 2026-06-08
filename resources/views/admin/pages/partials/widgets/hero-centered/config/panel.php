<?php
$widgetPanels['hero-centered'] = <<<'JSFN'
(field, w) => `
${field('Badge Text','badge','text','🚀 New Launch')}
${field('Show Badge','showBadge','checkbox')}
${field('Headline','headline','textarea')}
${field('Subtext','subtext','textarea')}
${field('CTA Text','ctaText','text')}
${field('CTA Link','ctaLink','url','#')}
${field('Secondary CTA','ctaSecondary','text')}
${field('CTA Color','ctaBg','color')}
${field('BG Color','bgColor','color')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','40,200,4')}
${field('Padding Bottom','pb','range','40,200,4')}
`
JSFN;
