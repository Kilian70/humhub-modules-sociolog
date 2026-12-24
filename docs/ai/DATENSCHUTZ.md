# Datenschutz und Personendaten

Diese internen Prüfpunkte gelten für private und öffentliche Module. Prüfe sie
vor der Entwicklung, bei geänderten Datenflüssen, vor Freigaben und im Wochenreview.
Zuerst Betreiber, Zweck, betroffene Personen und Zuständigkeiten klären. Schweizer
DSG, kantonales Recht und EU-DSGVO je Einsatz gesondert abklären lassen. Dokumentiere
offene Entscheidungen zu Rechtsgrundlage, Information, Fristen und gegebenenfalls
Folgenabschätzung. Diese Liste ist keine rechtliche Freigabe.

## Prüfpunkte

| ID | Thema | Was zu prüfen und zu belegen ist |
|---|---|---|
| DP-01 | Zweck und Datenminimierung | Pro Feld und abgeleiteter Information Zweck, Quelle, Erforderlichkeit und Empfänger benennen. Optionale Felder leer testen. Freitext und Doppelablagen begründen. |
| DP-02 | Zugriffsrechte | Lesen, Schreiben, Suche, Stream, Download und Export serverseitig je Objekt prüfen. Mit Eigentümer, Fremdkonto, Gast und zuständiger Rolle testen. Nach Rechteentzug alte Links wiederholen. |
| DP-03 | Sensible Daten | Verfügbarkeit, Abwesenheitsgrund und Notiz getrennt schützen. Prüfen, ob «abwesend» genügt. Nur für die Aufgabe erforderliche Details anzeigen. Auch Rückschlüsse über Farben und Symbole prüfen. |
| DP-04 | Kontolöschung und Anonymisierung | Austritt, Sperre, weiche und endgültige Löschung sowie Moduldeaktivierung getrennt untersuchen. IDs, Namen, Texte, Anhänge, Archive, Indizes und Versionen nachverfolgen. Archivkonto oder gelöster Fremdschlüssel allein belegt keine Anonymisierung. |
| DP-05 | Aufbewahrung | Je Datenart Frist, Fristbeginn, Begründung, Verantwortliche, Ausnahmen, Sicherungen und Wiederherstellung festhalten. Fehlende Entscheidungen offenlassen. Keine pauschale Löschautomatik. |
| DP-06 | Auskunft und Berichtigung | Mit Testidentität verknüpfte Daten auffinden, Auskunft und Korrektur nachvollziehen. Export auf Vollständigkeit, Empfänger und Daten Dritter prüfen. Verfahren für Löschanfragen dokumentieren. |
| DP-07 | Externe Dienste | Empfänger, ausgehende Felder, Zweck, Standort, Dienstleister und Abschaltmöglichkeit dokumentieren. Browser- und Serveranfragen einschliesslich CDN und Telemetrie prüfen. |
| DP-08 | Protokolle | Mit künstlichem Fehler Logs, Debugausgaben, Warteschlange und Auditverlauf auf unnötige Inhalte prüfen. Zugriff, Maskierung und Frist belegen. |
| DP-09 | Benachrichtigungen | E-Mail, Digest, Push-Vorschau, Kalender und Abolinks mit zwei Konten prüfen. Empfänger auch nach Rechteentzug und bei verzögertem Versand prüfen. |
| DP-10 | Voreinstellungen | Frische Installation und neue Benutzer ohne eigene Konfiguration prüfen. Sichtbarkeit, Freigaben, optionale Erfassung und externe Übermittlung auf das Erforderliche begrenzen. |
| DP-11 | Dateien | Original, Vorschaubild, ältere Version, temporären Export und Cache prüfen. Direktlink nach Rechteentzug und Entfernung mit Testdateien kontrollieren. |
| DP-12 | Tests und KI | Nur synthetische Daten verwenden. Keine echten Personalangaben, Zugangsdaten, Produktionsauszüge, unbereinigten Screenshots oder Logs in KI-Anfragen, Git, CI und Berichte übernehmen. |
| DP-13 | Nachvollziehbarkeit | Datenfluss, Zuständigkeit, Betreiberentscheidungen, Teststand, offene Punkte und nächste Prüfung dokumentieren. Nach Schema-, Rollen- oder Dienstwechsel aktualisieren. |

## Nachweis je Modul

Im Projektblatt die Datenarten beschreiben. Im Review je ID Modul-Commit,
Zielversion, Fundstelle, Rolle, Soll und Ist sowie Testbeleg angeben.
Bei Leseprüfungen extern berichten. Status je Punkt **belegt**, **offen**,
**Abweichung** oder **nicht zutreffend** mit Begründung. Codebefund,
Laufzeittest und Betreiberentscheidung auseinanderhalten. Für automatische
Katalogentscheidungen die Statuswerte aus AKTUALISIERUNG.md verwenden.
Offene Teilprüfungen nicht als abgeschlossen melden.

Nur isolierte, entbehrliche Testdaten für Löschtests einsetzen. Weder Fristen
noch produktive Löschungen aus einer Prüfvorgabe ableiten. Bei fehlender
Installation konkret beschreiben, welcher Versuch noch aussteht.

## Orientierung für Betreiber

- [Schweizer DSG](https://www.fedlex.admin.ch/eli/cc/2022/491/de), insbesondere Art. 6–8, 19, 22 und 25
- [EDÖB zu Datenschutzfragen](https://www.edoeb.admin.ch/de/faq-datenschutz)
- [EU-DSGVO](https://eur-lex.europa.eu/eli/reg/2016/679/oj/deu), insbesondere Art. 3, 5, 9, 12–22, 25, 32 und 35
