<?php
$widgetDefaults['pricing-table'] = function($base) {
    return array_merge($base,['headline'=>'Simple, Transparent Pricing','subtext'=>'No hidden fees. Cancel anytime.','bgColor'=>'#f8fafc','accentColor'=>'#0ea5e9','pt'=>80,'pb'=>80,'plans'=>[['name'=>'Free','price'=>'0','period'=>'/mo','cta'=>'Get Started','highlight'=>false,'features'=>'3 Projects,1GB Storage,Community Support'],['name'=>'Pro','price'=>'29','period'=>'/mo','cta'=>'Start Trial','highlight'=>true,'features'=>'Unlimited Projects,50GB Storage,Priority Support,Analytics'],['name'=>'Enterprise','price'=>'99','period'=>'/mo','cta'=>'Contact Sales','highlight'=>false,'features'=>'Everything in Pro,SSO,99.9% SLA,Dedicated Manager']]]);
};
