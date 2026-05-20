{{--
| Widget: Grid / Row | Type: grid | Category: Layout | Icon: fa-th-large
| PLUG & PLAY — add to _register.blade.php and it just works.
--}}
@php $widgetCategories['Layout'][] = ['type'=>'grid','label'=>'Grid / Row','icon'=>'fa-th-large']; @endphp
@php
$widgetDefaults['grid'] = function($base) {
    return array_merge($base,['columns'=>2,'columnWidths'=>'1fr,1fr','gap'=>24,'rowGap'=>24,'alignItems'=>'stretch','cells'=>[[],[]],'showColBorder'=>false,'colBorderColor'=>'#e2e8f0','desktopCols'=>2,'tabletCols'=>1,'mobileCols'=>1]);
};
@endphp
@php
$widgetRenders['grid'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const cols=parseInt(s.columns)||2;
  const cells=Array.from({length:cols},(_,i)=>(s.cells&&s.cells[i])?s.cells[i]:(s.cells? s.cells[i]=[] : []));
  const tmpl=s.columnWidths?s.columnWidths.split(',').map(w=>w.trim()).join(' '):`repeat(${cols},1fr)`;
  return `<div ${id} class="${cls}" style="${wrapStyle};display:grid;grid-template-columns:${tmpl};gap:${s.gap||24}px ${s.rowGap||24}px;align-items:${s.alignItems||'stretch'};">${cells.slice(0,cols).map((cell,i)=>`<div class="grid-cell-dropzone" data-grid="${comp.id}-${i}" style="min-height:80px;${s.showColBorder&&i>0?'border-left:1px solid '+(s.colBorderColor||'#e2e8f0')+';padding-left:'+(s.gap||24)+'px;':''}">${self.renderCanvasList(cell||[], `cells:${comp.id}:${i}`)}</div>`).join('')}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['grid'] = <<<'JSFN'
(field, w) => `
${field('Columns','columns','select','<option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option>')}
${field('Column Widths','columnWidths','text','1fr,1fr')}
${field('Column Gap','gap','range','0,80,4')}
${field('Row Gap','rowGap','range','0,80,4')}
${field('Align Items','alignItems','select','<option value="stretch">Stretch</option><option value="start">Top</option><option value="center">Center</option><option value="end">Bottom</option>')}
${field('Desktop Cols','desktopCols','range','1,6,1')}
${field('Tablet Cols','tabletCols','range','1,4,1')}
${field('Mobile Cols','mobileCols','range','1,2,1')}
${field('Column Divider','showColBorder','checkbox')}
${field('Divider Color','colBorderColor','color')}
`
JSFN;
@endphp
@php $widgetIcons['grid'] = 'fa-th-large'; @endphp
@php $widgetLayouts['grid'] = ['supportsChildren'=>true,'allowedChildren'=>[],'layoutControls'=>['grid','spacing']]; @endphp

