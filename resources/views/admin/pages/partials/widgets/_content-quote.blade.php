{{--
| Widget: Blockquote | Type: content-quote | Category: Content | Icon: fa-quote-left
--}}
@php $widgetCategories['Content'][] = ['type'=>'content-quote','label'=>'Blockquote','icon'=>'fa-quote-left']; @endphp
@php
$widgetDefaults['content-quote'] = function($base) {
    return array_merge($base,['quote'=>'Design is not just what it looks like. Design is how it works.','author'=>'Steve Jobs','role'=>'Co-founder, Apple','photo'=>'https://i.pravatar.cc/80?img=7','accentColor'=>'#0ea5e9','bgColor'=>'#f8fafc','showPhoto'=>true]);
};
@endphp
@php
$widgetRenders['content-quote'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#f8fafc'};border-radius:16px;padding:36px;border-left:5px solid ${s.accentColor||'#0ea5e9'};"><i class="fas fa-quote-left" style="font-size:28px;color:${s.accentColor||'#0ea5e9'};opacity:0.35;margin-bottom:14px;display:block;"></i><p style="font-size:clamp(16px,2vw,22px);font-style:italic;color:#1e293b;line-height:1.65;margin:0 0 24px;">${s.quote||'Quote here.'}</p><div style="display:flex;align-items:center;gap:12px;">${s.photo&&s.showPhoto!==false?`<img src="${s.photo}" style="width:44px;height:44px;border-radius:50%;object-fit:cover;">`:''}<div>${s.author?`<p style="font-weight:700;margin:0;font-size:15px;">${s.author}</p>`:''} ${s.role?`<p style="color:#64748b;font-size:13px;margin:0;">${s.role}</p>`:''}</div></div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['content-quote'] = <<<'JSFN'
(field, w) => `
${field('Quote Text','quote','textarea')}
${field('Author Name','author','text')}
${field('Author Role','role','text')}
${field('Author Photo','photo','image')}
${field('Show Photo','showPhoto','checkbox')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
`
JSFN;
@endphp
@php $widgetIcons['content-quote'] = 'fa-quote-left'; @endphp

