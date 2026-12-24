# Modulqualität und Veröffentlichung

**Privat ist der Standard**, auch für öffentlich sichtbaren Quellcode auf GitHub.
Nur ein ausdrücklicher Auftrag zur Einreichungsprüfung aktiviert das Profil
`--profile marketplace`. Kein Profil lädt Dateien hoch. Angebote, Preise,
Screenshots, Kontaktangaben und andere MG-LIST-Vorgaben entfallen privat.

## Technische Prüfung für eigene Module

Bei Entwicklung und Wochenprüfung relevante Punkte mit Modulstelle, Zielversion
und Testbeleg festhalten. Ungeprüftes offen kennzeichnen. Die folgenden internen
Prüfziele beruhen auf dem bereitgestellten Entwurf der
[Checkliste](https://community.humhub.com/s/marketplace-publisher/wiki/392/submission-checklist).
Sie sind fachlich zu beurteilen. Der ZIP-Prüfer prüft die Paketstruktur.

- **Datenerhalt (MG-QUAL-03, 13).** In einer isolierten Kopie von der letzten
  eingesetzten Version aktualisieren. Datensätze, Zuordnungen, Anhänge und
  Einstellungen vor und nach dem Update vergleichen. Deaktivierung separat
  mit entbehrlichen Daten testen. Datenverlust und Wiederherstellung vorab
  dokumentieren. Keine Löschung allein wegen einer Einreichungsregel verlangen.
- **Zugriff (MG-SEC-03 bis 06, 10).** SQL-Werte binden, Ausgabe kontextgerecht
  kodieren, Rechte pro Aktion und Objekt prüfen. Schreibzugriffe im Browser
  mit POST und CSRF-Schutz testen, begründete Schnittstellenausnahmen nach
  REGELN.md behandeln. Nach Rechteentzug auch Suche, Stream, Benachrichtigungen
  und E-Mail-Empfänger kontrollieren.
- **Paket und Kern (MG-SEC-01, 02, 08, 09 und MG-CORE-01 bis 06).** Auf Secrets,
  unerwartete ausführbare Dateien, verschleierten Code, eval, Shell-Aufrufe und
  bekannte Probleme in Laufzeitabhängigkeiten prüfen. Offizielle Erweiterungspunkte
  verwenden. Änderungen an Kernbestandteilen, Schutzmechanismen und Schreibzugriffe
  ausserhalb vorgesehener Modulbereiche untersuchen.
- **Versionen (MG-QUAL-01, 02).** Mindestversion, eingesetzte Version und neueste
  stabile Version getrennt dokumentieren. Installation und Kernabläufe testen,
  HumHub-Protokoll und Browserkonsole prüfen. Ausserhalb des zugesagten Bereichs
  Ergebnisse als Vorbereitung einstufen.
- **Bedienung (MG-UX-01, 03, 07 bis 10 und MG-QUAL-04, 09, 10).** Ersten Start
  ohne Konfiguration, verständliche Standardwerte, erreichbare Einstellungen,
  Kernaufgabe und Übersetzbarkeit prüfen. Benötigte Assets lokal mitliefern.
  Installation, Betrieb und Änderungen bedarfsgerecht dokumentieren.
- **Drittanbieter (MG-LEGAL-01, 02, 04).** Herkunft und Lizenzen von Code und
  Assets festhalten. Externe Dienste, übermittelte Daten und Zweck dokumentieren.
  Unnötige CDN-Aufrufe und Tracking vermeiden.

## Paketstruktur

Arbeitsstand vom 13.12.2026 nach dem bereitgestellten Auszug aus
[Packaging & Structure](https://community.humhub.com/s/marketplace-publisher/wiki/378/package-structure).
Der Entwurf kann sich ändern. Vor Veröffentlichung Original, Datum und IDs prüfen.
Bei fehlendem Zugriff den Abgleich offenlassen. Die Einstufungen gelten für
Marketplace-Pakete. Privat gelten MG-STRUCT-01 bis 06 als interne Paketregeln.
MG-STRUCT-07 und 08 lösen privat keine ZIP-Meldungen aus. Änderungen können
beispielsweise in GitHub-Releases oder einem eigenen Änderungsprotokoll stehen.

| Regel | Marketplace | Prüfung vor Freigabe |
|---|---|---|
| MG-STRUCT-01 | Muss | Genau ein Stammordner mit der Modul-ID. Auch versteckte Einträge berücksichtigen. |
| MG-STRUCT-02 | Muss | Gültige module.json, ID und Uploadversion, Name, Beschreibung und humhub.minVersion. Kompatibilität separat belegen. |
| MG-STRUCT-03 | Muss | Module.php, config.php und bei Eventregistrierung Events.php. Registrierung und Handler im Code prüfen. |
| MG-STRUCT-04 | Muss | Bei eigenen Tabellen migrations/uninstall.php mit vollständiger Bereinigung. Tabellenbestand davor und danach in einer Wegwerfkopie prüfen. |
| MG-STRUCT-05 | Sollte | Für alle eigenen ZIPs verbindlich. Keine Entwicklungs-, KI-, Test-, Build- oder Betriebssystemartefakte. |
| MG-STRUCT-06 | Sollte | vendor/ nur bei Laufzeitbedarf. Intern composer.json und composer.lock verlangen. Ohne Entwicklungsabhängigkeiten bauen und mit dem Zielkern abgleichen. |
| MG-STRUCT-07 | Sollte | Versionsüberschrift in docs/CHANGELOG.md, neuester Eintrag oben. Inhalt und Reihenfolge manuell prüfen. |
| MG-STRUCT-08 | Muss | docs/README.md für Übersicht und Funktionen, docs/CHANGELOG.md für Versionen. Beide bei privaten Modulen optional. Eine README im Stamm ersetzt sie nicht. |

Weitere Themen bei Bedarf unter `docs/` getrennt ablegen. `MANUAL.md` erklärt
Bedienung und Konfiguration, `INSTALLATION.md` besondere Anforderungen und Cronjobs,
`LICENCE.md` die Lizenz und `DEVELOPER.md` technische Erweiterungen.

## ZIP erstellen und prüfen

1. Nur einen überprüften Release-Ordner verwenden. Das Werkzeug nimmt auch
   unversionierte Dateien auf. Vorher lokale Daten und Zugangsdaten ausschliessen.
   Laufzeitdateien vorbereiten. Bei Composer den Produktionsbestand ohne
   Entwicklungsabhängigkeiten aus der Sperrdatei aufbauen.
2. ID und Version aus dem geplanten Upload vorgeben. Anhand des Codes angeben,
   ob Events registriert und eigene Tabellen erstellt werden. Die Angaben sind
   Pflicht, der Prüfer analysiert kein PHP. Im Modul liegt das Skript unter
   `tools/humhub-ai/package.py`. Beispiel aus dem zentralen Repository:

```sh
python3 tools/package.py build /tmp/beispiel-1.0.0.zip --root /pfad/beispiel --id beispiel --version 1.0.0 --events yes --tables no
python3 tools/package.py check /tmp/beispiel-1.0.0.zip --id beispiel --version 1.0.0 --events yes --tables no
```

3. Ohne Profil gilt `private`. Für die optionale Einreichungsprüfung bei beiden Befehlen `--profile marketplace` ergänzen. Build prüft das erzeugte
   Archiv vor der Ausgabe und überschreibt keine Dateien. Code 1 bedeutet
   Abbruch. Hinweise bei Code 0 separat bewerten. Das ZIP vor dem Upload
   nochmals prüfen und die Dateiliste mit dem Release-Ordner vergleichen.
   Der Filter schliesst unter anderem tests/, docs/ai/, tools/humhub-ai/,
   .github/, KI-Anweisungen, weitere ZIPs sowie build/ und dist/ im Stamm aus.
   Bei benötigten Laufzeitdateien dort zuerst den Paketaufbau klären.
4. Funktionsprüfung mit dem tatsächlichen Paket je Zielversion dokumentieren.
   Bereits [Deaktivierung](https://github.com/humhub/humhub/blob/b251bcef64904961180df2bb43aba16536621b7d/docs/develop/module-lifecycle.md)
   kann Daten löschen. Ausschliesslich entbehrliche Testdaten verwenden.
   Kein automatischer Upload oder Release.
