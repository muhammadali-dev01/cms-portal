<?php
$widgetPanels['contact-form'] = <<<'JSFN'
(field, w) => `
${field('Form Title','title','text','Contact Us')}
${field('Submit Button','submitText','text','Send Message')}
${field('Success Message','successMsg','text','Thank you!')}
${field('BG Color','bgColor','color')}
`
JSFN;
