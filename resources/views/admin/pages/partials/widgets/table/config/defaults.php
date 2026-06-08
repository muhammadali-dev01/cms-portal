<?php
$widgetDefaults['table'] = function($base) {
    return array_merge($base,['headers'=>['Name','Role','Email'],'rows'=>[['Alice','Developer','alice@example.com'],['Bob','Designer','bob@example.com'],['Carol','Manager','carol@example.com']],'striped'=>true,'bordered'=>true]);
};
