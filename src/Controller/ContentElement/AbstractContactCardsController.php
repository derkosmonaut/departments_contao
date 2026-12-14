<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\File\Metadata;
use Contao\CoreBundle\Image\Studio\Studio;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Contao\StringUtil;
use Derkosmonaut\DepartmentsBundle\Contact\ContactObfuscator;
use Derkosmonaut\DepartmentsBundle\Contact\ContactRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gemeinsame Logik für „Kontaktkarten“ und „Abteilung“.
 *
 * Welche Angaben sichtbar sind, wird im Inhaltselement festgelegt (dk_show).
 * E-Mail und Telefon gehen nur verschleiert ins HTML.
 */
abstract class AbstractContactCardsController extends AbstractContentElementController
{
    public const SHOW_OPTIONS = ['image', 'position', 'email', 'phone', 'mobile'];

    public function __construct(
        protected readonly ContactRepository $contacts,
        private readonly ContactObfuscator $obfuscator,
        private readonly Studio $studio,
    ) {
    }

    /**
     * @return list<array<string, mixed>>
     */
    abstract protected function loadContacts(ContentModel $model): array;

    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $show = array_intersect(self::SHOW_OPTIONS, StringUtil::deserialize($model->dk_show, true));
        $cards = [];

        foreach ($this->loadContacts($model) as $row) {
            $cards[] = $this->buildCard($row, $show, $model);
        }

        // Ohne freigegebene Kontakte nichts ausgeben (auch keine Überschrift)
        if (!$cards) {
            return new Response();
        }

        $template->set('cards', $cards);
        $template->set('show', array_values($show));

        foreach ($this->getTemplateVars($model) as $key => $value) {
            $template->set($key, $value);
        }

        return $template->getResponse();
    }

    /**
     * Zusätzliche Template-Variablen der einzelnen Elemente.
     *
     * @return array<string, mixed>
     */
    protected function getTemplateVars(ContentModel $model): array
    {
        return [];
    }

    /**
     * @param array<string, mixed> $row
     * @param array<string>        $show
     *
     * @return array<string, mixed>
     */
    private function buildCard(array $row, array $show, ContentModel $model): array
    {
        $name = trim($row['firstname'].' '.$row['lastname']);
        $figure = null;

        if (\in_array('image', $show, true) && $row['dk_image']) {
            $figure = $this->studio
                ->createFigureBuilder()
                ->fromUuid($row['dk_image'])
                ->setSize($model->size)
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
            // Für den Kontakt-Filter: Suchtext (nur sichtbare Angaben) und Abteilungen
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
