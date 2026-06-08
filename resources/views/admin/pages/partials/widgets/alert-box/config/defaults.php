<?php
$widgetDefaults['alert-box'] = function($base) {
    return array_merge($base,['type'=>'info','title'=>'Notice','message'=>'This is an informational alert.','dismissible'=>true,'icon'=>true]);
};
