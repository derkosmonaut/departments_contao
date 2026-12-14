<?php

declare(strict_types=1);

use Derkosmonaut\DepartmentsBundle\Contact\ContactRepository;
use Derkosmonaut\DepartmentsBundle\Controller\ContentElement\AbstractContactCardsController;
use Derkosmonaut\DepartmentsBundle\Controller\ContentElement\ContactCardsController;
use Derkosmonaut\DepartmentsBundle\Controller\ContentElement\ContactFilterController;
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
    'options' => AbstractContactCardsController::SHOW_OPTIONS,
    'reference' => &$GLOBALS['TL_LANG']['tl_content']['dk_show_options'],
    'default' => ['image', 'position', 'email', 'phone'],
    'eval' => ['multiple' => true, 'tl_class' => 'clr'],
    'sql' => ['type' => 'blob', 'notnull' => false],
];

$GLOBALS['TL_DCA']['tl_content']['palettes'][ContactFilterController::TYPE]
    = '{type_legend},type,headline;{dk_filter_legend},dk_filter_fields,dk_filter_container;'
    .'{template_legend:hide},customTpl;'
    .'{protected_legend:hide},protected;'
    .'{expert_legend:hide},cssID;'
    .'{invisible_legend:hide},invisible,start,stop';

$GLOBALS['TL_DCA']['tl_content']['fields']['dk_filter_fields'] = [
    'exclude' => true,
    'inputType' => 'checkbox',
    'options' => ContactFilterController::FIELD_OPTIONS,
    'reference' => &$GLOBALS['TL_LANG']['tl_content']['dk_filter_fields_options'],
    'default' => ContactFilterController::FIELD_OPTIONS,
    'eval' => ['multiple' => true, 'tl_class' => 'w50'],
    'sql' => ['type' => 'blob', 'notnull' => false],
];

// Container, der bei leerer Liste mit ausgeblendet wird (z. B. der Artikel mit Überschrift und Text)
$GLOBALS['TL_DCA']['tl_content']['fields']['dk_filter_container'] = [
    'exclude' => true,
    'inputType' => 'text',
    'default' => '.mod_article',
    'eval' => ['maxlength' => 255, 'decodeEntities' => true, 'tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 255, 'default' => '.mod_article'],
];

unset($dkCommon);
