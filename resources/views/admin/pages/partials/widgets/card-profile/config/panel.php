<?php
$widgetPanels['card-profile'] = <<<'JSFN'
(field, w) => `
${field('Photo URL','photo','image')}
${field('Full Name','name','text')}
${field('Role / Title','role','text')}
${field('Bio','bio','textarea')}
${field('Show Social','showSocial','checkbox')}
${field('Twitter URL','twitterUrl','url','#')}
${field('LinkedIn URL','linkedinUrl','url','#')}
${field('GitHub URL','githubUrl','url','#')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
`
JSFN;
