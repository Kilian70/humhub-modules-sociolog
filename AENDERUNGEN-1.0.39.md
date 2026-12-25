# Logbuch 1.0.39 – Änderungen

25.12.2026 · Keine neue Update-Migration.

## Deaktivieren erhält die Daten

Vorübergehendes Deaktivieren erhält Beschlüsse, Überprüfungen, Infotafel-Bilder
mit Dateiversionen, Einstellungen und Berechtigungen. Nach Wiederaktivierung
stehen sie wieder zur Verfügung. Während der Pause führt das Logbuch keine
eigenen Prüfungen aus. Konten mit Logbuchinhalten erst nach Wiederaktivierung
und Prüfung des Archivschutzes löschen.

## Endgültiges Löschen getrennt bestätigen

Unter **Moduleinstellungen → Einrichtung prüfen** kann die Systemadministration
die endgültige Datenlöschung vorbereiten. Erst eine gültige POST-Anfrage mit
CSRF-Schutz, der genauen Bestätigung **LOGBUCH LÖSCHEN** und bestätigter
Vollsicherung startet die Bereinigung. Die eigene Deinstallationsmigration
entfernt Inhalte, zugeordnete Dateien und Versionen, Einstellungen, Rechte und
die eigenen Tabellen. Benutzerkonten, Spaces und fremde Inhalte bleiben erhalten.
Backups und nur verlinkte Dokumente werden nicht gelöscht.

Fremde Containerinhalte, verwaiste Verknüpfungen und externe Fremdschlüssel
führen vorab zum Abbruch. Physische Dateilöschung und Tabellenlöschung sind
nicht gemeinsam rückrollbar: vollständige Sicherung und Wartungsfenster vorsehen.
Kalenderbereinigung benötigt das verfügbare Original-Kalendermodul; einen
ausgeschalteten oder entfernten Kalender separat prüfen.

## Einrichtung prüfen

Die neue Übersicht prüft Archivkonto, Betriebsverantwortliche, Zuständigkeiten
der Kreise, Leserechte und einen frischen erfolgreichen automatischen Tageslauf.
Sie verändert keine Rechte. Manuelle Statusläufe bestätigen den Cron nicht;
nach dem Update erscheint der automatische Nachweis erst nach dem nächsten
tatsächlichen erfolgreichen Tageslauf.

## Prüfungen

MAMP/HumHub 1.19.6, PHP 8.3.30: 130 Tests, 6656 Assertions, ein bestehender
versionsabhängiger Skip, keine Fehler. Zusätzlich drei Browsertests mit
33 Assertions: Upload/Layoutwechsel, Einrichtung/Löschschutz und Bilderhalt
nach Deaktivierung/Wiederaktivierung. Löschtests ausschliesslich mit
synthetischen Daten in der getrennten automatischen Testdatenbank.

GitHub-Ergebnisse und Paket-Prüfsumme stehen auf der Release-Seite.
Keine Marketplace- oder vollständige Screenreader-Freigabe.

[Update-Anleitung](UPDATE-1.0.39.md) · [Betrieb](docs/BETRIEB.md)
