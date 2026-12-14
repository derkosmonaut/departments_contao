<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\Contact;

use Contao\StringUtil;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\ParameterType;

/**
 * Liest Mitglieder für die Kontaktkarten.
 *
 * Es werden nur freigegebene (dk_public) und aktive Mitglieder geliefert.
 *
 * @phpstan-type ContactRow array{id: int, firstname: string, lastname: string, email: string, phone: string, mobile: string, dk_position: string, dk_image: string|null, isHead: bool, departments: list<int>}
 */
final class ContactRepository
{
    public const SCOPE_HEADS = 'heads';
    public const SCOPE_ALL = 'all';
    public const SCOPE_MEMBERS = 'members';

    public function __construct(private readonly Connection $db)
    {
    }

    /**
     * Mitglieder in der übergebenen Reihenfolge.
     *
     * @param list<int> $ids
     *
     * @return list<ContactRow>
     */
    public function findByIds(array $ids, array $headIds = []): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));

        if (!$ids) {
            return [];
        }

        $time = (string) time();

        $rows = $this->db->fetchAllAssociative(
            "SELECT id, firstname, lastname, email, dk_email, phone, mobile, dk_position, dk_image, member_departments
               FROM tl_member
              WHERE id IN (?)
                AND dk_public = 1
                AND disable != '1'
                AND (start = '' OR start <= ?)
                AND (stop = '' OR stop > ?)",
            [$ids, $time, $time],
            [ArrayParameterType::INTEGER, ParameterType::STRING, ParameterType::STRING],
        );

        $byId = [];
        $published = $this->getPublishedDepartmentHeads();

        foreach ($rows as $row) {
            $id = (int) $row['id'];

            // Abteilungen des Mitglieds: zugeordnete + geleitete (nur veröffentlichte)
            $assigned = array_map('intval', StringUtil::deserialize($row['member_departments'], true));
            $departments = [];

            foreach ($published as $departmentId => $heads) {
                if (\in_array($departmentId, $assigned, true) || \in_array($id, $heads, true)) {
                    $departments[] = $departmentId;
                }
            }

            $byId[$id] = [
                'id' => $id,
                'firstname' => (string) $row['firstname'],
                'lastname' => (string) $row['lastname'],
                // Kontakt-E-Mail hat Vorrang vor der Mitglieds-E-Mail
                'email' => trim((string) $row['dk_email']) ?: trim((string) $row['email']),
                'phone' => trim((string) $row['phone']),
                'mobile' => trim((string) $row['mobile']),
                'dk_position' => (string) $row['dk_position'],
                'dk_image' => $row['dk_image'] ?: null,
                'isHead' => \in_array($id, $headIds, true),
                'departments' => $departments,
            ];
        }

        $result = [];

        foreach ($ids as $id) {
            if (isset($byId[$id])) {
                $result[] = $byId[$id];
            }
        }

        return $result;
    }

    /**
     * Freigegebene Mitglieder ohne (veröffentlichte) Abteilung, alphabetisch.
     *
     * @return list<ContactRow>
     */
    public function findWithoutDepartment(): array
    {
        $ids = array_map('intval', $this->db->fetchFirstColumn(
            'SELECT id FROM tl_member WHERE dk_public = 1 ORDER BY lastname, firstname',
        ));

        return array_values(array_filter(
            $this->findByIds($ids),
            static fn (array $row): bool => [] === $row['departments'],
        ));
    }

    /**
     * @return array<int, list<int>> Abteilungs-ID => Leitungs-IDs
     */
    private function getPublishedDepartmentHeads(): array
    {
        $result = [];

        foreach ($this->db->fetchAllAssociative('SELECT id, heads FROM tl_member_department WHERE published = 1') as $row) {
            $result[(int) $row['id']] = array_values(array_map('intval', StringUtil::deserialize($row['heads'], true)));
        }

        return $result;
    }

    /**
     * Mitglieder einer veröffentlichten Abteilung. Leitung immer zuerst.
     *
     * @return list<ContactRow>
     */
    public function findByDepartment(int $departmentId, string $scope = self::SCOPE_ALL): array
    {
        if ($departmentId <= 0) {
            return [];
        }

        $heads = $this->db->fetchOne(
            'SELECT heads FROM tl_member_department WHERE id = ? AND published = 1',
            [$departmentId],
        );

        if (false === $heads) {
            return [];
        }

        $headIds = array_values(array_map('intval', StringUtil::deserialize($heads, true)));

        if (self::SCOPE_HEADS === $scope) {
            return $this->findByIds($headIds, $headIds);
        }

        // Vorfilter per LIKE, exakte Prüfung nach dem Deserialisieren
        $rows = $this->db->fetchAllAssociative(
            'SELECT id, member_departments FROM tl_member WHERE member_departments LIKE ? ORDER BY lastname, firstname',
            ['%"'.$departmentId.'"%'],
        );

        $memberIds = [];

        foreach ($rows as $row) {
            $assigned = array_map('intval', StringUtil::deserialize($row['member_departments'], true));

            if (\in_array($departmentId, $assigned, true) && !\in_array((int) $row['id'], $headIds, true)) {
                $memberIds[] = (int) $row['id'];
            }
        }

        if (self::SCOPE_MEMBERS === $scope) {
            return $this->findByIds($memberIds, $headIds);
        }

        return $this->findByIds([...$headIds, ...$memberIds], $headIds);
    }
}
