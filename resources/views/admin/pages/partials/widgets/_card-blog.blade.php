{{--
| Widget: Blog Card | Type: card-blog | Category: Cards | Icon: fa-newspaper
--}}
@php $widgetCategories['Cards'][] = ['type'=>'card-blog','label'=>'Blog Card','icon'=>'fa-newspaper']; @endphp
@php
$widgetDefaults['card-blog'] = function($base) {
    return array_merge($base,['imageUrl'=>'https://picsum.photos/400/250?random=240','category'=>'Technology','title'=>'How AI is Changing Work','excerpt'=>'AI is transforming industries at an unprecedented pace.','author'=>'John Doe','authorPhoto'=>'https://i.pravatar.cc/40?img=1','date'=>'May 14, 2026','readTime'=>'5 min read','bgColor'=>'#ffffff','accentColor'=>'#0ea5e9']);
};
@endphp
@php
$widgetRenders['card-blog'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<article ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.07);transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 36px rgba(0,0,0,0.12)'" onmouseout="this.style.transform='';this.style.boxShadow='0 2px 12px rgba(0,0,0,0.07)'">${s.imageUrl?`<div style="position:relative;"><img src="${s.imageUrl}" style="width:100%;height:200px;object-fit:cover;">${s.category?`<span style="position:absolute;top:12px;left:12px;background:${s.accentColor||'#0ea5e9'};color:#fff;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;">${s.category}</span>`:''}</div>`:''}<div style="padding:20px;"><h3 style="font-size:17px;font-weight:700;color:#0f172a;margin:0 0 10px;line-height:1.4;">${s.title||'Blog Title'}</h3><p style="font-size:13px;color:#64748b;line-height:1.6;margin:0 0 16px;">${s.excerpt||''}</p><div style="display:flex;align-items:center;justify-content:space-between;"><div style="display:flex;align-items:center;gap:8px;">${s.authorPhoto?`<img src="${s.authorPhoto}" style="width:28px;height:28px;border-radius:50%;object-fit:cover;">`:''}<span style="font-size:12px;font-weight:600;color:#475569;">${s.author||'Author'}</span></div><span style="font-size:12px;color:#94a3b8;">${s.date||''} &middot; ${s.readTime||'3 min'}</span></div></div></article>`;
}
JSFN;
@endphp
@php
$widgetPanels['card-blog'] = <<<'JSFN'
(field, w) => `
${field('Image URL','imageUrl','image')}
${field('Category','category','text','Technology')}
${field('Title','title','text')}
${field('Excerpt','excerpt','textarea')}
${field('Author Name','author','text')}
${field('Author Photo','authorPhoto','image')}
${field('Date','date','text','May 14, 2026')}
${field('Read Time','readTime','text','5 min read')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
`
JSFN;
@endphp
@php $widgetIcons['card-blog'] = 'fa-newspaper'; @endphp

