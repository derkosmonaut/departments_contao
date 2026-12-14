<?php

declare(strict_types=1);

use Contao\CoreBundle\DataContainer\PaletteManipulator;

// Zugehörigkeit (Mehrfachauswahl). Nicht feEditable → im Frontend nicht änderbar.
$GLOBALS['TL_DCA']['tl_member']['fields']['member_departments'] = [
    'exclude' => true,
    'filter' => true,
    'inputType' => 'checkbox',
    'foreignKey' => 'tl_member_department.title',
    'eval' => ['multiple' => true, 'tl_class' => 'clr'],
    'sql' => ['type' => 'blob', 'notnull' => false],
    'relation' => ['type' => 'hasMany', 'load' => 'lazy'],
];

// Nur Anzeige: welche Abteilungen leitet das Mitglied? (gepflegt an der Abteilung)
$GLOBALS['TL_DCA']['tl_member']['fields']['member_departments_led'] = [
    'exclude' => true,
    'eval' => ['doNotShow' => true, 'doNotCopy' => true],
];

PaletteManipulator::create()
    ->addLegend('departments_legend', 'groups_legend', PaletteManipulator::POSITION_AFTER)
    ->addField(['member_departments', 'member_departments_led'], 'departments_legend', PaletteManipulator::POSITION_APPEND)
    ->applyToPalette('default', 'tl_member')
;

// Kontaktkarte: Freigabe, Position, Bild
$GLOBALS['TL_DCA']['tl_member']['fields']['dk_public'] = [
    'exclude' => true,
    'filter' => true,
    'inputType' => 'checkbox',
    'eval' => ['tl_class' => 'clr'],
    'sql' => ['type' => 'boolean', 'default' => false],
];

$GLOBALS['TL_DCA']['tl_member']['fields']['dk_position'] = [
    'exclude' => true,
    'search' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => ''],
];

// Kontakt-E-Mail für Karte und Formular-Empfänger. Optional, darf bei mehreren
// Mitgliedern gleich sein (z. B. vertrieb@…). Leer = Mitglieds-E-Mail.
$GLOBALS['TL_DCA']['tl_member']['fields']['dk_email'] = [
    'exclude' => true,
    'search' => true,
    'inputType' => 'text',
    'eval' => ['rgxp' => 'email', 'maxlength' => 255, 'decodeEntities' => true, 'tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => ''],
];

$GLOBALS['TL_DCA']['tl_member']['fields']['dk_image'] = [
    'exclude' => true,
    'inputType' => 'fileTree',
    'eval' => ['filesOnly' => true, 'fieldType' => 'radio', 'extensions' => '%contao.image.valid_extensions%', 'tl_class' => 'clr'],
    'sql' => ['type' => 'binary', 'length' => 16, 'fixed' => true, 'notnull' => false],
];

PaletteManipulator::create()
    ->addLegend('dk_contact_legend', 'departments_legend', PaletteManipulator::POSITION_AFTER)
    ->addField(['dk_public', 'dk_position', 'dk_email', 'dk_image'], 'dk_contact_legend', PaletteManipulator::POSITION_APPEND)
    ->applyToPalette('default', 'tl_member')
;
