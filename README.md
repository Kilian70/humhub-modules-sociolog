## TL;DR

- **Sociolog** ist ein Logbuch-Modul für HumHub zur Dokumentation von Beschlüssen, Richtlinien und Entscheiden
- Einträge verfügen über **Statuslogik**, **Überprüfungsdaten** sowie **Stream- und Kalender-Integration**
- Automatische Status- und Kalenderläufe erfolgen über den täglichen HumHub-Cron (`php protected/yii cron/run`)
- Ein zusätzlicher Modul-Cronjob ist **nicht erforderlich**; `run.php` steht bei Bedarf als Fallback zur Verfügung
- Das Modul nutzt HumHub-Events (`EVENT_ON_DAILY_RUN`) für automatische Statuswechsel
- Kalendertermine werden automatisch im **Space des zuständigen Organs** erstellt
- Automatisch erzeugte Überprüfungstermine sind reine Informationen ohne Teilnahmefunktion
- Der Cron-Mechanismus ist **Shared-Hosting-kompatibel** (z. B. Cyon) und benötigt nur die regulären HumHub-Cronjobs
 
# Sociolog – Logbuch-Modul für HumHub

**Version:** 1.0.41

**Release:** 1.0.41 vom 01.01.2027 · HumHub ab 1.19.0, PHP ab 8.2.

Beim nachträglichen Privatschalten eines zuständigen Spaces bleiben die
konfigurierten Logbuch-Leserechte erhalten, einschliesslich Kommentaren und
Anhängen. Der Wechsel setzt kein neues Änderungsdatum am Beschluss. Die
Anbindung funktioniert mit HumHub 1.19.6 und berücksichtigt die geplante
Core-Änderung aus PR #9041, die Content-Speicherereignisse umgeht.

MAMP mit HumHub **1.19.6**, PHP 8.3.30: 145 Modultests / 7’840 Assertions ohne
Fehler, ein bestehender versionsabhängiger Skip. Die konkrete vorgeschlagene
Job-Logik wurde zusätzlich geprüft; das ist kein vollständiger Test einer
veröffentlichten HumHub-Version 1.19.7. GitHub-Ergebnisse stehen im Release.

[Änderungen in 1.0.41](AENDERUNGEN-1.0.41.md) · [Update-Anleitung](UPDATE-1.0.41.md) ·
[Betrieb und Kurzanleitung](docs/BETRIEB.md). **Keine neue Update-Migration.**
Die neue Deinstallationsmigration wird nur bei ausdrücklicher Deinstallation
ausgeführt. Vor endgültiger Löschung vollständig sichern; dabei werden die
eigenen Logbuchdaten und Tabellen dauerhaft entfernt. Benutzerkonten, Spaces
und fremde Inhalte bleiben erhalten.

**Author & Maintainer:** Kilian Schmid 
**Kompatibel mit:** HumHub 1.19+
**Lizenz:** GNU Affero General Public License v3.0 or later (AGPL-3.0-or-later)  

## Beschreibung

Das **Sociolog-Modul** („Logbuch“) dokumentiert **Grundsatzentscheide**, **Prozessentscheide** und **Richtlinien** und unterstützt die strukturierte Erfassung von Entscheidungen im Rahmen soziokratischer Zusammenarbeit.  
Es bietet eine zentrale, transparente Übersicht aller Beschlüsse inklusive Statusverlauf, Überprüfungsdaten, Benachrichtigungen sowie Dashboard-Darstellung.

Das Modul wurde speziell für gemeinschaftliche Wohn- und Organisationsprojekte entwickelt, um Entscheidungsprozesse nachvollziehbar, transparent und verbindlich abzubilden.

## Hauptfunktionen

- **Eintragsverwaltung:** Titel, Beschluss, Datum, Status, zuständiges Organ, Themenhüter:in  
- **Entscheidungsarten:** Grundsatzentscheid, Prozessentscheid, Richtlinie, Delegierter oder Weitergeleiteter Entscheid  
- **Statuslogik:** Automatische Übergänge (z. B. von *Nicht in Kraft* → *Gültig* nach definierten Tagen)  
- **Überprüfungsdaten:** Erinnerung und Benachrichtigung bei anstehenden Prüfungen  
- **Benachrichtigungen:** Glocken- und E-Mail-Benachrichtigungen bei neuen oder geänderten Einträgen  
- **Filter & Suche:** Jahr, Organ, Entscheidungsart, Status und Volltextsuche  
- **Darstellung:** Karten- und Tabellenansicht, Druck-Ansicht, CSV-Export  
- **Verwaltung:** Gemeinsame hierarchische Admin-Liste für Organe, Space-Zuordnungen, Rechte, Sichtbarkeit und Links
- **Mehrsprachigkeit:** Deutsch und Englisch (UK)  
- **Kalender-Integration** (Überprüfungstermine sichtbar)  
- **Stream-Integration**
- **Optionale Informationsseite:** frei konfigurierbare Regeln und Hinweise zur Benutzung des Logbuchs
- **Flexible Vorgaben:** feste Entscheidungsart, ausblendbare Typen sowie anpassbare Feld- und Statusbezeichnungen
- **Geschützte Veröffentlichung:** veröffentlichte Einträge können für reguläre Änderungen gesperrt werden
- **Betrieb des Logbuches:** eigens bestimmte Personen verwalten die zuständigen Personen der Kreise und können administrative Korrekturen ausführen
- **Schreibrechte pro Space:** wahlweise alle Space-Administrator:innen oder ausdrücklich ausgewählte zuständige Personen
- **Dokumentierte Überprüfungen:** Ergebnis, neue Begründung, nächstes Überprüfungsdatum und Protokoll werden historisch festgehalten; der ursprüngliche Beschlusstext bleibt unverändert
- **Historischer Import:** geprüfter CSV-Import mit Vorlage, Vorschau, Duplikatschutz und Transaktion
- **Seitennavigation:** vollständiger Zugriff auf Übersichten mit mehr als 50 Einträgen

## Barrierefreiheit

Das Modul unterstützt die Bedienung mit Tastatur und Screenreader und berücksichtigt
die Systemeinstellung **Bewegung reduzieren**. Zu den umgesetzten Massnahmen gehören:

- deutlich sichtbare Fokusmarkierungen nur bei Tastaturbedienung
- native Links und vollständig per Tastatur erreichbare Aktionen
- zugängliche Namen für Icon-Schaltflächen und dynamische Protokollfelder
- semantische Überschriften, Tabellenbeschriftungen und Spaltenzuordnungen
- kontrastabhängige schwarze oder weisse Schrift auf frei gewählten Typfarben
- zugängliche Fehlerzusammenfassungen und feldnahe Fehlermeldungen
- scrollbarere Tabellen bei kleinen Bildschirmen und starker Vergrösserung
- Ankündigung von Links, die ein neues Fenster öffnen

Die Reihenfolge der Entscheidungstypen kann per Maus durch Ziehen verändert werden.
Als Tastaturalternative kann im Bearbeitungsformular die **Sortierreihenfolge** als Zahl
eingetragen werden.

Eine formelle WCAG-Zertifizierung ist damit nicht verbunden. Vor einer öffentlichen
Freigabe werden zusätzliche Praxistests mit Browser-Zoom, Tastatur und Screenreader
empfohlen.

## E-Mail-Zusammenfassung (Digest)

Version 1.0.33 ergänzt neue Logbucheinträge in HumHubs
E-Mail-Zusammenfassung mit Titel und Link. Es gelten die aktuellen Leserechte des
Empfängers und seine persönlichen Digest-/Space-Einstellungen. Ältere Einträge
werden nicht nachträglich als neue Ereignisse verschickt; eigene Einträge und
gelöschte Inhalte sind ausgeschlossen. Einzelbenachrichtigungen bleiben erhalten.
Prüfstand und Anleitung: [Digest-Korrektur B2](docs/ai/B2-DIGEST-2026-10-14.txt).

## Benutzer löschen (WICHTIG)

HumHub löscht mit der Option **„Alle Beiträge des Benutzers löschen“** standardmässig
auch die von dieser Person erstellten Sociolog-Inhalte.

Sociolog kann die institutionellen Logbucheinträge davor schützen. Dazu muss in den
Moduleinstellungen unter **„Archiv“** ein dauerhaftes Archiv-Benutzerkonto ausgewählt
und die Schutzfunktion aktiviert werden. Vor der endgültigen Benutzerlöschung werden
die betroffenen Logbucheinträge, Protokoll-Verknüpfungen und der Verlauf auf dieses
Konto übertragen. Das konfigurierte Archivkonto ist selbst gegen Löschung geschützt.
Eigene Logbuch-Spaces müssen erhalten bleiben: Beim Löschen des Benutzers die
Option zum Löschen seiner Spaces ausschalten, damit HumHub deren Eigentum übergibt.

Direkt einem vorhandenen Logbucheintrag zugeordnete Anhänge sowie Bilder der
Infotafel einschließlich ihrer Dateihistorien werden ebenfalls auf das Archivkonto
übertragen. Der Infotafel-Schutz gilt auch bei Kachelansicht und ausgeschalteter
Informationsseite. Dateien an anderen
HumHub-Inhalten und externe Protokoll-Links müssen vor der Löschung separat geprüft
und nötigenfalls mit **„Move content and users“** übertragen werden.

Version 1.0.33 schützt auch native Löschformulare und frisch
gestartete Worker. Prüfstand und Testanleitung: [B1-Löschschutz](docs/ai/B1-LOESCHSCHUTZ-2026-10-13.txt).

Ohne aktivierte Schutzfunktion darf **„Alle Beiträge des Benutzers löschen“** weiterhin
nicht verwendet werden, wenn die Sociolog-Einträge erhalten bleiben sollen.

## Technische Details

| Bereich | Beschreibung |
|----------|---------------|
| **Modul-ID** | `sociolog` |
| **Namespace** | `humhub\modules\sociolog` |
| **Verwendete Frameworks** | Yii2 (HumHub Core 1.19+), Bootstrap 5 |
| **Datenbanktabellen** | `sociolog_entry`, `sociolog_decision_type` |
| **Benachrichtigungen** | `EntryCreated`, `EntryUpdated` |
| **Views** | Formulare, Index-Ansicht, Detail-View, Admin-Seite, Notification-Views |
| **Assets** | HumHubs Font-Awesome-Bundle sowie eigene CSS-/JS-Ressourcen; keine externen CDN-Abhängigkeiten |

## Installation

1. **Ordner kopieren** nach protected/modules/sociolog  

2. Stelle sicher, dass dein Server folgende Anforderungen erfüllt:
   - PHP ≥ 8.2
   - MySQL/MariaDB  
   - Aktivierte HumHub-Cronjobs (`php protected/yii cron/run`) 
   - Schreibrechte im HumHub-Modulverzeichnis 

3. Im **Adminbereich → Module → Modul hinzufügen** aktivieren  

4. **Nach Aktivierung:** Menüpunkt Logbuch erscheint in der oberen Navigation

5. Mindestens ein **Organ** muss angegeben werden. Die definierten Organe erscheinen später in den entsprechenden Auswahlfeldern für Einträge.

6. **Benachrichtigungen testen:** Erstelle oder ändere einen Eintrag, um Glocken- und Mail-Benachrichtigungen zu prüfen.

**Dashboard-Widget:** Neueste Beschlüsse sind automatisch sichtbar

## Optionale Konfiguration

Version 1.0.8 erweitert das bisherige Logbuch ausschließlich um optionale Einstellungen.
Nach einem Update bleibt das bisherige Verhalten erhalten, solange die neuen Optionen
nicht aktiviert werden.

Administrator:innen können unter **Administration → Module → Logbuch → Konfigurieren**
unter anderem festlegen:

- wie Organe hierarchisch aufgebaut und welche Spaces ihnen in der gemeinsamen Verwaltung zugeordnet sind
- ob eine Informationsseite zur Benutzung und zu den Regeln des Logbuchs angezeigt wird
- welche Entscheidungstypen bei neuen Einträgen und in den Filtern sichtbar sind
- ob neue Einträge immer eine feste Entscheidungsart erhalten
- ob das Veröffentlichungsdatum automatisch auf das aktuelle Datum gesetzt wird
- ob neue Einträge zwingend ein Überprüfungsdatum benötigen
- ob der Entscheidungstyp in Karten, im Dashboard und in der Detailansicht sichtbar ist
- ob veröffentlichte Einträge für reguläre Änderungen gesperrt werden
- ob nach Erreichen des Überprüfungsdatums eine eingeschränkte Pflege erlaubt ist
- welche Benutzer oder Gruppen das Logbuch verwalten dürfen
- wie Feldbezeichnungen und der erste Status im Formular heißen

### Informationsseite: Kacheln oder Infotafel

Unter **Moduleinstellungen → Informationsseite → Darstellung der Informationsseite**
kann die Administration zwischen **Kacheln** und **Infotafel** wählen. Ohne neue
Einstellung bleibt die bisherige Kachelansicht aktiv.

Die Infotafel hat ein eigenes Rich-Text-Feld für formatierten Text, Bilder und Links.
Bilder lassen sich direkt im Editor hochladen. Einleitung, Seitentitel und optionales
Einleitungsdokument stehen in beiden Darstellungen zur Verfügung.

Beim Umschalten werden weder Kacheltexte noch Infotafeltext oder zugeordnete Bilder
gelöscht. Die nicht aktive Darstellung wird im Formular nur ausgeblendet und weiterhin
mitgespeichert. Bilder sind dauerhaft über HumHubs Dateiverwaltung an den
Infotafel-Einstellungsdatensatz gebunden; angemeldete aktive Mitglieder dürfen sie
bei aktivierter Informationsseite lesen, bearbeiten oder löschen darf nur die
Administration. Bei deaktivierter Seite bleibt der Entwurf für Administrator:innen
zugänglich. Gäste haben keinen Zugriff auf diese hochgeladenen Bilder.

Die Funktion verwendet die bestehende Einstellungstabelle und benötigt keine
Datenbankmigration. Sie ist unabhängig vom Orgmap-Modul.

### Überprüfung dokumentieren

Die Aktion öffnet immer ein eigenes Formular mit einer neuen Pflichtbegründung,
auch wenn die eingeschränkte Pflege ausgeschaltet ist. Sie überschreibt weder die
ursprüngliche Begründung noch frühere Überprüfungen. Jede Überprüfung wird mit
Person, Zeitpunkt und optionalem zusätzlichem Protokoll im Verlauf gespeichert.
Ohne eingeschränkte Pflege benötigen Personen die regulären Bearbeitungsrechte.

### Eingeschränkte Pflege nach einer Überprüfung

Ist diese Option aktiviert und das Überprüfungsdatum erreicht, dürfen berechtigte
Personen des zuständigen Spaces nur:

- den Beschluss bestätigen und ein neues Überprüfungsdatum in der Zukunft festlegen
- den Beschluss als „Nicht mehr gültig“ ausser Kraft setzen
- „Ersetzt“ wählen und den neuen Beschluss über einen HTTP-/HTTPS-Link verknüpfen
- eine neue, verpflichtende Begründung der Überprüfung erfassen
- ein zusätzliches Protokoll verlinken

Die neue Begründung wird mit Person und Zeitpunkt im Überprüfungsverlauf gespeichert.
Bei „Nicht mehr gültig“ und „Ersetzt“ entfällt das nächste Überprüfungsdatum. Diese
Endzustände werden von der Statusautomatik nicht wieder auf „Gültig“ gesetzt. Der
Nachfolgelink bleibt in der jeweiligen Überprüfung erhalten. Die Ergebniswahl ist
unabhängig von der Einstellung für erweiterte Statuswerte verfügbar.

Die Ergänzung benötigt die neue Modulmigration `m261017_120000_add_review_replacement_url`.
Bestehende Überprüfungen bleiben dabei unverändert; die neue Spalte ist optional.
Die ursprüngliche Begründung, Titel, Beschlusstext, Zuständigkeit und andere
veröffentlichte Angaben bleiben gesperrt. Die Funktion ist auch bei ausgeschaltetem
Entscheidungsworkflow verfügbar.
Konfigurierte Logbuch-Manager behalten ihre weitergehenden Verwaltungsrechte.
Systemadministratoren haben weiterhin Zugang zu den Moduleinstellungen, benötigen zum
Erstellen, Bearbeiten oder Löschen von Einträgen jedoch ebenfalls die entsprechenden
Benutzer-, Gruppen- oder Space-Rechte. Die unter **Administration → Benutzer → Gruppen
→ Berechtigungen** gesetzten HumHub-Rechte „Einträge erstellen“, „Einträge bearbeiten“
und „Einträge löschen“ werden dabei ebenfalls ausgewertet.

## Historische Einträge importieren

Der Import befindet sich in den Moduleinstellungen unter
**Wartung → Historische Daten** und ist ausschließlich für Systemadministratoren
verfügbar. Auf der Importseite steht eine CSV-Vorlage zum Herunterladen bereit.

Der Ablauf besteht aus zwei getrennten Schritten:

1. CSV-Datei hochladen und serverseitig prüfen
2. fehlerfreie Vorschau ausdrücklich bestätigen

Die CSV-Datei verwendet diese Spalten:

| Spalte | Inhalt |
|--------|--------|
| `source_sheet` | Name der ursprünglichen Tabelle oder Quelle |
| `source_row` | Zeilennummer oder eindeutige Kennzeichnung in der Quelle |
| `target_organ` | Exakter Name eines im Logbuch aktivierten Ziel-Spaces |
| `decision_type` | Exakter Name einer vorhandenen Entscheidungsart |
| `title` | Titel des Eintrags |
| `decision` | Vollständiger Beschlusstext |
| `decision_date` | Veröffentlichungsdatum im Format `JJJJ-MM-TT` |
| `review_date` | Optionales Überprüfungsdatum im Format `JJJJ-MM-TT` |

Die Vorschau prüft Ziel-Spaces, Entscheidungstypen, Datumswerte und Duplikate.
Der endgültige Import läuft in einer Datenbanktransaktion. Historische Einträge
erzeugen keine Benachrichtigungen, Kalendertermine oder Stream-Aktivitäten.

## Update sehr alter Modulstände

Bei noch ausstehenden historischen F6/F7-Migrationen zunächst Datenbank, Modul und
Dateien sichern und den Updatepfad auf einer getrennten Testkopie prüfen:

```bash
php protected/modules/sociolog/upgrade.php
php protected/modules/sociolog/upgrade.php --apply
php protected/modules/sociolog/upgrade.php --areas
```

Der erste Aufruf prüft, der zweite wendet ausdrücklich an, der dritte listet nur
erhaltene Bereichswerte auf. Alte Berechtigungsauswahlen werden erhalten und
geprüft umgewandelt; Bereichswerte bleiben bestehen und werden bewusst bestehenden
oder neu angelegten Organen zugeordnet. Unbekannte Formate stoppen den Updatepfad.
Veröffentlichte Migrationen nicht einzeln ausführen oder ihre Historie manuell
verändern. Bereits früher gelöschte Werte benötigen eine geeignete Sicherung.
Details: `docs/ai/SICHERER-ALTUPDATE-2026-10-13.txt`.

## Automatische Statusläufe & Cronjobs

Das Modul unterstützt automatische Statuswechsel und Erinnerungen über einen **Cron-Mechanismus.**
Damit können Einträge nach definierten Zeiträumen automatisch von „nicht in Kraft“ auf „gültig“ wechseln
oder nach Ablauf einer Frist in den Status „zur Überprüfung“ gesetzt werden.

## Cronjobs

Das Sociolog-Modul nutzt den täglichen HumHub-Cron:

`php protected/yii cron/run`

Über diesen Cron werden automatisch ausgeführt:

- Statuswechsel von Einträgen
- Überprüfungslogik
- Kalender-Synchronisation

Ein zusätzlicher Modul-Cronjob ist normalerweise nicht erforderlich.

## Alternative: run.php (Fallback für Shared Hosting)

Falls der HumHub-Cron nicht verfügbar ist, kann optional ein eigener Cronjob verwendet werden:

`php protected/modules/sociolog/run.php`

Diese Variante eignet sich für Hosting-Umgebungen:

- mit einem separat konfigurierten Statuslauf
- mit mehreren parallelen HumHub-Instanzen
- mit instanzbezogener Cronsteuerung im Hosting-Panel


Beispiel (Cyon Shared Hosting):


```bash
0 0 * * * /opt/alt/php83/usr/bin/php /home/IHRBENUTZER/public_html/ORDNERNAME/protected/modules/sociolog/run.php >/home/IHRBENUTZER/sociolog_cron.log 2>&1
```

Dieser startet den Statuslauf einmal täglich um Mitternacht.

`run.php` ermittelt den HumHub-Ordner automatisch relativ zum Modulpfad und ruft
den nativen Befehl `php protected/yii sociolog/status` auf. Die HumHub-Konsole
(`protected/yii`), ein aktiviertes Modul und dessen normale Konfiguration sind
erforderlich. Gemeinsame/lokale Konfiguration und `.env` werden wie bei HumHub
geladen. Der Fallback führt nur den Statuslauf aus; Kalendererinnerungen bleiben
beim täglichen HumHub-Cron.
Das Skript akzeptiert aus Sicherheitsgründen ausschliesslich Aufrufe über PHP-CLI
und kann nicht als Web-Endpunkt verwendet werden.
Im Skript selbst muss deshalb kein installationsabhängiger Serverpfad
eingetragen werden.


Verwaiste Lesecontainer lassen sich mit `php protected/yii sociolog/read-scopes`
auflisten. Dieser Befehl liest nur IDs und löscht nichts. Neue endgültige
Eintragslöschungen entfernen den eigenen, unbenutzten Lesecontainer über den
nativen HumHub-Löschablauf. Papierkorb und Wiederherstellung behalten ihn.
Bereits vorhandene verwaiste Container werden nicht automatisch bereinigt.

## Statuslogik (kurz & einfach)

Wichtig dabei:
Die Automatik dient der inhaltlichen Überprüfung, nicht der technischen Spielerei.

## Die Status im Überblick

**Nicht in Kraft (pending)**

- Der Entscheid ist erfasst, aber noch nicht wirksam

- z. B. wegen Rekursfrist oder zukünftigem Inkrafttreten

Automatik:

Wird automatisch „Gültig“, sobald das Inkrafttretedatum erreicht ist

**Gültig (valid)**

- Der Entscheid ist aktuell wirksam

- kann manuell oder automatisch erreicht werden

Wichtig:
Es gibt keinen Unterschied zwischen manuell und automatisch gültig.

Automatik:

Nach 2 Jahren (oder einem gesetzten Überprüfungsdatum)

Wechsel zu „Überprüfung“

**Überprüfung (review)**

- Der Entscheid soll bewusst überprüft werden

- Signal: Handlungsbedarf

Regeln:

- bleibt so lange bestehen, bis jemand handelt

- keine automatische Rückkehr zu „Gültig“

**Nicht mehr gültig (expired)**

- Der Entscheid ist ausser Kraft gesetzt

Besonderheit:

- wird nie automatisch gesetzt

- wird nie automatisch verändert

- Kann nur manuell geändert werden

**Status-Ablauf (vereinfacht)**

Nicht in Kraft
   ↓
Gültig
   ↓
Überprüfung
   ↓ (manuell)
Gültig  oder  Nicht mehr gültig


Nicht mehr gültig
→ Endzustand

**Automatische Prüfung (Cron)**

- Die Statusprüfung läuft automatisch im Hintergrund

- Sie arbeitet nur mit Datenbankwerten

- Sie ändert:

	- pending → valid

	- valid → review

- Sie ändert nie:

	- review

	- expired

Das sorgt für:

- stabile Abläufe

- nachvollziehbare Statuswechsel

- keine unerwarteten Automatismen

Update von 1.0.31 auf 1.0.32: keine neue Datenbankmigration. Abgelaufene Einwandsfristen werden beim nächsten Seitenaufruf ausgeblendet, einschließlich des Altdaten-Hinweises. Ohne bekannte Uhrzeit endet die Anzeige nach dem angezeigten letzten Tag.
