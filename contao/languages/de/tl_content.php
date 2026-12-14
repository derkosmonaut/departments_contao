<?php

$GLOBALS['TL_LANG']['tl_content']['dk_contacts_legend'] = 'Kontakte';
$GLOBALS['TL_LANG']['tl_content']['dk_display_legend'] = 'Anzeige';

$GLOBALS['TL_LANG']['tl_content']['dk_members'] = ['Mitglieder', 'Zur Auswahl stehen nur Mitglieder mit „Im Frontend als Kontakt anzeigen“. Per Ziehen sortieren.'];
$GLOBALS['TL_LANG']['tl_content']['dk_department'] = ['Abteilung', 'Nur veröffentlichte Abteilungen werden ausgegeben.'];
$GLOBALS['TL_LANG']['tl_content']['dk_scope'] = ['Personen', 'Wer aus der Abteilung soll erscheinen? Die Leitung steht immer zuerst.'];
$GLOBALS['TL_LANG']['tl_content']['dk_scope_options'] = [
    'all' => 'Leitung und Mitglieder',
    'heads' => 'Nur Leitung',
    'members' => 'Nur Mitglieder (ohne Leitung)',
];
$GLOBALS['TL_LANG']['tl_content']['dk_show'] = ['Sichtbare Angaben', 'Welche Angaben sollen auf der Karte erscheinen? Der Name wird immer angezeigt. E-Mail und Telefon werden verschleiert ausgegeben.'];
$GLOBALS['TL_LANG']['tl_content']['dk_show_options'] = [
    'image' => 'Bild',
    'position' => 'Position',
    'email' => 'E-Mail',
    'phone' => 'Telefon',
    'mobile' => 'Mobil',
];
$GLOBALS['TL_LANG']['tl_content']['dk_notPublic'] = 'nicht freigegeben';

$GLOBALS['TL_LANG']['tl_content']['dk_team_legend'] = 'Team';
$GLOBALS['TL_LANG']['tl_content']['dk_departments'] = ['Abteilungen', 'Auswählen und per Ziehen sortieren. Ohne Auswahl werden alle veröffentlichten Abteilungen alphabetisch ausgegeben. Abteilungen ohne freigegebene Personen erscheinen nicht.'];
$GLOBALS['TL_LANG']['tl_content']['dk_heading'] = ['Überschrift der Abteilungen', 'HTML-Tag der Abteilungsüberschriften (h2–h5). Die Namen auf den Karten stehen eine Ebene darunter.'];
$GLOBALS['TL_LANG']['tl_content']['dk_filter_legend'] = 'Filter';
$GLOBALS['TL_LANG']['tl_content']['dk_filter_fields'] = ['Filterleiste', 'Welche Filter sollen über den Abteilungen erscheinen? Ohne Auswahl gibt es keine Filterleiste.'];
$GLOBALS['TL_LANG']['tl_content']['dk_filter_fields_options'] = [
    'name' => 'Namenssuche',
    'department' => 'Abteilungsauswahl',
];
$GLOBALS['TL_LANG']['tl_content']['dk_flat'] = ['Ohne Abteilungsüberschriften ausgeben', 'Alle Karten stehen hintereinander, ohne Überschriften und Kurzbeschreibungen. Wer in mehreren Abteilungen ist, erscheint nur einmal. Die Namen bekommen die gewählte Überschriften-Ebene.'];
$GLOBALS['TL_LANG']['tl_content']['dk_no_department'] = ['Personen ohne Abteilung ausgeben', 'Freigegebene Personen, die keiner veröffentlichten Abteilung angehören, erscheinen als eigener Block am Ende.'];
$GLOBALS['TL_LANG']['tl_content']['dk_no_department_title'] = ['Überschrift für Personen ohne Abteilung', 'Leer lassen für „Weitere Ansprechpartner“.'];
