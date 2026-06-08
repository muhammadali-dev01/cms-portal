<?php
$widgetDefaults['process-steps'] = function($base) {
    return array_merge($base,['headline'=>'How It Works','subtext'=>'Get started in three simple steps.','bgColor'=>'#ffffff','accentColor'=>'#0ea5e9','pt'=>80,'pb'=>80,'steps'=>[['number'=>'01','title'=>'Create Account','text'=>'Sign up in 60 seconds.','icon'=>'fa-user-plus'],['number'=>'02','title'=>'Set Up Project','text'=>'Configure your workspace.','icon'=>'fa-cog'],['number'=>'03','title'=>'Launch & Grow','text'=>'Go live and grow.','icon'=>'fa-rocket']]]);
};
