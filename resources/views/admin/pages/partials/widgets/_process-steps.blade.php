{{--
| Widget: Process Steps | Type: process-steps | Category: Content | Icon: fa-list-ol
--}}
@php $widgetCategories['Content'][] = ['type'=>'process-steps','label'=>'Process Steps','icon'=>'fa-list-ol']; @endphp
@php
$widgetDefaults['process-steps'] = function($base) {
    return array_merge($base,['headline'=>'How It Works','subtext'=>'Get started in three simple steps.','bgColor'=>'#ffffff','accentColor'=>'#0ea5e9','pt'=>80,'pb'=>80,'steps'=>[['number'=>'01','title'=>'Create Account','text'=>'Sign up in 60 seconds.','icon'=>'fa-user-plus'],['number'=>'02','title'=>'Set Up Project','text'=>'Configure your workspace.','icon'=>'fa-cog'],['number'=>'03','title'=>'Launch & Grow','text'=>'Go live and grow.','icon'=>'fa-rocket']]]);
};
@endphp
@php
$widgetRenders['process-steps'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<section ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};padding:${s.pt||80}px 40px ${s.pb||80}px;text-align:center;"><div style="max-width:960px;margin:0 auto;"><h2 style="font-size:clamp(28px,4vw,44px);font-weight:900;color:#0f172a;margin:0 0 12px;">${s.headline||'How It Works'}</h2><p style="color:#64748b;font-size:17px;margin:0 0 56px;">${s.subtext||''}</p><div style="display:flex;justify-content:center;flex-wrap:wrap;position:relative;">${(s.steps||[]).map((step,i)=>`<div style="flex:1;min-width:200px;padding:0 24px;position:relative;text-align:center;"><div style="width:64px;height:64px;background:${s.accentColor||'#0ea5e9'};border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;"><i class="fas ${step.icon||'fa-circle'}" style="color:#fff;font-size:24px;"></i></div>${i<(s.steps||[]).length-1?`<div style="position:absolute;top:32px;left:calc(50% + 40px);width:calc(100% - 80px);height:2px;background:#e2e8f0;"></div>`:''}<span style="font-size:11px;font-weight:700;color:${s.accentColor||'#0ea5e9'};">${step.number||'0'+(i+1)}</span><h3 style="font-size:17px;font-weight:700;color:#0f172a;margin:6px 0 8px;">${step.title}</h3><p style="font-size:14px;color:#64748b;margin:0;line-height:1.6;">${step.text}</p></div>`).join('')}</div></div></section>`;
}
JSFN;
@endphp
@php
$widgetPanels['process-steps'] = <<<'JSFN'
(field, w) => `
${field('Headline','headline','text')}
${field('Subtext','subtext','text')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
${field('Padding Top','pt','range','40,160,4')}
${field('Padding Bottom','pb','range','40,160,4')}
<div class="mb-3 mt-2"><div class="flex justify-between mb-2"><label class="text-xs font-bold text-gray-500 uppercase">Steps</label><button @click="getSelectedWidget().settings.steps.push({number:String(getSelectedWidget().settings.steps.length+1).padStart(2,'0'),title:'New Step',text:'Description.',icon:'fa-circle'});pushHistory()" class="text-xs text-brand-500">+ Add</button></div><template x-for="(step,i) in getSelectedWidget().settings.steps" :key="i"><div class="border dark:border-gray-700 rounded-lg p-2 mb-2 space-y-1"><input x-model="step.title" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="Step title"><input x-model="step.icon" @change="pushHistory()" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800" placeholder="fa-rocket"><textarea x-model="step.text" @change="pushHistory()" rows="2" class="w-full border dark:border-gray-600 rounded px-2 py-1 text-xs dark:bg-gray-800 resize-none" placeholder="Description..."></textarea><button @click="getSelectedWidget().settings.steps.splice(i,1);pushHistory()" class="text-xs text-red-400">Remove</button></div></template></div>
`
JSFN;
@endphp
@php $widgetIcons['process-steps'] = 'fa-list-ol'; @endphp

