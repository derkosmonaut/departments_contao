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

$GLOBALS['TL_LANG']['tl_content']['dk_team_legend'] = 'Team';
$GLOBALS['TL_LANG']['tl_content']['dk_departments'] = ['Departments', 'Select and drag to sort. Without a selection all published departments are shown alphabetically. Departments without approved people are skipped.'];
$GLOBALS['TL_LANG']['tl_content']['dk_heading'] = ['Department headline', 'Names on the cards use the next lower level.'];
$GLOBALS['TL_LANG']['tl_content']['dk_filter_legend'] = 'Filter';
$GLOBALS['TL_LANG']['tl_content']['dk_filter_fields'] = ['Filter bar', 'Which filters should appear above the departments? Without a selection there is no filter bar.'];
$GLOBALS['TL_LANG']['tl_content']['dk_filter_fields_options'] = [
    'name' => 'Name search',
    'department' => 'Department select',
];
$GLOBALS['TL_LANG']['tl_content']['dk_flat'] = ['Output without department headlines', 'All cards in one row, without headlines and descriptions. People in several departments appear only once. Names use the selected headline level.'];
$GLOBALS['TL_LANG']['tl_content']['dk_no_department'] = ['Output people without department', 'Approved people who do not belong to a published department appear as a separate block at the end.'];
$GLOBALS['TL_LANG']['tl_content']['dk_no_department_title'] = ['Headline for people without department', 'Leave empty for "Further contacts".'];
