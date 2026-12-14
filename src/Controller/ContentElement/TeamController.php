<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsContentElement;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\StringUtil;
use Derkosmonaut\DepartmentsBundle\Contact\ContactCardFactory;
use Derkosmonaut\DepartmentsBundle\Contact\ContactRepository;
use Derkosmonaut\DepartmentsBundle\Department\DepartmentRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Inhaltselement „Team“: komplette Team-Seite in einem Element.
 *
 * Optional eine Filterleiste (Namenssuche, Abteilungsauswahl), darunter pro
 * Abteilung Überschrift, Kurzbeschreibung und die Kontaktkarten.
 * Abteilungen ohne freigegebene Personen werden nicht ausgegeben.
 */
#[AsContentElement(self::TYPE, category: 'includes')]
class TeamController extends AbstractContentElementController
{
    public const TYPE = 'dk_team';

    public const FILTER_OPTIONS = ['name', 'department'];

    private const HEADINGS = ['h2', 'h3', 'h4', 'h5'];

    public function __construct(
        private readonly DepartmentRepository $departments,
        private readonly ContactRepository $contacts,
        private readonly ContactCardFactory $cardFactory,
    ) {
    }

    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $show = $this->cardFactory->parseShow($model->dk_show);
        $scope = (string) ($model->dk_scope ?: ContactRepository::SCOPE_ALL);
        $ids = array_values(array_map('intval', StringUtil::deserialize($model->dk_departments, true)));
        $sections = [];

        foreach ($this->departments->findForTeam($ids) as $department) {
            $cards = $this->cardFactory->buildCards(
                $this->contacts->findByDepartment($department['id'], $scope),
                $show,
                $model->size,
            );

            if ($cards) {
                $sections[] = [...$department, 'cards' => $cards];
            }
        }

        // Für die Abteilungsauswahl im Filter (nur echte Abteilungen)
        $filterDepartments = array_map(
            static fn (array $s): array => ['id' => $s['id'], 'title' => $s['title']],
            $sections,
        );

        // Personen ohne Abteilung als eigener Block am Ende
        if ($model->dk_no_department) {
            $cards = $this->cardFactory->buildCards($this->contacts->findWithoutDepartment(), $show, $model->size);

            if ($cards) {
                $sections[] = [
                    'id' => '',
                    'title' => trim((string) $model->dk_no_department_title)
                        ?: ($GLOBALS['TL_LANG']['MSC']['dk_team_no_department'] ?? ''),
                    'description' => '',
                    'cards' => $cards,
                ];
            }
        }

        if (!$sections) {
            return new Response();
        }

        $heading = \in_array($model->dk_heading, self::HEADINGS, true) ? $model->dk_heading : 'h2';
        $level = (int) substr($heading, 1);
        $flat = (bool) $model->dk_flat;

        // Ohne Abteilungsüberschriften: eine Liste, jede Person nur einmal
        if ($flat) {
            $seen = [];
            $cards = [];

            foreach ($sections as $section) {
                foreach ($section['cards'] as $card) {
                    if (!isset($seen[$card['id']])) {
                        $seen[$card['id']] = true;
                        $cards[] = $card;
                    }
                }
            }

            $sections = [['id' => '', 'title' => '', 'description' => '', 'cards' => $cards]];
        }

        $template->set('element_id', (int) $model->id);
        $template->set('sections', $sections);
        $template->set('flat', $flat);
        $template->set('filter_departments', $filterDepartments);
        $template->set('show', $show);
        $template->set('department_heading', $heading);
        // Mit Abteilungsüberschriften stehen die Namen eine Ebene darunter
        $template->set('card_heading', $flat ? $heading : 'h'.min($level + 1, 6));
        $template->set('filter_fields', array_values(array_intersect(
            self::FILTER_OPTIONS,
            StringUtil::deserialize($model->dk_filter_fields, true),
        )));

        return $template->getResponse();
    }
}
