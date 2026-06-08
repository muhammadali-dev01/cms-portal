<?php
$widgetPanels['form-advanced'] = <<<'JSFN'
(field, w) => `
${field('Form Title','title','text','Contact Form')}
${field('Submit Button','submitText','text','Submit')}
${field('Success Message','successMsg','text','Submitted!')}
${field('BG Color','bgColor','color')}
<div class="mt-2 p-2 bg-gray-50 dark:bg-gray-800 rounded text-xs text-gray-400">
  <p>Supported field types: text, email, tel, url, select, textarea, checkbox</p>
  <p>Add required="true" to field to make it required</p>
</div>
`
JSFN;
