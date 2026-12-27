# Logbuch 1.0.40 – Änderungen

27.12.2026 · HumHub ab 1.19.0 · PHP ab 8.2 · Keine neue Datenbankmigration.

## Infotafel-Bilder dauerhaft zuordnen

Der ältere HumHub-Parser kann Dateiverweise mit eckigen Klammern im
Beschreibungstext übersehen. Besonders vor dem ersten Speichern kann ein
Upload deshalb ohne dauerhafte Zuordnung bleiben. Version 1.0.40 ergänzt
die Zuordnung über explizite `file-guid:`-Referenzen und HumHubs Dateiverwaltung.

Die Absicherung übernimmt nur eigene, noch unzugeordnete Uploads der
Systemadministration. Fremde, bereits anderweitig zugeordnete und separat
verwaltete Dateien bleiben geschützt. Bestehende Infotafel-Dateien werden beim
Bearbeiten nicht entfernt. Text und Bilddaten werden nicht umgeschrieben.

HumHubs reguläre Dateinamenprüfung bleibt aktiv: etwa `Plan [1].png` wird zu
`Plan _1_.png`. Umlaute und weitere zulässige Sonderzeichen bleiben erhalten.
Der ältere Core-Renderer kann Klammern im HTML-Alternativtext weglassen;
die geprüften gespeicherten Markdown-Beschreibungen bleiben erhalten.
Bereits gelöschte Uploads können nur aus einer Sicherung wiederhergestellt werden.

## Prüfungen und Versionsumfang

- Aktive Pflege und Prüfungen ab HumHub 1.19; Mindestversion entsprechend
  1.19.0. Bestehende 1.18-Installationen werden durch dieses Release nicht geändert.
- MAMP/HumHub 1.19.6, PHP 8.3.30: 136 technische Tests, 6875 Assertions,
  ein bestehender versionsabhängiger Skip; keine Fehler.
- Abschliessende gezielte Regression: 6 Tests/219 Assertions. Zwei echte
  Infotafel-Browsertests/75 Assertions für Uploads mit Sonderzeichen,
  Beschreibungsänderungen vor und nach dem Speichern und Layoutwechsel.
- Browser berücksichtigt auch den Bildbeschreibungsdialog in Develop.
- GitHub-Ergebnisse und Paket-Prüfsumme stehen auf der Release-Seite.

[Update-Anleitung](UPDATE-1.0.40.md) · [Betrieb](docs/BETRIEB.md)
