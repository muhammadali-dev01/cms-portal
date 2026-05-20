{{--
| Widget: Post Meta | Type: post-meta | Category: Dynamic | Icon: fa-info
--}}
@php $widgetCategories['Dynamic'][] = ['type'=>'post-meta','label'=>'Post Meta','icon'=>'fa-info']; @endphp
@php
$widgetDefaults['post-meta'] = function($base) {
    return array_merge($base,['author'=>true,'date'=>true,'category'=>true,'comments'=>true]);
};
@endphp
@php
$widgetRenders['post-meta'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="flex flex-wrap gap-4 ${cls}" style="${wrapStyle};font-size:14px;color:#64748b;">${s.author?'<span><i class="fas fa-user" style="margin-right:4px;"></i> John Smith</span>':''}${s.date?'<span><i class="fas fa-calendar" style="margin-right:4px;"></i> May 1, 2026</span>':''}${s.category?'<span><i class="fas fa-folder" style="margin-right:4px;"></i> Technology</span>':''}${s.comments?'<span><i class="fas fa-comment" style="margin-right:4px;"></i> 12 Comments</span>':''}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['post-meta'] = <<<'JSFN'
(field, w) => `
${field('Show Author','author','checkbox')}
${field('Show Date','date','checkbox')}
${field('Show Category','category','checkbox')}
${field('Show Comments','comments','checkbox')}
`
JSFN;
@endphp
@php $widgetIcons['post-meta'] = 'fa-info'; @endphp

