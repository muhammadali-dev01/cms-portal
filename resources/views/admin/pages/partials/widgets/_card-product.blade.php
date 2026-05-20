{{--
| Widget: Product Card | Type: card-product | Category: Cards | Icon: fa-shopping-bag
--}}
@php $widgetCategories['Cards'][] = ['type'=>'card-product','label'=>'Product Card','icon'=>'fa-shopping-bag']; @endphp
@php
$widgetDefaults['card-product'] = function($base) {
    return array_merge($base,['imageUrl'=>'https://picsum.photos/400/400?random=250','title'=>'Premium Wireless Headphones','price'=>'99.99','currency'=>'$','originalPrice'=>'149.99','rating'=>4.5,'reviews'=>128,'badge'=>'Sale','badgeColor'=>'#ef4444','btnText'=>'Add to Cart','bgColor'=>'#ffffff']);
};
@endphp
@php
$widgetRenders['card-product'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,0.07);transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform=''"><div style="position:relative;"><img src="${s.imageUrl||'https://picsum.photos/400/400'}" style="width:100%;height:220px;object-fit:cover;">${s.badge?`<span style="position:absolute;top:12px;right:12px;background:${s.badgeColor||'#ef4444'};color:#fff;padding:4px 12px;border-radius:6px;font-size:11px;font-weight:700;">${s.badge}</span>`:''}</div><div style="padding:18px;"><h3 style="font-size:15px;font-weight:600;color:#0f172a;margin:0 0 8px;line-height:1.4;">${s.title||'Product'}</h3><div style="display:flex;gap:3px;margin-bottom:12px;">${Array(5).fill('').map((_,i)=>`<i class="fas fa-star" style="font-size:12px;color:${i<Math.round(s.rating||4)?'#f59e0b':'#e2e8f0'};"></i>`).join('')}<span style="font-size:12px;color:#94a3b8;margin-left:4px;">(${s.reviews||0})</span></div><div style="display:flex;align-items:center;gap:8px;margin-bottom:14px;"><span style="font-size:20px;font-weight:800;color:#0f172a;">${s.currency||'$'}${s.price||'0'}</span>${s.originalPrice?`<span style="font-size:14px;color:#94a3b8;text-decoration:line-through;">${s.currency||'$'}${s.originalPrice}</span>`:''}</div><button style="width:100%;padding:10px;background:#0ea5e9;color:#fff;border:none;border-radius:9px;font-size:14px;font-weight:600;cursor:pointer;">${s.btnText||'Add to Cart'}</button></div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['card-product'] = <<<'JSFN'
(field, w) => `
${field('Image URL','imageUrl','image')}
${field('Product Title','title','text')}
${field('Currency','currency','text','$')}
${field('Price','price','text','99.99')}
${field('Original Price','originalPrice','text','149.99')}
${field('Rating (1-5)','rating','range','1,5,0.5')}
${field('Review Count','reviews','number','min=0')}
${field('Badge Label','badge','text','Sale')}
${field('Badge Color','badgeColor','color')}
${field('Button Text','btnText','text','Add to Cart')}
${field('BG Color','bgColor','color')}
`
JSFN;
@endphp
@php $widgetIcons['card-product'] = 'fa-shopping-bag'; @endphp

