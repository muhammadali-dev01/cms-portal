{{--
| Widget: Post Loop | Type: post-loop | Category: Dynamic | Icon: fa-rss
--}}
@php $widgetCategories['Dynamic'][] = ['type'=>'post-loop','label'=>'Post Loop','icon'=>'fa-rss']; @endphp
@php
$widgetDefaults['post-loop'] = function($base) {
    return array_merge($base,['columns'=>3,'count'=>6]);
};
@endphp
@php
$widgetRenders['post-loop'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const posts=[{title:'Getting Started with AI',date:'May 1, 2026',cat:'Technology',excerpt:'Learn the fundamentals...',img:'https://picsum.photos/400/250?random=20'},{title:'Design Trends 2026',date:'Apr 28, 2026',cat:'Design',excerpt:'Explore the latest...',img:'https://picsum.photos/400/250?random=21'},{title:'Remote Work Tips',date:'Apr 25, 2026',cat:'Productivity',excerpt:'Boost productivity...',img:'https://picsum.photos/400/250?random=22'},{title:'Web Performance',date:'Apr 22, 2026',cat:'Dev',excerpt:'Speed matters...',img:'https://picsum.photos/400/250?random=23'},{title:'UX Research',date:'Apr 20, 2026',cat:'UX',excerpt:'Understanding users...',img:'https://picsum.photos/400/250?random=24'},{title:'Marketing Automation',date:'Apr 18, 2026',cat:'Marketing',excerpt:'Save time...',img:'https://picsum.photos/400/250?random=25'}].slice(0,s.count||6);
  return `<div ${id} class="${cls}" style="${wrapStyle}"><div style="display:grid;grid-template-columns:repeat(${s.columns||3},1fr);gap:24px;">${posts.map(p=>`<article style="background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 1px 8px rgba(0,0,0,0.08);"><img src="${p.img}" style="width:100%;height:180px;object-fit:cover;"><div style="padding:16px;"><span style="font-size:11px;color:#0ea5e9;font-weight:600;text-transform:uppercase;">${p.cat}</span><h4 style="font-size:16px;font-weight:700;margin:8px 0;">${p.title}</h4><p style="font-size:13px;color:#64748b;margin:0 0 12px;">${p.excerpt}</p><div style="display:flex;justify-content:space-between;"><span style="font-size:12px;color:#94a3b8;">${p.date}</span><a href="#" style="font-size:12px;color:#0ea5e9;text-decoration:none;font-weight:600;">Read more →</a></div></div></article>`).join('')}</div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['post-loop'] = <<<'JSFN'
(field, w) => `
${field('Columns','columns','select','<option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option>')}
${field('Post Count','count','range','1,12,1')}
`
JSFN;
@endphp
@php $widgetIcons['post-loop'] = 'fa-rss'; @endphp

