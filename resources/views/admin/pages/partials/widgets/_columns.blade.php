{{--
| Widget: Columns | Type: columns | Category: Layout | Icon: fa-columns
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Layout'][] = ['type'=>'columns','label'=>'Columns','icon'=>'fa-columns']; @endphp
@php
$widgetDefaults['columns'] = function($base) {
    return array_merge($base,['columnCount'=>2,'gap'=>20,'columns'=>[[],[]]]);
};
@endphp
@php
$widgetRenders['columns'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const count=parseInt(s.columnCount)||2;
  const cols=Array.from({length:count},(_,i)=>(s.columns&&s.columns[i])?s.columns[i]:(s.columns? s.columns[i]=[] : []));
  return `<div ${id} class="flex flex-wrap ${cls}" style="${wrapStyle};gap:${s.gap||20}px;">${cols.slice(0,count).map((col,i)=>`<div class="col-dropzone flex-1 min-w-0" data-col="${comp.id}-${i}" style="min-height:60px;">${self.renderCanvasList(col, `columns:${comp.id}:${i}`)}</div>`).join('')}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['columns'] = <<<'JSFN'
(field, w) => `
${field('Columns','columnCount','select','<option value="2">2 Columns</option><option value="3">3 Columns</option><option value="4">4 Columns</option>')}
${field('Gap (px)','gap','range','0,80,4')}
`
JSFN;
@endphp
@php $widgetIcons['columns'] = 'fa-columns'; @endphp
@php $widgetLayouts['columns'] = ['supportsChildren'=>true,'allowedChildren'=>[],'layoutControls'=>['flex','grid','spacing']]; @endphp

