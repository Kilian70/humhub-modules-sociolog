# Neue HumHub-Versionen berücksichtigen

Aktive Pflege und Kompatibilitätsprüfungen beginnen bei **HumHub 1.19**;
der konkrete aktuelle Prüfstand ist **1.19.6**. 1.18 wird nicht mehr
bewirtschaftet. Historische Hinweise auf 1.18 dienen nur der Nachvollziehbarkeit
und begründen keine weitere Pflegepflicht. Vorhandene Daten und Installationen
bleiben erhalten. Frühere pauschale 1.18-Testzusagen sind damit aufgehoben.

Die Regeln sind nicht auf bestimmte HumHub-Releases begrenzt. `targets` in
`.humhub-ai.json` enthält konkrete Zielversionen und deren Kern-Commits.
HumHub 1.20, 1.21 oder 2.0 können nach Prüfung genauso eingetragen werden.
Die PHP-Matrix entsteht automatisch aus `php_versions`.

Für einen ausführlichen Audit eines bestehenden Moduls die Checkliste
`PRUEFUNG.md` verwenden (im Modul unter `docs/ai/PRUEFUNG.md`). Im Framework
enthält `AUDIT.md` den kopierbaren Auftrag. Der dortige Ausgangsfall 1.19/1.20
kann für spätere Versionen ersetzt werden; Release-Status und Quellen sind
jeweils neu zu prüfen.

## Konkreter Patch-Prüfstand 1.19.6

Quellenstand: 18.12.2026. Neuer Audit-Prüfstand der 1.19-Linie ist **1.19.6**,
Tag `v1.19.6`, Kern-Commit `52e49dbab8b0bffd2c32f33b68967f446381e1ee`.
Das offizielle Sicherheitsrelease wurde am 17.12.2026 veröffentlicht. Quellen
und Advisory-Versionsbereiche stehen in `QUELLEN.md`, konkrete Aufgaben in
`PRUEFUNG.md`. Der folgende Abschnitt zu 1.19.5 bleibt als historischer Stand
und Quelle weiterhin relevanter Regressionstests erhalten.

Vor Tests den tatsächlichen Kernstand prüfen. Keine früheren Ergebnisse als
1.19.6-Tests ausweisen. Der Aufruf `--version 1.19` wählt nur die Release-Linie
der gemeinsamen Umgebung und führt kein Upgrade aus. Gemeinsames Testprofil,
Instanzen und Daten bleiben bis zu einer separat beauftragten gesicherten
Angleichung auf ihrem bisherigen Stand.

Die fünf im Release genannten Advisories bezeichnen 1.19.6 und für die ältere
Linie 1.18.9 als korrigierte Stände. 1.18 ist inzwischen aus dem aktiven
Pflegeumfang genommen; diese Sicherheitsangabe bleibt historisch erhalten.
Betroffene ältere Kernstände nicht als sichere Betriebsziele
empfehlen oder durch Modul-Patches vermeintlich absichern. Kernupdate und
Modulkompatibilität getrennt behandeln. `humhub.minVersion` nicht allein wegen
eines neuen Prüfstands erhöhen; echte API-Abhängigkeiten gesondert bewerten.

Release-Pakete enthalten die Kern-Testsuiten nicht mehr. Automatische Tests mit
zum Release passenden offiziellen Entwicklerquellen in der isolierten zentralen
Testumgebung vorbereiten; fehlende Tests/Fixtures ausdrücklich melden. Keine
Testsuiten in gemeinsam genutzten Webinstanzen nachinstallieren. Die offiziellen
Hinweise zur Entfernung ausgelieferter Testverzeichnisse nur im beauftragten
Upgrade umsetzen, nicht ungeprüft Dateien der Entwicklungsumgebung löschen.

## Historischer Patch-Prüfstand 1.19.5

HumHub **1.19.5** ist als Audit-Prüfstand der 1.19-Linie aufgenommen. Offizieller
Tag: `v1.19.5`; Kern-Commit: `0755114f85c598fec6c416bb90471fc57b5ca939`.
Die gezielten Prüfpunkte stehen in `PRUEFUNG.md`, die offiziellen Nachweise
mit Lesedatum in `QUELLEN.md`. Das bedeutet weder bestandene Modultests noch
eine Mindestanforderung 1.19.5 für jedes Modul.

Vor einem Lauf den tatsächlich installierten Patchstand kontrollieren und diesen
im Bericht festhalten. Die lokale Runner-Auswahl `--version 1.19` bezeichnet die
Release-Linie; sie installiert nicht automatisch 1.19.5 und beweist dessen
Vorhandensein nicht. Geprüfte konkrete Stände mit ihrem Kern-Commit in `targets`
dokumentieren und Testergebnisse getrennt im Reviewbericht führen.

Eine bestehende gemeinsame Testinstanz nur nach gesicherter, beauftragter
Angleichung aktualisieren. Ein Sollstand in `testumgebung/versions.json` oder
dieser Audit-Vorgabe ist kein Nachweis einer bereits aktualisierten Installation
auf einem der Rechner. HumHub 1.19 bleibt entsprechend den gemeinsamen Regeln regulärer
Teststand; 1.18 bleibt ausschliesslich als Bestand erhalten. Das gestufte Vorgehen
für 1.20 bleibt bestehen.

## Bei einer neuen Version

1. Tatsächlichen offiziellen Release-Tag und vollständigen Kern-Commit ermitteln.
   Versionsnummern nie aus einem Branch-Namen oder einer Ankündigung ableiten.
2. Kernanweisungen, versionsbezogenen Migration Guide, PHP-/Datenbankanforderungen
   und relevante Entwicklerdokumentation des neuen Kernstands lesen. Bei veränderten
   Dokumentationspfaden den Einstieg aus der dortigen CLAUDE.md/AGENTS.md verwenden.
3. Genutzte Klassen, Methoden, Events und config.php-Registrierungen gegen den
   neuen Kern prüfen. Besonders Zugriffsrechte, Container, Assets und Migrationen beachten.
4. Kompatibilitätsänderungen im Modul umsetzen. Ältere unterstützte Versionen
   weiterhin prüfen oder ihr Supportende ausdrücklich mit dem Nutzer abstimmen.
5. Auf einer separaten Installation der neuen Version Neuinstallation, Update
   und relevante Funktionen testen. Die bestehenden HumHub-Runtime-Tests auf
   alle behaupteten Zielversionen ausdehnen. Eine Syntaxprüfung genügt nicht.
6. Ziel-Commit, Dokumentationsquellen, Ergebnisse und offene Lücken im Projekt-
   und Reviewbericht festhalten. Neue Zielversion in `targets` aufnehmen und
   PHP-Versionen anpassen. Nicht verfügbare PHP-Container verursachen einen CI-Fehler
   und müssen anhand offizieller PHP-Images geklärt werden.
7. `humhub.minVersion` nur erhöhen, wenn alte Versionen tatsächlich nicht mehr
   unterstützt werden sollen. `maxVersion` nur für eine belegte obere Grenze
   setzen; keine künstliche Grenze allein wegen eines neuen Releases ergänzen.
8. Änderung und Testanleitung dem Nutzer zur Prüfung vorlegen. Veröffentlichung
   erst nach ausdrücklicher Freigabe.

## PHP 8.5 je Modul prüfen

Quellenstand: 02.12.2026; Links und Grenzen stehen in `QUELLEN.md`.
Die offizielle HumHub-Anforderungstabelle nennt PHP 8.5 für HumHub 1.19 als
unterstützt, für 1.18 nicht. Das bestätigt den Kernsupport, keine Modulprüfung.
Der konkrete Ausgangspunkt für unsere 1.19-Prüfung ist seit 18.12.2026 HumHub
**1.19.6** am Kern-Commit `52e49dbab8b0bffd2c32f33b68967f446381e1ee` mit
**PHP 8.5** als zusätzlichem Prüfziel. Tatsächliche Patchversionen von PHP,
Kern- und Modul-Commit sowie Erweiterungen und Datenbank im Bericht festhalten.

### Syntaxmatrix und Funktionstests getrennt führen

Die neue Modulvorlage verwendet:

```json
"php_versions": ["8.2", "8.3", "8.4", "8.5"]
```

Das ist ein Ausschnitt aus `.humhub-ai.json`, keine vollständige Projektdatei.
Die vorhandene Basisprüfung erzeugt daraus nur PHP-Syntaxjobs. `targets` und
`php_versions` erzeugen weder automatisch HumHub-Runtime-Tests noch ein kartesisches
Produkt unterstützter Kombinationen. `schema_version` bleibt 1.
Der lokale Aufruf von `check.py` verwendet nur das im PATH gefundene PHP;
er führt die konfigurierte PHP-Matrix nicht selbst aus.

| Prüfbereich | Vorgabe |
|---|---|
| Syntax | Moduldateien standardmässig mit PHP 8.2, 8.3, 8.4 und 8.5 prüfen; abweichenden zugesagten Support berücksichtigen. |
| Konkreter 1.19-Prüfstand | Im bestehenden HumHub-/Codeception-Workflow einen eigenen Lauf für HumHub 1.19.6 und PHP 8.5 ergänzen; tatsächlich verfügbare Entwicklerquellen und Abhängigkeiten prüfen. |
| Bisheriger Support | Bestehende unterstützte HumHub-/PHP-Kombinationen weiter testen, insbesondere die niedrigste zugesagte Version; keine pauschale Ersetzung durch 8.5. |
| HumHub 1.18 | Historischer Bestand, keine aktive Pflege oder Kompatibilitätsprüfung. |
| Develop / kommende Version | Separater Frühtest mit Kern-Commit und Entwicklungsstatus; Erfolg nicht auf ein Release übertragen. |

Vor Übernahme die Tabelle anhand aktueller offizieller Anforderungen prüfen.
Die konkrete Runtime-Matrix gehört in den modulbezogenen Workflow und in
`docs/ai/PROJEKT.md`, Ergebnisse in `docs/ai/REVIEW.md`. Nicht verfügbare
Umgebungen als offen dokumentieren. Der Framework-Prüfer erzwingt diese
Runtime-Matrix nicht und bestätigt ihre Ergebnisse nicht.

### Ablauf für jedes vorhandene Modul

1. Den vorhandenen Modulstand und seine Anweisungen lesen. Neue zentrale Regeln
   mit den Kopien im Modul vergleichen und im beauftragten Korrekturmodus
   zusammenführen. `tools/install.py` überschreibt keine bestehenden Dateien;
   für ein eingerichtetes Modul nicht als automatischen Updater verwenden.
2. Syntaxmatrix in `.humhub-ai.json` erweitern und bisherige individuelle Ziele
   erhalten. Fehlende Basisprüfung nur im beauftragten Umfang einrichten.
3. Vorhandene Runtime-Tests um die konkrete Kombination 1.19.6 / PHP 8.5 ergänzen.
   Fehlt ein solcher Workflow, passende Tests anhand des Moduls und der
   offiziellen Coding-Standards einrichten; eine grüne Syntaxprüfung genügt nicht.
4. Composer-Anforderungen und gesperrte Abhängigkeiten von Kern, Modul und
   Testwerkzeugen unter dem echten PHP 8.5 prüfen. `composer check-platform-reqs`
   nach Installation im jeweiligen Composer-Projekt ausführen; reine
   Produktionsabhängigkeiten bei Bedarf gesondert mit `--no-dev` prüfen.
   `config.platform.php` simuliert keine echte Runtime. Anforderungen nicht mit
   `--ignore-platform-reqs` umgehen und Lockdateien nicht pauschal aktualisieren.
   Einen Testwerkzeug-Konflikt von einem Modul- oder Kernfehler unterscheiden.
5. Die relevanten PHP-Migrationsleitfäden und `PRUEFUNG.md` abarbeiten. Tests mit
   `E_ALL` und aktivierter Protokollierung ausführen; auch Web-, Cron- und Queue-
   Prozesse müssen tatsächlich PHP 8.5 verwenden. Warnungen und Deprecations
   nach Ursprung in Modul, Kern, Abhängigkeit oder Testwerkzeug einordnen.
   Keine Meldungen unterdrücken, um einen grünen Lauf zu erhalten.
6. Neuinstallation, Update mit vorhandenen Testdaten und die relevanten
   Modulabläufe ausführen. Bestätigte Probleme gezielt korrigieren und die
   bisherige Unterstützung nachprüfen. Für lokale Läufe die gemeinsame
   Testumgebung nach deren Regeln verwenden; keine zusätzliche Instanz je Modul
   und keine automatische Umstellung einer gemeinsamen oder produktiven Umgebung.
7. Pro Kombination Ergebnis und Belege in der Reviewtabelle festhalten. Nur
   konfigurierte oder übersprungene Jobs sind kein bestandener Test. Eine
   PHP-8.5-Freigabe auf den getesteten Modulstand und Funktionsumfang begrenzen;
   offene Warnungen und fehlende externe Dienste benennen.

PHP 8.5 ist hier ein zusätzliches Prüfziel. PHP-Anforderungen in `composer.json`
und HumHub-Grenzen in `module.json` nicht allein deshalb erhöhen. Neue Syntax
oder Ersatz-APIs müssen weiterhin mit der niedrigsten zugesagten PHP-Version
funktionieren. Ein pauschaler Einsatz neuer 8.5-Sprachfunktionen ist nicht nötig.

Änderungen an dieser Vorlage werden nicht automatisch in Modul-Repositories
übernommen. Dieser Ablauf beauftragt weder deren Anpassung noch ein Hosting-
Upgrade. Commit, Push und Veröffentlichung folgen weiterhin den Projektregeln.

## Vorabversionen und Entwicklungsstände

Für eine statische Vorprüfung darf ein Entwicklungsstand wie `next` verwendet
werden. Den vollständigen Kern-Commit, das Lesedatum und den Entwicklungsstatus
im Projekt- und Reviewbericht festhalten. Daraus weder eine veröffentlichte
Beta noch eine bestandene Runtime-Prüfung ableiten. Das gemeinsame Versionsprofil
erst nach Prüfung einer tatsächlich veröffentlichten Beta erweitern.

`targets[].humhub_version` akzeptiert genaue Vorabversionen, zum Beispiel
`1.20.0-beta.1` oder `1.20.0-rc.1`. Diese Zeichenfolgen sind Formatbeispiele;
vor Verwendung die tatsächliche offizielle Version und ihren Commit ermitteln.
Den Suffix erhalten und eine Beta nicht als `1.20.0` eintragen.

Der Prüfer berücksichtigt die Reihenfolge der Vorabversionskennungen nach
[SemVer 2.0.0, Abschnitte 9 bis 11](https://semver.org/spec/v2.0.0.html):
`beta.2 < beta.10 < rc.1 < 1.20.0` innerhalb derselben Version 1.20.0.
Numerische Kennungen werden numerisch verglichen; Build-Metadaten nach `+`
ändern die Rangfolge nicht. Zwei Ziele gleicher Versionsrangfolge gelten als
doppelt, auch wenn sie sich nur in Build-Metadaten unterscheiden.

Die Grenzen aus `module.json` gelten auch für Beta-/RC-Ziele. Eine Vorabversion
von 1.20.0 liegt unter der stabilen Mindestversion `1.20` beziehungsweise
`1.20.0`; bei ausdrücklich unterstützten Vorabversionen die Grenze entsprechend
belegen und setzen. `X.Y` bleibt für Versionsgrenzen zulässig, ein konkretes
Prüfziel verlangt `X.Y.Z` mit optionalem Suffix. Die veröffentlichte Modulversion
bleibt nach den bestehenden Regeln eine numerische `X.Y.Z`-Version.

## Unterstützt bedeutet getestet

`module.json` beschreibt den behaupteten Versionsbereich. `targets` beschreibt
konkrete vorgesehene Prüfstände, kein Testergebnis. Datum, Umgebung und Ergebnisse
stehen im Reviewbericht. Eine konfigurierte Version oder ein gültiger Commit-Hash
beweisen keine Kompatibilität. Bei breiten Bereichen mindestens die niedrigste
unterstützte Version und die aktuellen unterstützten Release-Linien testen.

## Auftrag für ein späteres Upgrade

```text
Prüfe dieses Modul für HumHub [neue genaue Version] nach docs/ai/VERSIONEN.md.
Ermittle den offiziellen Kern-Commit, lies dessen Anweisungen und Migration Guide,
vergleiche unsere APIs und richte passende Runtime-Tests ein.
Behalte die bisher unterstützten Versionen bei, soweit möglich. Melde Konflikte.
Dokumentiere tatsächlich ausgeführte Prüfungen und fehlende Testmöglichkeiten.
Keine automatischen Commits, Pushes oder Veröffentlichungen.
```

Der Quellenmonitor und die Weitergabe neuer Vorgaben sind in AKTUALISIERUNG.md
beschrieben. Neue Releases, öffentliche Advisories und Kern-Commits werden als
Prüfhinweise erkannt; ihre tatsächliche Auswirkung muss je Modul untersucht werden.
Bei einem neuen Modulprojekt und vor einem HumHub-Upgrade die Prüfung neu
durchführen. Ein Monitorbericht oder synchronisierter Regelstand ersetzt keine
Modulanpassung und keine Funktionstests.
