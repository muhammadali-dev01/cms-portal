<?php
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
