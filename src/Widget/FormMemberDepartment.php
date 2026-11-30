<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\Widget;

use Contao\FormSelect;
use Contao\FrontendUser;
use Contao\StringUtil;
use Contao\System;
use Derkosmonaut\DepartmentsBundle\Department\DepartmentRepository;

/**
 * Formularfeld „Abteilung“.
 *
 * Modus „public“: Select mit allen veröffentlichten, öffentlichen Abteilungen.
 * Modus „member“: Abteilung(en) des eingeloggten Mitglieds. Bei genau einer
 * Abteilung (oder Einstellung „an alle“) wird nichts übertragen, sondern nur
 * ein Hinweis ausgegeben – die Empfänger ermittelt ausschließlich der Server.
 *
 * Ins HTML gelangen nur Abteilungs-IDs und -Namen, niemals E-Mail-Adressen.
 *
 * @property string $department_mode
 * @property string $department_multi
 * @property string $department_recipients
 */
class FormMemberDepartment extends FormSelect
{
    public const TYPE = 'memberDepartment';

    protected $strPrefix = 'widget widget-select widget-member-department';

    /**
     * @var list<array{id: int, title: string, email: string, heads: list<int>}>
     */
    private array $departments = [];

    private bool $hintMode = false;

    private FrontendUser|null $member = null;

    public function __construct($arrAttributes = null)
    {
        parent::__construct($arrAttributes);

        $this->multiple = false;
        $this->member = self::getFrontendUser();

        /** @var DepartmentRepository $repository */
        $repository = System::getContainer()->get(DepartmentRepository::class);

        if ('member' === $this->department_mode) {
            $this->departments = $this->member ? $repository->findForMember((int) $this->member->id) : [];
            $this->hintMode = \count($this->departments) <= 1 || 'all' === $this->department_multi;
        } else {
            $this->departments = $repository->findPublished(true);
        }

        if ($this->hintMode) {
            $this->arrOptions = [];

            return;
        }

        $options = [[
            'value' => '',
            'label' => $GLOBALS['TL_LANG']['MSC']['dk_department_choose'] ?? '-',
        ]];

        foreach ($this->departments as $department) {
            $options[] = [
                'value' => (string) $department['id'],
                'label' => $department['title'],
            ];
        }

        $this->arrOptions = $options;
    }

    public function validate(): void
    {
        if (!$this->hintMode) {
            parent::validate();

            return;
        }

        if (!$this->member) {
            $this->addError($GLOBALS['TL_LANG']['ERR']['dk_department_login'] ?? 'Bitte melden Sie sich an.');

            return;
        }

        if (!$this->departments) {
            $this->addError($GLOBALS['TL_LANG']['ERR']['dk_department_none'] ?? 'Ihnen ist keine Abteilung zugeordnet.');

            return;
        }

        // Absichtlich leer: Abteilung & Empfänger werden im Hook serverseitig ermittelt
        $this->varValue = '';
    }

    /**
     * Auswahl-Modus: Core-Template form_select (Twig in Contao 5.7).
     * Hinweis-Modus: eigenes, schlankes Markup ohne Template-Abhängigkeit,
     * damit es unabhängig von .html5/Twig und auch in Contao 6 funktioniert.
     */
    public function parse($arrAttributes = null): string
    {
        if (!$this->hintMode) {
            return parent::parse($arrAttributes);
        }

        $this->addAttributes($arrAttributes);

        $classes = trim('widget widget-member-department '.$this->class.($this->hasErrors() ? ' error' : ''));
        $html = '<div class="'.StringUtil::specialchars($classes).'">';

        if ($this->label) {
            $html .= '<span class="label">'.StringUtil::specialchars((string) $this->label).'</span>';
        }

        if ($this->hasErrors()) {
            $html .= '<p class="error">'.StringUtil::specialchars($this->getErrorAsString()).'</p>';
        }

        if ($hint = $this->getDepartmentHint()) {
            $html .= '<p class="department-hint">'.$hint.'</p>';
        }

        return $html.'</div>';
    }

    /**
     * Hinweistext (Abteilungsnamen bereits escaped).
     */
    public function getDepartmentHint(): string
    {
        if ($this->hasErrors()) {
            return '';
        }

        if (!$this->member) {
            return $GLOBALS['TL_LANG']['ERR']['dk_department_login'] ?? '';
        }

        if (!$this->departments) {
            return $GLOBALS['TL_LANG']['ERR']['dk_department_none'] ?? '';
        }

        $titles = implode(', ', array_map(
            static fn (array $d): string => StringUtil::specialchars($d['title']),
            $this->departments,
        ));

        return sprintf($GLOBALS['TL_LANG']['MSC']['dk_department_hint'] ?? '%s', $titles);
    }

    private static function getFrontendUser(): FrontendUser|null
    {
        $user = System::getContainer()->get('security.helper')->getUser();

        return $user instanceof FrontendUser ? $user : null;
    }
}
