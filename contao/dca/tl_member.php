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
