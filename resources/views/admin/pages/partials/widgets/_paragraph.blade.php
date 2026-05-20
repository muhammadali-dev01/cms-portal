{{--
| Widget: Paragraph | Type: paragraph | Category: Basic | Icon: fa-paragraph
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Basic'][] = ['type'=>'paragraph','label'=>'Paragraph','icon'=>'fa-paragraph']; @endphp
@php
$widgetDefaults['paragraph'] = function($base) {
    return array_merge($base,['content'=>'<p>Click to edit this paragraph.</p>','alignment'=>'left']);
};
@endphp
@php
$widgetRenders['paragraph'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};text-align:${s.alignment||'left'};">${s.content||'<p>Paragraph</p>'}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['paragraph'] = <<<'JSFN'
(field, w) => `
<div class="mb-2"><label class="text-xs text-gray-500 block mb-1">Content</label><div x-html="getSelectedWidget().settings.content" class="text-xs p-2 bg-gray-50 dark:bg-gray-800 rounded border dark:border-gray-700 min-h-[60px]"></div></div>
${field('Alignment','alignment','select','<option value="left">Left</option><option value="center">Center</option><option value="right">Right</option><option value="justify">Justify</option>')}
`
JSFN;
@endphp
@php $widgetIcons['paragraph'] = 'fa-paragraph'; @endphp

