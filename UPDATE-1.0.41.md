# Update auf Logbuch 1.0.41

Voraussetzung: **HumHub ab 1.19.0**, PHP ab 8.2. Lokal geprüft mit HumHub
1.19.6. Das Paket `sociolog-1.0.41.zip` enthält den Modulordner `sociolog`.
Die GitHub-Veröffentlichung aktualisiert deine Installation nicht automatisch.

1. Datenbank, Uploads und bisherigen Modulordner vollständig sichern; lokale
   Anpassungen abgleichen. Den Modulordner aus dem ZIP am bisherigen Ort
   einsetzen, üblicherweise `protected/modules/sociolog`. Für das Update
   nicht deaktivieren oder deinstallieren und keinen doppelten Unterordner anlegen.
2. Die normale HumHub-Modulaktualisierung ausführen und den Cache leeren,
   damit die zusätzliche Eventregistrierung geladen wird. Angezeigte Version:
   **1.0.41**. Es gibt keine neue Datenbankmigration und keine neue Einstellung.
   Die vorhandene HumHub-Warteschlange muss wie bisher regulär ausgeführt werden.
3. Mit entbehrlichen Testdaten prüfen: Space privat stellen und Warteschlange
   verarbeiten; als konfigurierter Nicht-Space-Mitglied Eintrag, Kommentare und
   Anhänge öffnen. Gäste und nicht berechtigte Konten müssen ausgeschlossen
   bleiben. Das Änderungsdatum bleibt beim Space-Wechsel bestehen und wird
   erst nach einer echten Änderung aktualisiert.

Wenn ihr keine Spaces privat stellt, ist kein zusätzlicher Einrichtungsschritt
nötig. Die Korrektur ist vorsorglich für diesen Sonderfall enthalten. Bei älteren
Modulständen auch [UPDATE-1.0.40.md](UPDATE-1.0.40.md) und die dort verlinkten
Hinweise beachten. HumHub 1.18 ist kein Pflege- oder Prüfziel dieser Version.

Für eine Rücknahme den gesicherten bisherigen Modulordner wiederherstellen
und den Cache leeren; dadurch entfällt die neue Schutzkorrektur. Vorhandene
ReadScope-Datensätze werden beim normalen Update nicht gelöscht. Eine
Wiederherstellung verlorener Dateien benötigt eine passende Sicherung.

[Änderungen](AENDERUNGEN-1.0.41.md) · [Betrieb](docs/BETRIEB.md)
