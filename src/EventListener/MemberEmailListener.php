<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\EventListener;

use Contao\CoreBundle\DependencyInjection\Attribute\AsCallback;
use Contao\CoreBundle\Routing\ScopeMatcher;
use Contao\DataContainer;
use Contao\Input;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Mitglieder ohne Login dürfen im Backend ohne E-Mail-Adresse gespeichert werden.
 *
 * - Login erlaubt: E-Mail bleibt Pflicht (und eindeutig, wie in Contao üblich).
 * - Kein Login: E-Mail darf leer bleiben. Die Eindeutigkeitsprüfung von Contao
 *   ignoriert leere Werte, beliebig viele Mitglieder ohne Adresse sind möglich.
 *
 * Gilt nur im Backend. Registrierung und „Persönliche Daten“ im Frontend
 * bleiben unverändert (E-Mail Pflicht).
 */
class MemberEmailListener
{
    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly ScopeMatcher $scopeMatcher,
    ) {
    }

    #[AsCallback(table: 'tl_member', target: 'config.onload')]
    public function relaxMandatoryEmail(): void
    {
        $request = $this->requestStack->getCurrentRequest();

        if (!$request || !$this->scopeMatcher->isBackendRequest($request)) {
            return;
        }

        $GLOBALS['TL_DCA']['tl_member']['fields']['email']['eval']['mandatory'] = false;
    }

    #[AsCallback(table: 'tl_member', target: 'fields.email.save')]
    public function requireEmailForLogin(mixed $value, DataContainer $dc): mixed
    {
        if ('' !== trim((string) $value)) {
            return $value;
        }

        $request = $this->requestStack->getCurrentRequest();

        // Frontend: Contao-Standard (Pflichtfeld) greift ohnehin
        if (!$request || !$this->scopeMatcher->isBackendRequest($request)) {
            return $value;
        }

        if ($this->isLoginEnabled($dc)) {
            throw new \RuntimeException($GLOBALS['TL_LANG']['ERR']['dk_email_login'] ?? 'Mitglieder mit Login benötigen eine E-Mail-Adresse.');
        }

        return $value;
    }

    private function isLoginEnabled(DataContainer $dc): bool
    {
        // Wert aus dem aktuell abgeschickten Formular (auch „Mehrere bearbeiten“)
        foreach (['login', 'login_'.$dc->id] as $key) {
            $posted = Input::post($key);

            if (null !== $posted) {
                return (bool) (\is_array($posted) ? array_filter($posted) : $posted);
            }
        }

        return (bool) ($dc->getCurrentRecord()['login'] ?? false);
    }
}
