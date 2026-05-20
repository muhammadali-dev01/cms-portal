{{--
| Widget: Testimonials Grid | Type: testimonials-grid | Category: Social Proof | Icon: fa-star
--}}
@php $widgetCategories['Social Proof'][] = ['type'=>'testimonials-grid','label'=>'Testimonials Grid','icon'=>'fa-star']; @endphp
@php
$widgetDefaults['testimonials-grid'] = function($base) {
    return array_merge($base,['headline'=>'What Our Customers Say','subtext'=>'Join thousands of happy users.','bgColor'=>'#f8fafc','columns'=>3,'pt'=>80,'pb'=>80,'items'=>[['quote'=>'Absolutely incredible product.','author'=>'Alice M.','role'=>'CEO, TechCo','photo'=>'https://i.pravatar.cc/80?img=1','rating'=>5],['quote'=>'Setup was a breeze.','author'=>'Bob K.','role'=>'CTO, Startup','photo'=>'https://i.pravatar.cc/80?img=2','rating'=>5],['quote'=>'Best investment this year.','author'=>'Carol L.','role'=>'Founder','photo'=>'https://i.pravatar.cc/80?img=3','rating'=>5]]]);
};
@endphp
@php
$widgetRenders['testimonials-grid'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#f8fafc'};padding:${s.pt||80}px 40px ${s.pb||80}px;"><div style="max-width:1140px;margin:0 auto;text-align:center;"><h2 style="font-size:clamp(28px,4vw,44px);font-weight:900;color:#0f172a;margin:0 0 12px;">${s.headline||'Testimonials'}</h2><p style="color:#64748b;font-size:17px;margin:0 0 52px;">${s.subtext||''}</p><div style="display:grid;grid-template-columns:repeat(${s.columns||3},1fr);gap:24px;">${(s.items||[]).map(item=>`<div style="background:#fff;border-radius:16px;padding:28px;box-shadow:0 2px 12px rgba(0,0,0,0.06);text-align:left;"><div style="display:flex;gap:3px;margin-bottom:14px;">${Array(5).fill('').map((_,i)=>`<i class="fas fa-star" style="font-size:13px;color:${i<(item.rating||5)?'#f59e0b':'#e2e8f0'};"></i>`).join('')}</div><p style="font-size:15px;color:#374151;line-height:1.65;margin:0 0 20px;">&quot;${item.quote}&quot;</p><div style="display:flex;align-items:center;gap:10px;"><img src="${item.photo||'https://i.pravatar.cc/80'}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;"><div><p style="font-weight:700;font-size:14px;margin:0;">${item.author}</p><p style="font-size:12px;color:#94a3b8;margin:0;">${item.role}</p></div></div></div>`).join('')}</div></div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['testimonials-grid'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Subtext','subtext','text')}
${field('Columns','columns','select','<option value="1">1</option><option value="2">2</option><option value="3">3</option>')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','40,160,4')}
${field('Padding Bottom','pb','range','40,160,4')}
<div class="mb-3 mt-2"><div class="flex justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Testimonials</label><button @click="getSelectedWidget().settings.items.push({quote:'Great product!',author:'Name',role:'Title',photo:'https://i.pravatar.cc/80',rating:5});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(item,i) in getSelectedWidget().settings.items" :key="i"><div class="border dark:border-gray-700 rounded-lg p-2 mb-2 space-y-1"><textarea x-model="item.quote" @change="pushHistory()" rows="2" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800 resize-none" placeholder="Quote..."></textarea><input x-model="item.author" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Author name"><input x-model="item.role" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Role / Company"><button @click="getSelectedWidget().settings.items.splice(i,1);pushHistory()" class="text-xs text-red-400">Remove</button></div></template></div>
`
JSFN;
@endphp
@php $widgetIcons['testimonials-grid'] = 'fa-star'; @endphp

