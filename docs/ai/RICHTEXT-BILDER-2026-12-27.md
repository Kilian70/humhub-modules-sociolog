# Infotafel: Bilder und Dateiverweise im Richtext

Prüfung vom 27.12.2026 auf Nutzerauftrag zur HumHub-Korrektur vom 26.12.2026.
Basis: Sociolog 1.0.39, `439d1c5183ecf7ac3539f6f4a5f3348fa3f90f79`, mit GitHub
abgeglichen. Änderungen nur lokal, keine Versionsanhebung oder Veröffentlichung.

## Befund: Core-Ursache und Modulwirkung

Die [offizielle Korrektur](https://github.com/humhub/humhub/commit/8faebb1996c7707ac8f94d9e6283fe2f589d36a4)
verbessert die Dateiverweis-Erkennung bei Klammern in Namen und Beschreibungen.
Zusätzlich schützt sie bestehende Dateien bei Beitrags-/Kommentaränderungen.
Sie gehört zu 1.20 (unveröffentlicht) und ist nicht automatisch Teil von 1.19.6.

Sociolog benutzt `RichText::postProcess()` in `SettingsForm::save()`. Beim
erstmaligen Zuordnen einer Datei kann der alte HumHub-Scanner eine Referenz mit
eckigen Klammern übersehen. Reproduziert mit synthetischen Dateimetadaten und
Referenztexten für `Photo [1].png` und
`Plan [Änderung] & Räume.png`: vor Anpassung zwei von fünf Regressionstests
fehlgeschlagen, 109 Assertions. Umlaute und andere getestete Sonderzeichen allein
verursachten keinen Fehler. Massgeblich ist der Link-/Bildbeschreibungstext.
Reguläre Uploads bereinigen Klammern bereits durch HumHubs `FileValidator`
(`Plan [1].png` wird `Plan _1_.png`); das ist erwartetes Core-Verhalten, kein
Logbuchfehler. Bildbeschreibungen können dagegen weiterhin Klammern enthalten,
auch wenn man sie vor dem ersten Speichern nachträglich im Editor ergänzt.

**Bereits zugeordnete Bilder löscht das Logbuch bei einer Textänderung nicht.**
Die geänderten Beitrags-/Kommentar-Löschpfade werden von der Infotafel nicht benutzt.
Nicht zugeordnete Uploads sind dennoch gefährdet: HumHubs Datei-Tageslauf entfernt
alte, unzugeordnete Dateien (`file/Events.php::onCronDailyRun()`). Diese spätere
Bereinigung wurde nicht gegen manuelle Daten ausgeführt.

## Lokale Absicherung

Die normale HumHub-Nachverarbeitung bleibt erhalten. Anschliessend ergänzt
`InfoBoard::attachReferencedUploads()` die Zuordnung für explizite
`file-guid:`-UUID-Ziele unabhängig vom Beschreibungstext. Nur Systemadministration,
nur eigene noch unzugeordnete Uploads, keine Übernahme fremder Zuordnungen oder
Standalone-Dateien. Die Zuordnung erfolgt mit HumHubs `fileManager->attach()`
ohne `steal`. Keine Löschoperation, Textumschreibung, neue API aus 1.20,
Coreänderung, Migration oder Änderung der Versionsanforderungen.

## Durchführung und Ergebnisse

Gemeinsame MAMP-Umgebung, PHP 8.3.30, MySQL 8.0.44; automatische Datenbanken
getrennt von manuellen Daten. Vollsicherung `backups/20261227-075803` vorhanden.
HumHub 1.19.6: Release-Kern `52e49dbab8b0bffd2c32f33b68967f446381e1ee`.
HumHub 1.18.7: offizieller Tag `013367b89fc634be59351d8fdb2169a4ab19945a`.
Für 1.18 wurde nur zur zentralen Vorbereitung die aktuelle Modulkopie bereitgestellt;
der ältere manuelle Sociolog-Stand 1.0.36 wurde danach bytegenau wiederhergestellt.

- 1.19.6, vollständige Unit-Suite: **136 Tests, 6875 Assertions, ein bestehender
  versionsabhängiger Skip**, keine Fehler.
- 1.19.6, abschliessende Regressionstests am endgültigen Anwendungscode:
  **6 Tests, 219 Assertions**, keine Fehler. Zusätzlich **2 Browsertests,
  75 Assertions**, keine Fehler.
- 1.18.7, neue Regressionstests: **6 Tests, 219 Assertions**; vorhandene
  Infotafel-/Berechtigungsregressionen: **7 Tests, 96 Assertions**, keine Fehler.
  Diese bereits vor dem Nutzernachtrag ausgeführten Fälle sind historisch,
  kein aktives Freigabeziel. Der begonnene 1.18-Browserdiagnoselauf wurde nicht
  erfolgreich abgeschlossen; nach Rücknahme des 1.18-Auftrags keine weiteren
  Läufe oder Anpassungen dafür. Massgeblich ist das erfolgreiche 1.19.6-Ergebnis.
- Basisprüfung und statischer API-Abgleich an den konfigurierten Zielquellen
  1.18.9/1.19.6 erfolgreich. Die bekannten dynamischen/optionalen API-Hinweise
  bleiben getrennt bewertet; statische Ergebnisse ersetzen keine Laufzeittests.

Der Browserfall lädt drei echte PNG-Dateien hoch: `Plan [1].png`,
`Überprüfung äöü ß.png`, `Plan & Raum + #1 (neu).png`. Er ändert Beschreibungen
mit Klammern und Umlauten vor und nach dem ersten Speichern über den nativen
Bilddialog, prüft Anzeige, Datenbankzuordnung, Lesbarkeit und unveränderte Bytes
und wechselt anschliessend zu Kacheln und zurück. Der Dateiinhalt wird mit dem
exakten Namen über das Browser-Dateifeld an den normalen HumHub-Upload übergeben.
Die Erwartung an den gespeicherten Namen berücksichtigt die native
Dateinamenprüfung. Die erste Vermutung einer Umbenennung durch den Testtransport
war falsch; die Bereinigung stammt aus HumHub und bleibt eingeschaltet.
Ein anfänglich fehlender Editor-Wartepunkt und diese korrigierte Testerwartung
sind keine Modulfehler. Diagnoseversuche zählen nicht als bestandene Uploadtests.
Der Browserfall prüft ausserdem vor jeder Beschreibungsänderung die UUID im
nativen Bilddialog, damit ein schwebendes altes Editor-Menü nicht versehentlich
das vorherige kleine Testbild auswählt. Gespeicherter Markdown-Text und UUID
werden bildgenau verglichen. Der ältere native HTML-Renderer kann Klammern im
Alternativtext weglassen; diese Ausgabe wird nicht im Modul umgeschrieben.
Die Originalbeschreibung im gespeicherten Markdown bleibt im getesteten
Speicherablauf einschliesslich Klammern erhalten.

Alle Laufzeittests verwenden unveränderte Funktionen des zentralen Runners.
Eine temporäre Reservierung seines bestehenden Dateilocks schützt die
zusammenhängende Serie vor dem Austausch der Testkopien durch andere Projekte.
Runner, Testbibliotheken und HumHub-Kerne wurden nicht verändert.

## Quellen, Regeln und Grenzen

Gelesen: offizieller Modulguide und Dateileitfaden am Korrektur-Commit,
`RichText`, `FileExtension`, `RichTextLinkExtension`, `FileManager`, File-Upload
und Datei-Aufräumung der installierten Kerne; Migration-Guide 1.19 und betroffene
1.20-Hinweise. Offizielles `example-basic/module.json` als Metadatenvergleich.
Aktuelle Entwicklungsregeln `humhub-ai-dev`
`3ef70a0d5c8dc42b6dd2bdf9900805661edf3cb7` gelesen und updates.py ausgeführt.
Die neue freiwillige Migrationsempfehlung benötigt hier keine Umsetzung: keine
Migrationen verändert. Offene Katalogbewertungen nicht pauschal geschlossen.
Der Nutzer hat den anfänglichen 1.18-Auftrag während der Prüfung ausdrücklich
zurückgenommen: ab jetzt nur noch ab 1.19 testen. Projektanweisung und aktives
API-Prüfziel entsprechend aktualisiert; historisches 1.18-Ziel entfernt.
Die HumHub-Mindestversion im Laufzeitpaket wurde dabei nicht automatisch geändert.

DP-01: keine neuen Personendaten. DP-02: Eigentum/Zuständigkeit und fremde Dateien
geprüft. DP-03/05/06: sensible Freitexte, Fristen und Auskunft bleiben offene
Betreiberentscheidungen. DP-04: native Löschabläufe unverändert; hier Datenerhalt.
DP-07/09: keine neuen Dienste oder Nachrichtenempfänger. DP-08: keine neue eigene
Protokollierung. DP-10: Voreinstellungen unverändert. DP-11: Zuordnung und Bildbytes
Gegenstand der Tests. DP-12: ausschliesslich synthetische Daten. DP-13: Quellen,
Prüfläufe und Grenzen in diesem Bericht und lokalen Protokollen dokumentiert.

Kein vollständiger 1.20-Laufzeittest, keine pauschale Zusage für sämtliche
Patchstände von 1.18/1.19, kein neuer Produktions-HTTPS/CSP- oder Screenreader-Test.
Keine neue Oberfläche. Bereits gelöschte Dateien werden durch die Anpassung
nicht wiederhergestellt. Manuelle Inhalte und HumHub-Kerne unverändert.
