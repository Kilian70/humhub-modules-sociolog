# Update auf Logbuch 1.0.40

Voraussetzung: **HumHub ab 1.19.0**, PHP ab 8.2. Konkreter lokaler Prüfstand:
HumHub 1.19.6. Das Paket `sociolog-1.0.40.zip` enthält genau den Ordner `sociolog`.
Eine GitHub-Veröffentlichung aktualisiert deine Installation nicht automatisch.

1. Datenbank, Uploads und bisherigen Modulordner vollständig sichern. Lokale
   Anpassungen vergleichen und das Update zuerst in einer Testumgebung prüfen.
2. Den Modulordner durch `sociolog` aus dem ZIP ersetzen, üblicherweise unter
   `protected/modules/sociolog`. Kein verschachteltes `sociolog/sociolog` anlegen.
   Für das Update nicht deaktivieren oder deinstallieren.
3. Die normale HumHub-Modulaktualisierung ausführen und den Cache leeren.
   Die angezeigte Version muss **1.0.40** sein. Keine neue Datenbankmigration.
4. Infotafel und bestehende Bilder öffnen. Bei Bedarf den bestehenden Text
   mit dem Konto speichern, das die noch vorhandenen Uploads erstellt hat.
   Die zusätzliche Zuordnung übernimmt nur eigene, noch unzugeordnete Dateien.
   Bereits gelöschte Dateien werden dadurch nicht wiederhergestellt.
5. Mit entbehrlichem Testbild die Beschreibung ändern und speichern;
   anschliessend zwischen Kacheln und Infotafel wechseln. Bilder und Inhalt
   müssen erhalten bleiben. Unter **Einrichtung prüfen** die bisherige
   Archiv-/Rechtekonfiguration kontrollieren.

HumHub ersetzt nicht erlaubte Dateinamenzeichen weiterhin regulär, etwa
Klammern durch Unterstriche. Das Logbuch deaktiviert diese Prüfung nicht.
Die Eigenheit des älteren HTML-Renderers bei Klammern im Alternativtext bleibt
eine Core-Darstellung; der geprüfte gespeicherte Markdown-Text bleibt erhalten.

Bei älteren Modulversionen zusätzlich [UPDATE-1.0.39.md](UPDATE-1.0.39.md)
und die dort verlinkten historischen Migrationshinweise beachten.
HumHub 1.18 ist kein Pflege- oder Prüfziel dieser Veröffentlichung.

Für eine Rücknahme den vorher gesicherten vollständigen Modulordner
wiederherstellen. Eine Rücknahme stellt keine bereits gelöschten Dateien her.
GitHub-Prüfergebnisse und SHA256 stehen auf der Release-Seite.

[Änderungen](AENDERUNGEN-1.0.40.md) · [Betrieb](docs/BETRIEB.md)
