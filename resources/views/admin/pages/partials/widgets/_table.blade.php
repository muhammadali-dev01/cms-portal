{{--
| Widget: Table | Type: table | Category: UI Elements | Icon: fa-table
--}}
@php $widgetCategories['UI Elements'][] = ['type'=>'table','label'=>'Table','icon'=>'fa-table']; @endphp
@php
$widgetDefaults['table'] = function($base) {
    return array_merge($base,['headers'=>['Name','Role','Email'],'rows'=>[['Alice','Developer','alice@example.com'],['Bob','Designer','bob@example.com'],['Carol','Manager','carol@example.com']],'striped'=>true,'bordered'=>true]);
};
@endphp
@php
$widgetRenders['table'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};overflow-x:auto;"><table style="width:100%;border-collapse:collapse;font-size:14px;${s.bordered?'border:1px solid #e2e8f0;':''}"><thead><tr style="background:#f1f5f9;">${(s.headers||[]).map(h=>`<th style="padding:10px 14px;text-align:left;font-weight:700;color:#475569;${s.bordered?'border:1px solid #e2e8f0;':''}">${h}</th>`).join('')}</tr></thead><tbody>${(s.rows||[]).map((row,ri)=>`<tr style="${s.striped&&ri%2===1?'background:#f8fafc;':''}">${row.map(cell=>`<td style="padding:10px 14px;${s.bordered?'border:1px solid #e2e8f0;':'border-bottom:1px solid #f1f5f9;'}color:#374151;">${cell}</td>`).join('')}</tr>`).join('')}</tbody></table></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['table'] = <<<'JSFN'
(field, w) => `
<div class="mb-2"><label class="text-xs text-gray-500 font-bold uppercase block mb-1">Headers (comma-separated)</label><input type="text" :value="getSelectedWidget().settings.headers&&getSelectedWidget().settings.headers.join(',')" @change="getSelectedWidget().settings.headers=$event.target.value.split(',').map(h=>h.trim());pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800"></div><div class="mb-2"><label class="text-xs text-gray-500 font-bold uppercase block mb-1">Rows (one per line, cells comma-separated)</label><textarea rows="5" class="w-full border dark:border-gray-600 rounded px-2 py-1.5 text-xs dark:bg-gray-800 font-mono resize-none" :value="getSelectedWidget().settings.rows&&getSelectedWidget().settings.rows.map(r=>r.join(',')).join('\n')" @change="getSelectedWidget().settings.rows=$event.target.value.split('\n').filter(l=>l.trim()).map(l=>l.split(',').map(c=>c.trim()));pushHistory()"></textarea></div>
${field('Striped Rows','striped','checkbox')}
${field('Bordered','bordered','checkbox')}
`
JSFN;
@endphp
@php $widgetIcons['table'] = 'fa-table'; @endphp

