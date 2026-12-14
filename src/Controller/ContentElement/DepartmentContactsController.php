<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Derkosmonaut\DepartmentsBundle\Contact\ContactRepository;

/**
 * Inhaltselement „Abteilung“: Leitung und/oder Mitglieder einer Abteilung.
 * Die Leitung steht immer zuerst, die übrigen alphabetisch nach Nachname.
 */
#[AsContentElement(self::TYPE, category: 'includes')]
class DepartmentContactsController extends AbstractContactCardsController
{
    public const TYPE = 'dk_department_contacts';

    protected function loadContacts(ContentModel $model): array
    {
        return $this->contacts->findByDepartment(
            (int) $model->dk_department,
            (string) ($model->dk_scope ?: ContactRepository::SCOPE_ALL),
        );
    }

    protected function getTemplateVars(ContentModel $model): array
    {
        return ['department_id' => (int) $model->dk_department];
    }
}
