{{--
| Widget: Advanced Form | Type: form-advanced | Category: Forms | Icon: fa-wpforms
--}}
@php $widgetCategories['Forms'][] = ['type'=>'form-advanced','label'=>'Advanced Form','icon'=>'fa-wpforms']; @endphp
@php
$widgetDefaults['form-advanced'] = function($base) {
    return array_merge($base,['title'=>'Contact Form','fields'=>[['type'=>'text','label'=>'Full Name','required'=>true],['type'=>'email','label'=>'Email Address','required'=>true],['type'=>'textarea','label'=>'Message','required'=>true]],'submitText'=>'Submit','successMsg'=>'Message sent!','bgColor'=>'#f8fafc']);
};
@endphp
@php
$widgetRenders['form-advanced'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const fid='f_'+comp.id.slice(-6);
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#f8fafc'};border-radius:12px;padding:32px;">${s.title?`<h3 style="font-weight:700;font-size:22px;margin:0 0 20px;">${s.title}</h3>`:''}<div id="${fid}_success" style="display:none;padding:12px;background:#dcfce7;color:#16a34a;border-radius:8px;margin-bottom:16px;font-weight:600;">${s.successMsg||'Submitted!'}</div><form onsubmit="event.preventDefault();document.getElementById('${fid}_success').style.display='block';this.style.display='none'" style="display:flex;flex-direction:column;gap:14px;">${(s.fields||[]).map(f=>{if(f.type==='textarea')return `<div><label style="font-size:13px;font-weight:600;color:#64748b;display:block;margin-bottom:4px;">${f.label}${f.required?'*':''}</label><textarea rows="4" style="width:100%;padding:10px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;resize:none;box-sizing:border-box;" placeholder="${f.label}..."></textarea></div>`;if(f.type==='select')return `<div><label style="font-size:13px;font-weight:600;color:#64748b;display:block;margin-bottom:4px;">${f.label}${f.required?'*':''}</label><select style="width:100%;padding:10px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;">${(f.options||[]).map(o=>`<option>${o}</option>`).join('')}</select></div>`;if(f.type==='checkbox')return `<label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:14px;"><input type="checkbox"> ${f.label}</label>`;return `<div><label style="font-size:13px;font-weight:600;color:#64748b;display:block;margin-bottom:4px;">${f.label}${f.required?'*':''}</label><input type="${f.type||'text'}" placeholder="${f.label}..." ${f.required?'required':''} style="width:100%;padding:10px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;box-sizing:border-box;"></div>`;}).join('')}<button type="submit" style="padding:12px;background:#0ea5e9;color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer;">${s.submitText||'Submit'}</button></form></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['form-advanced'] = <<<'JSFN'
(field, w) => `
${field('Form Title','title','text','Contact Form')}
${field('Submit Button','submitText','text','Submit')}
${field('Success Message','successMsg','text','Submitted!')}
${field('BG Color','bgColor','color')}
<div class="mt-2 p-2 bg-gray-50 dark:bg-gray-800 rounded text-xs text-gray-400"><p>Fields: text, email, select, textarea, checkbox</p></div>
`
JSFN;
@endphp
@php $widgetIcons['form-advanced'] = 'fa-wpforms'; @endphp

