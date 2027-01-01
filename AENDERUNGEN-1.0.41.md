# Logbuch 1.0.41 – Leserechte beim Privatschalten erhalten

- Konfigurierte Logbuch-Leserechte bleiben bestehen, wenn der Space eines
  zuständigen Organs nachträglich privat gestellt wird. Auch berechtigte
  Nicht-Space-Mitglieder können die Einträge weiterhin im globalen Logbuch lesen.
- Die Warteschlangen-Anbindung sichert betroffene Logbucheinträge über die
  bestehenden geschützten Logbuch-Container. Originale Space-Zuordnung,
  Kommentare und Anhänge bleiben erhalten. Normale Space-Beiträge und andere
  Spaces verarbeitet HumHub unverändert nach seinen eigenen Regeln.
- Der Sichtbarkeitswechsel verändert die Bearbeitungs- und Stream-Datumswerte
  der Logbucheinträge nicht. Eine echte spätere Bearbeitung aktualisiert das
  Änderungsdatum weiterhin regulär. Wiederholte Jobs bleiben unproblematisch;
  ein Fehler beim Rechteschutz bricht die Verarbeitung ab.
- Geschützte Logbuch-Container verwenden die native Einstellungsverwaltung mit
  korrekter Modulkennung. Das verhindert einen Fehler beim Kommentarzugriff
  im Entwicklungskern; die Einstellungstrennung wird auch auf 1.19.6 geprüft.
- Neue und erneut bearbeitete Einträge in privaten Spaces erhalten ebenfalls
  einen geschützten Logbuch-Container. Sie folgen dessen bisherigem Verhalten
  ausserhalb des normalen Space-Streams; die globale Logbuch-Ansicht bleibt
  für die eingestellten Leser zugänglich. Gäste erhalten keinen neuen Zugriff.

MAMP/HumHub 1.19.6, PHP 8.3.30: vollständige technische Suite mit 145 Tests,
7 840 Assertions und einem bestehenden versionsabhängigen Skip erfolgreich.
Mitglieder, Nichtmitglieder, Gäste, direkte Detail-/Kommentar-/Downloadaktionen,
Dateierhalt, Wiederholung und Fehlerabbruch sind abgedeckt. Die konkrete
Job-Logik des offenen HumHub-PR #9041 wurde zusätzlich verglichen. Dies ist
keine pauschale Zusage für ein noch nicht veröffentlichtes HumHub 1.19.7.

**HumHub ab 1.19.0, PHP ab 8.2. Keine neue Datenbankmigration.** Vorhandene
Leserechts-Einstellungen bleiben erhalten. Keine zusätzliche Einrichtung nötig.
Die Infotafel-Bildkorrektur aus 1.0.40 bleibt enthalten.

[Update-Anleitung](UPDATE-1.0.41.md) · [HumHub PR #9041](https://github.com/humhub/humhub/pull/9041)
