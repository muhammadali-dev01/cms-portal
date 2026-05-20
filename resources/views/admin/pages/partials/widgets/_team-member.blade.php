{{--
| Widget: Team Member | Type: team-member | Category: Content | Icon: fa-user-tie
--}}
@php $widgetCategories['Content'][] = ['type'=>'team-member','label'=>'Team Member','icon'=>'fa-user-tie']; @endphp
@php
$widgetDefaults['team-member'] = function($base) {
    return array_merge($base,['photo'=>'https://i.pravatar.cc/200?img=5','name'=>'John Doe','role'=>'Lead Developer','bio'=>'Passionate developer with 10 years of experience.','bgColor'=>'#ffffff','accentColor'=>'#0ea5e9']);
};
@endphp
@php
$widgetRenders['team-member'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  return `<div ${id} class="text-center ${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};border-radius:16px;padding:28px;box-shadow:0 2px 12px rgba(0,0,0,0.07);"><img src="${s.photo||'https://i.pravatar.cc/200'}" style="width:90px;height:90px;border-radius:50%;object-fit:cover;margin:0 auto 14px;border:4px solid ${s.accentColor||'#0ea5e9'}22;"><h4 style="font-weight:700;font-size:18px;margin:0 0 4px;">${s.name||'Name'}</h4><p style="color:${s.accentColor||'#0ea5e9'};font-size:13px;font-weight:600;margin:0 0 10px;">${s.role||'Role'}</p><p style="color:#64748b;font-size:13px;line-height:1.55;">${s.bio||'Bio'}</p></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['team-member'] = <<<'JSFN'
(field, w) => `
${field('Photo URL','photo','image')}
${field('Name','name','text','Full Name')}
${field('Role','role','text','Job Title')}
${field('Bio','bio','textarea')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
`
JSFN;
@endphp
@php $widgetIcons['team-member'] = 'fa-user-tie'; @endphp

