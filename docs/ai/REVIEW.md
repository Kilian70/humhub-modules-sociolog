# Prüfbericht

## Ergänzung aus der Release-Prüfung – 01.01.2027

Erster PR-36-Lauf `53119000992`: alle elf Stable-/1.19.5-/1.19.6-Kombinationen
bestanden. Develop meldet sechs Fehler im neuen Kommentarzugriffstest:
`ReadScope::getSettings()` erstellt bisher einen ContentContainerSettingsManager
ohne moduleId. Develop fragt beim Ermitteln von canComment die Container-
Blockliste ab und erreicht damit erstmals diesen Pfad. Keine Assertion entfernt.
Der gezielte neue Container-Einstellungstest reproduziert denselben Fehler auch
unter MAMP/HumHub 1.19.6. Korrektur nach nativem Space-Muster:
`module->settings->contentContainer($this)`. Die Modulkennung wird übernommen,
Einstellungen bleiben pro ReadScope getrennt. Offizielle 1.19.6-Quellen
SettingsManager::contentContainer, BaseSettingsManager::init und Space::getSettings
sowie Develop ContentContainerActiveRecord/Comment::Module am Commit `6ab09a9`
gelesen. Vor der Änderung im Chat erklärt. Vollständige MAMP-Wiederholung erfolgreich: **145 Tests / 7840 Assertions**,
ein bestehender Skip. Native Container-Einstellungstrennung und alle bisherigen
Zugriffsfälle bestanden; API-Prüfung weiterhin ohne METHOD/CONST/PARSE-Fehler.
Neue GitHub-Prüfung folgt vor Veröffentlichung. Paket wird neu gebaut; die
frühere Prüfsumme unten dokumentiert den ersten Entwurf und gilt nicht für
das endgültige Releasepaket.
Endgültiger Paket-SHA256: `a0cd8b4d82580ff0615b7b096a98eb782d9a3945c8678cf94ea1100fb5022e97`.

## Veröffentlichungsauftrag 1.0.41 – 01.01.2027

Nutzerauftrag nach erfolgreicher MAMP-Prüfung: auf GitHub hochladen und neue
Version veröffentlichen. Commit, PR, Übernahme in main und reguläres privates
Release ausdrücklich autorisiert; kein Produktivdeployment oder Marketplace.
GitHub-Basis weiterhin `0a7b410`, aktuelle zentrale Regeln `099abf7` erneut
verglichen. Quellen/Verständnis aus dem unmittelbar vorherigen Prüfauftrag
bleiben gültig: nur Version, Changelog, README und Updateanleitung ergänzt;
keine zusätzliche Laufzeitlogik oder Migration. Versionsnummer 1.0.41,
Mindestversion unverändert 1.19.0, PHP ab 8.2. Installationspaket mit dem
vorgesehenen Paketwerkzeug bauen, Bytegleichheit zum MAMP-Modul nachweisen,
gezielte Paketregression und GitHub-Prüfungen vor Freigabe abschliessen.
Erneute Regression mit dem tatsächlichen Installationspaket unter MAMP/1.19.6:
8 Tests / 953 Assertions erfolgreich. Alle 162 Paketdateien bytegleich mit
der installierten Modulkopie. Paket-SHA256:
`cb5e10b9af76beb37d9bd8ef5f3f42fb1679b267d62b88102b53e783dcb090d6`.
API-Abgleich am offiziellen 1.19.6: 162 PHP-Dateien, 44 nachvollzogene Hinweise,
keine METHOD/CONST/PARSE-Fehler; Basis und Metadaten erfolgreich.
Frühere Aussagen «kein Release» unten beziehen sich auf den Prüfauftrag.


## Space nachträglich privat stellen – 01.01.2027

Nutzerauftrag: Sonderfall zu HumHub PR #9041 in MAMP prüfen und bei Bedarf
unter Erhalt der HumHub-1.19.6-Unterstützung korrigieren. Basis GitHub-main
`0a7b410`, aktuelle zentrale Regeln `099abf7` verglichen. Vorher Rechteverlust
mit dem vorgeschlagenen Job und Datumsänderung beim bisherigen Job reproduziert.
Gezielter Queue-Handler schützt die eigenen Inhalte über vorhandene ReadScopes;
native Jobs, Aktivitäten-/Suchaktualisierung und fremde Inhalte bleiben erhalten.
Neue/Bearbeitete Einträge in privaten Spaces ebenfalls geschützt. Keine Migration,
Versionsanhebung, Coreänderung oder Veröffentlichung. Vollständige MAMP-Suite
unter HumHub 1.19.6/PHP 8.3.30: 144 Tests / 7828 Assertions, ein bestehender Skip.
Quellen, Vorabnachweis, Rollen-/Download-/Kommentar- und Rückrolltests sowie
Grenzen: [Prüfbericht](SPACE-PRIVAT-2027-01-01.md).

## Veröffentlichung 1.0.40 – 27.12.2026

Nutzerauftrag nach Abschluss der Richtext-Prüfung: auf GitHub hochladen und
eine neue Version veröffentlichen. Commit, Push, Übernahme nach main und
reguläres Release des geprüften Stands sind beauftragt. Kein Produktivdeployment
und keine Marketplace-Einreichung. Frühere Aussagen „kein Release“ unten
bezeichnen den damaligen Prüfauftrag.

GitHub-main unverändert `439d1c5183ecf7ac3539f6f4a5f3348fa3f90f79`;
aktueller Regelstand `3ef70a0d5c8dc42b6dd2bdf9900805661edf3cb7` erneut verglichen,
updates.py ausgeführt. Offene Katalogbewertungen bleiben offen. Der vorab im
Chat genannte Quellen-/Verständnisnachweis umfasst den geprüften Richtext-Fix,
die Metadaten/Anleitungen und das private Installationspaket. HumHub-Quellen
und native Dateiverwaltung sind im folgenden Richtext-Bericht belegt.

Version in Module.php/module.json/composer.json und README auf 1.0.40.
Entsprechend der Nutzerfestlegung „nur noch ab 1.19“ gilt bei dieser
Veröffentlichung die Mindestversion 1.19.0; Metadatenprüfung entsprechend
angepasst, PHP weiterhin ab 8.2. Bestehende 1.18-Daten und Modulstände erhalten,
keine weiteren 1.18-Läufe. Keine neue Update-Migration.

Der neue Browserfall berücksichtigt jetzt wie der bestehende Fall den
ImageAltTextModal-Dialog nach Upload unter Develop. Native Plugin-Quellen
und Dialog am HumHub-Commit `8faebb1996c7707ac8f94d9e6283fe2f589d36a4`
gelesen. Kein Anwendungscode für diesen Testzweig verändert.
Die erneute Paketprüfung fand ein offenes Upload-Menü, das nach synthetischer
Dateiauswahl den nächsten Editor-Klick verdeckte. Browserfall schliesst es jetzt
über den nativen Menüschalter; sämtliche Datei-/Text-/Zuordnungsprüfungen bleiben.
Der erste GitHub-Lauf am korrigierten Stand scheiterte nur im neuen Browserfall:
HTTP-Upload und Datenbankdatei vorhanden, aber Bild-Einfügung nach synthetischem
FileList-Ereignis nicht rechtzeitig erkannt. Auf den bestehenden WebDriver-
Dateiauswahlweg umgestellt; Unicode-Namen beim initialen Vergleich kanonisch
normalisiert, danach der ursprüngliche Datenbankname bytegenau erhalten geprüft.
Keine Schutzprüfung entfernt und kein Timeout erhöht.
Die HTML-Artefakte belegten danach die tatsächliche Zählursache: Chrome fügt
ein zusätzliches `img.ProseMirror-separator` ohne Dateireferenz für die
Cursorposition ein. Die strikte Bildzählung berücksichtigt jetzt ausschliesslich
`img[data-file-guid]`; erwartete Anzahl und Datei-/Textprüfungen unverändert.
Nächster Lauf: alle elf 1.19.5-/1.19.6-/Stable-Kombinationen erfolgreich;
Develop scheiterte ausschliesslich am Legacy-Feldselektor im modernisierten
Bilddialog. `richtext/core/prompt.js` am Core-Commit gelesen und HTML-Artefakt
verglichen: beschriftete Felder in `modal-body` mit `-src`/`-alt`-IDs. Test
unterstützt diese und unverändert die Legacy-Felder von 1.19, weiterhin mit
exakter Datei-UUID und Beschreibung. Keine Änderung an Anwendung oder Paket.
Danach Develop/PHP 8.5 erfolgreich; drei übrige Develop-Browserläufe trafen
beim nächsten kleinen Bild auf ein altes schwebendes Bildmenü. Das bereits
vorhandene Entfernen dieses Menüs erfolgt jetzt vor der Hit-Target-Prüfung,
statt erst danach. Native Dialogbedienung und sämtliche Datenprüfungen bleiben.

MAMP- und Datenschutzbelege im Richtext-Bericht unten. Metadaten-, Paket-,
erneute Paketregression und GitHub-Ergebnisse werden bei Abschluss auf der
Release-Seite belegt. Lokale Benutzerduplikate werden nicht paketiert oder committed.

## Richtext-Dateiverweise und Bildbeschreibungen – 27.12.2026

Nutzerauftrag zur HumHub-Korrektur `8faebb1996c7707ac8f94d9e6283fe2f589d36a4`:
Parser-Auswirkung auf die Infotafel prüfen, mit Sonderzeichen hochladen,
Beschreibungen bearbeiten und Datenerhalt testen; erforderlichenfalls sicher
für 1.18/1.19 anpassen. Kein Release beauftragt. Lokale Absicherung in
InfoBoard/SettingsForm, native Datei- und Berechtigungsverwaltung erhalten.
Nutzernachtrag während der Prüfung: nur noch ab 1.19 testen; 1.18 ist nicht
mehr im Einsatz. Aktives API-Prüfziel und Projektanweisung angepasst, keine
weiteren 1.18-Läufe. Massgeblich: MAMP 1.19.6, 136 Unit-Tests/6875 Assertions
mit einem vorhandenen Skip; abschliessende Regression 6/219 und Browser 2/75
erfolgreich. Keine Versionsanhebung, kein Commit, Push oder Release.
Quellen, Vorher-/Nachherbelege, gemeinsame MAMP-Umgebung, Datenschutz und Grenzen:
[gezielter Prüfbericht](RICHTEXT-BILDER-2026-12-27.md).

## Veröffentlichung 1.0.39 – 25.12.2026

Nutzerauftrag nach erfolgreicher lokaler Prüfung: „Bitte auf GitHub hochladen
und eine neue Version veröffentlichen.“ Commit, Push, Übernahme nach main und
Release des geprüften Funktionsumfangs sind damit beauftragt. Kein produktives
Deployment und keine Marketplace-Einreichung. Frühere Aussagen „unveröffentlicht“
im Entwicklungsnachweis unten beschreiben dessen damaligen Zeitpunkt.

GitHub-main vor Freigabe weiterhin `e99ac9bbee8daf36bba870b30d21d17c84618d62`;
aktueller zentraler Regelstand unverändert
`353b67e65ad5b8ff1f69e4a91d66463baf51150d`, erneut über GitHub verglichen und
updates.py ausgeführt. Offene Regelbewertungen bleiben offen. Der vorab im Chat
genannte Quellen-/Verständnisnachweis gilt für diesen Veröffentlichungsumfang:
geprüfte Funktion übernehmen, Versionsnummern und Anleitungen auf 1.0.39
bringen, privates Installationspaket bauen und GitHub-Laufzeittests auswerten.
Keine Änderungen an Supportzusagen oder bisherigen Update-Migrationen.

`Module.php`, `module.json` und `composer.json` verwenden 1.0.39. Neue
Änderungs- und Updatehinweise erklären Datenerhalt beim Pausieren, das separate
irreversible Löschen und den erst beim nächsten Tages-Event erfassten
automatischen Statusnachweis. Historische Release-Hinweise bleiben erhalten.
Die bisherige Paketabweichung MG-STRUCT-04 ist durch die echte, separat
ausgelöste Deinstallationsmigration behoben; das ist keine vollständige
Datenschutz-/Marketplace- oder Barrierefreiheitsfreigabe.

Lokale Funktionsbelege stehen im folgenden Abschnitt. Paketprüfung,
GitHub-Läufe, Release-Commit und SHA256 werden bei Abschluss auf der Release-Seite
verlinkt. Löschen wurde ausschliesslich in der automatischen Datenbank getestet;
manuelle Daten und 1.18 unverändert.

## Deaktivierung, bestätigte Deinstallation und Einrichtungsprüfung – 25.12.2026

Nutzerauftrag: Punkt 1 (Abschalten von endgültiger Löschung trennen) und
Einrichtungsprüfung umsetzen, danach gemeinsame MAMP-Umgebung HumHub 1.19.6 testen.
Basis `e99ac9bbee8daf36bba870b30d21d17c84618d62`, Modul 1.0.38; neue Änderungen
unveröffentlicht. Kein Commit, Push oder Release beauftragt.
Framework `353b67e65ad5b8ff1f69e4a91d66463baf51150d` über GitHub verglichen,
updates.py ausgeführt. Vorhandene offene Regelbewertungen nicht pauschal geschlossen.

### Quellen und Umsetzung

- Offizieller Modulguide an `a93b6adf4214c81af41e3a2fd66bb9bcd5af3f95`,
  Module/ModuleService/ModuleManager/MigrationService, DisableModuleJob,
  ContentActiveRecord, File/FileHistory und Settings-Caches am Release-Kern
  `52e49dbab8b0bffd2c32f33b68967f446381e1ee` gelesen. Ebenso alte Registrierung
  in 1.18.9 für den bereits zugesagten Versionsbereich; Metadaten nicht verändert.
- `Module::disable()` nutzt nur die native Deregistrierung. Es führt keine
  Uninstall-Migration oder Einstellungsbereinigung aus. Ein Abschaltknopf in
  der neuen Übersicht benutzt POST und serverseitige Systemadministrationsrechte.
  Custom-Leseabfragen verweigern im abgeschalteten Zustand den Zugriff.
- `migrations/uninstall.php` führt die vollständige explizite Bereinigung aus.
  Entry-Hard-Delete und native Dateilöschung behandeln Content, Anhänge und
  Dateiversionen. Zugeordnete Infotafel-Dateien werden vor ihrem Setting entfernt.
  Eigene Modul-/Container-Einstellungen und Berechtigungen werden bereinigt;
  ausschliesslich die neun ausdrücklich genannten Tabellen werden in
  Abhängigkeitsreihenfolge entfernt. Keine Fremdschlüssel global ausschalten.
  Die native MigrationService-Routine entfernt danach nur die eigene Historie.
- Preflight schützt fremde Containerinhalte und externe Fremdschlüssel;
  verwaiste Content-Verknüpfungen erfordern vorher Integritätsprüfung. Ein
  MySQL/MariaDB-Namenslock verhindert parallele Purge-Aufrufe. Fehler während
  Datei-/DDL-Bereinigung können nicht atomar zurückgerollt werden.
- Die endgültige Webaktion verlangt frische Systemadmin-Gruppenzugehörigkeit,
  aktives Konto, keinen Benutzerwechsel, POST, native CSRF-Prüfung, die genaue
  Bestätigung und bestätigte Sicherung. GET und unvollständige Formulare löschen
  nichts. Deaktivieren sowie Entfernen der Moduldateien sind keine Purge-Auslöser.
- Disabled-Module werden von HumHub zur Anzeige instanziiert. Das setzt jetzt
  keine gelöschten Defaults mehr; Initialisierung erfolgt beim aktiven Modul
  und nach erfolgreichem Enable.
- Einrichtungsprüfung ist lesend: gültiges Archivkonto, aktive Betreiber,
  wirksame Kreis-Schreibrechte aktueller Mitglieder, Lesemodus/aktive Lesende,
  frischer erfolgreicher automatischer Lauf. Nur das tägliche Event schreibt
  den neuen automatischen Nachweis; manuelle Statusläufe tun dies nicht.
  Breiter Lesemodus erscheint als Hinweis, keine Sicherheitsfreigabe.
- Alle neuen Hinweise sind Deutsch/Englisch. Semantische Tabellenüberschriften,
  Formularlabels, Textstatus zusätzlich zu Farben und dunkle Schrift auf hellen
  Statusfarben. Tastatur- und CSRF-Browserprüfung durchgeführt; kein vollständiger
  Screenreader-/WCAG-Nachweis.

### Tests und Schutz der gemeinsamen Umgebung

Regeln und vorhandene Anleitungen gelesen. MAMP-Kern 1.19.6, PHP 8.3.30,
MySQL 8.0.44. Vollsicherung `backups/20261225-091459` vor Übernahme.
Nur abgeglichene Sociolog-Dateien in 1.19 übernommen, Konflikte per Hashvergleich
geschützt. Neue Codeänderungen über den zentralen Runner vorbereitet.
Löschtests ausschliesslich in humhub_auto_119; keine manuellen Konten, Inhalte
oder Module abgeschaltet/gelöscht. 1.18 und andere Projekte unverändert.

Neue Tests prüfen native Deaktivierung/Wiederaktivierung einschließlich
Rohdaten, Dateien, Rechte und Cacheverhalten; GET/fehlende Bestätigungen;
Gast/Mitglied/Betriebsrolle; fremde Content-Verweise; vollständige bestätigte
Bereinigung und frische Installation. Einrichtungsfälle prüfen fehlende und
veraltete Konfiguration, inaktive Personen, Mitgliedschaft und echte Cron-Belege.
Browserfälle prüfen Übersicht, Tastaturfokus, echten POST ohne CSRF, fehlende
Bestätigung sowie Abschalten und wieder tatsächlich geladenes Bild.

Abgeschlossene Ergebnisse über den gemeinsamen zentralen Runner:

- Vollständige Unit-Suite: 130 Tests, 6656 Assertions, ein bestehender
  versionsabhängiger Skip; keine Fehler (`sociolog-lifecycle-unit-all.log`).
- Gezielt Lebenszyklus/Löschung: 6 Tests, 105 Assertions; Einrichtungsprüfung:
  5 Tests, 21 Assertions. Diese Tests sind auch in der vollständigen Suite enthalten.
- Abschliessende Browser-Suite nach der Darstellungskorrektur: 3 Tests,
  33 Assertions (`sociolog-lifecycle-browser-final.log`). Bilder nach Layoutwechsel
  und Wiederaktivierung tatsächlich geladen; POST ohne CSRF trotz beider
  korrekter Bestätigungen mit HTTP 400 abgewiesen. Gültige Eingaben erreichen
  die native Clientvalidierung; der Browserfall stoppt vor der echten Löschung.
  Die vollständige Löschung ist separat in der isolierten Unit-Datenbank geprüft.
- Übersicht und Löschwarnung anhand Screenshots geprüft, Tab-Reihenfolge zum
  Sicherungskästchen im Browser geprüft; kein mobiler oder Screenreader-Test.
- Basisprüfung und privater ZIP-Strukturcheck erfolgreich. Statischer
  API-Abgleich gegen 1.19.6 und den bisherigen 1.18.9-Referenzkern erfolgreich,
  einschliesslich manueller Bewertung dynamischer/optionaler API-Hinweise.
  Kein Laufzeittest unter 1.18; keine Freigabe allein aus statischen Prüfern.

Prüfprotokolle und Screenshots sind lokal gesichert. Arbeitsstand nicht
committet oder veröffentlicht; Modulversion unverändert 1.0.38. Der tägliche
Statusnachweis wird erst durch das nächste tatsächliche erfolgreiche Tages-Event
in der manuellen Installation gesetzt und wurde dort nicht künstlich erzeugt.

### Datenschutz und offene Grenzen

DP-01 belegt: keine zusätzlichen personenbezogenen Daten; nur Statuszeitpunkte.
DP-02: neue Aktionen strikt Systemadministration; Rechte unverändert beim Pausieren.
DP-03/05/06 offen: redaktionelle Inhalte, Fristen, Auskunft/Berichtigung bleiben
Betreiberentscheidungen. DP-04/11: Pausieren erhält Daten, bestätigtes Purge
entfernt die eigenen Daten; Sicherungen/extern verlinkte Dokumente bleiben.
DP-07/09: keine neuen externen Dienste oder Empfänger, abgeschaltetes Modul
führt keine eigenen Prüfungen aus. Konten erst bei aktivem Archivschutz löschen.
DP-08: keine Formularinhalte/SQL-Daten in neuen Fehlerlogs, nur Fehlerklasse.
DP-10: Prüfung schreibt keine Einstellungen und aktiviert keine Rechte automatisch.
DP-12: ausschliesslich synthetische Testdaten. DP-13: Ablauf/Quellen hier,
Betriebsentscheidungen und Wiederherstellung bleiben gesondert nachzuweisen.

Purge unterstützt hier MySQL/MariaDB ohne Tabellenpräfix, wie der bestehende
Installationspfad. Kalenderbereinigung über verfügbares Originalmodul; eine
ausgeschaltete/entfernte Kalenderinstallation separat prüfen. Keine automatische
Löschung von Backups, fremden Dateien oder verlinkten Dokumenten.
GitHub/Develop und Produktions-HTTPS/CSP sind nicht Teil dieser lokalen Prüfung.
Die veröffentlichten Hinweise zu 1.0.38 weiter unten bleiben historisch erhalten.

## Veröffentlichung 1.0.38 – 25.12.2026

Nutzerauftrag: auf GitHub hochladen und eine neue Version veröffentlichen.
Commit, Push, Übernahme und Veröffentlichung dieses geprüften Funktionsstands
sind damit freigegeben. Paketprofil bleibt privat, keine Marketplace-Einreichung.
Version in Module.php/module.json/composer.json auf 1.0.38 angehoben, README,
Änderungen und Update-Anleitung aktualisiert. Keine weitere Laufzeitänderung.

MG-STRUCT-04 bleibt als bekannte Abweichung offen. Der Nutzer hat nach dem
Hinweis auf die offene Deinstallationsregelung die Veröffentlichung beauftragt.
Die interne Paketvorgabe und das Erhaltungsziel werden so abgeglichen:
keine neue Datenlöschung allein wegen der Paketregel, bisheriges Verhalten
beibehalten, Abweichung in den Release-Hinweisen offen nennen. Der Paketprüfer
wird mit zutreffendem --tables yes ausgeführt; sein Exit 1 bei fehlender
uninstall.php bleibt dokumentiert. Weder eine Dummy-Migration noch falsche
Tabellenangaben oder eine Änderung des zentralen Prüfers werden verwendet.
Das Release ist keine vollständige interne Paketfreigabe und keine
Marketplace-Freigabe. Die Bereinigung ist ein eigenständiger späterer Auftrag.

Die endgültigen GitHub-Prüfungen, der Release-Commit und die Paket-Prüfsummen
stehen in [Release v1.0.38](https://github.com/Kilian70/humhub-modules-sociolog/releases/tag/v1.0.38).


## Infotafel-Dateischutz und Betriebsverbesserungen – 25.12.2026

Auftrag: Verbesserungen aus der Januarprüfung umsetzen, insbesondere den Erhalt
der Infotafel-Bilder, anschliessend MAMP mit HumHub 1.19.6 prüfen.
Basis: Modul-main `40bfe0ad174923a39d986af26b5612cac9f181d7`, Arbeitsänderungen
noch nicht veröffentlicht. Framework-main `353b67e65ad5b8ff1f69e4a91d66463baf51150d`
über GitHub abgeglichen; updates.py ausgeführt. Die bestehenden 25 offenen
Regelbewertungen werden durch diese Änderung nicht pauschal geschlossen.

### Quellen und Ablauf

- Offizieller [Modulguide](https://github.com/humhub/humhub/blob/a93b6adf4214c81af41e3a2fd66bb9bcd5af3f95/docs/develop/module-development.md),
  [Migrationsleitfaden](https://github.com/humhub/humhub/blob/52e49dbab8b0bffd2c32f33b68967f446381e1ee/docs/develop/module-migrate-1.19.md)
  und Security-Guide am Zielstand gelesen, Quellenstand 25.12.2026.
- HumHub 1.19.6, Kern `52e49dbab8b0bffd2c32f33b68967f446381e1ee`:
  `file/Events::onUserDelete`, File/FileHistory/StorageManager,
  ActiveRecord::getObjectModel, Module::disable und MigrationService gelesen.
  Native Benutzerlöschung entfernt weiterhin Dateien des gelöschten Erstellers.
- `SociologUserDeletionService::logbookFileCondition` erfasst jetzt entweder
  vorhandene Entry-Anhänge oder Dateien am aktuellen InfoBoard-Datensatz
  (`module_id=sociolog`, `name=infoBoardText`). Keine Abhängigkeit von Layout
  oder Sichtbarkeit der Seite. Dieselbe Bedingung schützt Referenzerkennung,
  Dateiersteller/-bearbeiter und Dateiversionen; keine Dateibytes kopieren.
- Neue vier Regressionstests ergänzen den vorhandenen nativen Queue-Löschtest:
  ausschliesslicher Bildautor, Karten/Infotafel/versteckte Seite,
  Original und ältere Bildversion mit unveränderten Bytes/GUID/Rechten,
  nur an einer Version beteiligte Person, fehlendes Archivkonto,
  Soft-Delete, ausgeschalteter Schutz sowie fremder Einstellungsdatensatz.
- Archivhinweise in Deutsch/Englisch korrigiert, ausgeschalteten Zustand
  erläutert und `docs/BETRIEB.md` für Einrichtung und Kreis-Zuständige ergänzt.
  Keine automatische Aktivierung oder Auswahl eines Archivkontos.
- Zusätzlich festes 1.19.6/PHP-8.2–8.5-CI-Ziel; vorhandene Ziele bleiben erhalten.
  Der moderne Testloader wird erst nach der bestehenden Fähigkeitsprüfung per
  Reflection aufgelöst. Alle fachlichen Assertions bleiben bestehen; der
  Versions-Skip bleibt auf Stable erforderlich. Keine generelle Unterdrückung
  von API-Hinweisen und kein Kompatibilitätsversprechen allein aus dem Prüfer.
- `.gitattributes` schliesst Tests, Werkzeuge, `.github`, KI-Konfiguration und
  `docs/ai` aus Git-Releasearchiven aus. Archivfilter mit `--worktree-attributes`
  geprüft (180 Einträge, keine Entwicklungsverzeichnisse). Dieses Prüfarchiv
  stammt von HEAD und enthält nicht die uncommitteten Änderungen; kein neues
  Release-Paket zur Installation oder Veröffentlichung daraus erstellen.

### Teststand und Ergebnisse

Gemeinsame vorhandene MAMP-Instanz HumHub 1.19.6, PHP 8.3.30, MySQL 8.0.44.
Vor Übernahme Sicherung `backups/20261225-082710` durch zentralen lab.py-Runner.
Installierte Dateien vor Übernahme mit Git-Basis verglichen; ausschliesslich
Sociolog in 1.19 aktualisiert. Die vorbestehende Versionsangabe 1.0.36 in der
installierten Module.php wurde an die Projektbasis 1.0.37 angeglichen.
Keine Änderung an 1.18, anderen Modulen oder manuellen Inhalten/Einstellungen.
Neue Tests ausschliesslich auf der isolierten automatischen Kopie und
humhub_auto_119 durch zentralen Runner; keine zusätzliche Installation.

- Syntax der fünf geänderten PHP-Dateien: PHP 8.2.26, 8.3.30, 8.4.17, 8.5.2 OK.
- Basisprüfung und tests/validate-module.php bestanden; git diff --check OK.
- HH-API-001: je 150 PHP-Dateien, Exit 0; 1.18.9 am konfigurierten Commit
  `6a123e22ebd1316641254c92fdea2a79027954fe` 38 Hinweise, 1.19.6 am obigen
  Release-Commit 39 Hinweise. Kein METHOD/CONST/PARSE-Fehler mehr.
  Bekannte CLASS-Hinweise bleiben: bedingte Notification-Klassen,
  klassenexistenzgeprüfte Stable/Develop-Zweige und optionales Kalender-Modul;
  Test-Queue-Vererbung UNRESOLVED, alter Test-Konstantenalias DEPRECATED.
  1.18 dabei nur statisch geprüft, kein neuer Laufzeitnachweis.
- MAMP-Unit: 119 Tests, 6530 Assertions, keine Fehler; ein vorhandener
  versionsbedingter Skip für die moderne Record-API auf Stable. Vier neue
  Löschtests bestanden. Vollständiger Lauf nach Testkorrektur: 77,936 Sekunden.
  Im ersten Lauf war nur der neue Mehrfach-Layout-Test rot: Nach dem bewusst
  simulierten Modulneustart hielt er einen alten Settings-Manager fest. Pro
  Durchlauf wird dieser jetzt neu geholt und der gespeicherte Text frisch gegen
  die bekannte Datei-GUID geprüft. Die Bild-/Versionsprüfungen bleiben erhalten.
- MAMP-Browser: InfoPageLayoutCest, 1 Test / 19 Assertions bestanden
  (32,792 Sekunden). Echter Bildupload, Speichern, Wechsel zu Kacheln und
  zurück; Text bleibt erhalten und das Bild wird erneut tatsächlich geladen.

### Datenschutz und Grenzen

DP-01 belegt für die Änderung: bestehende Dateien/IDs, keine neuen Felder.
DP-02/11: keine erweiterten Leserechte; Zuordnung, public=0, aktive Leser,
deaktiviertes Konto und fremde Datensätze sind Teil der neuen Tests.
DP-03 offen als Betreiberentscheidung: Angaben in Beschlüssen/Begründungen.
DP-04: Archivübertragung ist beabsichtigter Datenerhalt, keine Anonymisierung;
native Löschung bei ausgeschaltetem Schutz bleibt erhalten.
DP-05/06 offen: betriebliche Fristen und Auskunft-/Berichtigungsabläufe.
DP-07/09 unverändert: keine zusätzlichen externen Dienste/Benachrichtigungen.
DP-08 unverändert: keine neuen Logdaten; bestehendes Transferprotokoll.
DP-10: Archivoption bleibt bewusst konfigurierbar; Hinweis bei ausgeschaltetem
Schutz ergänzt. DP-12: nur synthetische Benutzer und Testdateien.
DP-13: Quellen, Änderung und Ergebnisse hier nachvollziehbar dokumentiert.

Keine neue Datenbankmigration, Mindestversion oder Releaseversion.
Keine neue GitHub-Ausführung oder Develop-Runtime dieses Arbeitsstands.
Keine vollständige Tastatur-/Screenreader- oder WCAG-Prüfung. Es wurden nur
Hinweistexte in bestehenden Formularstrukturen ergänzt, keine neuen Controls.
Produktivrollen, Archivkonto, Cron/Queue, HTTPS/CSP, externe Dokumentrechte und
Wiederherstellung einer produktiven Sicherung bleiben Betreiberprüfungen.

Die fehlende `migrations/uninstall.php` (MG-STRUCT-04) bleibt offen: Im Zielkern
führt schon `Module::disable()` die Uninstall-Migration aus. Eine neue
Tabellenlöschung würde damit das bisherige Datenverhalten beim Deaktivieren
ändern. Kein solches Löschverhalten in dieser Erhaltungsänderung einführen.
Der vollständige Paketcheck bleibt deshalb trotz bereinigtem Archivfilter
bei MG-STRUCT-04 rot; kein freigegebenes Release-ZIP behaupten.

Unversionierte lokale Duplikatdateien unverändert erhalten; nicht übertragen.
Kein Commit, Push, Merge oder Release im Rahmen dieses Auftrags.


## Explizite HumHub-1.19.4-Prüfung – 16.11.2026

Auf Nutzerauftrag wird die vorhandene GitHub-Prüfung um HumHub 1.19.4 am offiziellen Release-Commit `b8881d5ea7ee27384a33adeaa23100c73472c4ce` erweitert (PHP 8.2, 8.3, 8.4). Bestehende Versionsprüfungen bleiben erhalten. Nur Workflow-Konfiguration, gegebenenfalls Prüfmetadaten und Dokumentation geändert; keine produktive Modul-PHP-, JavaScript-, Schema- oder Installationsänderung.

Quellen am 16.11.2026 geprüft: offizieller Tag v1.19.4 und Core-Konfiguration (Version 1.19.4), CLAUDE.md und docs/develop/module-migrate-1.19.md am obigen Commit. Keine neue HumHub-API eingeführt. Für Reservation bleibt Calendar 1.9.5 (`9d2a8b5da62e34a4ca2495edc6b1f6eb40e4a904`), für Messenger-Lesebestätigung das Originalmodul 3.4.6 (`f1f6af8e2fa19d40d21eace55091122269670552`) unverändert; beide Manifeste erlauben HumHub ab 1.19.

Commits, Pushes und PRs sind ausdrücklich freigegeben; Merge, Release und Deployment sind nicht Teil dieses Auftrags. Ausführung in kurzlebigen GitHub-Umgebungen mit synthetischen Daten. Keine produktive oder lokale MAMP-Installation angefasst. Die tatsächlich abgeschlossenen Tests und Grenzen werden in der PR-Beschreibung mit Run-Links dokumentiert; ein Syntaxcheck allein ist kein Kompatibilitätsnachweis.

Die bestehenden fachlichen Tests werden für die neue Zielversion unverändert ausgeführt. Keine Tests abgeschaltet und keine Modul-Mindestversion angehoben. Basiskontrollen der vorhandenen Workflows bleiben erhalten. Ergebnisse sind bis zum Abschluss der aktuellen PR-Checks ausdrücklich offen.

## Regelabgleich vom 2026-12-24

Gemeinsame Regeldateien und Prüfwerkzeuge mit [66ad0f4f0582500f9da785080c900864d4aa047a](https://github.com/Kilian70/humhub-ai-dev/tree/66ad0f4f0582500f9da785080c900864d4aa047a) abgeglichen. Vorhandene Projektprüfungen bleiben erhalten. Die aufgeführten bisherigen Belege behalten ihren ursprünglichen Prüfstand. Die offenen Änderungskennungen erfordern eine separate modulbezogene Prüfung.

## API-Prüfer-Korrektur und automatische Stable-Prüfung – 31.12.2026

Quellen- und Verständnisnachweis: Projektstand `079600814ee4a2605879c5c37db682d18ac09a9e`, Modulversion 1.0.40, vorhandene feste API-Ziele 1.19.6 (52e49dbab8b0bffd2c32f33b68967f446381e1ee). Gelesen: Projektanweisungen, Projektkontext, Prüfkonfiguration, vorhandene Workflows, zentrale gemeinsame Regeldateien (identische Blobs bzw. modulspezifische Ergänzungen: docs/ai/AKTUALISIERUNG.md:ce1c6c919912, docs/ai/DATENSCHUTZ.md:eb8dfb7ec3c6, docs/ai/PRUEFUNG.md:70b2ec84a385, docs/ai/REGELN.md:c2f07fdf9510, docs/ai/changes.json:618ada5e23e0), [Core-Modulanleitung develop](https://github.com/humhub/humhub/blob/develop/docs/develop/module-development.md), [1.19.6](https://github.com/humhub/humhub/blob/52e49dbab8b0bffd2c32f33b68967f446381e1ee/docs/develop/module-development.md), 1.19-Migrationsanleitung und Kernanweisungen. [Zentrale PR 5](https://github.com/Kilian70/humhub-ai-dev/pull/5), Merge `4c12cef7261fa9df39a97194519e4b19286abeca`: Test-Doubles als Fallback statt Vorrang vor Modulklassen. Alte Prüferkopie per Git-Blob und Sync-Hash verifiziert; nur korrigierte Einzeldatei und deren Sync-Hash übernehmen, keine vollständige Regelsynchronisation und keine offene Änderungskennung als erledigt markieren. [Workplan PR 2](https://github.com/Kilian70/workplan/pull/2) belegt Release-Resolver und Regressionstests. 

Neu: wöchentliche und manuell auslösbare Ermittlung des höchsten veröffentlichten stabilen HumHub-Releases ab 1.19.0 ohne Entwürfe, Beta und RC, Auflösung zum exakten Git-Commit und Protokollierung. API-Ziel nur temporär auf dem GitHub-Runner ändern; bestehende feste API-Ziele bleiben erhalten. Der bestehende Stable-Codeception-Job verwendet neu den ermittelten Git-Commit statt des beweglichen Standardbranches; der feste 1.19.5-/1.19.6- und Develop-Workflow bleibt erhalten. Der neue API-Job nutzt denselben Release. Bestehender Termin Montag 03:30 UTC und bestehende PR-/Push-Auslösung.  Aktivierung des Wochenplans erst nach freigegebenem Merge. Keine Rückfallprüfung auf alten Release bei Fehler und kein automatisches Zusammenführen, Release oder Deployment.

Lokal geprüft: Python-Syntax, Resolver-Regressionstests, YAML-Verarbeitung, Prüfer-SHA-256 und gemeinsame Commit-Weitergabe. Die reale GitHub-Ausführung und die neuen API-Hinweise sind nach Push anhand des konkreten Runs zu verifizieren; lokale PHP-/MAMP-Runtime nicht verfügbar. Keine Änderungen an Modulcode, Rechte-/Datenflüssen, Modulmetadaten, installierten Instanzen, Mindest-/Maximalversion oder zugesagtem Support. DP-01 bis DP-11 nicht unmittelbar berührt; DP-12/13: isolierte synthetische Testdaten, nachvollziehbare Quellen und keine neuen Schreibrechte. Keine Sicherheits-, Datenschutz- oder Barrierefreiheitsfreigabe.


## Develop-Browserregression: Bildmenü – 31.12.2026

Auftrag: nach dem unveränderten Stable-/1.19.6-Erfolg den fehlgeschlagenen Develop-Test in PR #35 korrigieren; Upload und erneute GitHub-Prüfungen ausdrücklich freigegeben, kein Merge/Release/Deployment. Basis `c936454cd99efd1a0331e0f3a22c2c45c363131a`, Regelstand `4c12cef7261fa9df39a97194519e4b19286abeca`. Projekt-, Datenschutz-, Test- und Prüfregeln geprüft; keine offenen Katalogkennungen als erledigt markiert.

- Beleg: Lauf [52906821437](https://github.com/Kilian70/humhub-modules-sociolog/actions/runs/52906821437), Develop `fa5d30ef9759ea86f70260d05525207299d1a511`. PHP 8.3 und 8.5: je 140 Tests, 6790 Assertions, 1 Fehler, 5 Skips. Beide scheitern ausschliesslich an der Hit-Target-Prüfung eines Bildes. HTML/Screenshot des PHP-8.3-Artefakts: drei Bilder vorhanden, die ersten beiden Beschreibungen geändert; das native schwebende Menü verdeckt das dritte 24px-Bild. Keine belegte Beschädigung von Bilddaten.
- Gelesen: [Modulguide 1.19.6](https://github.com/humhub/humhub/blob/52e49dbab8b0bffd2c32f33b68967f446381e1ee/docs/develop/module-development.md), [Develop-Modulguide](https://github.com/humhub/humhub/blob/fa5d30ef9759ea86f70260d05525207299d1a511/docs/develop/module-development.md), [Bildplugin](https://github.com/humhub/humhub/blob/fa5d30ef9759ea86f70260d05525207299d1a511/protected/humhub/resources/js/richtext/core/plugins/image/plugin.js), Bildmenü und Prompt am selben Develop-Commit: nativer mouseenter erzeugt das überlagernde Menü; Prompt schliesst/rekonstruiert den gewählten Bildknoten und stellt Fokus wieder her.
- Im Browserfall `InfoPageLayoutCest.php` den realen Mauszeiger zuerst vom Bild weg zum Editor-Werkzeug bewegen und erst dann das alte schwebende Menü entfernen. Hit-Target-, native Dialog-, UUID-, Alttext-, Originalbytes-, Dateizuordnungs-, Rechte- und Layoutwechselprüfungen unverändert. Kein Timeout erhöht, kein Test entfernt, kein Anwendungscode oder Metadaten geändert.
- Erneute GitHub-Läufe gegen unveränderte 1.19-/Stable-/Develop-Matrix ausstehend; keine lokale MAMP-/PHP-/Firefox-Ausführung möglich. Keine neue WCAG-, Sicherheits- oder Datenschutzfreigabe. DP-01 bis DP-11: keine Änderungen an Anwendungsdaten, Berechtigungen, Empfängern oder Verarbeitung; DP-12/13: synthetische CI-Testdaten, Quell- und Testbelege. Offen bleibende Befunde unverändert.

Nachprüfung des ersten Änderungscommits `a2fee433f61800872dba0c9b363ff81885530a5b`, Lauf [52909512542](https://github.com/Kilian70/humhub-modules-sociolog/actions/runs/52909512542): der vorgezogene Mauswechsel zum Editor-Werkzeug war nach erneutem Öffnen der Einstellungen nicht immer im Viewport; WebDriver meldete MoveTargetOutOfBounds, in einem 1.19.5-Fall falsche UUID. Die Korrektur ist deshalb nicht freigegeben. Stattdessen den fest sichtbaren `#topbar-first` (im Develop-Artefakt als fixed-top-Header belegt) als neutralen Mauspunkt verwenden, bevor das Menü entfernt und zum Bild gescrollt wird. Der Dialog wird weiterhin über die native Schaltfläche geöffnet und die exakte Datei-UUID geprüft. Neuer Lauf ausstehend; kein Test reduziert oder übersprungen.
