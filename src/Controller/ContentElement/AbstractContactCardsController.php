<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\Controller\ContentElement;

use Contao\ContentModel;
use Contao\CoreBundle\Controller\ContentElement\AbstractContentElementController;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Derkosmonaut\DepartmentsBundle\Contact\ContactCardFactory;
use Derkosmonaut\DepartmentsBundle\Contact\ContactRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gemeinsame Logik für „Kontaktkarten“ und „Abteilung (Kontakte)“.
 */
abstract class AbstractContactCardsController extends AbstractContentElementController
{
    public function __construct(
        protected readonly ContactRepository $contacts,
        private readonly ContactCardFactory $cardFactory,
    ) {
    }

    /**
     * @return list<array<string, mixed>>
     */
    abstract protected function loadContacts(ContentModel $model): array;

    protected function getResponse(FragmentTemplate $template, ContentModel $model, Request $request): Response
    {
        $show = $this->cardFactory->parseShow($model->dk_show);
        $cards = $this->cardFactory->buildCards($this->loadContacts($model), $show, $model->size);

        // Ohne freigegebene Kontakte nichts ausgeben (auch keine Überschrift)
        if (!$cards) {
            return new Response();
        }

        $template->set('cards', $cards);
        $template->set('show', $show);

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
}
