# Update auf Logbuch 1.0.38

Das Paket **sociolog-1.0.38.zip** enthält genau den Modulordner `sociolog`.
Eine GitHub-Veröffentlichung aktualisiert die HumHub-Installation nicht automatisch.

## Von Version 1.0.37

1. Datenbank, Uploads und bisherigen Modulordner vollständig sichern. Lokale
   Anpassungen vergleichen und zuerst in einer Testumgebung aktualisieren.
2. Den Modulordner durch `sociolog` aus dem ZIP ersetzen, normalerweise unter
   `protected/modules/sociolog`. Kein zusätzliches `sociolog/sociolog` anlegen.
   Das Modul für das Update **nicht deaktivieren oder deinstallieren**.
3. Die normale HumHub-Modulaktualisierung ausführen und den Cache leeren.
   Die Modulversion muss **1.0.38** anzeigen. Keine neue Datenbankmigration.
4. Unter **Moduleinstellungen → Archiv** den Archivschutz und ein dauerhaftes,
   aktives Archiv-Benutzerkonto kontrollieren. Ohne aktivierten Schutz bleibt
   das normale Löschverhalten von HumHub bestehen.
5. Die Informationsseite öffnen. Text und Bilder prüfen, zu Kacheln und zurück
   wechseln. Bestehende Inhalte bleiben erhalten. Ein- und ausgeblendete
   Infotafel-Bilder sind bei aktiviertem Archivschutz gleichermassen geschützt.
6. Den Benutzerlöschschutz nur mit entbehrlichen Testkonten und Testbildern
   prüfen. Bestehende produktive Konten nicht als Test löschen.

Protokolle, die nur auf andere HumHub-Inhalte oder externe Ablagen verlinken,
an deren Speicherort separat sichern oder übertragen. Logbuch-Spaces nicht
mit einem Benutzerkonto löschen; deren Eigentum vorher übergeben.

## Ältere Versionen und Rücknahme

Für ältere Versionen gelten zusätzlich [UPDATE-1.0.37.md](UPDATE-1.0.37.md)
und die dort verlinkten Migrationshinweise. Historische Migrationen nicht
einzeln ausführen oder deren Protokolle verändern.

Bei Rücknahme zuerst sichern und den vorherigen vollständigen Modulordner
wiederherstellen. Bereits rechtmässig auf das Archivkonto übertragene Dateien
werden dadurch nicht auf das gelöschte Benutzerkonto zurückübertragen.

## Paketinhalt und Deaktivierung

Das Installationspaket enthält keine Entwicklungs-, Test- und KI-Verzeichnisse.
Tests stehen im Git-Repository, nicht im produktiven Modulordner.

Die vollständige Deinstallationsmigration fehlt weiterhin (MG-STRUCT-04).
Das ist eine dokumentierte Abweichung vom internen Paketstandard; dessen
vollständiger Check ist nicht bestanden. Dieses Update führt keine zusätzliche
Tabellenlöschung beim Deaktivieren ein. HumHub kann beim Deaktivieren dennoch
Moduleinstellungen entfernen. Vor Deaktivierung oder Entfernung vollständig
sichern; Deaktivierung ist kein Archivverfahren.

## Geprüfter Stand

MAMP/HumHub 1.19.6, PHP 8.3.30: 119 Modultests / 6’530 Assertions ohne Fehler,
ein versionsbedingter Skip; echter Upload-/Layoutwechsel-Browsertest mit
19 Assertions bestanden. GitHub-Prüfergebnisse und SHA256-Prüfsummen stehen
auf der Release-Seite. Keine neue Produktions-HTTPS/CSP- oder vollständige
Screenreader-Prüfung und keine Zusage für künftige Entwicklerversionen.

[Änderungen](AENDERUNGEN-1.0.38.md) · [Betrieb und Kurzanleitung](docs/BETRIEB.md)
