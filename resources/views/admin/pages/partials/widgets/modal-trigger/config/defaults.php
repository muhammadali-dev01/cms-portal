<?php
$widgetDefaults['modal-trigger'] = function($base) {
    return array_merge($base,['triggerText'=>'Open Modal','triggerBg'=>'#0ea5e9','modalTitle'=>'Modal Title','modalContent'=>'<p>Modal content goes here.</p>','modalId'=>'m_'.substr(md5(uniqid()),0,6)]);
};
