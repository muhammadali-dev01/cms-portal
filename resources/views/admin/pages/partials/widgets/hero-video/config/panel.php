<?php
$widgetPanels['hero-video'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','textarea')}
${field('Subtext','subtext','textarea')}
${field('CTA Text','ctaText','text')}
${field('CTA Link','ctaLink','url','#')}
${field('Video URL (mp4)','videoUrl','url','https://...')}
${field('Overlay Color','overlayColor','color')}
${field('Overlay Opacity','overlay','range','0,1,0.05')}
${field('Text Color','textColor','color')}
${field('Padding Top','pt','range','60,240,4')}
${field('Padding Bottom','pb','range','60,240,4')}
`
JSFN;
