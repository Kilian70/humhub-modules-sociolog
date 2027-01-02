# Bestehende Module: Kompatibilität und gezielte Modernisierung

Diese Checkliste ergänzt die allgemeinen Regeln für einen konkreten Modul-Audit.
Der kopierbare Auftrag steht im Framework unter `AUDIT.md`. Für ein anderes
Versionspaar dieselbe Vorgehensweise mit den entsprechenden Quellen verwenden.

## Datenschutz

[DATENSCHUTZ.md](DATENSCHUTZ.md) ist verbindlich. DP-01 bis DP-13 je Modul
und Änderung bewerten. Keine echten Personendaten in Prüfbelege übernehmen.

## Modulaufbau und Abhängigkeiten

Bei der wöchentlichen Qualitätsprüfung jedes bearbeitete Modul unter
`HH-MODULE-GUIDE-001` prüfen. Pro Zielversion (z. B. 1.19 und 1.20) Kern-Commit,
Modulstelle, Ergebnis und offene Tests getrennt erfassen.

- Statische `config.php` ohne laufzeitabhängige Logik prüfen. Eindeutige ID,
  Namespace und Klasse mit `Module.php` und ID in `module.json` abgleichen.
- Name, Kurzbeschreibung, Releaseversion X.Y.Z und unterstützte Kernversionen
  prüfen. Das Framework verlangt zusätzlich immer `humhub.minVersion`.
- Bei Modulabhängigkeiten zuerst die Unterstützung von `humhub.modules` im
  Zielkern prüfen. Wo unterstützt, dort Abhängigkeiten und nötige Mindestversionen
  deklarieren. PHP-Erweiterungen separat in `requirements.php` prüfen.
  Bestehende Prüfungen für ältere Kerne erst nach Nachweis ersetzen.
- In einer isolierten Testumgebung Installation, Update, Aktivierung und
  Deaktivierung prüfen, bei Abhängigkeiten auch fehlende, deaktivierte und
  zu alte Module über Web und CLI. Deinstallation nur mit entbehrlichen Testdaten.
- Für den Marketplace `docs/README.md` und `docs/CHANGELOG.md` (neueste Version
  zuerst) prüfen. Bei privaten Modulen sind diese Marketplace-Dateien optional.
  Empfohlenes quadratisches `module_image.png` ab 128 × 128 Pixeln unter
  `resourcesPath` (Standard `resources/`) oder eigenes `getImage()` berücksichtigen.
  Ein fehlendes empfohlenes Bild allein ist kein Funktionsfehler.

## Modulqualität und Veröffentlichung

Bei der Wochenprüfung [Modulqualität und Veröffentlichung](MARKETPLACE.md)
auch ohne Paket anwenden. Privat als Standard verwenden. Fehlende Einreichungsunterlagen,
Modulbilder oder Listungsdaten privat nicht beanstanden. Profil,
Releaseversion und tatsächlich geprüftes ZIP dokumentieren. Ohne ZIP nur
Quellcode und Paketbau bewerten, Archivprüfung offenlassen. Bereits die
Deaktivierung ausschliesslich mit entbehrlichen Testdaten prüfen.

## Umfang und Nachweise

- Vor der ersten Codeänderung je Auftrag den kurzen Quellen- und
  Verständnisnachweis nach `REGELN.md` im Chat liefern. Im Modus „Nur prüfen“
  vor dem abschliessenden Befund liefern und keine Moduldateien ändern.
- Vor Beginn Modul-Repository, Branch/Commit, installierte Version, zu erhaltende
  Unterstützung und Zielversion ermitteln. Ein Platzhalter wie `[MODULNAME]`
  bezeichnet noch kein prüfbares Modul.
- Standard: nur prüfen. Keine Projektdateien ändern, Vorlagen installieren oder
  Projektkonfiguration nachträglich ausfüllen, solange dies nicht beauftragt ist.
  Prüfartefakte ausserhalb des Moduls in einer temporären Testumgebung halten.
- Aktuellen offiziellen Release-Status und die vollständigen Kern-Commits prüfen.
  Je Zielversion Kernanweisungen, Migration Guide, relevante Klassen und Tests
  lesen. Bei Entwicklungsversionen das Ergebnis auf den geprüften Commit begrenzen.
- Im Bericht Modul-Commit, Quellen-Links möglichst mit Kern-Commit, Lesedatum und
  betroffene Zielversion angeben. Nicht erreichbare Quellen als Lücke nennen.
- Jede Aussage auf den vorhandenen Modulcode beziehen. Eine Änderung im Kern
  allein beweist noch keinen Modulfehler. Nicht verwendete Funktionen als
  „nicht zutreffend“ ausweisen; keine Fundstellen erfinden.

## Bereiche prüfen, soweit verwendet

| Bereich | Konkrete Prüffragen |
|---|---|
| Content und Aktivitäten | ContentActiveRecord, Speichern/Bearbeiten/Löschen, Soft-/Hard-Delete, Sichtbarkeit, Stream, Kommentare, Likes, eigene Aktivitätsklassen und direkte Tabellenzugriffe mit Ziel-APIs vergleichen. |
| Benachrichtigungen | Eigene Klassen, Versand, Kategorien, Gruppierung, Texte, Links und Empfänger prüfen; Web, E-Mail und Push berücksichtigen, soweit genutzt. Ältere Builder, überschriebenes Rendering und neue APIs gegen den jeweiligen Kern prüfen. |
| Dateien | Upload, Inhaltszuordnung, Vorschau, Download, Löschung und Berechtigungen prüfen. Bestehende Anhänge, Datenzuordnungen und private Downloads müssen erhalten bleiben. |
| JavaScript und Oberfläche | DOM-Selektoren und Erweiterungen von Kommentar-, Like-, Menü- und Upload-Elementen suchen. Geänderte HTML-Struktur, entfernte Funktionen, Modals, PJAX sowie Mount-/Unmount-Verhalten berücksichtigen. |
| PHP und Erweiterungspunkte | Verschobene/entfernte Klassen und Methoden, Signaturen, Events, Widgets und überschriebene Views prüfen. Auch Unterschiede zwischen deprecated, tatsächlich entfernt und vorhandenem Kompatibilitätsalias beachten. |
| Pfade und Darstellung | Fest codierte Dateipfade/URLs, @webroot und andere Aliase, public/-Layout, Konfiguration, Assets, Theme-Ressourcen, Icon-Namen, Selektoren und eigene Icon-Validierungen prüfen. Vorhandene Übergangslösungen und ihre Versionsgrenzen berücksichtigen. |
| Sicherheit | Serverberechtigungen, Objekt- und Space-Zugriff, Gäste, CSRF, Validierung, Ausgabe-Escaping und CSP erhalten. Keine Zugangsdaten protokollieren oder Schutzmechanismen zur Fehlerbehebung abschwächen. |
| Jobs und Abhängigkeiten | Cron, Queue, Importe, Fremdbibliotheken und APIs prüfen. Benutzer-/Containerkontext ausserhalb der Sitzung, Transaktionsgrenzen, Wiederholung nach Fehlern und mögliche Doppelausführung berücksichtigen. |

Diese Liste ist keine eingefrorene Aufzählung aller Breaking Changes. Bei jedem
Audit die vollständigen relevanten Migration Guides lesen. Quellen für 1.19/1.20
und ein datierter Ausgangsstand stehen in `QUELLEN.md`.

## Barrierefreiheit der Moduloberfläche

Technisches Ziel sind WCAG 2.2 A und AA. Alle für das Modul relevanten Kriterien
prüfen; die folgende Auswahl ist ein Einstieg, keine vollständige WCAG-Prüfung.
Quellen und Grenzen stehen in `QUELLEN.md`. Bestehende HumHub-Widgets und deren
Erweiterungen am Zielstand untersuchen. Gerendertes Ergebnis, eingesetztes Theme
und vollständige Abläufe einschliesslich Fehlerzuständen berücksichtigen.

| Bereich | Konkrete Prüfung |
|---|---|
| Struktur und Namen | Überschriften, Bereiche und Tabellenbeziehungen verständlich aufbauen; Bedienelemente mit sinnvollem zugänglichem Namen versehen. Icon-Buttons nicht allein über Symbol oder Hover-Tooltip erklären. Informative Bilder beschreiben, dekorative Bilder für assistive Technik ausblenden. |
| Tastatur und Fokus | Abläufe mit Tab, Shift+Tab und passenden Aktivierungstasten durchführen. Reihenfolge und sichtbaren, nicht vollständig verdeckten Fokus prüfen; keine unerreichbaren oder nur per Maus bedienbaren Aktionen. Für Ziehen/Verschieben alternative Bedienung anbieten. |
| Formulare und Fehler | Zugeordnete Labels, Pflichtfeldhinweise, verständliche Hilfe und Fehlerzuordnung prüfen. Fehlgeschlagene Eingaben dürfen nicht nur farbig markiert werden; Korrektur und erneutes Absenden müssen erreichbar bleiben. |
| Dialoge, Menüs und Tabs | Für das konkrete Interaktionsmuster passende Tastatur- und Zustandslogik verwenden. Bei Modalöffnung Fokus sinnvoll hineinsetzen, im Dialog führen, zugängliches Schliessen inklusive Escape und Rückkehr zum Auslöser oder logischen Nachfolger prüfen. Nichtmodale Elemente nicht pauschal als modal markieren. |
| Kontrast und Zustände | Text üblicherweise mindestens 4,5:1, grosser Text mindestens 3:1; die WCAG-Ausnahmen beachten. Für erforderliche nichttextliche Erkennung von Komponenten/Zuständen das relevante 3:1-Kriterium prüfen. Status und Fehler zusätzlich durch Text oder andere erkennbare Merkmale vermitteln. |
| Zoom und Reflow | Textvergrösserung auf 200 Prozent und Reflow bei 320 CSS-Pixeln Breite prüfen (beispielsweise 1280 Pixel bei 400 Prozent Browserzoom). Informationen und Funktionen erhalten; notwendige zweidimensionale Tabellen/Raster begründet gesondert prüfen. |
| Dynamische Inhalte | Speichern, Laden, Fehler und Statusänderungen für assistive Technik sinnvoll erkennbar machen, ohne den Fokus unnötig zu versetzen. Live-Regionen gezielt einsetzen; keine dauernden Unterbrechungen durch jede Aktualisierung. Nach PJAX-/Vue-/Modalwechsel Fokus und Zustände erneut prüfen. |
| Besondere Abläufe | Bei eigener Anmeldung zugängliche Authentifizierung berücksichtigen; bei Medien geeignete Textalternativen/Untertitel je Inhalt prüfen. Komplexe Planung, Kalender, Uploads und Tabellen mit Tastatur und Screenreader nutzbar halten. Relevante WCAG-2.2-Kriterien wie Zielgrösse samt Ausnahmen berücksichtigen. |

### Nachweise und Prüfgrenzen

- Zuerst relevante Ansichten, Rollen und vollständige Aufgaben festlegen.
  Bestehende lokale Integrationstests nur in der gemeinsamen Umgebung nach
  deren Regeln ausführen. Keine zusätzliche Instanz oder Browser-Testbibliothek
  in einer gemeinsam verwendeten HumHub-Webinstanz installieren.
- Verfügbare DOM-/Accessibility-Prüfwerkzeuge ergänzend verwenden. Werkzeuge
  und Versionen, geprüfte URLs beziehungsweise UI-Zustände und Modul-Commit
  dokumentieren. Ein Scan der Startseite prüft keine ungeöffneten Dialoge,
  Validierungsfehler oder nur nach Benutzeraktionen sichtbaren Elemente.
- Kritischen Ablauf manuell nur mit Tastatur testen. Zusätzlich die wesentlichen
  Namen, Beziehungen, Fehlermeldungen und dynamischen Meldungen mit einer
  tatsächlich verfügbaren Screenreader-/Browserkombination prüfen. Ein
  Accessibility-Tree oder Screenshot allein ist kein Screenreader-Test.
- Im Befund Datei:Zeile, UI-Zustand, blockierte Aufgabe und betroffene Nutzer
  sowie relevantes WCAG-Kriterium/Quelle angeben. Automatisch gefundene Fehler,
  manuell reproduzierte Barrieren und offene Tests getrennt ausweisen. Ursache
  gegebenenfalls Modul, Kern, Theme oder Drittkomponente zuordnen; die
  beeinträchtigte Gesamtfunktion trotzdem dokumentieren.
- Fehlende Laufzeit-/Screenreader-Prüfung bleibt offen. „Kein automatischer
  Treffer“ bedeutet nicht „barrierefrei“. Vollständige Konformität nicht aus
  einzelnen Kriterien, einem Werkzeuglauf oder drei manuellen Schritten ableiten.

Für die kurze Nutzerübergabe höchstens drei passende Prüfschritte auswählen,
beispielsweise: Hauptaufgabe nur mit Tastatur, Formular/Dialog mit Screenreader,
Zoom und Kontrast. Dabei Rolle, Aktion und erwartetes Ergebnis nennen. Diese
Begrenzung ersetzt keine vollständige fachliche Prüfung der relevanten Kriterien.

## Admin-Zugriff, Modellklassen und externe Endpunkte

Nach `REGELN.md` jeden relevanten Controller und sein fachliches Zugriffsmodell
einordnen. Vererbung einschliesslich eigener Zwischenklassen und die tatsächlich
ausgeführten ACL-/Gate-/CSRF-Prüfungen untersuchen. Insbesondere Admin-Routen
direkt als Gast und normales Mitglied aufrufen; Menüsichtbarkeit genügt nicht.
Die Admin-Basisklasse und die gewünschte Berechtigung für Systemadministratoren
beziehungsweise delegierte Einstellungen getrennt bewerten.

Bei Modellen gewöhnliche Datensätze, eigene Inhalte, Content-Ergänzungen und
Formular-/Suchmodelle unterscheiden. Schema, Sichtbarkeit, Containerbezug und
Speichern/Löschen prüfen; ein falscher Modelltyp wird nicht zuverlässig allein
aus Klassen- oder Dateinamen erkannt. Keine automatische Massenersetzung.

Abweichende Webhook-/Callback-Endpunkte mit Anbieterquelle, Authentifizierung,
Geltungsbereich einer CSRF-Ausnahme und Tests für ungültige/wiederholte Requests
belegen. Unbekannte Absender oder fehlende Dienste als Lücke behandeln.

`check.py` liefert dazu ausgewählte Hinweise mit Datei, Zeile und Kennung:

| Kennung | Prüfanlass |
|---|---|
| HH-YII-BASE | Direkte Yii-Basisklasse oder entsprechender Import |
| HH-ADMIN-BASE | Admin-ähnlicher Name/Pfad ohne direkt erkennbare HumHub-Admin-Basis |
| HH-MODEL-BASE | Direktes Yii-ActiveRecord; fachlichen Modelltyp prüfen |
| HH-ACCESS-OVERRIDE | Ausgewählte überschriebene Controller-Methoden |
| HH-CSRF | Ausgewählte explizite Deaktivierung des CSRF-Schutzes |
| HH-WEBHOOK | Webhook-/Callback-ähnlicher Controller oder Actionname/Pfad |

Dies sind **Hinweise, keine bestätigten Sicherheitslücken**. Sie bleiben im
Basischeck nicht blockierend; ein grüner Status kann weiterhin Hinweise enthalten.
Kommentare und Literale werden weitgehend ausgeblendet, einfache Imports,
Aliase und Gruppenimports berücksichtigt. Es ist keine vollständige PHP-Analyse:
mehrere Namensräume, dynamische Klassenauswahl, geerbte Konfiguration und eigene
Vererbungsketten werden nicht zuverlässig aufgelöst. Nicht jeder Admin-Endpunkt
heisst „Admin“, nicht jeder Callback ist ein Webhook. Keine fehlenden Treffer als
Sicherheitsbeweis oder vorhandene Treffer als automatische Reparaturanweisung werten.

## PHP 8.5: Sprache, Abhängigkeiten und Laufzeit

Vorgehen und zulässige HumHub-/PHP-Kombinationen in `VERSIONEN.md` beachten.
Die Syntaxmatrix der Vorlage umfasst 8.2 bis 8.5; sie ersetzt keine Ausführung
des Moduls unter PHP 8.5. Vor einem Wechsel die offiziellen PHP-Migrationsleitfäden
für alle übersprungenen Versionen lesen, bei einem Ausgangspunkt 8.3 also auch
die Änderungen in 8.4. Quellenstand und Links: `QUELLEN.md`, 02.12.2026.

| Suchstelle / Bereich | Modulbezogene Prüfung |
|---|---|
| Typdeklarationen, überschreibende Methoden, Traits und Fehlerbehandlung | Signaturen mit Kern und Elternklassen vergleichen; Klassen tatsächlich laden. Unter 8.4 implizit nullable Parameter wie `string $value = null` prüfen. Ersetzungen müssen die niedrigste unterstützte PHP-Version erhalten. |
| Array-Schlüssel und `array_key_exists()` | Unter PHP 8.5 ist `null` als Schlüssel deprecated. Quelle des Werts und fachlich richtigen Umgang mit fehlenden Werten klären; nicht pauschal überall in leere Strings umwandeln. |
| Alte Cast-Schreibweisen, Backticks und Schliessen von Handles | PHP 8.5 kündigt unter anderem `(boolean)`, `(integer)`, `(double)`, `(binary)`, den Backtick-Operator sowie `curl_close()`, `finfo_close()` und `imagedestroy()` ab. Nur tatsächliche Modulstellen ändern und frühere PHP-Ziele mitprüfen. |
| Vergleiche, Array-Destrukturierung, Zahlenumwandlungen und genutzte Extensions | Anhand der inkompatiblen Änderungen von PHP 8.5 relevante Eingaben und Fehlerfälle ausführen; Syntaxerfolg erkennt geänderte Laufzeitsemantik nicht. |
| Eigene Composer-Abhängigkeiten und Testwerkzeuge | PHP-/Extension-Grenzen, Lockdateien und echte Plattform prüfen. Kern-, Modul- und Testwerkzeugprobleme getrennt dokumentieren; keine Umgehung der Plattformanforderungen als Kompatibilitätsbeleg. |
| Funktionen und Hintergrundprozesse | Installation/Update, Lesen/Speichern/Löschen, Rollen, Dateien, Importe/Exporte und Benachrichtigungen mit Testdaten prüfen, soweit genutzt. Cron, Queue und Erinnerungen auch ausserhalb einer Websitzung unter PHP 8.5 ausführen. |
| Fehlerprotokolle | `E_ALL` einschliesslich Deprecations aktivieren und PHP-/HumHub-/Testlogs auswerten. Web-SAPI und CLI samt tatsächlichen Versionen dokumentieren. Meldungen einem Verursacher zuordnen und verbleibende Probleme offen festhalten. |

Ein Suchtreffer ist noch kein Fehlernachweis. Bei Abkündigungen die Auswirkung
von einem fatalen Fehler unterscheiden; keine Kern- oder Fremdbibliotheksdateien
im Modul patchen. Für bestätigte Modulprobleme passende Regressionstests verwenden.
Ergebnisse je konkreter HumHub-/PHP-Kombination dokumentieren. Ein erfolgreicher
Develop-Test, eine Syntaxprüfung oder eine Composer-Installation allein bestätigt
keine vollständige Kompatibilität mit dem eingesetzten HumHub-Release.

## Gezielte Vorprüfung für HumHub 1.20

Quellenstand: 25.11.2026, HumHub `next` am Commit
`b89ffbe2a7421198978e49a9244b5db89b3e4ed9`. Grundlage ist der
[Migrationsleitfaden 1.20 an diesem Commit](https://github.com/humhub/humhub/blob/b89ffbe2a7421198978e49a9244b5db89b3e4ed9/docs/develop/module-migrate-1.20.md).
Die folgenden Suchstellen dienen der Vorprüfung gegen diesen Entwicklungsstand.
Bei späteren Audits die Angaben am dann gewählten Kern-Commit erneut prüfen.

| Bereich und Suchstellen | Prüfung und Einordnung im genannten Kernstand |
|---|---|
| Eigene Benachrichtigungsklassen: `BaseNotification`, `html()`, `text()`, `getMailSubject()`, `getUrl()`, `category()`, `isValid()`, `$source` und `notifications/views/` | Die neue Basis verlangt `getMessage(array $params): string`; unter anderem `category()` ist statisch, `getUrl(bool $scheme = false): ?string` und `getMailSubject(array $params): string` haben neue Signaturen. Rendering, Nachrichtenparameter, Empfängerprüfungen, Links und Mailinhalte einzeln mit der neuen API vergleichen. Alte überschreibende Methoden können bereits beim Laden der Klasse scheitern. |
| Benachrichtigungsversand und Kategorien: `instance()`, `from()`, `about()`, `sendBulk()`, `delete()`, `markAsSeen()` und `extends NotificationCategory` | Es gibt keine Übergangsschicht für den alten Builder. Der Versand erfolgt über die statische `send()`-Methode, Rücknahme über `revoke()`, Gelesenmarkierung über `markSeen()`. `NotificationCategory` ist ein finales Wertobjekt und kann nicht mehr erweitert werden. Treffer nur im Benachrichtigungskontext bewerten; gleichnamige Modellmethoden sind kein Beleg. |
| Alte CSS-Klassen: `btn-default`, `btn-xs`, `label`, `label-*`, `help-block`, `panel-info`, `panel-primary`, `panel-warning` | Diese Bootstrap-3-Kompatibilitätsklassen entfallen im geprüften Core. Vorhandene eigene CSS-Regeln mitprüfen und betroffene Darstellung auf passende Bootstrap-5-Klassen umstellen. Die übrigen `.panel`-Klassen haben eine andere Übergangsfrist; nicht alle Panels pauschal als entfernt einstufen. |
| Verschobene Klassen unter `humhub\modules\ui\` und `humhub\modules\stream\` | Deprecated Unterklassen decken in 1.20 noch Erzeugung, Erweiterung und statische Aufrufe ab; ihre Entfernung ist für 1.21 dokumentiert. `instanceof`, `is_a()` und Typdeklarationen gegen den alten Namen passen dagegen nicht zu den vom Core erzeugten neuen Klassen. Event-Registrierungen und Prüfungen im Handler getrennt kontrollieren. |
| Font-Awesome-Markup, Icon-Namen und Selektoren: `fa-*`, `FontAwesomeAsset`, `Icon::get()`, `fa-stack`, `fa-ul`, `fa-rotate-*`, `fa-flip-*` | Eigenes `fa fa-*`-Markup und viele alte Namen werden in 1.20 und 1.21 zugeordnet; die Zuordnung soll in 1.22 entfallen. Die genannten Stapel-, Listen-, Dreh- und Spiegelklassen sind nicht abgedeckt. Core-Icons tragen bereits `ti`-Klassen. Eigene Icons, Core-Selektoren und nicht mehr unterstützte Hilfsklassen getrennt bewerten. |
| Entfernte JavaScript-Abhängigkeiten: `.select2()`, `select2:*`, `Select2Asset`, `niceScroll()`, `getNiceScroll()`, `JqueryNiceScrollAsset`, `blueimp.Gallery` und alte Galerie-Assets | Direkte Aufrufe und Asset-Abhängigkeiten mit dem dokumentierten Ersatz vergleichen. Ein normaler `change`-Handler am eigenen Auswahlfeld belegt keinen Vue-Anpassungsbedarf. Der Einstieg `data-ui-gallery` bleibt bestehen; die direkte Nutzung der alten Galerie ist gesondert zu prüfen. |
| Dateipfade und Aliase: `@webroot`, fest eingetragene `/uploads/`-URLs, Konfigurationspfade und `@ui`/`@stream` | `@webroot` bezeichnet nun `public/`; geschützte Dateien liegen ausserhalb. Eine Quelle oder ein Upload im Installationsstamm braucht einen dafür geeigneten Alias beziehungsweise die File-API. Veröffentlichte Ressourcen und geschützte Dateien unterscheiden; gespeicherte Alt-URLs beim Upgrade mitprüfen. |

Benachrichtigungen anhand der Kernklassen
[BaseNotification](https://github.com/humhub/humhub/blob/b89ffbe2a7421198978e49a9244b5db89b3e4ed9/protected/humhub/modules/notification/components/BaseNotification.php)
und [NotificationCategory](https://github.com/humhub/humhub/blob/b89ffbe2a7421198978e49a9244b5db89b3e4ed9/protected/humhub/modules/notification/components/NotificationCategory.php)
prüfen. Beim Umstellen bisherige Zustands- und Empfängerprüfungen erhalten;
Web, E-Mail, Push, Kanaleinstellungen und zeitgesteuerte Erinnerungen passend zum
Modul testen. Umbenannte gespeicherte Klassen und übernommene Benachrichtigungs-
einstellungen gehören zur Upgradeprüfung.

Ein Suchtreffer ist zunächst eine zu untersuchende Stelle. Erst der Vergleich
mit der tatsächlich verwendeten Kern-API begründet einen bestätigten Fehler.
Diese Checkliste erweitert nicht den automatischen Funktionsumfang von `check.py`.

## Gezielte Regressions- und Sicherheitsprüfung für HumHub 1.19.6

Quellenstand 18.12.2026: [v1.19.6](https://github.com/humhub/humhub/releases/tag/v1.19.6),
veröffentlicht am 17.12.2026, Kern-Commit
`52e49dbab8b0bffd2c32f33b68967f446381e1ee`. Grundlage sind der
[Changelog am Release-Commit](https://github.com/humhub/humhub/blob/52e49dbab8b0bffd2c32f33b68967f446381e1ee/CHANGELOG.md)
und die fünf in `QUELLEN.md` dokumentierten offiziellen Sicherheitsmeldungen.
Das sind belegte Kernkorrekturen und abgeleitete Prüfanlässe, keine automatisch
bestätigten Fehler eines Moduls. Je Modul genutzte Stellen, Rolle und Ergebnis
belegen; betroffene alte Kernstände nicht durch lokale Modul-Workarounds ersetzen.

| Bereich / Korrektur | Modulbezogene Prüfung |
|---|---|
| Requests und delegierte Verwaltung: GHSA-83xm-rjcp-mm99, GHSA-hmv7-gw44-5xpw | Klassen-, Modul- und Pfadparameter validieren; keine freie Auflösung aus Benutzereingaben. Eigene Admin-Endpunkte mit minimal berechtigter delegierter Rolle prüfen, nicht nur als Systemadmin. Gruppen, Mailkonfiguration und entsprechende Erweiterungen gegen den korrigierten Zielkern vergleichen. |
| Rich Text und Namensausgabe: GHSA-c4x7-982j-7625, #8820 | Eigene Renderer, Modulnamen/-beschreibungen, Adminansichten, Übersetzungen und Rich-Text-Ausgabe kontextgerecht prüfen. Bereinigung nicht deaktivieren, um bisherige iframes oder Attribute wiederherzustellen. |
| Konten, Einladungen und Datenschutz: GHSA-c8w5-f2xj-p92c, GHSA-gx8v-44mv-593c | Eigene Registrierungs-, Kontoverknüpfungs-, Captcha- und Einladungspfade gegen die Advisory-Beschreibung prüfen. Identitäten nicht über unscharfe E-Mail-Vergleiche verknüpfen; ungültige/wiederholte Einladungen und unerlaubte Informationsausgabe testen. Externe Dienste und fehlende Testmöglichkeiten offenlassen. |
| Berechtigungscaches und Sichtbarkeit: #8849, #8835, #8949, #8809, #8812 | Soweit genutzt, Identitätswechsel innerhalb eines Requests und danach erneut abgefragte Benutzer-/Containerrechte prüfen. Widerrufene Rechte dürfen nicht durch eigene Such-/Notification-Caches fortbestehen; private Inhalte auch bei Stellvertretung nur gemäss wirksamer Einstellung bearbeiten. |
| Dateien und Versionen: #8794, #8799, #8808, #8807 | Dateien in privaten Space-Beschreibungen, Maillinks an deaktivierte Konten, ungültige Downloadparameter und eigene Downloadendpunkte prüfen. Beim Löschen einer einzelnen Dateiversion Inhalt und andere Versionen erhalten. Zugriffsabhängige Downloads nicht ungeprüft in öffentliche Proxy-/CDN-Caches übernehmen. |
| Sichtbarkeit und Hintergrundjobs: #8810, #8811, #8796, #8968, #8925 | Picker, Erwähnungen, Mitgliedersuche, Space-Einladungen und Freigaben mit eingeschränkter Sichtbarkeit prüfen. Eigene Einladungs-/Freigabejobs auch im CLI-/Queue-Kontext ohne Websitzung testen. |
| Dialoge und Barrierefreiheit: #8891, #8889, #8869, #8874, #8871, #8892 | Eigene Modals einschliesslich Ladefehler/Schliessen, Tastaturaktivierung im Space-Chooser und Checkbox-/Radiogruppen prüfen. Gruppenbeschriftungen müssen im tatsächlich gerenderten Ergebnis assistiver Technik zugeordnet sein; mit passenden Hilfsmitteln testen. Keine Konformität allein aus dem Kernfix ableiten. |
| Daten, Suche und Modulbetrieb: #8969, #8951, #8915, #8883, #8828, #8827 | Eigene Profilfelder, zulässige Nutzernamen, Themen-/Suchintegration, feste Einstellungen und CLI-Modulupdates prüfen, soweit genutzt. Suchindex-Neuaufbau nur in der beauftragten Umgebung; Daten und bisherige Modulkonfiguration erhalten. |
| Abhängigkeiten und Testquellen | Geänderte Kernabhängigkeiten mit eigenen Composer-/Lockdateien und den echten PHP-Zielen vergleichen. Release-Pakete liefern keine Kern-Testsuiten mehr: passende Entwicklerquellen/Fixtures ausschliesslich in der zentralen isolierten Testumgebung verwenden. Keine Testpakete in Webinstanzen nachinstallieren. |

Die offiziellen Administratorhinweise zusätzlich bei einem beauftragten Upgrade
bewerten: Base URL für Maillinks, restriktives Download-Caching, Mailer-DSN,
Lucene-/MySQL-Suchindex und ausgelieferte Testverzeichnisse. Diese Checkliste
ändert weder Produktivkonfiguration noch Installation oder Datenbestand.

Relevante 1.19.5-Prüfpunkte weiterhin ausführen; sie sind kumulative Regressionen.
Ergebnisse immer dem tatsächlich getesteten Kern- und Modul-Commit zuordnen.
Sicherheitsmeldungen mit betroffenen Versionsbereichen vor jeder Freigabe neu
prüfen. Ein Modul ohne entsprechenden Zugriffspfad kann begründet „nicht
betroffen“ sein, sein unsicherer alter Zielkern wird dadurch nicht korrigiert.

## Gezielte Regressionsprüfung für HumHub 1.19.5

Offizieller Prüfstand: Tag `v1.19.5`, Kern-Commit
`0755114f85c598fec6c416bb90471fc57b5ca939`, veröffentlicht am 25.11.2026.
Quelle: [Release 1.19.5](https://github.com/humhub/humhub/releases/tag/v1.19.5)
und [Changelog am Kern-Commit](https://github.com/humhub/humhub/blob/0755114f85c598fec6c416bb90471fc57b5ca939/CHANGELOG.md).
Die Punkte sind aus den Kernkorrekturen abgeleitete Modulprüfungen, keine bereits
bestätigten Fehler eines konkreten Moduls. Je Punkt Nutzung im Modul ermitteln,
Dateistellen belegen und Ergebnis oder „nicht zutreffend“ dokumentieren.

| Bereich / offizielle Korrektur | Gezielter Modul-Test |
|---|---|
| Anmeldung und Benutzerzuordnung: #8780, #8781, #8753 | Bei eigener LDAP-/Auth-Client-/UserSource-Anbindung Erstlogin und Folgelogin mit eindeutiger externer Identität prüfen. Eine gleichlautende externe ID darf kein unbeteiligtes lokales Konto zuordnen. Fehlgeschlagene automatische Registrierung muss eine verständliche Fehlermeldung liefern. Synchronisation mit vorhandenen Identitäten prüfen; eigene direkte user_auth-Abfragen auf unnötige Vollscans untersuchen. Keine Tokens oder Zugangsdaten protokollieren. |
| Container-Modulaktivierung: #8751 | Wenn das Modul Aktivierung steuert oder abfragt, nach enable() beziehungsweise disable() sofort am selben Container den isEnabled()-Status und daraus abgeleitete Aktionen prüfen. Eigene Status-Caches und bisherige Workarounds untersuchen; Serverberechtigungen weiter unabhängig prüfen. |
| Benachrichtigungen: #8743 | Soweit genutzt, Kommentare und neue Inhalte an berechtigte Follower mit eingeschränkt sichtbarem Profil prüfen, auch wenn der auslösende Nutzer kein Administrator ist. Empfängerauswahl und tatsächlich verwendete Kanäle kontrollieren; fehlende Profil-Sichtbarkeit ist nicht automatisch fehlendes Inhaltsrecht. Unberechtigte Empfänger und private Inhaltsdaten weiterhin ausschliessen. |
| Bestehende Bilder und Anhänge: #8760, #8758 | Mit geeigneten Testdaten Profil-/Bannerbilder aus einem Stand vor 1.19 in Grossansicht und beim erneuten Zuschneiden prüfen. WAV-/AVI- oder andere unterstützte Medien ohne Vorschau müssen auch bei ausgeschlossenen Medien in der üblichen Anhangsliste zugänglich bleiben. Zuordnung, Originale, Crops, berechtigte Downloads und Löschung prüfen; keine produktiven Anhänge ersetzen. |
| Test-Assertions: assertLogRegex(), assertContainsRegex(), assertNotLogRegex(), assertNotContainsRegex() | Nach Aufrufen in Modultests und eigenen Hilfsklassen suchen. Vorhandene betroffene Tests unter 1.19.5 erneut ausführen; auch spätere Nachrichten beziehungsweise Listenelemente berücksichtigen. Unerwartete neue Fehlschläge untersuchen: frühere grüne Läufe können Treffer übersehen haben. Erwartungen nicht pauschal abschwächen und keine Kern-Testbibliotheken in die Webinstanzen kopieren. |
| Themenfilter und Inhaltsvalidierung: #8782, #8749 | Falls genutzt, Themen nur auf versteckten Inhalten in Sidebar und Streamfilter unter Beachtung der jeweiligen Zugriffsrechte prüfen. Bei eigenen Inhaltsformularen leere Nachricht mit ausschliesslich vom Rich-Text-Editor hochgeladener Datei prüfen; Modulregeln zur Validierung mit dem korrigierten Kernverhalten vergleichen. |
| Mailtexte und Oberfläche: #8770, #8769, #8771, #8765, #8775 und Space-Chooser-Korrektur | Bei eigenen Aktivitäten, Mailvorlagen, Like-Tooltips oder Menüerweiterungen deutsche Texte, Formatierung, lange Navigationseinträge und Darstellung nach PJAX-Wechsel prüfen. Outlook-spezifische Darstellung nur bei tatsächlich vorhandenem Client als getestet ausweisen. |

Weitere Release-Korrekturen bei entsprechender Modulnutzung einbeziehen,
insbesondere Berechtigungsseiten mit nicht installierten konfigurierten Fremdmodulen
(#8772), eigene Guide-Einstiege (#8774) und Passwortwiederherstellung im
Wartungsmodus (#8740). Die Liste ersetzt nicht das Lesen des Release-Changelogs.

Die gemeinsamen lokalen Testregeln bleiben verbindlich: vorhandene Umgebung
ermitteln, deren Regeltext lesen, zentralen Runner und automatische Testdatenbanken
verwenden. Keine neue Testinstanz je Modul anlegen. Den installierten Kernstand
prüfen; ein Lauf unter einer anderen Patchversion belegt keine 1.19.5-Kompatibilität.
Fehlen passende Testdaten, LDAP/SSO oder andere externe Dienste, die betreffenden
Punkte offen ausweisen. Eine notwendige Angleichung der gemeinsamen Installation
mit Sicherung separat beauftragen; dieses Dokument löst kein Upgrade aus.

1.19.5 ist ein konkreter Prüfstand innerhalb der 1.19-Linie, kein Anlass,
`humhub.minVersion` ohne API-Abhängigkeit zu erhöhen. Bei zugesagter Unterstützung
älterer Stände diese zusätzlich gezielt prüfen. Keine Kernkorrekturen im Modul
nachbauen oder eigene Workarounds ohne Prüfung entfernen. Erfolgreiche Tests aus
früheren Patchständen nicht auf 1.19.5 übertragen.

## Fundstellen einordnen

| Einstufung | Erforderlicher Nachweis |
|---|---|
| Bestätigtes Problem | Konkrete Modulstelle und belegter Widerspruch zur Ziel-API oder reproduzierbarer Fehler. Ob statisch belegt oder zur Laufzeit reproduziert, ausdrücklich angeben. |
| Mögliches Risiko | Konkrete Modulstelle und begründete Unsicherheit; fehlenden Nachweis beziehungsweise nötigen Test nennen. |
| Freiwillige Verbesserung | Funktioniert ohne diese Änderung weiter; Nutzen, Aufwand und mögliche Folgerisiken beschreiben. |

Empfohlenes Befundformat:

| Einstufung | Zielversion | Datei:Zeile und Modul-Commit | Auswirkung | Offizielle Quelle am Kern-Commit | Beleg / nötiger Test |
|---|---|---|---|---|---|

## Freiwillige Empfehlung: historische Klassennamen in Migrationen

Quelle: [HumHub PR #9012](https://github.com/humhub/humhub/pull/9012), laut
GitHub am 26.12.2026 nach `develop` übernommen; Merge-Commit
`a7984168f62a7c2e2a88616d806b20373fcfe3c1`. Die Änderung ergänzt in
[`rector.php`](https://github.com/humhub/humhub/blob/a7984168f62a7c2e2a88616d806b20373fcfe3c1/rector.php)
eine Ausnahme für `StringClassNameToClassConstantRector` in den angegebenen
Kern- und Kernmodul-Migrationsverzeichnissen. Sie ändert keinen Anwendungscode
und ist keine zwingende Anpassung an eine neue HumHub-Version.

Bei neuen Migrationen oder bei ohnehin beauftragter Pflege der automatischen
Refactoring-Konfiguration unterscheiden:

- **Historischer Datenwert:** Der Klassenname bezeichnet einen bewusst
  festgehaltenen alten beziehungsweise damaligen Datenbankwert, etwa beim
  Umschreiben polymorpher Datensätze. Diesen Namen als feste Zeichenkette
  erhalten; die Klasse muss heute nicht mehr existieren. Automatische
  Umwandlung in `::class` und spätere Umbenennungen dürfen den Wert nicht
  unbeabsichtigt verändern. Nicht die `::class`-Schreibweise an sich, sondern
  die spätere Veränderung des referenzierten Symbols kann den historischen
  Wert bei einem Refactoring verschieben.
- **Ausführbarer Code:** Vererbung von der Migrationsklasse, `new`, statische
  Methodenaufrufe und andere tatsächlich benötigte APIs weiterhin am Zielkern
  prüfen. Solche Referenzen nicht pauschal in Zeichenketten umwandeln.
- **Rector-Nutzung:** Wenn diese Regel im Modul aktiv ist, für die eigenen
  Migrationspfade eine passende gezielte Ausnahme prüfen. Die HumHub-Kernpfade
  nicht blind kopieren und nicht sämtliche Migrationsprüfungen deaktivieren.
  Auch andere Umbenennungswerkzeuge und ihre Diffs auf Änderungen historischer
  Werte kontrollieren. Ohne entsprechende Werkzeuge muss nichts nachinstalliert
  werden.
- **Bestand und Tests:** Veröffentlichte Migrationen nicht allein für diese
  Verbesserung rückwirkend ändern. Einen nachgewiesenen Defekt gesondert
  behandeln; erforderliche Datenkorrekturen über eine neue Migration planen.
  Bei tatsächlichen Änderungen Neuinstallation und Upgrade mit repräsentativen
  historischen Testdaten in der gemeinsamen isolierten Umgebung prüfen.

Ein Klassenname als historischer String ist kein Beleg für eine fehlende API.
Umgekehrt muss ein String, der tatsächlich dynamisch Code aufruft, auf seine
Laufzeitabhängigkeit geprüft werden. Der API-Prüfer wertet Strings nicht
vollständig aus; diese Empfehlung ist keine automatische Prüfung historischer
Werte. Fundstellen nach tatsächlicher Bedeutung beurteilen, nicht nur nach
Dateiname oder `::class`-Treffer.

Dies ist eine freiwillige Wartbarkeitsverbesserung. Aus ihr allein keine
Fehlermeldung, Freigabesperre oder höhere Modul-/HumHub-Mindestversion ableiten.
Es wird dafür keine neue verpflichtende Änderungskennung im Katalog angelegt.

## Beauftragte Korrekturen

- Bestätigte Fehler gezielt korrigieren; bisherige Unterstützung, Daten und
  Berechtigungen erhalten. Keine pauschalen Ersetzungen anhand von Klassennamen.
- Ein 1.20-spezifischer Fix darf nicht unbemerkt in die für 1.19 vorgesehene
  Entwicklungslinie gelangen. Kompatibilitätslösung zuerst prüfen; wenn ungeeignet,
  neue Linie in beauftragtem Branch oder separater Arbeitskopie vorbereiten.
- module.json entsprechend den tatsächlichen Anforderungen pflegen. Entwicklung
  einer neuen Linie ist kein Release; veröffentlichte Versionsnummern und
  Migrationen nicht rückwirkend ändern.
- Datenänderungen nur auf Testdaten erproben. Neuinstallation und Update mit
  bestehenden Daten und Anhängen prüfen; Wiederherstellungsplan dokumentieren.
- Commit, Push und Veröffentlichung bleiben ausdrücklich freigabepflichtig.

## Vue gezielt bewerten

Für jede vorgeschlagene Ansicht den vorhandenen Ablauf, den konkreten Nutzen und
die zusätzliche Komplexität nennen. Interaktive Planung oder direkt aktualisierte
Statusanzeigen können Kandidaten sein; ohne Modulcode sind das nur Beispiele.

Zwei Fälle unterscheiden: freiwillige eigene Vue-Oberfläche und notwendige Anpassung
einer vorhandenen Erweiterung an eine geänderte Kern-Komponente. Der Verzicht auf
einen Komplettumbau hebt die zweite Pflicht nicht auf.

Bei beauftragter Umsetzung die dokumentierte HumHub-Integration des Ziel-Commits,
den gemeinsamen Runtime- und Komponentenmechanismus sowie PJAX-Lebenszyklus nutzen.
Nur im Entwicklungs-/Build-Prozess Node/npm voraussetzen; fertige benötigte
JavaScript-/CSS-Artefakte mitliefern. Keine zusätzliche Runtime auf dem Webhosting
und keine CSP-Lockerung für einen Runtime-Template-Compiler verlangen.

## Ergebnis und Tests

Kurzes Fazit je Zielversion, eingeordnete Befunde, tatsächliche Änderungen oder
Vorschläge, Quellen, offene Punkte und Vue-Optionen liefern. Erfolgreiche
Syntaxprüfung, statische Analyse und ausgeführte HumHub-Runtime-Tests getrennt
ausweisen. Testumgebung und konkrete Kommandos nennen; fehlende Tests offenlassen.

Für den Nutzer höchstens drei modulbezogene manuelle Prüfschritte formulieren,
jeweils mit Rolle, Aktion und erwartetem Ergebnis. Diese Begrenzung verkürzt die
Übergabe, nicht die nötigen automatisierten Tests oder die Untersuchungstiefe.

Ein Audit ohne passende HumHub-Testinstanz bestätigt keine vollständige
Kompatibilität. Die vorhandene Python-Basisprüfung wird durch diese Checkliste
nicht zu einem automatischen API- oder Vue-Kompatibilitätstest.

## API-Prüfung HH-API-001

Im Modulverzeichnis mit Python 3.12 in einer virtuellen Umgebung ausführen.
Die Zielversionen und vollständigen Kern-Commits stehen in `.humhub-ai.json`.

```sh
python3 -m pip install --only-binary=:all: tree-sitter==0.27.0 tree-sitter-php==0.25.2
python3 tools/humhub-ai/api_check.py --root . --cores ../humhub-cores --fetch
```

Mit `--fetch` werden fehlende Git-Checkouts von HumHub sowie Yii und Bootstrap
aus dessen composer.lock unter `../humhub-cores/<core_commit>` angelegt.
Verwende dafür einen eigenen Ordner ausserhalb des Moduls. Ohne diese Option
bleibt die Prüfung lokal. Für den Abgleich im Framework selbst ist das Skript
unter `tools/api_check.py` zu finden. Es führt kein Modul-PHP aus.

- **HH-API-USERGROUP** ist ein gezielter Hinweis der Basisprüfung. In HumHub
  1.19.5 fehlt `humhub\modules\user\models\User::USERGROUP_ADMIN`.
  Prüfe die beabsichtigte Berechtigung. Für eine Systemadmin-Prüfung kommt
  `$user->isSystemAdmin()` infrage. Eine Modulberechtigung ist separat zu prüfen.
- **CLASS** bedeutet, dass die Klasse, das Interface oder der Trait in den
  eingelesenen Quellen fehlt. Optionale Module und Versionszweige kontrollieren.
- **CONST**, **METHOD** und **PARSE** führen zu Exitcode 1. Prüfe den genannten
  Zugriff beziehungsweise die unvollständig gelesene PHP-Datei. Falls ein
  dynamisches Yii-Behavior beteiligt ist, dessen tatsächliche Registrierung belegen.
- **DEPRECATED** meldet PHPDoc-Markierungen. **UNRESOLVED** kennzeichnet
  fehlende Vorfahren oder Mixins. Diese Hinweise und CLASS erfordern Sichtung.
- Exitcode 2 kennzeichnet fehlende Zielquellen oder eine unvollständige Ausführung.
  Auch bei Exitcode 0 alle Hinweise und offenen Versionszweige prüfen.

Der Parser erkennt direkte Klassennamen, Alias- und Gruppenimporte, statische
Aufrufe, Klassenkonstanten und einfache Methodenaufrufe auf typisierten
Parametern oder direkt mit new erzeugten Objekten. Er folgt Vererbung, Traits
und einfachen PHPDoc-Mixins. Er prüft weder sämtliche dynamischen Typen,
Strings oder Callbacks noch Signaturen und Sichtbarkeit. Kein vollständiger
Kontrollfluss; nur die unten beschriebenen, exakt erkannten Bedingungen. PHP-Dateien in vendor,
resources, messages, references, runtime und node_modules sind ausgenommen.

Je Zielversion Commit, Befund, getesteten Zweig und Ergebnis in docs/ai/REVIEW.md
festhalten. Mit mehreren Rollen testen und auch bei sichtbarem Erfolg das
HumHub-Fehlerprotokoll prüfen.

HH-API-CONDITIONAL meldet fehlende Symbole weiterhin als prüfpflichtige,
nicht blockierende Hinweise, wenn eine exakt passende Schutzbedingung erkannt
wird:
- Fehlende Konstanten im positiven Zweig von `if (defined(Klasse::class . "::NAME"))`.
- Einfache positive `class_exists(Klasse::class)`-Bedingungen: Der Existenztest
  selbst und laut eingelesenen Deklarationen inaktive Zweige werden als bedingt
  eingeordnet. Unbedingte Moduldeklarationen werden vor der Annahme berücksichtigt,
  dass eine Klasse in einem bekannten Kern-Namespace fehlt. Der Zielkern hat
  Vorrang; Testdeklarationen gelten nur als zusätzliche Evidenz in Testdateien.
  Bei direkt bedingten Klassendeklarationen mit genau einem else-Zweig wird nur
  der eindeutig passende Zweig indiziert. Rein bedingte lokale Deklarationen
  und fehlende Klassen in nicht indizierten Namespaces lassen die Zweigauswahl
  offen. Klassen, Interfaces, Traits und Enums werden unterschieden.
- Ein unmittelbar im positiven Zweig von `method_exists($objekt, 'methode')`
  ausgeführter Aufruf derselben Methode auf derselben Variablen (auch elseif).
  Andere Methoden, andere Variablen, komplexe Bedingungen und weitere
  Anweisungen im Zweig erhalten keine solche Ausnahme.

Dynamische Autoload-/Alias- und Datenbankschemabedingungen werden nicht
ausgewertet. Das Ergebnis ist ein statischer Hinweis, kein Beweis über eine
Laufzeitverzweigung; aktive und alternative Pfade separat testen.
