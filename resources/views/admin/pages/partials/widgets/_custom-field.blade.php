{{--
| Widget: Custom Field | Type: custom-field | Category: Dynamic | Icon: fa-database
--}}
@php $widgetCategories['Dynamic'][] = ['type'=>'custom-field','label'=>'Custom Field','icon'=>'fa-database']; @endphp
@php
$widgetDefaults['custom-field'] = function($base) {
    return array_merge($base,['fieldKey'=>'custom_key','fieldValue'=>'Custom Value']);
};
@endphp
@php
$widgetRenders['custom-field'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};padding:12px;background:#f8fafc;border-radius:8px;display:flex;gap:8px;"><span style="font-weight:600;color:#64748b;">${s.fieldKey||'Key'}:</span><span>${s.fieldValue||'Value'}</span></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['custom-field'] = <<<'JSFN'
(field, w) => `
${field('Key','fieldKey','text','field_name')}
${field('Value','fieldValue','text','Field value')}
`
JSFN;
@endphp
@php $widgetIcons['custom-field'] = 'fa-database'; @endphp

