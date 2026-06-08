<?php
$widgetPanels['cta-newsletter'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Subtext','subtext','text')}
${field('Placeholder','placeholder','text','Enter email')}
${field('Button Text','buttonText','text','Subscribe')}
${field('Button Color','buttonBg','color')}
${field('Disclaimer','disclaimer','text')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','32,160,4')}
${field('Padding Bottom','pb','range','32,160,4')}
`
JSFN;
