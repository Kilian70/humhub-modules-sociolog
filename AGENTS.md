# Logbuch – Projektanweisungen

## Modulspezifischer Versionsumfang

Nutzerfestlegung vom 27.12.2026: nur noch HumHub ab 1.19 testen und pflegen; 1.18 ist nicht mehr im Einsatz und kein Prüfziel. Aktueller konkreter MAMP-Prüfstand ist 1.19.6. Bestehende 1.18-Installationen, Daten und Modulstände unverändert erhalten; keine weiteren 1.18-Läufe oder Anpassungen allein dafür. Veröffentlichung 1.0.40 deklariert entsprechend HumHub ab 1.19.0. Die aktuelle Installation und der Erfolg von Funktionstests sind jeweils zu ermitteln.

<!-- humhub-ai:begin -->
Vor jeder Codeänderung: docs/ai/AKTUALISIERUNG.md lesen.
Aktuellen zentralen Regelstand vergleichen und offene Änderungen für dieses Modul
bewerten. Lokale Projektregeln erhalten, Konflikte ausdrücklich auflösen.
Prüfmodus und beauftragten Umfang beachten; fehlende Tests bleiben offen.

# HumHub-Modul – KI-Projektanweisungen

Aktive Pflege ab HumHub 1.19, aktueller Prüfstand 1.19.6. Keine weitere
1.18-Pflege oder Kompatibilitätsprüfung; bestehende Installationen/Daten erhalten.
Künftige Release-Linien nur nach konkreter Quellen- und Funktionsprüfung zusagen.

Lies vor der Entwicklung und bei jeder Modulprüfung die offizielle Anleitung
https://github.com/humhub/humhub/blob/develop/docs/develop/module-development.md
und gleiche sie mit dem jeweiligen Zielkern ab. Dokumentiere Datum, Ref und Abweichungen.

Lies zuerst `docs/ai/REGELN.md`, `docs/ai/PROJEKT.md` und `.humhub-ai.json`.
Lies auch `docs/ai/AKTUALISIERUNG.md`: Vor jeder Codeänderung den aktuellen
zentralen Regelstand und neue Änderungskennungen vergleichen. Nutze
`python3 tools/humhub-ai/updates.py --root . --framework /pfad/zu/humhub-ai-dev`.
Fehlender zentraler Zugriff bleibt eine offene Prüfung. Lokale Ergänzungen bei
Regelupdates erhalten; neue Hinweise mit dem Modulcode abgleichen. Bestätigte
Korrekturen nur im beauftragten Umfang umsetzen, inkompatible Änderungen separat.
Regelübernahme und bestandene Modultests getrennt dokumentieren.
Vor jeder Codeänderung: relevante vorhandene Dateien, Tests und die zum
Ziel-Commit passende HumHub-Dokumentation und Kernklassen prüfen.
Vor der ersten Codeänderung je Auftrag den kurzen Quellen- und Verständnisnachweis
aus `docs/ai/REGELN.md` im Chat liefern: Auftrag/Zielstände, tatsächlich gelesene
Quellen mit Ref/Datum und ihrer Bedeutung, verstandener Ablauf/geplante Änderung,
Risiken/Tests und offene Punkte (höchstens fünf Stichpunkte). Bei wesentlicher
Änderung von Umfang oder Zielversion vorher ergänzen. Fehlende notwendige Grundlagen
vor abhängigen Codeänderungen klären. Danach im beauftragten Umfang weiterarbeiten;
keine zusätzliche Freigabe allein für diesen Nachweis verlangen. Bei „Nur prüfen“
den Nachweis vor dem abschliessenden Befund liefern und keine Moduldateien ändern.
Keine APIs oder Testergebnisse erfinden; Quellenlücken offen benennen.
Bestehende HumHub-Klassen verwenden, wenn sie in der Zielversion geeignet sind.
Berechtigungen am Server, Containerzugriff, CSRF, Validierung, Escaping und
Migrationen kontrollieren. Details stehen in `docs/ai/REGELN.md`.
Freiwillige Migrationsempfehlung in `docs/ai/PRUEFUNG.md` beachten: historische
Klassennamen als feste Datenwerte vor automatischer Umwandlung schützen;
ausführbare Referenzen getrennt prüfen und veröffentlichte Migrationen nicht
rückwirkend allein für diese Verbesserung umschreiben.
Admin-, normale Web- und Container-Controller sowie Daten-/Content-/Formmodelle
nach ihrem Zweck unterscheiden. Effektive Berechtigungen und direkte geschützte
Requests als Gast und Mitglied testen. Webhook-/CSRF-Ausnahmen begründen und
ihre eigene Authentifizierung prüfen. Hinweise aus check.py fachlich bearbeiten;
weder ein Klassenwechsel noch ein grüner Basischeck ist ein Sicherheitsnachweis.
Moduloberflächen nach WCAG 2.2 A und AA und der Barrierefreiheitscheckliste in
`docs/ai/PRUEFUNG.md` entwickeln und prüfen. Tastatur/Fokus, zugängliche Namen,
Formulare/Dialoge, Kontrast/Zoom und dynamische Zustände beachten. Automatische,
Tastatur- und tatsächliche Screenreader-Tests getrennt belegen; fehlende Tests
offenlassen. check.py führt keine Barrierefreiheitsprüfung der Oberfläche aus.

Lokale Integrationstests: Lies `docs/ai/TESTUMGEBUNG.txt` und nutze die vorhandene gemeinsame MAMP-/Codeception-/Selenium-Umgebung des aktuellen Rechners. Zugangsdaten bleiben lokal; Testdaten und manuelle Instanzen getrennt halten.

Basisprüfung: `python3 tools/humhub-ai/check.py --root .`
Zusätzlich projektspezifische Tests aus `docs/ai/PROJEKT.md` ausführen.
`docs/ai/REVIEW.md` pro Änderung mit Belegen und Testanleitung aktualisieren.
Eine grüne Basisprüfung bestätigt keine HumHub-Kompatibilität oder Sicherheit.

Keine automatischen Commits, Pushes, Merges, Releases oder Deployments.
Ergebnis zur Prüfung vorlegen; ausdrückliche Freigabe für den jeweiligen Schritt abwarten.

Bei Entwicklung und Prüfung docs/ai/MARKETPLACE.md anwenden. Für ZIPs
tools/humhub-ai/package.py verwenden. Privat ist Standard. Marketplace-Prüfung
nur auf ausdrücklichen Wunsch.

Vor Entwicklung und Review docs/ai/DATENSCHUTZ.md lesen und DP-01 bis DP-13 belegen.

HH-API-001 gemäss docs/ai/PRUEFUNG.md je Zielcommit ausführen und offene Hinweise dokumentieren.

# HumHub-Modul

Lies AGENTS.md und alle dort genannten Dateien vor der Arbeit.
Diese Anweisungen gelten auch für Claude. Vorhandene HumHub-Konventionen und
projektbezogene Versionsgrenzen beachten.
Vor Codeänderungen zusätzlich docs/ai/AKTUALISIERUNG.md anwenden: aktuelle zentrale
Vorgaben vergleichen, offene Kennungen bewerten und Testbelege getrennt führen.

HH-API-001 gemäss docs/ai/PRUEFUNG.md je Zielcommit ausführen und offene Hinweise dokumentieren.

<!-- humhub-ai:end -->
