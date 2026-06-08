<?php
$widgetDefaults['countdown'] = function($base) {
    return array_merge($base,['targetDate'=>date('Y-m-d\TH:i',strtotime('+30 days')),'labelsDay'=>'Days','labelsHour'=>'Hours','labelsMin'=>'Minutes','labelsSec'=>'Seconds','color'=>'#0ea5e9','bgColor'=>'#f8fafc']);
};
