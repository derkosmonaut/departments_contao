# departments_contao

Abteilungen für Mitglieder – mit Abteilungsleitung und optionaler allgemeiner Adresse – als **zusätzliche, nicht auslesbare Empfänger** im Contao-Formulargenerator.

- Abteilungen werden wie Kategorien gepflegt (**Benutzerverwaltung → Abteilungen**)
- Die **Leitung** wird an der Abteilung festgelegt (ein oder mehrere Mitglieder)
- Mitglieder können **mehreren Abteilungen** angehören. Die Leitung gehört automatisch dazu.
- Neues Formularfeld **„Abteilung“** mit zwei Modi
- E-Mail-Adressen gelangen **nie** ins Frontend (kein HTML, kein data-Attribut, kein AJAX)

Voraussetzung: Contao 5.7 LTS, PHP 8.3 – 8.5, Doctrine DBAL 3 oder 4

## Installation

1. Über den Contao Manager installieren (`derkosmonaut/departments-contao`)
2. Im Contao Manager die **Datenbank aktualisieren**
3. In den Benutzergruppen ggf. das Modul „Abteilungen“ und die neuen Felder freigeben

## Pflege

**Benutzerverwaltung → Abteilungen**

| Feld | Bedeutung |
|---|---|
| Bezeichnung | Name im Frontend |
| Leitung | Mitglieder, die die Abteilung leiten |
| Allgemeine E-Mail-Adresse | Optionale Sammeladresse |
| Veröffentlicht | Nur veröffentlichte Abteilungen werden genutzt |
| Im öffentlichen Formular anbieten | Erscheint im Auswahlfeld für Besucher |

**Mitglied bearbeiten → Abteilungen**: Zugehörigkeit per Checkbox. Darunter steht nur zur Anzeige, welche Abteilungen das Mitglied leitet.

## Formularfeld „Abteilung“

| Einstellung | Optionen |
|---|---|
| Modus | *Auswahl durch Besucher* / *Abteilung des angemeldeten Mitglieds* |
| Empfänger | Leitung, ersatzweise allgemeine Adresse (Standard) / nur Leitung / nur allgemeine Adresse / beides |
| Bei mehreren Abteilungen (nur Mitglieds-Modus) | Auswahl aus den eigenen Abteilungen / an alle eigenen Abteilungen senden |

Im Formular muss **„Per E-Mail versenden“** aktiv sein. Die Abteilungsadressen werden zu den dort eingetragenen Empfängern **hinzugefügt**. Die Standard-Empfängeradresse bleibt also immer erhalten und dient als Rückfallebene.

### Beispiel: Mitglied schreibt an seine Abteilungsleitung

1. Seite mit Login-Schutz anlegen
2. Formular mit den Feldern *Betreff*, *Nachricht* und *Abteilung* (Modus „Abteilung des angemeldeten Mitglieds“, Empfänger „Nur Leitung“)
3. Gehört das Mitglied genau einer Abteilung an, erscheint nur der Hinweis „Ihre Nachricht wird an die Abteilung … gesendet.“. Bei mehreren erscheint eine Auswahl, die nur die eigenen Abteilungen enthält.

Die Mail enthält zusätzlich die Zeile **„Absender: Vorname Nachname &lt;E-Mail&gt;“**. Sie wird serverseitig aus dem Login erzeugt und lässt sich deshalb nicht fälschen.

## Sicherheit

- Ins HTML gelangen nur Abteilungs-**IDs und -Namen**
- Der gesendete Wert wird im Hook `prepareFormData` immer serverseitig geprüft: veröffentlicht, öffentlich bzw. zum eingeloggten Mitglied gehörend. Manipulierte IDs werden verworfen.
- Im Mitglieds-Modus mit einer Abteilung wird **gar kein Wert** übertragen. Die Abteilung kommt ausschließlich aus dem Login.
- Nur aktive Leitungen erhalten Mails (nicht deaktiviert, `start`/`stop` gültig)
- Der Absender bekommt keine Kopie an sich selbst (z. B. wenn eine Leitung an die eigene Abteilung schreibt)
- Im Formularinhalt bzw. in der Datenspeicherung steht der Abteilungs**name**, nie eine Adresse
- Findet sich kein Empfänger, wird ein Eintrag ins System-Log geschrieben

**Hinweis:** Die Adressen der Leitungen stammen aus `tl_member.email`. Darf ein Mitglied seine E-Mail-Adresse im Frontend („Persönliche Daten“) ändern, ändert es damit auch die Empfängeradresse.

## Bekannte Einschränkungen

- **Reply-To:** Contao setzt Reply-To nur aus einem Formularfeld namens `email`. Im Mitglieds-Modus steht die Absenderadresse daher in der Mail selbst, nicht im Reply-To-Header.
- **Undo:** Wird ein Mitglied gelöscht, wird es aus allen Leitungen entfernt. Stellt man es per „Wiederherstellen“ zurück, muss die Leitung neu zugewiesen werden.
- Der Hinweis im Mitglieds-Modus wird ohne Template direkt im Widget erzeugt (unabhängig von `.html5`/Twig, Contao-6-tauglich). CSS-Klassen: `.widget-member-department`, `.department-hint`. Das Auswahlfeld nutzt das Core-Template `form_select`.
- Notification Center wird (noch) nicht unterstützt. Das Feld arbeitet mit dem Mailversand des Formulargenerators.

## Lizenz

LGPL-3.0-or-later · Sebastian Baller, [bbsMEDIEN](https://bbsmedien.de)
