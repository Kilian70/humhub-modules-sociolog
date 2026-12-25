# Update auf Logbuch 1.0.39

Das Paket **sociolog-1.0.39.zip** enthält genau den Modulordner `sociolog`.
Die GitHub-Veröffentlichung aktualisiert deine HumHub-Installation nicht automatisch.

## Von 1.0.38 aktualisieren

1. Datenbank, Uploads und bisherigen Modulordner vollständig sichern. Lokale
   Anpassungen vergleichen und zuerst in einer Testumgebung aktualisieren.
2. Den Modulordner durch `sociolog` aus dem ZIP ersetzen, normalerweise unter
   `protected/modules/sociolog`. Kein zusätzliches `sociolog/sociolog` anlegen.
   Für das Update nicht deaktivieren oder deinstallieren; bei älterem Modulcode
   kann HumHub beim Deaktivieren Einstellungen entfernen.
3. Die normale HumHub-Modulaktualisierung ausführen und den Cache leeren.
   Angezeigte Modulversion: **1.0.39**. Keine neue Update-Migration. Die neue
   `migrations/uninstall.php` ist ausschliesslich für bewusste Deinstallation.
4. **Moduleinstellungen → Einrichtung prüfen** öffnen. Archivkonto,
   Zuständigkeiten und Leserechte prüfen. Fehlenden automatischen Nachweis
   nach dem nächsten erfolgreichen HumHub-Tageslauf erneut kontrollieren;
   ein manueller Statuslauf setzt diesen Nachweis nicht.
5. Mit zuständigem Konto und Lesekonto Anzeige, Erstellen und Überprüfung
   kontrollieren; Infotafel-Bilder und Layoutwechsel prüfen.

Für ältere Versionen zusätzlich [UPDATE-1.0.38.md](UPDATE-1.0.38.md) und die dort
verlinkten historischen Hinweise beachten. Bestehende Migrationen nicht verändern.

## Pause und endgültige Löschung

Ab 1.0.39 erhält Deaktivieren Daten und Einstellungen. Während einer Pause
läuft kein Archivschutz des Moduls: Konten mit Logbuchinhalten erst nach
Wiederaktivierung und Prüfung des Archivschutzes löschen.

Die endgültige Datenlöschung ist eine eigene Aktion für die Systemadministration.
Sie entfernt Logbuchdaten, Dateien und Versionen sowie Einstellungen und eigene
Tabellen. Sie ist nur aus vollständiger Sicherung wiederherstellbar. Während
der Löschung darf niemand im Logbuch arbeiten. Benutzerkonten, Spaces, fremde
Inhalte, Backups und nur verlinkte Dokumente bleiben erhalten. Einen deaktivierten
oder entfernten Kalender separat auf alte Logbuchtermine prüfen.

## Rücknahme und Prüfstand

Vor Rücknahme sichern und den vorherigen vollständigen Modulordner
wiederherstellen. Dieser Schritt stellt endgültig gelöschte Daten nicht wieder her;
dafür Datenbank und Uploads aus derselben vollständigen Sicherung zurückspielen.
Nach Rücknahme gilt wieder das ältere Deaktivierungsverhalten.

MAMP mit HumHub 1.19.6/PHP 8.3.30: 130 Tests, 6656 Assertions, ein bestehender
Skip; zusätzlich drei Browsertests mit 33 Assertions erfolgreich. GitHub-Ergebnisse
stehen auf der Release-Seite. Keine neue 1.18-Laufzeitprüfung und keine Zusage
für künftige Entwicklerversionen. Produktions-HTTPS/CSP und tatsächlicher
Screenreader-Test bleiben gesondert zu prüfen.

[Änderungen](AENDERUNGEN-1.0.39.md) · [Betrieb](docs/BETRIEB.md)
