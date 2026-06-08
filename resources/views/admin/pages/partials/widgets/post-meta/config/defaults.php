<?php
$widgetDefaults['post-meta'] = function($base) {
    return array_merge($base,['author'=>true,'date'=>true,'category'=>true,'comments'=>true]);
};
