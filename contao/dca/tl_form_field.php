<?php

declare(strict_types=1);

use Derkosmonaut\DepartmentsBundle\Department\DepartmentRepository;
use Derkosmonaut\DepartmentsBundle\Widget\FormMemberDepartment;

$GLOBALS['TL_DCA']['tl_form_field']['palettes']['__selector__'][] = 'department_mode';

$GLOBALS['TL_DCA']['tl_form_field']['palettes'][FormMemberDepartment::TYPE]
    = '{type_legend},type,name,label;'
    .'{fconfig_legend},mandatory,department_mode,department_recipients;'
    .'{expert_legend:hide},class,accesskey,chosen;'
    .'{template_legend:hide},customTpl;'
    .'{invisible_legend:hide},invisible';

$GLOBALS['TL_DCA']['tl_form_field']['subpalettes']['department_mode_member'] = 'department_multi';

$GLOBALS['TL_DCA']['tl_form_field']['fields']['department_mode'] = [
    'exclude' => true,
    'inputType' => 'select',
    'options' => ['public', 'member'],
    'reference' => &$GLOBALS['TL_LANG']['tl_form_field']['department_mode_options'],
    'eval' => ['submitOnChange' => true, 'tl_class' => 'w50 clr'],
    'sql' => ['type' => 'string', 'length' => 16, 'default' => 'public'],
];

$GLOBALS['TL_DCA']['tl_form_field']['fields']['department_recipients'] = [
    'exclude' => true,
    'inputType' => 'select',
    'options' => [
        DepartmentRepository::RECIPIENTS_FALLBACK,
        DepartmentRepository::RECIPIENTS_HEADS,
        DepartmentRepository::RECIPIENTS_GENERAL,
        DepartmentRepository::RECIPIENTS_BOTH,
    ],
    'reference' => &$GLOBALS['TL_LANG']['tl_form_field']['department_recipients_options'],
    'eval' => ['tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 16, 'default' => DepartmentRepository::RECIPIENTS_FALLBACK],
];

$GLOBALS['TL_DCA']['tl_form_field']['fields']['department_multi'] = [
    'exclude' => true,
    'inputType' => 'select',
    'options' => ['select', 'all'],
    'reference' => &$GLOBALS['TL_LANG']['tl_form_field']['department_multi_options'],
    'eval' => ['tl_class' => 'w50'],
    'sql' => ['type' => 'string', 'length' => 16, 'default' => 'select'],
];
