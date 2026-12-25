# Logbuch 1.0.38 – Änderungen

25.12.2026 · Keine neue Datenbankmigration.

## Infotafel-Bilder bei Benutzerlöschung erhalten

Der vorhandene Archivschutz berücksichtigt jetzt auch die Bilder der Infotafel
und deren ältere Dateiversionen. Das gilt bei aktiver Infotafel, Kachelansicht
und ausgeblendeter Informationsseite. Dateizuordnung, Inhalt und Zugriffsrechte
bleiben erhalten. Fremde Dateien werden nicht ins Archiv übernommen.

Der Schutz muss unter **Archiv** aktiviert und ein dauerhaftes, aktives
Archiv-Benutzerkonto ausgewählt sein. Nur verlinkte Dokumente an anderen
Speicherorten sind nicht Teil dieser Funktion. Die Zuordnung zum Archivkonto
anonymisiert keine personenbezogenen Angaben im Text.

## Betrieb und Prüfungen

- Archivhinweise in Deutsch und Englisch korrigiert; ausgeschalteten Schutz
  verständlich erklärt.
- Neue [Betriebs- und Kurzanleitung](docs/BETRIEB.md) für Einrichtung,
  Grundsatzentscheide, Überprüfung, Ersetzen und laufenden Betrieb.
- Zusätzliches festes GitHub-Prüfziel HumHub 1.19.6 mit PHP 8.2–8.5.
- Versionsabhängigen modernen Benachrichtigungs-Testloader erst nach der
  bestehenden Fähigkeitsprüfung auflösen; fachliche Prüfungen bleiben erhalten.
- Git-Releasearchive schliessen Entwicklungs-, Test- und KI-Dateien aus.

## Tests

MAMP mit HumHub 1.19.6 und PHP 8.3.30: 119 Modultests / 6’530 Assertions,
ein versionsbedingt übersprungener Test, keine Fehler. Vier neue Löschtests
prüfen Original und Dateiversionen, Bildautor ohne weiteren Beschluss,
fehlendes Archivkonto, weiche/vollständige Löschung und fremde Dateien.
Zusätzlich echter Browsertest für Upload, Speichern und Layoutwechsel:
1 Test / 19 Assertions bestanden. GitHub-Läufe des Release-Stands sind auf
der Release-Seite verlinkt.

## Bekannte Paketabweichung

Eine vollständige `migrations/uninstall.php` fehlt weiterhin (MG-STRUCT-04).
HumHub würde diese bereits beim Deaktivieren ausführen. Dieses Update ergänzt
keine neue Tabellenlöschung. Der vollständige interne Paketcheck bleibt daher
an diesem Punkt nicht bestanden; dies ist keine Marketplace-Freigabe.
Vor Deaktivierung oder Entfernung vollständig sichern.

[Update-Anleitung](UPDATE-1.0.38.md)
