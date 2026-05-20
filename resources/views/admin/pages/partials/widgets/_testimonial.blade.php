{{--
| Widget: Testimonial | Type: testimonial | Category: Content | Icon: fa-quote-right
--}}
@php $widgetCategories['Content'][] = ['type'=>'testimonial','label'=>'Testimonial','icon'=>'fa-quote-right']; @endphp
@php
$widgetDefaults['testimonial'] = function($base) {
    return array_merge($base,['text'=>'This product is absolutely amazing!','author'=>'Jane Smith','role'=>'CEO, TechCorp','photo'=>'https://i.pravatar.cc/80?img=1','rating'=>5,'bgColor'=>'#f8fafc','accentColor'=>'#f59e0b']);
};
@endphp
@php
$widgetRenders['testimonial'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#f8fafc'};border-radius:12px;padding:24px;"><div style="display:flex;gap:4px;margin-bottom:12px;">${Array(5).fill('').map((_,i)=>`<i class="fas fa-star" style="color:${i<(s.rating||5)?s.accentColor||'#f59e0b':'#e2e8f0'};font-size:15px;"></i>`).join('')}</div><p style="font-style:italic;margin:0 0 16px;color:#475569;line-height:1.65;">&quot;${s.text||'Testimonial text'}&quot;</p><div style="display:flex;align-items:center;gap:12px;"><img src="${s.photo||'https://i.pravatar.cc/80'}" style="width:48px;height:48px;border-radius:50%;object-fit:cover;"><div><p style="font-weight:700;margin:0;">${s.author||'Author'}</p><p style="color:#64748b;font-size:13px;margin:0;">${s.role||'Role'}</p></div></div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['testimonial'] = <<<'JSFN'
(field, w) => `
${field('Quote Text','text','textarea')}
${field('Author Name','author','text','Jane Smith')}
${field('Role/Company','role','text','CEO, Company')}
${field('Photo URL','photo','image')}
${field('Rating (1-5)','rating','range','1,5,1')}
${field('Star Color','accentColor','color')}
${field('BG Color','bgColor','color')}
`
JSFN;
@endphp
@php $widgetIcons['testimonial'] = 'fa-quote-right'; @endphp

