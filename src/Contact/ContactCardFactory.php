<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\Contact;

use Contao\CoreBundle\File\Metadata;
use Contao\CoreBundle\Image\Studio\Studio;
use Contao\StringUtil;

/**
 * Baut aus Mitglieder-Daten die Template-Daten einer Kontaktkarte.
 *
 * Nur die im Inhaltselement gewählten Angaben werden übernommen.
 * E-Mail und Telefon gehen ausschließlich verschleiert ins Template.
 */
final class ContactCardFactory
{
    public const SHOW_OPTIONS = ['image', 'position', 'email', 'phone', 'mobile'];

    public function __construct(
        private readonly ContactObfuscator $obfuscator,
        private readonly Studio $studio,
    ) {
    }

    /**
     * @return list<string>
     */
    public function parseShow(mixed $value): array
    {
        return array_values(array_intersect(self::SHOW_OPTIONS, StringUtil::deserialize($value, true)));
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @param list<string>               $show
     *
     * @return list<array<string, mixed>>
     */
    public function buildCards(array $rows, array $show, mixed $imageSize): array
    {
        return array_map(fn (array $row): array => $this->buildCard($row, $show, $imageSize), $rows);
    }

    /**
     * @param array<string, mixed> $row
     * @param list<string>         $show
     *
     * @return array<string, mixed>
     */
    public function buildCard(array $row, array $show, mixed $imageSize): array
    {
        $name = trim($row['firstname'].' '.$row['lastname']);
        $figure = null;

        if (\in_array('image', $show, true) && $row['dk_image']) {
            $figure = $this->studio
                ->createFigureBuilder()
                ->fromUuid($row['dk_image'])
                ->setSize($imageSize)
                ->setOverwriteMetadata(new Metadata([Metadata::VALUE_ALT => $name]))
                ->buildIfResourceExists()
            ;
        }

        $contact = fn (string $key): string|null => \in_array($key, $show, true) && '' !== $row[$key]
            ? $this->obfuscator->encode($row[$key])
            : null;

        $position = \in_array('position', $show, true) ? $row['dk_position'] : '';

        return [
            'id' => $row['id'],
            'name' => $name,
            // Für die Filterung: Suchtext (nur sichtbare Angaben) und Abteilungen
            'search' => trim($name.' '.$position),
            'departments' => $row['departments'],
            'isHead' => $row['isHead'],
            'position' => $position,
            'figure' => $figure,
            'email' => $contact('email'),
            'phone' => $contact('phone'),
            'mobile' => $contact('mobile'),
        ];
    }
}
