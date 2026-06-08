<?php
$widgetDefaults['breadcrumbs'] = function($base) {
    return array_merge($base,['items'=>[['label'=>'Home','link'=>'#'],['label'=>'Products','link'=>'#'],['label'=>'Current Page','link'=>'']],'separator'=>'/']);
};
