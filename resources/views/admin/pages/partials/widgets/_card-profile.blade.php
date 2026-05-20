{{--
| Widget: Profile Card | Type: card-profile | Category: Cards | Icon: fa-user-circle
--}}
@php $widgetCategories['Cards'][] = ['type'=>'card-profile','label'=>'Profile Card','icon'=>'fa-user-circle']; @endphp
@php
$widgetDefaults['card-profile'] = function($base) {
    return array_merge($base,['photo'=>'https://i.pravatar.cc/200?img=10','name'=>'Alex Morgan','role'=>'Lead Designer','bio'=>'Passionate about crafting beautiful digital experiences.','bgColor'=>'#ffffff','accentColor'=>'#0ea5e9','twitterUrl'=>'#','linkedinUrl'=>'#','githubUrl'=>'#','showSocial'=>true]);
};
@endphp
@php
$widgetRenders['card-profile'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};border-radius:20px;padding:32px 24px;text-align:center;box-shadow:0 4px 20px rgba(0,0,0,0.08);transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform=''"><img src="${s.photo||'https://i.pravatar.cc/200'}" style="width:90px;height:90px;border-radius:50%;object-fit:cover;margin:0 auto 14px;border:4px solid ${s.accentColor||'#0ea5e9'}22;"><h3 style="font-size:18px;font-weight:700;color:#0f172a;margin:0 0 4px;">${s.name||'Name'}</h3><p style="font-size:13px;color:${s.accentColor||'#0ea5e9'};font-weight:600;margin:0 0 12px;">${s.role||'Role'}</p><p style="font-size:13px;color:#64748b;line-height:1.55;margin:0 0 18px;">${s.bio||''}</p>${s.showSocial?`<div style="display:flex;justify-content:center;gap:12px;">${s.twitterUrl?`<a href="${s.twitterUrl}" style="width:36px;height:36px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;color:#1da1f2;text-decoration:none;"><i class="fab fa-twitter"></i></a>`:''} ${s.linkedinUrl?`<a href="${s.linkedinUrl}" style="width:36px;height:36px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;color:#0077b5;text-decoration:none;"><i class="fab fa-linkedin"></i></a>`:''} ${s.githubUrl?`<a href="${s.githubUrl}" style="width:36px;height:36px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;color:#333;text-decoration:none;"><i class="fab fa-github"></i></a>`:''}</div>`:''}</div>`;
}
JSFN;
@endphp
@php
$widgetPanels['card-profile'] = <<<'JSFN'
(field, w) => `
${field('Photo URL','photo','image')}
${field('Full Name','name','text')}
${field('Role / Title','role','text')}
${field('Bio','bio','textarea')}
${field('Show Social','showSocial','checkbox')}
${field('Twitter URL','twitterUrl','url','#')}
${field('LinkedIn URL','linkedinUrl','url','#')}
${field('GitHub URL','githubUrl','url','#')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
`
JSFN;
@endphp
@php $widgetIcons['card-profile'] = 'fa-user-circle'; @endphp

