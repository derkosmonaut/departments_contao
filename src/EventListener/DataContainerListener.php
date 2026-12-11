<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\EventListener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsCallback;
use Contao\DataContainer;
use Contao\StringUtil;
use Doctrine\DBAL\Connection;

/**
 * Backend-Callbacks: Leitungs-Auswahl, Anzeige „Leitet“ am Mitglied
 * und Aufräumen der Zuordnungen beim Löschen.
 */
class DataContainerListener
{
    public function __construct(private readonly Connection $db)
    {
    }

    /**
     * @return array<int, string>
     */
    #[AsCallback(table: 'tl_member_department', target: 'fields.heads.options')]
    public function getHeadOptions(): array
    {
        $options = [];
        $rows = $this->db->fetchAllAssociative(
            'SELECT id, firstname, lastname, username, email, disable FROM tl_member ORDER BY lastname, firstname',
        );

        foreach ($rows as $row) {
            $name = trim($row['lastname'].', '.$row['firstname'], ', ') ?: $row['username'];
            $label = sprintf('%s (%s)', $name, $row['email'] ?: '–');

            if ($row['disable']) {
                $label .= ' ['.($GLOBALS['TL_LANG']['tl_member_department']['disabledMember'] ?? 'deaktiviert').']';
            }

            $options[(int) $row['id']] = $label;
        }

        return $options;
    }

    /**
     * Mitglieder für das Inhaltselement „Kontaktkarten“.
     *
     * Angeboten werden nur freigegebene Mitglieder. Bereits ausgewählte, die
     * inzwischen nicht mehr freigegeben sind, bleiben gekennzeichnet stehen,
     * damit die Auswahl beim Speichern nicht unbemerkt verloren geht.
     *
     * @return array<int, string>
     */
    #[AsCallback(table: 'tl_content', target: 'fields.dk_members.options')]
    public function getContactMemberOptions(DataContainer|null $dc = null): array
    {
        $selected = [];

        if ($dc && $record = $dc->getCurrentRecord()) {
            $selected = array_map('intval', StringUtil::deserialize($record['dk_members'] ?? null, true));
        }

        $options = [];
        $rows = $this->db->fetchAllAssociative(
            'SELECT id, firstname, lastname, username, dk_position, dk_public FROM tl_member ORDER BY lastname, firstname',
        );

        foreach ($rows as $row) {
            $id = (int) $row['id'];

            if (!$row['dk_public'] && !\in_array($id, $selected, true)) {
                continue;
            }

            $label = trim($row['lastname'].', '.$row['firstname'], ', ') ?: $row['username'];

            if ($row['dk_position']) {
                $label .= ' – '.$row['dk_position'];
            }

            if (!$row['dk_public']) {
                $label .= ' ['.($GLOBALS['TL_LANG']['tl_content']['dk_notPublic'] ?? 'nicht freigegeben').']';
            }

            $options[$id] = $label;
        }

        return $options;
    }

    /**
     * Nur-Lese-Anzeige am Mitglied: welche Abteilungen leitet es?
     */
    #[AsCallback(table: 'tl_member', target: 'fields.member_departments_led.input_field')]
    public function renderLedDepartments(DataContainer $dc): string
    {
        $memberId = (int) $dc->id;
        $titles = [];

        foreach ($this->findDepartmentsWithHead($memberId) as $row) {
            $titles[] = StringUtil::specialchars($row['title']);
        }

        $label = $GLOBALS['TL_LANG']['tl_member']['member_departments_led'] ?? ['Leitet', ''];

        return sprintf(
            '<div class="widget clr"><h3><label>%s</label></h3><p>%s</p><p class="tl_help tl_tip">%s</p></div>',
            $label[0],
            $titles ? implode(', ', $titles) : '–',
            $label[1] ?? '',
        );
    }

    /**
     * Mitglied gelöscht → aus allen Abteilungsleitungen entfernen.
     */
    #[AsCallback(table: 'tl_member', target: 'config.ondelete')]
    public function onMemberDelete(DataContainer $dc): void
    {
        $memberId = (int) $dc->id;

        foreach ($this->findDepartmentsWithHead($memberId) as $row) {
            // Als Strings speichern (wie das Backend-Widget), sonst greift der LIKE-Vorfilter nicht
            $heads = array_values(array_map('strval', array_filter(
                StringUtil::deserialize($row['heads'], true),
                static fn ($id): bool => (int) $id !== $memberId,
            )));

            $this->db->update('tl_member_department', ['heads' => $heads ? serialize($heads) : null], ['id' => $row['id']]);
        }
    }

    /**
     * Abteilung gelöscht → bei allen Mitgliedern austragen.
     */
    #[AsCallback(table: 'tl_member_department', target: 'config.ondelete')]
    public function onDepartmentDelete(DataContainer $dc): void
    {
        $departmentId = (int) $dc->id;

        $rows = $this->db->fetchAllAssociative(
            'SELECT id, member_departments FROM tl_member WHERE member_departments LIKE ?',
            ['%"'.$departmentId.'"%'],
        );

        foreach ($rows as $row) {
            $ids = array_values(array_map('strval', array_filter(
                StringUtil::deserialize($row['member_departments'], true),
                static fn ($id): bool => (int) $id !== $departmentId,
            )));

            $this->db->update('tl_member', ['member_departments' => $ids ? serialize($ids) : null], ['id' => $row['id']]);
        }
    }

    /**
     * @return list<array{id: int|string, title: string, heads: string|null}>
     */
    private function findDepartmentsWithHead(int $memberId): array
    {
        if ($memberId <= 0) {
            return [];
        }

        // Vorfilter per LIKE, exakte Prüfung danach (serialisierte Werte)
        $rows = $this->db->fetchAllAssociative(
            'SELECT id, title, heads FROM tl_member_department WHERE heads LIKE ? ORDER BY title',
            ['%"'.$memberId.'"%'],
        );

        return array_values(array_filter(
            $rows,
            static fn (array $row): bool => \in_array($memberId, array_map('intval', StringUtil::deserialize($row['heads'], true)), true),
        ));
    }
}
