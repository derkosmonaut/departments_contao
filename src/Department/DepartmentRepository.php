<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\Department;

use Contao\StringUtil;
use Contao\Validator;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\ParameterType;

/**
 * Liest Abteilungen und ermittelt Empfängeradressen.
 *
 * Wichtig: Die E-Mail-Adressen verlassen diese Klasse nur in Richtung
 * Mailversand (PrepareFormDataListener) – nie in Richtung Frontend.
 *
 * @phpstan-type Department array{id: int, title: string, email: string, heads: list<int>}
 */
final class DepartmentRepository
{
    public const RECIPIENTS_HEADS = 'heads';
    public const RECIPIENTS_GENERAL = 'general';
    public const RECIPIENTS_BOTH = 'both';
    public const RECIPIENTS_FALLBACK = 'fallback';

    public function __construct(private readonly Connection $db)
    {
    }

    /**
     * @return list<Department>
     */
    public function findPublished(bool $publicOnly = false): array
    {
        $sql = 'SELECT id, title, email, heads FROM tl_member_department WHERE published = 1';

        if ($publicOnly) {
            $sql .= ' AND public = 1';
        }

        $sql .= ' ORDER BY title';

        return array_map($this->hydrate(...), $this->db->fetchAllAssociative($sql));
    }

    /**
     * Veröffentlichte Abteilungen mit Kurzbeschreibung für das Team-Element.
     * Mit IDs: in dieser Reihenfolge, sonst alle alphabetisch.
     *
     * @param list<int> $ids
     *
     * @return list<array{id: int, title: string, description: string}>
     */
    public function findForTeam(array $ids = []): array
    {
        $rows = $this->db->fetchAllAssociative(
            'SELECT id, title, description FROM tl_member_department WHERE published = 1 ORDER BY title',
        );

        $departments = [];

        foreach ($rows as $row) {
            $departments[(int) $row['id']] = [
                'id' => (int) $row['id'],
                'title' => (string) $row['title'],
                'description' => (string) $row['description'],
            ];
        }

        if (!$ids) {
            return array_values($departments);
        }

        $result = [];

        foreach ($ids as $id) {
            if (isset($departments[$id])) {
                $result[] = $departments[$id];
            }
        }

        return $result;
    }

    /**
     * Abteilungen eines Mitglieds: zugeordnete + geleitete (Leitung gehört implizit dazu).
     *
     * @return list<Department>
     */
    public function findForMember(int $memberId): array
    {
        if ($memberId <= 0) {
            return [];
        }

        $assigned = array_map(
            'intval',
            StringUtil::deserialize(
                $this->db->fetchOne('SELECT member_departments FROM tl_member WHERE id = ?', [$memberId]),
                true,
            ),
        );

        return array_values(array_filter(
            $this->findPublished(),
            static fn (array $d): bool => \in_array($d['id'], $assigned, true) || \in_array($memberId, $d['heads'], true),
        ));
    }

    /**
     * @param list<Department> $departments
     *
     * @return list<string>
     */
    public function collectRecipients(array $departments, string $mode): array
    {
        $emails = [];

        foreach ($departments as $department) {
            $heads = $this->findActiveHeadEmails($department['heads']);
            $general = Validator::isEmail($department['email']) ? [$department['email']] : [];

            $emails = [...$emails, ...match ($mode) {
                self::RECIPIENTS_HEADS => $heads,
                self::RECIPIENTS_GENERAL => $general,
                self::RECIPIENTS_BOTH => [...$heads, ...$general],
                default => $heads ?: $general, // RECIPIENTS_FALLBACK
            }];
        }

        $emails = array_filter(array_map('trim', $emails), [Validator::class, 'isEmail']);

        // Duplikate unabhängig von Groß-/Kleinschreibung entfernen
        $unique = [];

        foreach ($emails as $email) {
            $unique[strtolower($email)] ??= $email;
        }

        return array_values($unique);
    }

    /**
     * Nur aktive Mitglieder (nicht deaktiviert, innerhalb start/stop).
     * Kontakt-E-Mail hat Vorrang vor der Mitglieds-E-Mail.
     *
     * @param list<int> $memberIds
     *
     * @return list<string>
     */
    private function findActiveHeadEmails(array $memberIds): array
    {
        if (!$memberIds) {
            return [];
        }

        $time = (string) time();

        return $this->db->fetchFirstColumn(
            "SELECT COALESCE(NULLIF(dk_email, ''), email) AS email FROM tl_member
              WHERE id IN (?)
                AND disable != '1'
                AND (start = '' OR start <= ?)
                AND (stop = '' OR stop > ?)
                AND (dk_email != '' OR email != '')",
            [$memberIds, $time, $time],
            [ArrayParameterType::INTEGER, ParameterType::STRING, ParameterType::STRING],
        );
    }

    /**
     * @param array<string, mixed> $row
     *
     * @return Department
     */
    private function hydrate(array $row): array
    {
        return [
            'id' => (int) $row['id'],
            'title' => (string) $row['title'],
            'email' => trim((string) $row['email']),
            'heads' => array_values(array_map('intval', StringUtil::deserialize($row['heads'], true))),
        ];
    }
}
