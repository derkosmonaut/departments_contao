<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\StringUtil;
use Derkosmonaut\DepartmentsBundle\Department\DepartmentRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Inhaltselement „Kontakt-Filter“: Namenssuche und Abteilungsauswahl.
 *
 * Filtert clientseitig alle Kontaktkarten der Seite und blendet Abteilungsblöcke
 * ohne Treffer aus. Es werden keine Kontaktdaten geladen oder übertragen.
 */
#[AsContentElement(self::TYPE, category: 'includes')]
class ContactFilterController extends AbstractContentElementController
{
    public const TYPE = 'dk_contact_filter';

    public const FIELD_OPTIONS = ['name', 'department'];

    public function __construct(private readonly DepartmentRepository $departments)
    {
    }

    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $fields = array_values(array_intersect(self::FIELD_OPTIONS, StringUtil::deserialize($model->dk_filter_fields, true)));

        if (!$fields) {
            $fields = self::FIELD_OPTIONS;
        }

        $departments = array_map(
            static fn (array $d): array => ['id' => $d['id'], 'title' => $d['title']],
            $this->departments->findPublished(),
        );

        $template->set('element_id', (int) $model->id);
        $template->set('fields', $fields);
        $template->set('departments', $departments);
        $template->set('container', trim((string) $model->dk_filter_container));

        return $template->getResponse();
    }
}
