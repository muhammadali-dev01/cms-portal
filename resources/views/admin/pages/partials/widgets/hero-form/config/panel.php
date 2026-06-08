<?php
$widgetPanels['hero-form'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','textarea')}
${field('Subtext','subtext','textarea')}
${field('Email Placeholder','placeholder','text','Enter your email')}
${field('Button Text','buttonText','text','Start Free →')}
${field('Button Color','buttonBg','color')}
${field('Disclaimer','disclaimer','text','No credit card required.')}
${field('BG Color','bgColor','color')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','60,200,4')}
${field('Padding Bottom','pb','range','60,200,4')}
`
JSFN;
