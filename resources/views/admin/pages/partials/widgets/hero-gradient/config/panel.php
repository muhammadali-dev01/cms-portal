<?php
$widgetPanels['hero-gradient'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','textarea')}
${field('Subtext','subtext','textarea')}
${field('CTA Text','ctaText','text')}
${field('CTA Link','ctaLink','url','#')}
${field('Secondary CTA','ctaSecondary','text')}
${field('Gradient From','gradientFrom','color')}
${field('Gradient To','gradientTo','color')}
${field('Direction','gradientDir','select','<option value="135deg">Diagonal ↘</option><option value="to right">Horizontal →</option><option value="to bottom">Vertical ↓</option>')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','40,200,4')}
${field('Padding Bottom','pb','range','40,200,4')}
`
JSFN;
