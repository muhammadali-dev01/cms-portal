{{--
| Widget: FAQ Section | Type: content-faq | Category: Content | Icon: fa-question-circle
--}}
@php $widgetCategories['Content'][] = ['type'=>'content-faq','label'=>'FAQ Section','icon'=>'fa-question-circle']; @endphp
@php
$widgetDefaults['content-faq'] = function($base) {
    return array_merge($base,['headline'=>'Frequently Asked Questions','subtext'=>'Everything you need to know.','bgColor'=>'#ffffff','accentColor'=>'#0ea5e9','pt'=>80,'pb'=>80,'items'=>[['q'=>'Is there a free plan?','a'=>'Yes! Our free plan includes everything to get started.'],['q'=>'Can I upgrade anytime?','a'=>'Absolutely. Change plans at any time.'],['q'=>'Do you offer refunds?','a'=>'We offer a 30-day money-back guarantee.'],['q'=>'Is my data secure?','a'=>'All data is encrypted at rest and in transit.']]]);
};
@endphp
@php
$widgetRenders['content-faq'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};padding:${s.pt||80}px 40px ${s.pb||80}px;"><div style="max-width:720px;margin:0 auto;text-align:center;"><h2 style="font-size:clamp(28px,4vw,44px);font-weight:900;color:#0f172a;margin:0 0 12px;">${s.headline||'FAQ'}</h2><p style="color:#64748b;font-size:16px;margin:0 0 48px;">${s.subtext||''}</p><div style="text-align:left;">${(s.items||[]).map((item,i)=>`<div style="border-bottom:1px solid #f1f5f9;"><button onclick="const c=this.nextElementSibling;c.style.display=c.style.display==='block'?'none':'block';this.querySelector('i').style.transform=c.style.display==='block'?'rotate(45deg)':''" style="width:100%;text-align:left;padding:18px 0;background:none;border:none;font-size:16px;font-weight:600;color:#0f172a;cursor:pointer;display:flex;justify-content:space-between;align-items:center;">${item.q} <i class="fas fa-plus" style="color:${s.accentColor||'#0ea5e9'};font-size:14px;transition:transform 0.2s;"></i></button><div style="display:${i===0?'block':'none'};padding-bottom:18px;font-size:15px;color:#64748b;line-height:1.7;">${item.a}</div></div>`).join('')}</div></div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['content-faq'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Subtext','subtext','text')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','40,160,4')}
${field('Padding Bottom','pb','range','40,160,4')}
<div class="mb-3 mt-2"><div class="flex justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">FAQ Items</label><button @click="getSelectedWidget().settings.items.push({q:'New Question?',a:'Answer here.'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(item,i) in getSelectedWidget().settings.items" :key="i"><div class="border dark:border-gray-700 rounded-lg p-2 mb-2 space-y-1"><input x-model="item.q" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Question?"><textarea x-model="item.a" @change="pushHistory()" rows="2" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800 resize-none" placeholder="Answer..."></textarea><button @click="getSelectedWidget().settings.items.splice(i,1);pushHistory()" class="text-xs text-red-400">Remove</button></div></template></div>
`
JSFN;
@endphp
@php $widgetIcons['content-faq'] = 'fa-question-circle'; @endphp

