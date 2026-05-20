{{--
| Widget: Contact Form | Type: contact-form | Category: Forms | Icon: fa-envelope
--}}
@php $widgetCategories['Forms'][] = ['type'=>'contact-form','label'=>'Contact Form','icon'=>'fa-envelope']; @endphp
@php
$widgetDefaults['contact-form'] = function($base) {
    return array_merge($base,['title'=>'Contact Us','submitText'=>'Send Message','successMsg'=>"Thank you! We'll be in touch.",'bgColor'=>'#f8fafc']);
};
@endphp
@php
$widgetRenders['contact-form'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#f8fafc'};border-radius:12px;padding:32px;"><h3 style="font-weight:700;font-size:24px;margin:0 0 24px;">${s.title||'Contact Us'}</h3><div style="display:flex;flex-direction:column;gap:14px;"><input type="text" placeholder="Your Name" style="width:100%;padding:12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;box-sizing:border-box;outline:none;" onfocus="this.style.borderColor='#0ea5e9'" onblur="this.style.borderColor='#e2e8f0'"><input type="email" placeholder="Email Address" style="width:100%;padding:12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;box-sizing:border-box;outline:none;" onfocus="this.style.borderColor='#0ea5e9'" onblur="this.style.borderColor='#e2e8f0'"><textarea placeholder="Your Message" rows="4" style="width:100%;padding:12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:14px;box-sizing:border-box;resize:none;outline:none;" onfocus="this.style.borderColor='#0ea5e9'" onblur="this.style.borderColor='#e2e8f0'"></textarea><button onclick="this.closest('div').querySelector('.form-success').style.display='block';this.style.display='none'" style="padding:12px 24px;background:#0ea5e9;color:#fff;border:none;border-radius:8px;font-size:16px;font-weight:600;cursor:pointer;">${s.submitText||'Send Message'}</button><div class="form-success" style="display:none;padding:12px;background:#dcfce7;color:#16a34a;border-radius:8px;font-weight:600;">${s.successMsg||'Thank you!'}</div></div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['contact-form'] = <<<'JSFN'
(field, w) => `
${field('Form Title','title','text','Contact Us')}
${field('Submit Button','submitText','text','Send Message')}
${field('Success Message','successMsg','text','Thank you!')}
${field('BG Color','bgColor','color')}
`
JSFN;
@endphp
@php $widgetIcons['contact-form'] = 'fa-envelope'; @endphp

