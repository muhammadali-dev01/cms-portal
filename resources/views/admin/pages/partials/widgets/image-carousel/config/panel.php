<?php
$widgetPanels['image-carousel'] = <<<'JSFN'
(field, w) => `
<div class="mb-2">
  <label class="text-xs text-gray-500 block mb-1">Image URLs (one per line)</label>
  <textarea rows="5" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800 resize-none font-mono" 
    :value="getSelectedWidget().settings.images&&getSelectedWidget().settings.images.join('\n')" 
    @change="getSelectedWidget().settings.images=$event.target.value.split('\n').filter(u=>u.trim());pushHistory()">
  </textarea>
</div>
${field('Autoplay','autoplay','checkbox')}
${field('Autoplay Interval (ms)','autoplayInterval','range','1000,10000,500')}
`
JSFN;
