<?php

$GLOBALS['TL_LANG']['tl_content']['dk_contacts_legend'] = 'Contacts';
$GLOBALS['TL_LANG']['tl_content']['dk_display_legend'] = 'Display';

$GLOBALS['TL_LANG']['tl_content']['dk_members'] = ['Members', 'Only members with "Show as contact in the front end" can be selected. Drag to sort.'];
$GLOBALS['TL_LANG']['tl_content']['dk_department'] = ['Department', 'Only published departments are output.'];
$GLOBALS['TL_LANG']['tl_content']['dk_scope'] = ['People', 'Who from the department should appear? Heads are always listed first.'];
$GLOBALS['TL_LANG']['tl_content']['dk_scope_options'] = [
    'all' => 'Heads and members',
    'heads' => 'Heads only',
    'members' => 'Members only (without heads)',
];
$GLOBALS['TL_LANG']['tl_content']['dk_show'] = ['Visible details', 'Which details should appear on the card? The name is always shown. E-mail and phone are output obfuscated.'];
$GLOBALS['TL_LANG']['tl_content']['dk_show_options'] = [
    'image' => 'Image',
    'position' => 'Position',
    'email' => 'E-mail',
    'phone' => 'Phone',
    'mobile' => 'Mobile',
];
$GLOBALS['TL_LANG']['tl_content']['dk_notPublic'] = 'not approved';

$GLOBALS['TL_LANG']['tl_content']['dk_filter_legend'] = 'Filter';
$GLOBALS['TL_LANG']['tl_content']['dk_filter_fields'] = ['Filter fields', 'Which filters should be shown?'];
$GLOBALS['TL_LANG']['tl_content']['dk_filter_fields_options'] = [
    'name' => 'Name search',
    'department' => 'Department select',
];
$GLOBALS['TL_LANG']['tl_content']['dk_filter_container'] = ['Hide container', 'CSS selector of the area that is hidden as well when there are no matches, e.g. ".mod_article" for the whole article with headline and text. Leave empty to hide only the content element.'];
