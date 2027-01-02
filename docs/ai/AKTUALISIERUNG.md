# HumHub-Änderungen bis ins Modul verfolgen

Der Ablauf verbindet Quellenbeobachtung, zentrale Vorgaben, Regelkopien und
modulbezogene Testbelege. Er verändert keine produktive Installation und führt
keine automatischen Codekorrekturen, Commits, Pushes oder Veröffentlichungen aus.
Ein Quellenhinweis ist zunächst ein Prüfauftrag, kein bestätigter Modulfehler.

## 1. Quellenänderungen erkennen

`tools/monitor.py` liest ausschliesslich öffentliche Metadaten des offiziellen
Repositories `humhub/humhub`: Release-Einträge, öffentliche Security Advisories
sowie die vollständigen Kern-Commits von `master`, `develop` und `next`.
Zusätzlich vergleicht der Monitor den Datei-Blob von
`docs/develop/module-development.md` am ermittelten `develop`-Commit.
Ein fehlender oder ungültiger Abruf stoppt den Lauf. Bei geändertem Inhalt
vor `--accept` die Anleitung lesen, Regeln, Prüfer und Vorlage abgleichen und
den Quellenstand sowie die Prüfschritte von `HH-MODULE-GUIDE-001` aktualisieren.
Die wöchentliche Modulprüfung bewertet die Kennung auch ohne neue Kernänderung.

Alle Seiten der Listen werden gelesen, auch Änderungen und entfernte Einträge
erkannt. Der Bericht verlinkt die Kernvergleiche und Changelogs. Er bewertet
keine API-Kompatibilität und ersetzt keine Lektüre der Dokumentation.

```sh
python3 tools/monitor.py
```

Der Workflow `HumHub-Änderungen erkennen` läuft täglich ungefähr um 05:23 UTC
und manuell über Actions. GitHub kann geplante Läufe verzögern; sie laufen erst,
wenn die Workflow-Datei auf der Standardbranch liegt und Actions aktiviert ist.
Der geplante Workflow verwendet `--report-only`: Neue Hinweise stehen im Bericht
und erzeugen keinen fehlgeschlagenen Lauf. Der normale CLI-Aufruf ohne dieses
Flag endet bei neuen Hinweisen weiterhin mit Code 2; technische Fehler ergeben
in beiden Modi Code 1. Bericht und gelesener Quellenstand stehen in der Laufübersicht
und für 30 Tage als Artefakt bereit. Benachrichtigungen hängen von den eigenen
GitHub-Einstellungen ab. Es werden keine Issues, Nachrichten oder PRs versendet.

Die Baseline wird bei geplanten Läufen **nicht** automatisch weitergeschoben.
Nach Sichtung neue Hinweise im Katalog festhalten oder ihren Ausschluss begründen;
erst danach den Quellenstand lokal fortschreiben und die Änderung prüfen lassen:

```sh
python3 tools/monitor.py --accept
```

Das akzeptiert nur den gelesenen Quellenstand, keine Modulkompatibilität.
Der initiale Stand vom 07.12.2026 enthält Release-, Branch- und Advisory-Metadaten.
Die 16 bereits vorhandenen Advisories sind als Erstbestand erfasst; der offene
Katalogpunkt HH-SECURITY-BASELINE verlangt ihre Bewertung pro unterstützter
Version. Das ist keine Behauptung neuer Sicherheitslücken. API-Ausfälle liefern keinen
grünen Bericht. Quellen ausserhalb dieser GitHub-Endpunkte, etwa eigenständige
Dokumentations-Websites und unveröffentlichte Sicherheitsmeldungen, werden nicht
automatisch beobachtet. Die bestehende tägliche ChatGPT-Prüfung bleibt unverändert.

## 2. Hinweise in konkrete Vorgaben übersetzen

`changes/catalog.json` ist der versionierte Änderungskatalog. Jeder Eintrag hat
eine dauerhafte Kennung, Titel, Einstufung, Quelle und Quellen-Ref sowie Listen
für Zielversionen, genutzte Funktionen und konkrete Prüfschritte.

- `confirmed`: belegte Änderung im bezeichneten offiziellen Stand. Ob ein
  konkretes Modul betroffen ist, muss trotzdem geprüft werden.
- `development`: Entwicklungsstand; keine Zusage eines veröffentlichten Releases.
- `framework`: gemeinsame Arbeits- oder Testvorgabe, kein neuer HumHub-Fehler.

Der Startkatalog macht bestehende Vorgaben zu 1.19.5, PHP 8.5 und der
1.20-Vorbereitung erstmals verfolgbar. Er behauptet keine neuen Modulbefunde.
Neue Hinweise nach Lektüre der offiziellen Fundstellen ergänzen. Die Prüfschritte
müssen anhand des jeweiligen Moduls konkretisiert werden; keine pauschalen
Umbenennungen oder Vue-Umbauten aus einem Metadatenvergleich ableiten.

## 3. Bestehende Module erfassen

`modules/registry.json` enthält die über GitHub erfassten Modul-Repositories
samt Modul-ID und beobachteter `module.json`-Version. Der letzte vollständige
Abgleich vom 02.01.2027 umfasst 22 Repositories und 19 Module. Je Modul stehen
`observed_on`, `default_branch`, `observed_commit` und `source_url` für Datum,
Standardbranch, vollständigen Quell-Commit und Commit-Permalink auf `module.json`.
`supported_humhub` übernimmt die deklarierte `humhub`-Sektion einschliesslich
Versionsgrenzen und Modulabhängigkeiten. Alte 1.18-Deklarationen sind Quellenwerte,
keine erneute Pflegezusage. Mindest- und Höchstversion nicht pauschal erweitern.
Das ist weder die installierte Version noch ein Testnachweis. Die Felder
`features` (beispielsweise `notifications`, `files`, `auth`, `activities`, `vue`)
sind zunächst `null`: noch nicht im Modulcode geprüft.

Merkmale helfen bei der Zuordnung, filtern aber keine Vorgabe automatisch weg.
Auch bei vermeintlich fehlenden Funktionen braucht «nicht betroffen» eine
Begründung. Neue Module über ihren tatsächlich gelesenen Repository-Pfad ergänzen.
Ein Repository ohne `module.json` wird nicht allein aufgrund seines Namens als
installierbares Modul eingetragen. Lokale Pfade, Zugangsdaten und Tokens gehören
nicht ins zentrale Verzeichnis.

Die bestehende ChatGPT-Wochenprüfung führt künftig den
[automatischen Registry-Abgleich HH-REGISTRY-001](https://github.com/Kilian70/humhub-ai-dev/blob/main/docs/WOCHENPRUEFUNG-MODULVERZEICHNIS.md)
aus. Sie erkennt neue Module und geänderte Metadaten unabhängig von neuen
HumHub-Releases und bereitet JSON/Diff zur separaten Freigabe vor. GitHub bleibt
lesend; fehlender Zugriff führt nicht zum Entfernen bisheriger Einträge.
Manuelle Zusatzfelder und fachliche Prüfstände bleiben erhalten. Die gemeinsame
Befundhistorie dient dem Abgleich, damit bekannte ausstehende Vorschläge nicht
erneut gemeldet werden.
Reine Prüfzeitpunkt-/Commitwechsel ohne Metadatenänderung werden still protokolliert.
Der GitHub-Quellenmonitor aktualisiert die Registry weiterhin nicht selbst.

```sh
python3 tools/updates.py --validate-central --root .
```

## 4. Zentrale Regeln ins bestehende Modul übernehmen

Aktuelle zentrale Arbeitskopie aus GitHub holen und deren Commit prüfen.
`sync.py` zeigt standardmässig nur die geplanten Änderungen:

```sh
python3 tools/sync.py /pfad/zum/modul
python3 tools/sync.py /pfad/zum/modul --apply
```

Ohne expliziten Quellen-Ref verlangt das Werkzeug eine saubere zentrale
Git-Arbeitskopie. Bei einem über die GitHub-Verbindung am bekannten Commit
geladenen Snapshot kann `--source-commit VOLLSTAENDIGER_COMMIT` angegeben werden.
Das wird als manuell angegebene Herkunft vermerkt und nicht online verifiziert.
Zusätzlich werden die tatsächlich übernommenen Inhalte gehasht; ein Commit-Label
allein beweist weder gelesene Quellen noch geprüfte Module.

Das Werkzeug übernimmt gemeinsame Regeln, Katalog, Prüfskript und Update-Workflow.
Es ergänzt in `AGENTS.md` und `CLAUDE.md` einen markierten Arbeitsbeginn; Text
ausserhalb dieses Blocks bleibt erhalten. Projektkonfiguration, Versionsziele,
PHP-Matrix, `PROJEKT.md`, `REVIEW.md` und Modulcode bleiben projektspezifisch.
Nur die neue Herkunftsangabe `framework` wird in `.humhub-ai.json` ergänzt.
Fehlt diese Datei, wird eine noch auszufüllende Konfiguration mit Modul-ID angelegt.

Beim ersten Abgleich kennt das Werkzeug die Herkunft vorhandener abweichender
Regeldateien nicht. Es zeigt einen Diff und bricht vor der ersten Schreibaktion
ab. Später geänderte lokale Dateien werden ebenfalls geschützt. Vergleiche
und führe die konkrete Datei manuell zusammen. Danach darfst du nur für diese
Datei die bewusste Entscheidung angeben, beispielsweise:

```sh
python3 tools/sync.py /pfad/zum/modul --keep-local docs/ai/REGELN.md --apply
```

Das erhält die manuell zusammengeführte lokale Datei. Eine neue zentrale Änderung
an dieser Datei erfordert erneut eine Entscheidung. Kein pauschales `--force`.
Symlinks in Zielpfaden und blockierte Verzeichnisse werden vorab abgewiesen.
Wie bei normalen Dateiänderungen ist die Übernahme bei einem Betriebssystemfehler
nicht transaktional; einen lokalen Git-Diff vor und nach der Übernahme kontrollieren.

`.humhub-ai-sync.json` speichert Quell- und lokale Inhaltsprüfsummen;
`.humhub-ai.json.framework` den Quell-Commit und die Prüfsumme des Regelpakets.
Beide Dateien gehören zum Modul-Repository. Ihre Existenz ist kein Testnachweis.

## 5. Jede Vorgabe im Modul abschliessen

Vor jeder Codeänderung zuerst den aktuellen zentralen Stand vergleichen:

```sh
python3 tools/humhub-ai/updates.py --root . --framework /pfad/zu/humhub-ai-dev
```

Ohne `--framework` prüft das Skript nur die vorhandene Kopie und lokale
Bearbeitungsstände; es bestätigt dann keine Aktualität gegenüber GitHub.

`docs/ai/changes-status.json` wird nach der tatsächlichen Prüfung manuell gepflegt.
Das Skript gibt pro Vorgabe ihre aktuelle `revision` aus. Diese Revision ist ein
Hash des gesamten Eintrags: Auch ergänzte Prüfschritte öffnen eine alte Entscheidung
erneut. `module_digest` bindet die Entscheidung zusätzlich an den Modulcode:
Codeänderungen öffnen sie ebenfalls erneut. Git-Verzeichnis, Abhängigkeiten,
zentrale Regeldateien und Prüfberichte sind davon ausgenommen.
Beispielstruktur (Platzhalter ersetzen, keine Testergebnisse erfinden):

```json
{
  "schema_version": 1,
  "changes": {
    "HH-1195-REGRESSION": {
      "revision": "HASH_AUS_DER_PRUEFAUSGABE",
      "module_digest": "MODULHASH_AUS_DER_PRUEFAUSGABE",
      "status": "geprüft",
      "evidence": "docs/ai/REVIEW.md: konkrete Fundstellen, Modul-Commit und offene Tests"
    }
  }
}
```

| Status | Bedeutung | Prüfung abgeschlossen? |
|---|---|---|
| `offen` | Neue/geänderte Vorgabe oder fehlender Nachweis | Nein |
| `geprüft` | Modulcode untersucht; Umsetzung oder Funktionstest noch offen | Nein |
| `angepasst` | Änderung umgesetzt; Funktionstest noch offen | Nein |
| `getestet` | Tatsächlich ausgeführte passende Tests mit dokumentiertem Ergebnis | Ja, gemäss eingetragenem Beleg |
| `nicht betroffen` | Mit konkreter Modulstelle/Versionsbezug begründet | Ja, gemäss eingetragener Begründung |

Jeder Status ausser `offen` braucht `evidence`. Für «getestet» müssen im verlinkten
Review Modul-Commit, Kern-Commit, echte HumHub/PHP-Kombination, Datum, Testfälle und
Ergebnisse stehen. Auch «keine Codeanpassung nötig» erst nach den erforderlichen
Tests als getestet erfassen. Für reine Framework-Vorgaben genügen deren passende
Abgleich-/Prüfnachweise; sie bescheinigen keine HumHub-Runtime-Kompatibilität.
Der Prüfer kann menschliche Belege nicht inhaltlich verifizieren. Eine absichtlich
falsche Statusdatei verhindert er nicht. Er prüft weder Rollenrechte noch APIs.

Im Modus «Nur prüfen» den Vergleich lesend ausführen und Befunde in der Antwort
liefern; weder synchronisieren noch Statusdateien verändern. Bestätigte Korrekturen
nur innerhalb des erteilten Auftrags umsetzen. Inkompatible Anpassungen separat
vorbereiten; produktive Installation und zugesagten Support erhalten.

## GitHub-Prüfung in bestehenden Modulen aktivieren

Der übernommene Workflow `HumHub-Regelstand und offene Änderungen` liest den
aktuellen zentralen Stand bei Push/PR, täglich und manuell. Weil `humhub-ai-dev`
privat ist, braucht jedes Modul ein Actions-Secret **HUMHUB_AI_READ_TOKEN** mit
ausschliesslich lesendem Contents-Zugriff auf `Kilian70/humhub-ai-dev`.
Das übliche `GITHUB_TOKEN` des Moduls hat keinen automatischen Zugriff darauf.
Ein fehlendes Secret oder fehlender Quellenzugriff führt zu einem roten Lauf;
die Prüfung meldet dann keine Aktualität. Tokens weder in Dateien noch in Logs
kopieren. Bei externen Fork-PRs stehen Secrets normalerweise nicht zur Verfügung;
den Workflow deshalb nicht auf `pull_request_target` mit fremdem Code umstellen.

Den Job `updates` als erforderliche Prüfung in der Branch-Regel aufnehmen.
Er bestätigt im automatischen Berichtsmodus den ausgeführten Quellen- und
Formatvergleich, keinen Abschluss offener Modulaufgaben. Offene Aufgaben bleiben
mit Kennungen in der Laufübersicht sichtbar; ihre Statusdatei wird nicht verändert.
Für eine Freigabe den Workflow manuell mit `require_complete=true` starten oder
den normalen CLI-Aufruf ohne `--report-only` verwenden: offene Punkte ergeben
weiterhin Exit 2. Fehlende Tokens, ungültige Konfigurationen, Syntaxfehler im
Prüfskript und gescheiterte Quellenabrufe bleiben auch im Berichtsmodus Fehler.
Push-Läufe sind auf main und release/** beschränkt; Arbeitsbranches laufen über
das PR-Ereignis. Dadurch entstehen keine doppelten Push-/PR-Berichte derselben
Änderung an einer Arbeitsbranch. Bestehende Fehlermails werden nicht zurückgerufen.
Workflow-Datei und Statusprüfung allein schützen die Branch noch nicht.
Bestehende Syntax- und Funktionstests weiterlaufen lassen.
Der zentrale Monitor verändert keine Secrets und aktiviert keine fremden Workflows.

## Auftrag für die tägliche Quellenprüfung

```text
Prüfe offizielle HumHub-Quellen und vergleiche den gespeicherten Quellenstand
in Kilian70/humhub-ai-dev. Ordne neue relevante Hinweise mit belegter Quelle,
Kern-Commit, Zielversion und konkreten Prüfschritten dem Änderungskatalog zu.
Nutze modules/registry.json für die Modulaufträge. Trenne bestätigte Änderungen
von Entwicklungsständen. Ein Hinweis schliesst keine Modulprüfung ab.
Bereite Änderungen im beauftragten Umfang zur Prüfung vor; keine automatische
Veröffentlichung oder Änderungen an produktiven Installationen.
```

Dieser kopierbare Auftrag ändert die bestehende Automation nicht automatisch.

Die tägliche Quellenprüfung bewertet die Community-Links in MARKETPLACE.md nur auf technische Auswirkungen für eigene Module. Der GitHub-Monitor erfasst das Wiki nicht. Bei Änderungen IDs, Einstufung, Prüfer, Tests und Katalog abgleichen.

DP-01 bis DP-13 einzeln über den Katalog verfolgen. DATENSCHUTZ.md wird
mit dem geschützten Regelpaket verteilt. Der interne Bestandsbericht bleibt
zentral. Die Wochenprüfung liest den aktuellen Modulcode. Der Quellenmonitor
überwacht keine Rechtsänderungen. Fehlende Tests bleiben offen.

### API-Abgleich bei Versionswechsel

Bei Übernahme von HH-API-001 die Vorschau von sync.py für api_check.py,
check.py und den Workflow humhub-ai.yml kontrollieren. Lokale Änderungen
vor der Übernahme abstimmen. Der Quellenmonitor erinnert bei geänderten
Branches und Releases an die Wiederholung. Der API-Job verwendet die in
.humhub-ai.json festgelegten Zielcommits. Details stehen in PRUEFUNG.md.
