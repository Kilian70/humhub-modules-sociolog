# Offizielle Quellen und Versionsbezug

## Empfehlung zu historischen Klassennamen: PR #9012

Gelesen wurden [PR-Metadaten und Beschreibung](https://github.com/humhub/humhub/pull/9012),
die beiden geänderten Dateien (`rector.php`, `CHANGELOG.md`) und
[`rector.php` am Merge-Commit](https://github.com/humhub/humhub/blob/a7984168f62a7c2e2a88616d806b20373fcfe3c1/rector.php).
Laut GitHub am 26.12.2026 nach `develop` übernommen; Merge-Commit
`a7984168f62a7c2e2a88616d806b20373fcfe3c1`, Rector-Datei-Blob
`018731cda3344870e64ec46e21e793ecbcf0bcb5`.

Die Konfiguration nimmt die angegebenen Kern- und Kernmodul-Migrationspfade von
`StringClassNameToClassConstantRector` aus. Die Begründung ist, historische
Datenbankwerte bei späteren Klassenumbenennungen nicht unbeabsichtigt zu ändern.
Der Changelog führt dies unter dem unveröffentlichten 1.20-Entwicklungsstand;
der PR bezeichnet die Änderung als nicht breaking und ohne Anwendungscodeänderung.
Das belegt weder eine Rückübernahme in 1.19.6 noch die Notwendigkeit einer
Modulanpassung. Im Framework deshalb als freiwillige Empfehlung dokumentiert.
Die Bedeutung jedes Werts und eigene Rector-Pfade müssen am Modul geprüft werden.

## HumHub 1.19.6: Quellenstand 18.12.2026

Gelesen: [offizielles Release v1.19.6](https://github.com/humhub/humhub/releases/tag/v1.19.6)
und dessen [API-Metadaten](https://api.github.com/repos/humhub/humhub/releases/tags/v1.19.6).
Stabile Veröffentlichung am 17.12.2026, kein Prerelease. Der Tag wurde zu
[`52e49dbab8b0bffd2c32f33b68967f446381e1ee`](https://github.com/humhub/humhub/commit/52e49dbab8b0bffd2c32f33b68967f446381e1ee)
aufgelöst. Zusätzlich am Commit gelesen:

- [CHANGELOG.md](https://github.com/humhub/humhub/blob/52e49dbab8b0bffd2c32f33b68967f446381e1ee/CHANGELOG.md),
  Blob `0bb7f1bc84f99674491b006e84ae59a92a14ea95`: Abschnitt 1.19.6.
- [composer.json](https://github.com/humhub/humhub/blob/52e49dbab8b0bffd2c32f33b68967f446381e1ee/composer.json),
  Blob `42cc0c94cefbf891c9fd8ae22a54decda22506e7`: unter anderem PHP-Anforderung
  `>=8.2`; das ist allein kein Beleg für bestandene PHP-8.5-Modultests.

Die öffentlichen Advisory-Metadaten wurden je Kennung gelesen:

| Offizielle Meldung | Bereich | Schweregrad laut GitHub |
|---|---|---|
| [GHSA-83xm-rjcp-mm99](https://github.com/humhub/humhub/security/advisories/GHSA-83xm-rjcp-mm99) | Request-Klassen und Pfade | high |
| [GHSA-hmv7-gw44-5xpw](https://github.com/humhub/humhub/security/advisories/GHSA-hmv7-gw44-5xpw) | Delegierte Verwaltung | medium |
| [GHSA-c4x7-982j-7625](https://github.com/humhub/humhub/security/advisories/GHSA-c4x7-982j-7625) | XSS in Rich Text und Adminansichten | medium |
| [GHSA-c8w5-f2xj-p92c](https://github.com/humhub/humhub/security/advisories/GHSA-c8w5-f2xj-p92c) | Kontoverknüpfung, Einladungen, Registrierung | medium |
| [GHSA-gx8v-44mv-593c](https://github.com/humhub/humhub/security/advisories/GHSA-gx8v-44mv-593c) | Informationsabfluss und Ressourcenverbrauch | low |

Alle fünf nennen im gelesenen Stand `<1.18.9` sowie `>=1.19.0, <1.19.6`
als betroffene Bereiche und **1.18.9** beziehungsweise **1.19.6** als korrigierte
Stände. Vor einer Freigabe erneut lesen; daraus keine pauschale Aussage über
alle anderen Versionen oder eigene Module ableiten. Die frühere 1.19.5-Referenz
bleibt als historischer Quellenstand erhalten und ist keine aktuelle Sicherheitsfreigabe.

Die Administratorhinweise nennen unter anderem restriktives Download-Caching,
Mail-Base-URL, geänderten Umgang mit Mailer-DSNs, Suchindex-Neuaufbau und die
Entfernung ausgelieferter Kern-Testverzeichnisse bei manuellen Updates.
Release-Pakete enthalten keine Kern-Testsuiten mehr. Dies wird im beauftragten
Upgrade und bei isolierten Tests getrennt behandelt, nicht durch ungeprüftes
Löschen oder Nachinstallieren in gemeinsamen Webinstanzen.

Die Aufnahme dieser Quellen bestätigt keine ausgeführten 1.19.6-Modultests
und aktualisiert keine Installation, Profile oder Quellenmonitor-Baseline.

## Barrierefreiheit: Quellenstand 13.12.2026

Technische Grundlage ist die
[W3C-Empfehlung WCAG 2.2](https://www.w3.org/TR/WCAG22/), gelesene datierte
Fassung [12.12.2024](https://www.w3.org/TR/2024/REC-WCAG22-20241212/).
Das Framework setzt A und AA als Qualitätsziel. Das ist weder ein bestandener
Konformitätstest noch eine Aussage über gesetzliche Pflichten eines Betreibers.

Für die konkreten Prüfpunkte wurden ergänzend gelesen:

- [WAI: Keyboard](https://www.w3.org/WAI/WCAG22/Understanding/keyboard.html):
  Bedienung ohne Maus und entsprechende Alternativen.
- [WAI: Forms Tutorial](https://www.w3.org/WAI/tutorials/forms/):
  Beschriftungen, Hilfe, Eingabeprüfung und Fehlermeldungen.
- [APG: Modal Dialog](https://www.w3.org/WAI/ARIA/apg/patterns/dialog-modal/):
  initialer Fokus, Tastatur, Schliessen und logische Fokusrückkehr.
- [WAI: Contrast Minimum](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html):
  Textkontrast und Ausnahmen.
- [WAI: Reflow](https://www.w3.org/WAI/WCAG22/Understanding/reflow.html):
  schmale Ansichten/Vergrösserung und notwendige zweidimensionale Inhalte.
- [WAI: Status Messages](https://www.w3.org/WAI/WCAG22/Understanding/status-messages.html):
  wichtige Aktualisierungen für assistive Technik ohne Fokuswechsel.
- [WAI: Easy Checks](https://www.w3.org/WAI/test-evaluate/preliminary/):
  manuelle Einstiegsprüfungen und Grenzen einer ersten Untersuchung.

Understanding-Dokumente und APG sind ergänzende Umsetzungshilfen; massgeblich
für die WCAG-Kriterien ist die Empfehlung. Ein APG-Muster oder eine vorhandene
HumHub-Komponente garantiert keine barrierefreie Gesamtoberfläche. Beim Audit
den tatsächlichen Modul-/Kernstand und die eingesetzten Hilfsmittel festhalten.

## Ergänzung: Controller- und Modellprüfung am 08.12.2026

Am Kern-Commit `0755114f85c598fec6c416bb90471fc57b5ca939` (HumHub 1.19.5)
wurden folgende Klassen gelesen:

- [Admin-Controller](https://github.com/humhub/humhub/blob/0755114f85c598fec6c416bb90471fc57b5ca939/protected/humhub/modules/admin/components/Controller.php):
  HumHub-Basis; externe Module werden standardmässig über `ManageSettings`
  eingeschränkt. Keine pauschale Gleichsetzung mit „ausschliesslich Systemadmin“.
- [Basis-Controller](https://github.com/humhub/humhub/blob/0755114f85c598fec6c416bb90471fc57b5ca939/protected/humhub/components/Controller.php)
  und [Container-Controller](https://github.com/humhub/humhub/blob/0755114f85c598fec6c416bb90471fc57b5ca939/protected/humhub/modules/content/components/ContentContainerController.php):
  ACL-/Gate-Anbindung, Containerbezug und Elternverhalten gezielt prüfen.
- [ActiveRecord](https://github.com/humhub/humhub/blob/0755114f85c598fec6c416bb90471fc57b5ca939/protected/humhub/components/ActiveRecord.php),
  [ContentActiveRecord](https://github.com/humhub/humhub/blob/0755114f85c598fec6c416bb90471fc57b5ca939/protected/humhub/modules/content/components/ContentActiveRecord.php)
  und [ContentAddonActiveRecord](https://github.com/humhub/humhub/blob/0755114f85c598fec6c416bb90471fc57b5ca939/protected/humhub/modules/content/components/ContentAddonActiveRecord.php):
  unterschiedliche Aufgaben und Lebenszyklen; keine pauschale Modellumstellung.

Die Quellen begründen die Klassenauswahl und Reviewfragen in `REGELN.md` und
`PRUEFUNG.md`; sie bestätigen keine Sicherheit eines konkreten Moduls.
Webhook-Authentifizierung muss je Anbieter aus dessen Dokumentation abgeleitet
werden; hier wird keine allgemeine Ausnahme für öffentliche Endpunkte zugesagt.

## Quellenbeobachtung ab 07.12.2026

Der Ablauf unter `AKTUALISIERUNG.md` und `tools/monitor.py` liest die öffentlichen
GitHub-API-Endpunkte des offiziellen Kerns: `releases`, `security-advisories`
und `branches/master`, `branches/develop`, `branches/next`.
Der initiale Metadatenstand steht in `changes/upstream-baseline.json`.
Er umfasst 185 Release-Einträge und 16 bereits bestehende öffentliche Advisories;
das Datum ist kein Veröffentlichungsdatum dieser Meldungen. Ihre Betroffenheit
bleibt je unterstützter Version unter `HH-SECURITY-BASELINE` zu prüfen.

Am 07.12.2026 wurden zusätzlich Migration Guide 1.20 und Vue-Einstieg am
Kern-Commit `b251bcef64904961180df2bb43aba16536621b7d` gelesen:

- `docs/develop/module-migrate-1.20.md`, Blob `8a67140b5728fc06906485ae5d2f179c8fe4691f`.
- `docs/develop/ui-js-vuejs.md`, Blob `cdd777a90b76fdbe5ca9b56d19250ea4ba29dc30`.

Das dokumentiert einen Entwicklungsstand und keine bestandenen Modulprüfungen.
Neue Branch-Commits sind Prüfanlässe; Release-Status, Fundstellen und genutzte
Schnittstellen bei jedem Modulauftrag neu verifizieren.

Ausgangspunkt: https://github.com/humhub

| Quelle | Verwendung |
|---|---|
| https://github.com/humhub/humhub | Kern; passenden Release-Tag/Commit wählen |
| https://github.com/humhub/humhub/releases/tag/v1.19.5 | Offizielles Maintenance-Release und Regressionen für den konkreten 1.19.5-Prüfstand |
| https://github.com/humhub/humhub/blob/master/CLAUDE.md | Kernanweisungen; aktuelle Branch ist keine ältere Versionsreferenz |
| https://github.com/humhub/humhub/blob/develop/CLAUDE.md | Vom Nutzer vorgegebener Einstieg für den neuen Entwicklungsstand |
| https://github.com/humhub/humhub/blob/master/MIGRATE-DEV.md | Änderungen öffentlicher APIs; auch am Ziel-Ref prüfen |
| https://github.com/humhub/humhub/tree/develop/docs/develop | Neue Entwicklerdokumentation; Versionsbezug prüfen |
| https://github.com/humhub/humhub/blob/develop/docs/develop/module-migrate.md | Index der neuen versionsbezogenen Migration Guides |
| https://github.com/humhub/humhub/blob/develop/docs/develop/module-migrate-1.19.md | Migration Guide 1.19; mit dem konkreten Ziel-Release abgleichen |
| https://github.com/humhub/humhub/blob/next/docs/develop/module-migrate-1.20.md | Migration Guide 1.20; aktueller Entwicklungsstand |
| https://github.com/humhub/humhub/blob/next/docs/develop/ui-js-vuejs.md | HumHub-Vue-Integration und weiterführende Kapitel |
| https://github.com/humhub/humhub/blob/next/CHANGELOG.md | Release-Status und Änderungen des nächsten Entwicklungsstands |
| https://docs.humhub.org/ | Dokumentationsportal, teils Weiterleitungen auf GitHub |
| https://github.com/humhub/example-basic | Einfaches offizielles Beispielmodul |
| https://github.com/humhub/calendar | Umfangreicheres Beispiel für Content und Berechtigungen |
| https://github.com/humhub/module-coding-standards | Gemeinsame Coding-Standards und Workflows |
| https://docs.humhub.org/docs/admin/requirements/ | Offizielle Kombinationen von HumHub- und PHP-Versionen; vor PHP-Upgrades erneut prüfen |
| https://www.php.net/manual/en/migration85.php | Einstieg in die PHP-8.5-Migration |
| https://www.php.net/manual/en/migration85.incompatible.php | Inkompatible Änderungen in PHP 8.5 |
| https://www.php.net/manual/en/migration85.deprecated.php | Abkündigungen in PHP 8.5 |
| https://www.php.net/manual/en/migration84.incompatible.php | Inkompatible Änderungen beim Zwischenschritt von PHP 8.3 auf 8.4 |
| https://www.php.net/manual/en/migration84.deprecated.php | Abkündigungen in PHP 8.4, auch bei direktem Wechsel auf 8.5 beachten |
| https://getcomposer.org/doc/03-cli.md#check-platform-reqs | Prüfung tatsächlicher PHP-/Extension-Anforderungen installierter Pakete |

## Pflichtquelle für Modulentwicklung

[Aktuelle Anleitung](https://github.com/humhub/humhub/blob/develop/docs/develop/module-development.md) · [geprüfter Stand vom 13.12.2026](https://github.com/humhub/humhub/blob/b251bcef64904961180df2bb43aba16536621b7d/docs/develop/module-development.md)
mit Datei-Blob `370d46b8d49a749b8301e8ab805f378233f9ed98`. Abgleich mit REGELN.md
und PRUEFUNG.md unter `HH-MODULE-GUIDE-001`. Die historische Erstprüfung folgt.

## Was bei Erstellung geprüft wurde

Am 10.10.2026 über die GitHub-Verbindung gelesen:

- Kern-CLAUDE.md auf `master`, Datei-Blob `c4228ed15ef6ecd634a6205c977e42cdd014c043`.
- Kern-CLAUDE.md auf `develop`, Datei-Blob `2d03b83c08d6322abcafda000a76328c7afcac3a`:
  verweist auf versionsbezogene Migration Guides unter `docs/develop/`.
- `docs/develop/module-development.md` auf `develop`, Datei-Blob
  `619de7eba1775a6936f8cf54549f3dc53a1eb428`.
- `docs/develop/advanced-security.md` auf `develop`, Datei-Blob
  `45b26616e920d8ffe6f8d65afae56807d1fc9a0d`.
- Kern-`protected/humhub/components/Migration.php` auf `master`.
- `humhub/example-basic/module.json` auf `master`: Mindestversion 1.18.
- `humhub/module-coding-standards/composer.json` auf `main`: PHP-Anforderung ^8.2.

Die Blob-Hashes dokumentieren gelesene Dateiinhalte; sie sind keine vollständigen
Release-Commits. Die Projektkonfiguration verlangt für jedes Ziel einen eigenen
vollständigen Kern-Commit. Die Grundlagenerstellung hat nicht den gesamten Kern
oder alle offiziellen Module gelesen und ist keine Kompatibilitätsprüfung.

Die neue Dokumentation war im geprüften Stand auf `develop` erreichbar,
unter demselben Pfad auf `master` nicht. Quellen deshalb bei jeder Einrichtung
erneut prüfen. Einen Branchwechsel aus einem alten Beitrag nicht voraussetzen.

Für HumHub 1.18 keine 1.19-API ungeprüft übernehmen. Für beide Versionen
jeweils Quellen und Runtime-Tests dokumentieren. Eine Kopie aller Repositories
ist keine Voraussetzung: vollständiger Zugriff auf den passenden Kern und die
für die Aufgabe relevanten Modulbeispiele ist entscheidend.

## Ergänzung für den Modul-Audit am 02.11.2026

Alle vier vom Nutzer genannten Audit-Quellen waren über die GitHub-Verbindung
abrufbar. Der ermittelte Kern-Commit war
`d86fde2e978bf89335d2c00d75681c8151b733af`; die Dokumente wurden zusätzlich an
diesem Commit abgerufen und ihre Blob-Hashes mit den Branch-Abrufen verglichen.

| Dokument am geprüften Kern-Commit | Datei-Blob |
|---|---|
| [Migration 1.19](https://github.com/humhub/humhub/blob/d86fde2e978bf89335d2c00d75681c8151b733af/docs/develop/module-migrate-1.19.md) | `81a8dca54b757945d12b2fd890f858df2954687b` |
| [Migration 1.20](https://github.com/humhub/humhub/blob/d86fde2e978bf89335d2c00d75681c8151b733af/docs/develop/module-migrate-1.20.md) | `522ada973ca5bf533f972933ef5e05fd3d90e3ac` |
| [Vue-Integration](https://github.com/humhub/humhub/blob/d86fde2e978bf89335d2c00d75681c8151b733af/docs/develop/ui-js-vuejs.md) | `b60b6e9a5b570ef37886a8cf31b28f3acafb8d67` |
| [Changelog](https://github.com/humhub/humhub/blob/d86fde2e978bf89335d2c00d75681c8151b733af/CHANGELOG.md) | `59910606979af64998b2c9859cf5602fda70a6c9` |

Der Changelog kennzeichnete 1.20.0 als **Unreleased**. Die Vue-Dokumentation
beschreibt einzelne Komponenten innerhalb servergerenderter Seiten, gemeinsames
Runtime-Loading und mitgelieferte Build-Artefakte ohne Node.js-Betrieb auf dem
Webhosting. Das begründet die gezielte Vue-Bewertung in `PRUEFUNG.md`, keinen
pauschalen Umbau bestehender Module. Die 1.20-Migrationsanleitung unterscheidet
unter anderem bei Icons ausdrücklich zwischen Übergangslösungen und sofortigen
Brüchen; deshalb keine pauschalen Umbenennungen vornehmen.

Diese Angaben sind ein datierter Quellenstand und keine Prüfung eines konkreten
Moduls. Bei jedem Audit erneut verifizieren; nicht als dauerhafte Release-Aussage
oder als Ersatz für die Dokumentation am tatsächlichen 1.19-Release verwenden.

## Ergänzung für HumHub 1.19.5 am 25.11.2026

Die [offiziellen Release-Metadaten](https://api.github.com/repos/humhub/humhub/releases/tags/v1.19.5)
wurden gelesen: Tag `v1.19.5`, kein Prerelease, veröffentlicht am 25.11.2026.
Der Tag wurde zum vollständigen Kern-Commit
[`0755114f85c598fec6c416bb90471fc57b5ca939`](https://github.com/humhub/humhub/commit/0755114f85c598fec6c416bb90471fc57b5ca939)
aufgelöst. Der Abschnitt 1.19.5 im
[Changelog dieses Commits](https://github.com/humhub/humhub/blob/0755114f85c598fec6c416bb90471fc57b5ca939/CHANGELOG.md)
wurde ebenfalls gelesen; Datei-Blob: `182961685c901fb9cdf5f5ba9ba275aa2c30a24d`.

Auf dieser Grundlage ergänzt `PRUEFUNG.md` gezielte Regressionstests zu Anmeldung
und Benutzerzuordnung (#8780, #8781, #8753), Container-Modulaktivierung (#8751),
Follower-Benachrichtigungen (#8743), älteren Bildern und Medien ohne Vorschau
(#8760, #8758) sowie den vier korrigierten Regex-Test-Assertions. Je nach Modul
kommen Themenfilter, Inhaltsvalidierung, Maildarstellung und UI-Korrekturen hinzu.

Das dokumentiert Release-Quellen und vorgeschlagene Prüffälle. Es wurde dadurch
weder ein konkretes Modul unter 1.19.5 getestet noch eine lokale Instanz aktualisiert.
Den konkreten Patchstand und die verwendeten Kernklassen bei jedem Audit prüfen;
ein Entwicklungsbranch oder das Runner-Argument `1.19` ersetzt diesen Nachweis nicht.

## Ergänzung für PHP 8.5 am 02.12.2026

Die oben verlinkte HumHub-Anforderungstabelle und die PHP-Migrationsseiten zu
8.4/8.5 sowie die Composer-CLI-Dokumentation wurden gelesen. Die HumHub-Tabelle
nennt PHP 8.5 für 1.19 als unterstützt, für 1.18 nicht. Daraus folgt kein
Kompatibilitätsnachweis für ein eigenes Modul. Für die konkrete 1.19-Prüfung
verwenden wir den bereits belegten Prüfstand 1.19.5; dessen `composer.json`
wurde zusätzlich am Kern-Commit `0755114f85c598fec6c416bb90471fc57b5ca939` gelesen.

Die PHP-Seiten begründen die Suchstellen in `PRUEFUNG.md`, unter anderem
nullable Parameter aus 8.4 sowie Array-Schlüssel, Cast-Schreibweisen und
abgekündigte Handle-Funktionen aus 8.5. Das sind Prüfanlässe, keine bestätigten
Fehler unserer Module. Composer-Plattformprüfungen verwenden die tatsächliche
Umgebung; eine simulierte Plattform ist kein Runtime-Test.

Die neue Standard-Syntaxmatrix 8.2 bis 8.5 und die dokumentierten Runtime-Ziele
sind Vorgaben für zukünftige Modultests. Diese Framework-Änderung bestätigt
weder bestandene Modultests noch ein Upgrade von MAMP, Webhosting oder Cron.
Die Anforderungsseiten sind veränderliche Quellen und müssen vor jedem
PHP-Wechsel erneut geprüft werden.

[Marketplace-Regeln im Entwurf](https://community.humhub.com/s/marketplace-publisher/wiki/378/package-structure) gemäss Auszug vom 13.12.2026, siehe MARKETPLACE.md. Auch die [Einreichungscheckliste](https://community.humhub.com/s/marketplace-publisher/wiki/392/submission-checklist)
dient gemäss bereitgestelltem Auszug nur als technische Orientierung. Live-Abgleich offen.

Die Orientierungshilfen zum Datenschutz stehen in [DATENSCHUTZ.md](DATENSCHUTZ.md).
