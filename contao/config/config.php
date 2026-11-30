<?php

declare(strict_types=1);

use Derkosmonaut\DepartmentsBundle\Widget\FormMemberDepartment;

// Backend-Modul unter „Benutzerverwaltung“ (Mitglieder, Mitgliedergruppen, …)
$GLOBALS['BE_MOD']['accounts']['member_department'] = [
    'tables' => ['tl_member_department'],
];

// Formularfeld
$GLOBALS['TL_FFL'][FormMemberDepartment::TYPE] = FormMemberDepartment::class;
