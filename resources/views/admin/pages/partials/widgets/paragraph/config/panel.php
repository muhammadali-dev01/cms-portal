<?php
$widgetPanels['paragraph'] = <<<'JSFN'
(field, w) => `
<div class="mb-2">
  <label class="text-xs text-gray-500 block mb-1">Content</label>
  <textarea
    class="w-full text-xs p-2 bg-gray-50 dark:bg-gray-800 rounded border dark:border-gray-700 min-h-[80px] resize-y"
    x-model="getSelectedWidget().settings.content"
    @input="renderCanvas()"
  ></textarea>
</div>
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option><option value="justify">Justify</option>')}
${field('Font Size','font_size','select','<option value="14px">14px</option><option value="16px">16px</option><option value="18px">18px</option><option value="24px">24px</option>')}
`
JSFN;