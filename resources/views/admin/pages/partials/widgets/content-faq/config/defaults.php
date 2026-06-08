<?php
$widgetDefaults['content-faq'] = function($base) {
    return array_merge($base,['headline'=>'Frequently Asked Questions','subtext'=>'Everything you need to know.','bgColor'=>'#ffffff','accentColor'=>'#0ea5e9','pt'=>80,'pb'=>80,'items'=>[['q'=>'Is there a free plan?','a'=>'Yes! Our free plan includes everything to get started.'],['q'=>'Can I upgrade anytime?','a'=>'Absolutely. Change plans at any time.'],['q'=>'Do you offer refunds?','a'=>'We offer a 30-day money-back guarantee.'],['q'=>'Is my data secure?','a'=>'All data is encrypted at rest and in transit.']]]);
};
