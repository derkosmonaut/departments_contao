<?php

declare(strict_types=1);

use Derkosmonaut\DepartmentsBundle\Contact\ContactRepository;
use Derkosmonaut\DepartmentsBundle\Contact\ContactCardFactory;
use Derkosmonaut\DepartmentsBundle\Controller\ContentElement\ContactCardsController;
use Derkosmonaut\DepartmentsBundle\Controller\ContentElement\TeamController;
use Derkosmonaut\DepartmentsBundle\Controller\ContentElement\DepartmentContactsController;

$dkCommon = '{dk_display_legend},dk_show,size;'
    .'{template_legend:hide},customTpl;'
    .'{protected_legend:hide},protected;'
    .'{expert_legend:hide},cssID;'
    .'{invisible_legend:hide},invisible,start,stop';

$GLOBALS['TL_DCA']['tl_content']['palettes'][ContactCardsController::TYPE]
    = '{type_legend},type,headline;{dk_contacts_legend},dk_members;'.$dkCommon;

$GLOBALS['TL_DCA']['tl_content']['palettes'][DepartmentContactsController::TYPE]
    = '{type_legend},type,headline;{dk_contacts_legend},dk_department,dk_scope;'.$dkCommon;

// Mitglieder (sortierbar). Optionen per Callback, nur freigegebene erscheinen im Frontend.
$GLOBALS['TL_DCA']['tl_content']['fields']['dk_members'] = [
    'exclude' => true,
    'inputType' => 'checkboxWizard',
    'eval' => ['multiple' => true, 'mandatory' => true, 'tl_class' => 'clr'],
    'sql' => ['type' => 'blob', 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_content']['fields']['dk_department'] = [
    'exclude' => true,
    'inputType' => 'select',
    'foreignKey' => 'tl_member_department.title',
    'eval' => ['mandatory' => true, 'includeBlankOption' => true, 'chosen' => true, 'tl_class' => 'w50'],
    'sql' => ['type' => 'integer', 'unsigned' => true, 'default' => 0],
    'relation' => ['type' => 'hasOne', 'load' => 'lazy'],
];

$GLOBALS['TL_DCA']['tl_content']['fields']['dk_scope'] = [
    'exclude' => true,
    'inputType' => 'select',
    'options' => [ContactRepository::SCOPE_ALL, ContactRepository::SCOPE_HEADS, ContactRepository::SCOPE_MEMBERS],
    'reference' => &$GLOBALS['TL_LANG']['tl_content']['dk_scope_options'],
    'eval' => ['tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 16, 'default' => ContactRepository::SCOPE_ALL],
];

// Bewusst kleine Auswahl statt aller Mitgliederfelder
$GLOBALS['TL_DCA']['tl_content']['fields']['dk_show'] = [
    'exclude' => true,
    'inputType' => 'checkbox',
    'options' => ContactCardFactory::SHOW_OPTIONS,
    'reference' => &$GLOBALS['TL_LANG']['tl_content']['dk_show_options'],
    'default' => ['image', 'position', 'email', 'phone'],
    'eval' => ['multiple' => true, 'tl_class' => 'clr'],
    'sql' => ['type' => 'blob', 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_content']['palettes'][TeamController::TYPE]
    = '{type_legend},type,headline;'
    .'{dk_team_legend},dk_departments,dk_scope,dk_heading,dk_flat,dk_no_department;'
    .'{dk_filter_legend},dk_filter_fields;'
    .'{dk_display_legend},dk_show,size;'
    .'{template_legend:hide},customTpl;'
    .'{protected_legend:hide},protected;'
    .'{expert_legend:hide},cssID;'
    .'{invisible_legend:hide},invisible,start,stop';

// Abteilungen (sortierbar). Keine Auswahl = alle veröffentlichten, alphabetisch.
$GLOBALS['TL_DCA']['tl_content']['fields']['dk_departments'] = [
    'exclude' => true,
    'inputType' => 'checkboxWizard',
    'foreignKey' => 'tl_member_department.title',
    'eval' => ['multiple' => true, 'tl_class' => 'clr'],
    'sql' => ['type' => 'blob', 'notnull' => false],
    'relation' => ['type' => 'hasMany', 'load' => 'lazy'],
];

// Überschriften-Ebene der Abteilungen; Namen auf den Karten eine Ebene darunter
$GLOBALS['TL_DCA']['tl_content']['fields']['dk_heading'] = [
    'exclude' => true,
    'inputType' => 'select',
    'options' => ['h2', 'h3', 'h4', 'h5'],
    'eval' => ['tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 2, 'default' => 'h2'],
];

// Alle Karten ohne Abteilungsüberschriften hintereinander (jede Person einmal)
$GLOBALS['TL_DCA']['tl_content']['fields']['dk_flat'] = [
    'exclude' => true,
    'inputType' => 'checkbox',
    'eval' => ['tl_class' => 'w50 clr'],
    'sql' => ['type' => 'boolean', 'default' => false],
];

// Freigegebene Personen ohne Abteilung als eigener Block am Ende
$GLOBALS['TL_DCA']['tl_content']['palettes']['__selector__'][] = 'dk_no_department';
$GLOBALS['TL_DCA']['tl_content']['subpalettes']['dk_no_department'] = 'dk_no_department_title';

$GLOBALS['TL_DCA']['tl_content']['fields']['dk_no_department'] = [
    'exclude' => true,
    'inputType' => 'checkbox',
    'eval' => ['submitOnChange' => true, 'tl_class' => 'w50'],
    'sql' => ['type' => 'boolean', 'default' => false],
];

$GLOBALS['TL_DCA']['tl_content']['fields']['dk_no_department_title'] = [
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['maxlength' => 255, 'tl_class' => 'w50 clr'],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => ''],
];

// Filterleiste über den Abteilungen; keine Auswahl = kein Filter
$GLOBALS['TL_DCA']['tl_content']['fields']['dk_filter_fields'] = [
    'exclude' => true,
    'inputType' => 'checkbox',
    'options' => TeamController::FILTER_OPTIONS,
    'reference' => &$GLOBALS['TL_LANG']['tl_content']['dk_filter_fields_options'],
    'default' => TeamController::FILTER_OPTIONS,
    'eval' => ['multiple' => true, 'tl_class' => 'clr'],
    'sql' => ['type' => 'blob', 'notnull' => false],
];

unset($dkCommon);
