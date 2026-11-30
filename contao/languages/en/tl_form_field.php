<?php

$GLOBALS['TL_LANG']['tl_form_field']['department_mode'] = ['Mode', 'Where does the department come from?'];
$GLOBALS['TL_LANG']['tl_form_field']['department_mode_options'] = [
    'public' => 'Chosen by visitor',
    'member' => 'Department of the logged-in member',
];
$GLOBALS['TL_LANG']['tl_form_field']['department_recipients'] = ['Recipients', 'Who receives the message in addition to the form recipients?'];
$GLOBALS['TL_LANG']['tl_form_field']['department_recipients_options'] = [
    'fallback' => 'Heads, otherwise general address',
    'heads' => 'Heads only',
    'general' => 'General address only',
    'both' => 'Heads and general address',
];
$GLOBALS['TL_LANG']['tl_form_field']['department_multi'] = ['Multiple departments', 'What happens if the member belongs to several departments?'];
$GLOBALS['TL_LANG']['tl_form_field']['department_multi_options'] = [
    'select' => 'Let the member choose from their departments',
    'all' => 'Send to all of their departments',
];
