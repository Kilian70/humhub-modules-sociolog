# Verbindliche Entwicklungsregeln

## Aktiver Versionsumfang

Die Pflege umfasst HumHub **1.19 und höher**, derzeit mit **1.19.6** als
konkretem Prüfstand. HumHub 1.18 ist nicht mehr im aktiven Support: keine
regelmässigen oder zugesagten 1.18-Kompatibilitätstests und keine neuen
Anpassungen allein für 1.18. Diese Nutzerentscheidung ersetzt frühere
projektübergreifende Vorgaben zur Pflege von 1.18.

Vorhandene 1.18-Installationen, Daten und alte Modulstände erhalten; keine
ungefragte Löschung, Deinstallation oder Migration. Historische Versions- und
Sicherheitsangaben bleiben nachvollziehbar. Bei bestehenden Modulen den
auslaufenden Support transparent dokumentieren; Metadaten und Releases nur
im konkreten Modulauftrag ändern. Unterstützung ab 1.19 ist keine pauschale
Kompatibilitätszusage für jede ältere Patchversion oder künftige Release-Linie.

## Datenschutz

[DATENSCHUTZ.md](DATENSCHUTZ.md) ist verbindlich. DP-01 bis DP-13 je Modul
und Änderung bewerten. Keine echten Personendaten in Prüfbelege übernehmen.

## Vor dem Programmieren

1. Installierte HumHub-Version, unterstützte Versionen, PHP-Version, Modul-ID
   und Testumgebung ermitteln. Unbekannte Angaben als unbekannt behandeln.
2. Projektanweisungen, Architektur, betroffene Dateien und vorhandene Tests lesen.
3. Kernquellcode am passenden Release-Tag oder Commit lesen. Die dort vorhandene
   CLAUDE.md/AGENTS.md und den versionsbezogenen Migration Guide (MIGRATE-DEV.md
   oder docs/develop/module-migrate-<version>.md) sowie die relevante Entwicklerdokumentation
   lesen. Die Quellen mit Ref und Datum in `docs/ai/PROJEKT.md` festhalten.
4. Mindestens ein passendes offizielles Beispielmodul prüfen, inklusive dessen
   `module.json` und Versionsanforderungen. Nicht jedes Repository in der
   HumHub-Organisation ist ein Modul.
5. Neue APIs an jeder unterstützten Version prüfen. Neuere Dokumentation ist
   ein Hinweis und kein Beleg für ältere Versionen. Keine APIs erfinden.
6. Bei bestehenden Modulen die Checkliste `PRUEFUNG.md` berücksichtigen und den
   Arbeitsmodus beachten. „Nur prüfen“ erlaubt keine Änderungen am Modul oder
   Installation der Vorlage. Bestätigte Probleme, Risiken und freiwillige
   Verbesserungen anhand konkreter Modulstellen getrennt ausweisen.
7. Vor jeder Codeänderung den zentralen Regelstand und neue Änderungskennungen
   nach `AKTUALISIERUNG.md` vergleichen. Im Prüfmodus nur lesen. Im beauftragten
   Korrekturmodus lokale Ergänzungen beim Synchronisieren erhalten und relevante
   Vorgaben anhand des Modulcodes bearbeiten. Geänderte Vorgaben erneut prüfen;
   fehlende Quellen oder Tests bleiben offen. Keine Regelübernahme als Test werten.

## Pflichtnachweis vor der ersten Codeänderung

Vor der ersten Codeänderung je Auftrag muss die KI dem Nutzer im Chat einen
kurzen **Quellen- und Verständnisnachweis** liefern. Ein nachträglicher Bericht
ersetzt diesen Schritt nicht. Der Nachweis umfasst höchstens fünf Stichpunkte:

1. **Auftrag und Stand:** gewünschtes Verhalten, Modul-Branch/Commit und die
   tatsächlich ermittelten HumHub-Zielversionen mit Kern-Commit.
2. **Gelesene Quellen:** tatsächlich gelesene Projekt-/Kernanweisungen,
   relevante Dokumentationskapitel, Kernklassen und passende offizielle
   Beispielmodule mit Link oder lokalem Pfad, Ref und Lesedatum. Je Quelle
   kurz nennen, welche Regel oder Schnittstelle für die Änderung wichtig ist.
3. **Verständnis und Vorgehen:** betroffener Ablauf und Moduldateien, geeignete
   vorhandene HumHub-Schnittstellen und die daraus abgeleitete geplante Änderung.
4. **Risiken und Prüfung:** betroffene Berechtigungen, Daten und unterstützte
   Versionen sowie die vorgesehenen passenden Tests; nicht zutreffende Aspekte
   kurz als solche benennen.
5. **Offene Punkte:** fehlende Quellen, unbekannte Angaben und unbestätigte
   Annahmen ausdrücklich nennen; keine pauschale Behauptung „alles gelesen“.

Vollständigen Zugriff auf den passenden Kern anstreben und die für den Auftrag
relevanten Stellen lesen; nicht vor jeder Änderung sämtliche Dokumentation und
alle Module vollständig lesen. Umfang des Nachweises an die Aufgabe anpassen.
Fehlt eine notwendige Grundlage, die davon abhängige Codeänderung zurückstellen;
unabhängige Untersuchung kann weitergehen.

Nach dem Nachweis im beauftragten Umfang weiterarbeiten; der Nachweis erzeugt
keine zusätzliche Freigabepflicht für bereits beauftragte lokale Änderungen.
Bei wesentlicher Änderung von Umfang oder Zielversion den Nachweis vor der
betroffenen Codeänderung ergänzen. Im Modus „Nur prüfen“ den Nachweis vor dem
abschliessenden Befund liefern und weiterhin keine Moduldateien verändern.
Bei beauftragten Änderungen den vorab gelieferten Nachweis später im vorhandenen
Reviewbericht festhalten oder darauf verweisen.

Dies ist eine überprüfbare Arbeitsanweisung. Der automatische Basisprüfer kann
weder das tatsächliche Lesen noch den Zeitpunkt einer Chat-Nachricht verifizieren.

## Pflichtlektüre zur Modulentwicklung

Lies vor der Entwicklung und bei jeder Modulprüfung die offizielle Anleitung
https://github.com/humhub/humhub/blob/develop/docs/develop/module-development.md
und gleiche sie mit dem jeweiligen Zielkern ab. Dokumentiere Datum, Ref und Abweichungen.
Nutze dafür die Checkliste in `PRUEFUNG.md` unter „Modulaufbau und Abhängigkeiten“.
Prüfe vorab, welche Container, Rechte, Inhalte, Events, Menüs und Benachrichtigungen
das Modul braucht. Lies die zugehörigen Fachkapitel. Bei fehlendem Leitfaden im
Release die aktuelle Anleitung als Orientierung und den Zielkern als Beleg nutzen.

## HumHub-Konventionen

- Passende HumHub-Klassen gegenüber direkten Yii-Basisklassen bevorzugen:
  Controller, Container-Controller, Module, Modelle, Migrationen, Widgets, HTML.
  Existenz und Signaturen in der Zielversion prüfen. Für Yii-Klassen ohne passende
  HumHub-Alternative ist die direkte Verwendung erlaubt; Entscheidung erklären.
- Containergebundene Daten und Aktionen im richtigen Space/User-Container behandeln.
- Vorhandene Settings-, Event-, Asset-, Datei-, Übersetzungs- und Queue-Funktionen
  verwenden. Registrierung in config.php statisch halten; Handler nach dem
  passenden offiziellen Muster strukturieren.
- Keine Kernänderungen als Ersatz für ein sauberes Modul vornehmen.
- module.json pflegen und Änderungen nachvollziehbar dokumentieren. Mindestversion bei neuen API-Abhängigkeiten
  anpassen. Modulversion erst für eine freigegebene Veröffentlichung erhöhen.

## Controller, Modelle und begründete Ausnahmen

- **Admin-Verwaltung:** Für administrative Moduloberflächen die passende
  `humhub\modules\admin\components\Controller`-Basisklasse der Zielversion
  verwenden. Die effektive Berechtigung prüfen: in 1.19.5 verwendet diese Klasse
  für externe Module standardmässig `ManageSettings`. Anforderungen an reine
  Systemadministratoren und delegierte Einstellungen explizit unterscheiden.
  Ein Klassenwechsel oder ein einzelnes `isSystemAdmin()` in `beforeAction()`
  ersetzt keine Untersuchung der vollständigen Zugriffsregeln.
- **Andere Controller:** Für normale Weboberflächen die geeignete HumHub-
  Controllerklasse verwenden und Gast-/Mitgliederzugriff ausdrücklich festlegen.
  Für Space-/Profil-Inhalte `ContentContainerController` prüfen; der normale
  HumHub-Controller ist nicht automatisch „öffentlich“ oder automatisch admin-only.
- **Modelle:** Gewöhnliche Datenmodelle mit `humhub\components\ActiveRecord`,
  eigene HumHub-Inhaltstypen mit `ContentActiveRecord` und inhaltsgebundene
  Ergänzungen gegebenenfalls mit `ContentAddonActiveRecord` vergleichen. Zweck,
  Datenbankschema und Lebenszyklus entscheiden. Ein Formular-/Suchmodell kann
  korrekt von `yii\base\Model` erben. Nicht alle Modelle pauschal umstellen;
  keine Content-Berechtigung allein aus der Verwendung von ActiveRecord ableiten.
- **Überschriebene Methoden:** Bei `init()`, `beforeAction()`, `behaviors()` und
  `getAccessRules()` die wirksamen Elternregeln und Rückgabewerte untersuchen.
  ACL, Gates, Containerzugriff und CSRF erhalten. Ein vorhandener parent-Aufruf
  allein beweist keine korrekte Absicherung; nicht jede Methode verlangt dasselbe
  Muster zur Zusammenführung mit der Elternklasse.
- **Webhooks/Callbacks:** Abweichende Controllerwahl oder deaktiviertes CSRF nur
  für konkret begründete Endpunkte. Anbieterprotokoll und Threat Model nennen:
  beispielsweise Signatur oder dafür vorgesehenes Secret prüfen, ungültige und
  fehlende Nachweise ablehnen sowie Wiederholung und doppelte Verarbeitung
  berücksichtigen. Externe Aufrufbarkeit ist kein Authentifizierungsnachweis.
  Eine Ausnahme niemals auf benachbarte Admin-Aktionen ausweiten; keine Secrets
  in Code, Bericht oder Logs übernehmen.
- **Pflichttests für geschützte Routen:** Direkte URL-/Request-Aufrufe als Gast,
  normales Mitglied, gegebenenfalls delegierte Rolle und Systemadministrator
  testen. Erwartete erlaubte/verbotene Aktionen und unveränderte Daten nach
  abgewiesenen Schreibversuchen nachweisen. Bei Webhooks gültige/ungültige sowie
  wiederholte Testrequests prüfen. Fehlende Testumgebung als offene Prüfung melden.

Diese Vorgabe ist anhand der Kernklassen von 1.19.5 geprüft; Quellen stehen in
`QUELLEN.md`. Für andere Zielversionen dieselbe Entscheidung an deren Kern prüfen.

## Sicherheitsprüfung je betroffener Funktion

- Zugriff auf Lesen, Erstellen, Bearbeiten, Löschen, Export und Downloads am Server
  prüfen. Ein ausgeblendeter Button ist keine Zugriffskontrolle.
- Objekt- und Containerzugehörigkeit bei IDs aus Requests prüfen. Tests mit einem
  Benutzer aus einem anderen Space und mit einer fremden Objekt-ID durchführen.
- Gäste, normale Mitglieder und Administratoren getrennt testen. Auch gesperrte
  Benutzer und entzogene Berechtigungen berücksichtigen, soweit relevant.
- Mutierende Aktionen über passende HTTP-Methoden und CSRF-Schutz absichern.
- Eingaben über Modelle validieren; SQL-Werte binden; Ausgabe kontextgerecht
  escapen. Rich Text über vorgesehene HumHub-Funktionen behandeln.
- Uploads auf Typ, Grösse und Berechtigung prüfen. Keine privaten Dateien über
  öffentlich erreichbare Pfade oder eigene ungeschützte Download-Endpunkte liefern.
- Keine Passwörter, Tokens, .env-Dateien, Produktionsdaten oder sensible Inhalte
  in Repository, Antworten oder Logs übernehmen.
- Hintergrundjobs und API-Endpunkte in dieselbe Berechtigungsprüfung einbeziehen.

## Barrierefreiheit als Entwicklungsanforderung

Für Moduloberflächen ist **WCAG 2.2, Stufen A und AA**, das technische
Qualitätsziel. Dies ist keine pauschale Konformitäts- oder Rechtszusage.
Die [Prüfcheckliste](PRUEFUNG.md#barrierefreiheit-der-moduloberfläche) und die
W3C/WAI-Quellen in `QUELLEN.md` bei neuen oder geänderten Oberflächen anwenden.

- Native HTML-Elemente und semantische Struktur bevorzugen. Buttons für Aktionen,
  Links für Navigation, verständliche Namen auch für Icon-Buttons, passende
  Überschriften und sinnvolle Textalternativen verwenden. ARIA gezielt ergänzen;
  eine Rolle allein stellt keine Tastaturbedienung her.
- Alle relevanten Abläufe ohne Maus bedienbar halten. Sichtbaren Fokus,
  nachvollziehbare Reihenfolge und Alternativen zu Drag-and-drop gewährleisten.
  Positive tabindex-Werte und Fokusfallen vermeiden; modale Dialoge mit
  kontrollierter Fokusführung und zugänglichem Schliessen umsetzen.
- Formulare mit zugeordneten Beschriftungen, verständlichen Hinweisen und
  erreichbaren Fehlern gestalten. Platzhalter ersetzen keine Beschriftung.
  Namen und Fehlermeldungen übersetzen; Fehler nicht allein durch Farbe anzeigen.
- Kontrast, Zoom und schmale Ansichten prüfen. Farbe allein vermittelt keine
  Information; Darstellung darf benötigte Bedienelemente nicht abschneiden.
  Tabellen und Planungsraster gesondert auf verständliche Struktur und
  zugängliche alternative Bedienwege prüfen.
- Bei PJAX, AJAX, Vue und Live-Updates Fokus, zugängliche Namen, Zustände und
  wichtige Statusmeldungen erhalten. Vorhandene Komponenten im tatsächlichen
  Ablauf prüfen; ihre Verwendung allein belegt keine Barrierefreiheit.
- Automatische Prüfungen durch manuelle Tastatur- und geeignete Screenreader-
  Tests ergänzen. Blockierte Aufgaben und fehlende Tests ausdrücklich nennen;
  geprüfte Ansicht, Zustand, Browser, Werkzeug und Version im Review festhalten.
  Bei Modulen ohne eigene UI „nicht zutreffend“ am Code begründen.

Keine rein statischen Suchtreffer oder fehlende Warnungen als Nachweis für
Barrierefreiheit behandeln. Bestehende unterstützte HumHub-Versionen erhalten;
einen Komplettumbau oder neue Frontend-Abhängigkeiten nicht pauschal verlangen.

## Datenbankänderungen

- HumHub-Migrationsklasse der Zielversion und vorhandene sichere Helfer prüfen.
- Neuinstallation und Update einer bestehenden Datenbank testen, inklusive Daten.
- Bereits veröffentlichte Migrationen nicht rückwirkend ändern.
- Für neue Migrationen die freiwillige Empfehlung zu historischen Klassennamen
  in `PRUEFUNG.md` berücksichtigen: absichtlich festgehaltene Datenbankwerte als
  feste Zeichenketten vor automatischer Umwandlung in `::class` schützen.
  Tatsächlich ausgeführte Klassenaufrufe davon unterscheiden. Keine pauschale
  Ersetzung bestehender `::class`-Referenzen und keine rückwirkende Umschreibung
  veröffentlichter Migrationen. Die Empfehlung allein begründet keinen Fehler.
- Datenverlust, Fremdschlüssel, Indizes und Tabellenpräfixe beachten. Transaktionen
  garantieren bei manchen DDL-Operationen keinen vollständigen Rollback.
- Für irreversible Änderungen einen Wiederherstellungsplan nennen. Ein Code-Downgrade
  allein stellt geänderte oder gelöschte Daten nicht wieder her.

## Prüfen und übergeben

- PHP-Syntax und Metadaten prüfen; vorhandene Linter und relevante Tests ausführen.
- Bei PHP-Upgrades die Syntaxmatrix und die tatsächlich getesteten HumHub-/PHP-
  Kombinationen getrennt dokumentieren. Für PHP 8.5 den Ablauf in VERSIONEN.md
  und die PHP-Prüfpunkte in PRUEFUNG.md verwenden. Bisher unterstützte Kombinationen
  erhalten; keine PHP-Mindestanforderung allein wegen eines zusätzlichen Testziels erhöhen.
- HumHub-Integrationstests für die behaupteten Versionen durchführen. Offizielle
  Coding-Standards passend zum Projekt einbinden, keine beliebige CI blind kopieren.
- Für neue Geschäftslogik und Berechtigungen sinnvolle Regressionstests ergänzen.
- Reviewbericht pro Änderung aktualisieren: betroffene Dateien, Quellen,
  Prüfkommandos, Ergebnisse, nicht ausgeführte Prüfungen und Testanleitung.
- Nie „sicher“, „kompatibel“ oder „getestet“ aus einer grünen Syntaxprüfung ableiten.
- Menschliche Prüfung und ausdrückliche Freigabe vor Commit, Push, Merge,
  Release oder Deployment. Ein optionales zweites KI-Review ersetzt diese nicht.

Bei Entwicklung und Review die technischen Prüfziele in MARKETPLACE.md anwenden.
Vor jedem Release das fertige ZIP mit package.py prüfen. Standard ist privat.
Marketplace-Vorgaben für Einreichung und Listung nur auf ausdrücklichen Wunsch prüfen.

## API-Abgleich

HH-API-001 gemäss PRUEFUNG.md für jeden Zielcommit ausführen. Fehlende Quellen
als ungeprüft kennzeichnen. Veraltete Methoden, optionale Abhängigkeiten und
abgefangene Fehler im Berechtigungspfad gezielt prüfen.
