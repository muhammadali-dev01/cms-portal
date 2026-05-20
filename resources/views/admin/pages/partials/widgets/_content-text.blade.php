{{--
| Widget: Rich Text | Type: content-text | Category: Content | Icon: fa-align-left
--}}
@php $widgetCategories['Content'][] = ['type'=>'content-text','label'=>'Rich Text','icon'=>'fa-align-left']; @endphp
@php
$widgetDefaults['content-text'] = function($base) {
    return array_merge($base,['content'=>'<h2>Section Heading</h2><p>Your rich content goes here.</p>','maxWidth'=>'720px','alignment'=>'left','pt'=>40,'pb'=>40]);
};
@endphp
@php
$widgetRenders['content-text'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};padding:${s.pt||40}px 40px ${s.pb||40}px;"><div style="max-width:${s.maxWidth||'720px'};margin:0 auto;text-align:${s.alignment||'left'};line-height:1.7;">${s.content||'<p>Double-click to edit.</p>'}</div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['content-text'] = <<<'JSFN'
(field, w) => `
<div class="mb-2"><label class="text-xs text-gray-500 block mb-1">Content <span class="text-gray-400">(double-click canvas to edit)</span></label><div x-html="getSelectedWidget().settings.content" class="text-xs p-2 bg-gray-50 dark:bg-gray-800 rounded border dark:border-gray-700 min-h-[60px]"></div></div>
${field('Max Width','maxWidth','text','720px')}
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option>')}
${field('Padding Top','pt','range','0,120,4')}
${field('Padding Bottom','pb','range','0,120,4')}
`
JSFN;
@endphp
@php $widgetIcons['content-text'] = 'fa-align-left'; @endphp

