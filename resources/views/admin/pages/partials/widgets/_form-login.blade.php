{{--
| Widget: Login / Register | Type: form-login | Category: Forms | Icon: fa-sign-in-alt
--}}
@php $widgetCategories['Forms'][] = ['type'=>'form-login','label'=>'Login / Register','icon'=>'fa-sign-in-alt']; @endphp
@php
$widgetDefaults['form-login'] = function($base) {
    return array_merge($base,['mode'=>'login','loginTitle'=>'Welcome Back','registerTitle'=>'Create Account','bgColor'=>'#ffffff','accentColor'=>'#0ea5e9','showToggle'=>true]);
};
@endphp
@php
$widgetRenders['form-login'] = <<<'JSFN'
(comp, id, cls, wrapStyle, s, self) => {
  const isReg=s.mode==='register';
  return `<div ${id} class="${cls}" style="${wrapStyle};background:${s.bgColor||'#fff'};border-radius:20px;padding:40px;max-width:420px;margin:0 auto;box-shadow:0 8px 32px rgba(0,0,0,0.1);">${s.showToggle?`<div style="display:flex;border-radius:10px;background:#f1f5f9;padding:4px;margin-bottom:28px;"><div style="flex:1;padding:8px;border-radius:8px;text-align:center;background:${!isReg?'#fff':'transparent'};box-shadow:${!isReg?'0 1px 4px rgba(0,0,0,0.1)':'none'};font-size:14px;font-weight:600;color:${!isReg?'#0f172a':'#64748b'};">Login</div><div style="flex:1;padding:8px;border-radius:8px;text-align:center;background:${isReg?'#fff':'transparent'};box-shadow:${isReg?'0 1px 4px rgba(0,0,0,0.1)':'none'};font-size:14px;font-weight:600;color:${isReg?'#0f172a':'#64748b'};">Register</div></div>`:''}<h2 style="font-size:24px;font-weight:800;color:#0f172a;margin:0 0 24px;">${isReg?s.registerTitle||'Create Account':s.loginTitle||'Welcome Back'}</h2><div style="display:flex;flex-direction:column;gap:14px;">${isReg?`<input type="text" placeholder="Full Name" style="padding:12px 16px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:15px;outline:none;">`:''}<input type="email" placeholder="Email Address" style="padding:12px 16px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:15px;outline:none;"><input type="password" placeholder="Password" style="padding:12px 16px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:15px;outline:none;">${isReg?`<input type="password" placeholder="Confirm Password" style="padding:12px 16px;border:1.5px solid #e2e8f0;border-radius:10px;font-size:15px;outline:none;">`:!isReg?`<div style="text-align:right;"><a href="#" style="font-size:13px;color:${s.accentColor||'#0ea5e9'};text-decoration:none;">Forgot password?</a></div>`:''}<button style="padding:13px;background:${s.accentColor||'#0ea5e9'};color:#fff;border:none;border-radius:10px;font-size:16px;font-weight:700;cursor:pointer;">${isReg?'Create Account':'Sign In'}</button></div></div>`;
}
JSFN;
@endphp
@php
$widgetPanels['form-login'] = <<<'JSFN'
(field, w) => `
${field('Mode','mode','select','<option value="login">Login Form</option><option value="register">Register Form</option>')}
${field('Login Title','loginTitle','text','Welcome Back')}
${field('Register Title','registerTitle','text','Create Account')}
${field('Show Toggle','showToggle','checkbox')}
${field('Accent Color','accentColor','color')}
${field('BG Color','bgColor','color')}
`
JSFN;
@endphp
@php $widgetIcons['form-login'] = 'fa-sign-in-alt'; @endphp

