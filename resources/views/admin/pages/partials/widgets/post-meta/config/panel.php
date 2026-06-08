<?php
$widgetPanels['post-meta'] = <<<'JSFN'
(field, w) => `
${field('Show Author','author','checkbox')}
${field('Show Date','date','checkbox')}
${field('Show Category','category','checkbox')}
${field('Show Comments','comments','checkbox')}
`
JSFN;
