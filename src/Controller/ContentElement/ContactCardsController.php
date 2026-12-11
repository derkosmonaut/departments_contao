<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\StringUtil;

/**
 * Inhaltselement „Kontaktkarten“: ausgewählte Mitglieder in der gewählten Reihenfolge.
 */
#[AsContentElement(self::TYPE, category: 'includes')]
class ContactCardsController extends AbstractContactCardsController
{
    public const TYPE = 'dk_contact_cards';

    protected function loadContacts(ContentModel $model): array
    {
        $ids = array_map('intval', StringUtil::deserialize($model->dk_members, true));

        return $this->contacts->findByIds($ids);
    }
}
