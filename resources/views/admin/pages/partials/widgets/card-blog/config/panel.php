<?php
$widgetPanels['card-blog'] = <<<'JSFN'
(field, w) => `
${field('Image URL','imageUrl','image')}
${field('Category','category','text','Technology')}
${field('Title','title','text')}
${field('Excerpt','excerpt','textarea')}
${field('Author Name','author','text')}
${field('Author Photo','authorPhoto','image')}
${field('Date','date','text','May 14, 2026')}
${field('Read Time','readTime','text','5 min read')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
`
JSFN;
