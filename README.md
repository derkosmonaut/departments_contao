# departments_contao

Abteilungen für Mitglieder – mit Abteilungsleitung und optionaler allgemeiner Adresse – als **zusätzliche, nicht auslesbare Empfänger** im Contao-Formulargenerator.

- Abteilungen werden wie Kategorien gepflegt (**Benutzerverwaltung → Abteilungen**)
- Die **Leitung** wird an der Abteilung festgelegt (ein oder mehrere Mitglieder)
- Mitglieder können **mehreren Abteilungen** angehören. Die Leitung gehört automatisch dazu.
- Neues Formularfeld **„Abteilung“** mit zwei Modi
- Inhaltselemente **„Kontaktkarten“** und **„Abteilung (Kontakte)“** mit Bild, Position und geschützten Kontaktdaten
- Inhaltselement **„Team“**: komplette Team-Seite mit Filter, Abteilungen, Kurzbeschreibungen und Kontaktkarten
- Im Formular gelangen E-Mail-Adressen **nie** ins Frontend (kein HTML, kein data-Attribut, kein AJAX). In den Kontaktkarten stehen sie nur verschleiert im HTML.

Voraussetzung: Contao 5.7 LTS, PHP 8.3 – 8.5, Doctrine DBAL 3 oder 4

> **Testversion:** Die Erweiterung ist funktionsfähig, aber noch in der Testphase. Bis zur Version 1.0.0 können sich Details (Feldnamen, Optionen, Texte) noch ändern. Bitte vor dem Einsatz auf Live-Seiten testen und Rückmeldungen gern als [Issue](https://github.com/derkosmonaut/departments_contao/issues) einreichen.

## Installation

1. Im **Contao Manager** nach `derkosmonaut/departments-contao` suchen und installieren.
   Solange es nur Testversionen gibt, die Version ausdrücklich angeben, z. B. `^1.0@beta`.
2. Im Contao Manager die **Datenbank aktualisieren**.
3. In den **Benutzergruppen** ggf. das Modul „Abteilungen“ und die neuen Felder in Mitgliedern und Formularfeldern freigeben.

Alternativ per Composer:

```bash
composer require "derkosmonaut/departments-contao:^1.0@beta"
```

## Anleitung

### 1. Abteilungen anlegen

Nach der Installation gibt es im Backend unter **Benutzer** den neuen Punkt **Abteilungen**.

![Menüpunkt Abteilungen](docs/images/01-menu.png)

![Liste der Abteilungen](docs/images/02-abteilungen-liste.png)

Über **Neue Abteilung** legst du eine Abteilung an:

| Feld | Bedeutung |
|---|---|
| Bezeichnung | Name, wie er im Frontend erscheint |
| Leitung | Ein oder mehrere Mitglieder, die die Abteilung leiten. Sie gehören automatisch zur Abteilung. |
| Allgemeine E-Mail-Adresse | Optionale Sammeladresse der Abteilung |
| Veröffentlicht | Nur veröffentlichte Abteilungen werden in Formularen verwendet |
| Im öffentlichen Formular anbieten | Die Abteilung erscheint im Auswahlfeld für Besucher |

![Abteilung bearbeiten](docs/images/03-abteilung-bearbeiten.png)

### 2. Mitglieder zuordnen

Beim **Mitglied** gibt es den Bereich **Abteilungen**. Dort wählst du per Checkbox, zu welchen Abteilungen das Mitglied gehört. Darunter steht nur zur Anzeige, welche Abteilungen das Mitglied **leitet**. Die Leitung selbst wird in der Abteilung festgelegt.

![Abteilungen beim Mitglied](docs/images/04-mitglied-abteilungen.png)

### 3. Formularfeld „Abteilung“ einfügen

Im **Formulargenerator** ein neues Feld vom Typ **Abteilung** anlegen. Im Formular selbst muss **„Per E-Mail versenden“** aktiv sein. Die Abteilungsadressen werden zu den dort eingetragenen Empfängern **hinzugefügt**. Die Standard-Empfängeradresse bleibt also immer erhalten.

| Einstellung | Optionen |
|---|---|
| Modus | **Auswahl durch Besucher**: Auswahlfeld mit allen öffentlichen Abteilungen<br>**Abteilung des angemeldeten Mitglieds**: Abteilung(en) aus dem Login |
| Bei mehreren Abteilungen (nur Mitglieds-Modus) | Auswahl aus den eigenen Abteilungen / an alle eigenen Abteilungen senden |
| Empfänger | Leitung, ersatzweise allgemeine Adresse (Standard) / nur Leitung / nur allgemeine Adresse / Leitung und allgemeine Adresse |

**Modus „Auswahl durch Besucher“** (z. B. Kontaktformular):

![Formularfeld im Besucher-Modus](docs/images/05-formularfeld-besucher.png)

**Modus „Abteilung des angemeldeten Mitglieds“** (z. B. interner Bereich):

![Formularfeld im Mitglieds-Modus](docs/images/06-formularfeld-mitglied.png)

### 4. Beispiel: Mitglied schreibt an seine Abteilungsleitung

1. Seite mit Login-Schutz anlegen
2. Formular mit den Feldern *Betreff*, *Nachricht* und *Abteilung* (Modus „Abteilung des angemeldeten Mitglieds“, Empfänger „Nur Leitung“)
3. Gehört das Mitglied genau einer Abteilung an, erscheint nur der Hinweis „Ihre Nachricht wird an die Abteilung … gesendet.“. Bei mehreren erscheint eine Auswahl, die nur die eigenen Abteilungen enthält.

Die Mail enthält zusätzlich die Zeile **„Absender: Vorname Nachname &lt;E-Mail&gt;“**. Sie wird serverseitig aus dem Login erzeugt und lässt sich deshalb nicht fälschen.

### 5. Kontaktkarten im Frontend

**Mitglied vorbereiten** (Bereich *Kontaktkarte*):

| Feld | Bedeutung |
|---|---|
| Im Frontend als Kontakt anzeigen | Freigabe. Ohne Haken erscheint das Mitglied in keinem Inhaltselement. |
| Position | Z. B. „Geschäftsführer“ |
| Kontakt-E-Mail | Optional. Wird statt der Mitglieds-E-Mail auf der Karte und als Formular-Empfänger verwendet. Darf bei mehreren Mitgliedern gleich sein (z. B. `vertrieb@…`). |
| Bild | Porträtfoto |

Telefon und Mobil kommen aus den normalen Mitgliederfeldern, die E-Mail aus *Kontakt-E-Mail* oder sonst aus der Mitglieds-E-Mail.

**Mitglieder ohne E-Mail-Adresse:** Im Backend ist die E-Mail-Adresse nur noch Pflicht, wenn das Mitglied sich anmelden darf („Login erlauben“). Personen ohne Login, z. B. reine Team-Einträge, können ohne Adresse gespeichert werden. Adressen zum Einloggen bleiben eindeutig. Registrierung und „Persönliche Daten“ im Frontend sind davon nicht betroffen.

**Austritt:** Mitglied deaktivieren oder löschen, oder mit „Deaktivieren am“ planen. Karte und Formular-Empfänger fallen dann automatisch weg.

**Inhaltselement „Kontaktkarten“** (Kategorie *Include-Elemente*): Mitglieder auswählen und per Ziehen sortieren.

**Inhaltselement „Abteilung (Kontakte)“**: Abteilung wählen und festlegen, wer erscheint: *Leitung und Mitglieder*, *nur Leitung* oder *nur Mitglieder*. Die Leitung steht immer zuerst, die übrigen alphabetisch.

Bei beiden Elementen legst du unter **Sichtbare Angaben** fest, was auf der Karte steht: Bild, Position, E-Mail, Telefon, Mobil. Der Name wird immer angezeigt. Die Bildgröße stellst du wie gewohnt unter **Bildgröße** ein.

**Schutz der Kontaktdaten:** E-Mail und Telefon stehen nicht im Klartext im HTML, sondern umgedreht und kodiert in einem `data-dk-contact`-Attribut. Ein kleines Skript macht daraus im Browser klickbare `mailto:`- und `tel:`-Links. Ohne JavaScript erscheint der Hinweis „Wird mit aktiviertem JavaScript angezeigt“. Das ist keine Verschlüsselung im technischen Sinn, verhindert aber zuverlässig, dass Bots Adressen und Nummern aus dem Quelltext sammeln.

**Templates** (Twig, in eigenen Themes überschreibbar):

- `content_element/dk_contact_cards.html.twig`
- `content_element/dk_department_contacts.html.twig`
- `component/_dk_contact_card.html.twig` (die Karte selbst)
- `content_element/dk_team.html.twig` (Team-Seite mit Filter)

CSS-Klassen: `.dk-team`, `__filter`, `__filter-field`, `__status`, `__department`, `__department--none`, `__all`, `__title`, `__description`, `.dk-contact-cards`, `.dk-contact-card`, `.dk-contact-card--head` (Leitung), `__image`, `__body`, `__name`, `__position`, `__contact`, `__item--email|phone|mobile`. Die Erweiterung bringt bewusst kein CSS mit.

### 6. Team-Seite mit Filter (Inhaltselement „Team“)

Ein Element für die ganze Team-Seite:

```
[ Name suchen ]  [ Abteilung ▾ ]
3 Kontakte gefunden

Geschäftsführung              ← Abteilungsüberschrift
Kurzbeschreibung …            ← Feld „Kurzbeschreibung“ der Abteilung
[Karte] [Karte]

Vertrieb
Kurzbeschreibung …
[Karte] [Karte] [Karte]
```

**Abteilung vorbereiten:** Unter *Benutzer → Abteilungen* gibt es das Feld **Kurzbeschreibung** (Editor, Insert-Tags erlaubt).

**Einstellungen im Element** (Kategorie *Include-Elemente*):

| Einstellung | Bedeutung |
|---|---|
| Abteilungen | Auswählen und sortieren. Ohne Auswahl alle veröffentlichten, alphabetisch. |
| Personen | Leitung und Mitglieder / nur Leitung / nur Mitglieder. Die Leitung steht immer zuerst. |
| Überschrift der Abteilungen | HTML-Tag h2 bis h5. Die Namen auf den Karten stehen eine Ebene darunter. |
| Ohne Abteilungsüberschriften ausgeben | Alle Karten hintereinander, ohne Überschriften und Beschreibungen. Jede Person erscheint nur einmal. Die Namen bekommen dann die gewählte Überschriften-Ebene. |
| Personen ohne Abteilung ausgeben | Freigegebene Personen ohne veröffentlichte Abteilung erscheinen als eigener Block am Ende, mit einstellbarer Überschrift (Standard „Weitere Ansprechpartner“). |
| Filterleiste | Namenssuche und/oder Abteilungsauswahl. Ohne Auswahl gibt es keinen Filter. |
| Sichtbare Angaben, Bildgröße | wie bei den Kontaktkarten |

Abteilungen ohne freigegebene Personen werden nicht ausgegeben.

**So filtert es:**
- **Namenssuche** durchsucht Name und, falls angezeigt, Position. Groß-/Kleinschreibung und Umlaute spielen keine Rolle („muller“ findet „Müller“). Mehrere Wörter müssen alle vorkommen.
- **Abteilungsauswahl** zeigt nur die gewählte Abteilung. Ohne Abteilungsüberschriften filtert sie über die Abteilungen der einzelnen Personen. Sie erscheint nur, wenn es mehr als eine Abteilung gibt.
- Abteilungen ohne Treffer werden samt Überschrift und Beschreibung ausgeblendet. Ein Statustext („3 Kontakte gefunden“) wird für Screenreader angesagt.
- Der Filter wirkt nur innerhalb des Elements, arbeitet im Browser und lädt keine Daten nach. Ohne JavaScript bleibt alles sichtbar.

## Sicherheit

- Ins HTML gelangen nur Abteilungs-**IDs und -Namen**
- Der gesendete Wert wird im Hook `prepareFormData` immer serverseitig geprüft: veröffentlicht, öffentlich bzw. zum eingeloggten Mitglied gehörend. Manipulierte IDs werden verworfen.
- Im Mitglieds-Modus mit einer Abteilung wird **gar kein Wert** übertragen. Die Abteilung kommt ausschließlich aus dem Login.
- Nur aktive Leitungen erhalten Mails (nicht deaktiviert, `start`/`stop` gültig)
- Der Absender bekommt keine Kopie an sich selbst (z. B. wenn eine Leitung an die eigene Abteilung schreibt)
- Im Formularinhalt bzw. in der Datenspeicherung steht der Abteilungs**name**, nie eine Adresse
- Findet sich kein Empfänger, wird ein Eintrag ins System-Log geschrieben, der den Grund nennt

**Tipp zum Testen:** Wer selbst Leitung einer Abteilung ist und an diese schreibt, bekommt keine zusätzliche Kopie. Zum Testen daher ein Mitglied verwenden, das nicht selbst die Leitung ist.

**Hinweis:** Die Adressen der Leitungen stammen aus `tl_member.email`. Darf ein Mitglied seine E-Mail-Adresse im Frontend („Persönliche Daten“) ändern, ändert es damit auch die Empfängeradresse.

## Bekannte Einschränkungen

- **Reply-To:** Contao setzt Reply-To nur aus einem Formularfeld namens `email`. Im Mitglieds-Modus steht die Absenderadresse daher in der Mail selbst, nicht im Reply-To-Header.
- **Undo:** Wird ein Mitglied gelöscht, wird es aus allen Leitungen entfernt. Stellt man es per „Wiederherstellen“ zurück, muss die Leitung neu zugewiesen werden.
- Der Hinweis im Mitglieds-Modus wird ohne Template direkt im Widget erzeugt (unabhängig von `.html5`/Twig, Contao-6-tauglich). CSS-Klassen: `.widget-member-department`, `.department-hint`. Das Auswahlfeld nutzt das Core-Template `form_select`.
- Notification Center wird (noch) nicht unterstützt. Das Feld arbeitet mit dem Mailversand des Formulargenerators.

## Lizenz

LGPL-3.0-or-later · Sebastian Baller, [bbsMEDIEN](https://bbsmedien.de)
