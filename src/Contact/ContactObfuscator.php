<?php

declare(strict_types=1);

namespace Derkosmonaut\DepartmentsBundle\Contact;

/**
 * Verschleiert E-Mail-Adressen und Telefonnummern für die Ausgabe im HTML.
 *
 * Der Wert wird zeichenweise umgedreht und base64-kodiert. Im Quelltext steht
 * damit weder ein „@“ noch eine erkennbare Nummer. Ein kleines Skript im
 * Template setzt den Wert im Browser wieder zusammen und macht ihn klickbar.
 *
 * Das ist keine Verschlüsselung im kryptografischen Sinn, schützt aber
 * zuverlässig vor Bots, die Seiten nach Adressen und Nummern durchsuchen.
 */
final class ContactObfuscator
{
    public function encode(string $value): string
    {
        $chars = mb_str_split($value);

        return base64_encode(implode('', array_reverse($chars)));
    }
}
