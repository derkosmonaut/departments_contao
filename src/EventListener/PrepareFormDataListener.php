<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\EventListener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsHook;
use Contao\CoreBundle\Monolog\ContaoContext;
use Contao\Form;
use Contao\FormFieldModel;
use Contao\FrontendUser;
use Contao\StringUtil;
use Derkosmonaut\DepartmentsBundle\Department\DepartmentRepository;
use Derkosmonaut\DepartmentsBundle\Widget\FormMemberDepartment;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * Ergänzt die Empfänger des Formulars serverseitig um die Abteilungsadressen.
 *
 * Läuft in Form::processFormData() VOR dem Mailversand. Der vom Browser
 * gesendete Wert wird nur als Auswahl-ID behandelt und immer gegen die
 * Datenbank (bzw. die Abteilungen des eingeloggten Mitglieds) geprüft.
 */
#[AsHook('prepareFormData')]
class PrepareFormDataListener
{
    public function __construct(
        private readonly DepartmentRepository $departments,
        private readonly Security $security,
        private readonly LoggerInterface|null $logger = null,
    ) {
    }

    /**
     * @param array<string, mixed>     $submitted
     * @param array<string, string>    $labels
     * @param array<int|string, mixed> $fields Widget-Instanzen (laut Contao-Doku), zur Sicherheit auch FormFieldModel
     */
    public function __invoke(array &$submitted, array $labels, array $fields, Form $form): void
    {
        foreach ($fields as $field) {
            if (!$this->isDepartmentField($field)) {
                continue;
            }

            $name = (string) $field->name;
            $user = $this->getFrontendUser();
            $targets = $this->resolveDepartments($field, $submitted[$name] ?? '', $user);

            if (!$targets) {
                continue;
            }

            // In Mail und ggf. DB-Speicherung steht der Abteilungsname, nie eine Adresse
            if ('' !== $name) {
                $submitted[$name] = implode(', ', array_column($targets, 'title'));
            }

            // Vertrauenswürdige Absenderangabe (kommt vom Server, nicht aus einem Eingabefeld)
            if ('member' === $field->department_mode && $user) {
                $key = $GLOBALS['TL_LANG']['MSC']['dk_department_sender'] ?? 'Absender';

                if (!isset($submitted[$key])) {
                    $submitted[$key] = trim($user->firstname.' '.$user->lastname).' <'.$user->email.'>';
                }
            }

            $allEmails = $this->departments->collectRecipients($targets, (string) $field->department_recipients);
            $emails = $allEmails;

            // Absender nicht an sich selbst schicken (z. B. Leitung schreibt an eigene Abteilung)
            if ($user && $user->email) {
                $emails = array_values(array_filter(
                    $emails,
                    static fn (string $e): bool => 0 !== strcasecmp($e, (string) $user->email),
                ));
            }

            if (!$emails) {
                $reason = $allEmails
                    ? 'Einziger Empfänger wäre der angemeldete Absender selbst (wird bewusst nicht zusätzlich angeschrieben).'
                    : sprintf(
                        'Keine gültige Adresse für Empfänger-Modus "%s" (Leitung zugewiesen, aktiv und mit E-Mail? Allgemeine Adresse hinterlegt?).',
                        (string) $field->department_recipients,
                    );

                $this->logger?->warning(
                    sprintf(
                        'Formular ID %s: Für Abteilung(en) "%s" wurde kein Empfänger gefunden. %s Die Nachricht ging nur an die Standard-Empfänger des Formulars.',
                        $form->id,
                        implode(', ', array_column($targets, 'title')),
                        $reason,
                    ),
                    ['contao' => new ContaoContext(__METHOD__, ContaoContext::ERROR)],
                );

                continue;
            }

            $existing = StringUtil::splitCsv((string) $form->recipient);
            $form->recipient = implode(',', array_unique([...$existing, ...$emails]));
        }
    }

    /**
     * @return list<array{id: int, title: string, email: string, heads: list<int>}>
     */
    private function resolveDepartments(FormMemberDepartment|FormFieldModel $field, mixed $value, FrontendUser|null $user): array
    {
        $selectedId = \is_scalar($value) ? (int) $value : 0;

        if ('member' === $field->department_mode) {
            if (!$user) {
                return [];
            }

            $own = $this->departments->findForMember((int) $user->id);

            if (\count($own) <= 1 || 'all' === $field->department_multi) {
                return $own;
            }

            // Auswahl nur aus den eigenen Abteilungen – manipulierte IDs fallen hier raus
            return array_values(array_filter($own, static fn (array $d): bool => $d['id'] === $selectedId));
        }

        if ($selectedId <= 0) {
            return [];
        }

        return array_values(array_filter(
            $this->departments->findPublished(true),
            static fn (array $d): bool => $d['id'] === $selectedId,
        ));
    }

    /**
     * Der Hook liefert Widget-Instanzen. FormFieldModel wird zusätzlich
     * akzeptiert, falls sich das in einer Contao-Version unterscheidet.
     *
     * @phpstan-assert-if-true FormMemberDepartment|FormFieldModel $field
     */
    private function isDepartmentField(mixed $field): bool
    {
        if ($field instanceof FormMemberDepartment) {
            return true;
        }

        return $field instanceof FormFieldModel && FormMemberDepartment::TYPE === $field->type;
    }

    private function getFrontendUser(): FrontendUser|null
    {
        $user = $this->security->getUser();

        return $user instanceof FrontendUser ? $user : null;
    }
}
