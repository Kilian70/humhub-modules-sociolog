# Logbuch: Space nachträglich privat stellen – 01.01.2027

## Ergänzung der Veröffentlichungsprüfung 1.0.41

Die neue Develop-Kommentarprüfung deckte zusätzlich einen schon vorhandenen
Fehler in ReadScope::getSettings auf: fehlende Modulkennung. Auf HumHubs
native `module->settings->contentContainer($this)`-Anbindung umgestellt.
Ein gezielter Test reproduzierte den Fehler auch mit 1.19.6 und prüft nach der
Korrektur Modulkennung sowie getrennte Einstellungen zweier Einträge.
Abschliessende MAMP-Gesamtsuite mit beiden Korrekturen: **145 Tests / 7840
Assertions, ein bestehender Skip**, erfolgreich. Die 144 Tests weiter unten
bezeichnen den vorherigen Prüfstand. Veröffentlichung nun ausdrücklich
beauftragt; frühere Aussagen «kein Commit/Release» beziehen sich auf den
abgeschlossenen ursprünglichen Prüfauftrag. Quellen und Verlauf in REVIEW.md.

## Ergebnis und Einordnung

Der Verdacht ist in der gemeinsamen MAMP-Umgebung bestätigt. Modulbasis ist
GitHub-main `0a7b41099115e4d889a4ef8c123a4f7c2eb47c37`, Version 1.0.40.
Bei Lesemodus «alle angemeldeten Benutzer» liegt ein Eintrag aus einem nur für
angemeldete Benutzer sichtbaren Space bisher als öffentlicher HumHub-Inhalt in
diesem Space. Das Logbuch setzt seine Rechte beim Content-Speichern nach.

- HumHub 1.19.6: Der bisherige Job lässt die Logbuch-Rechte bestehen, schreibt
  aber `content.updated_at` und `stream_sort_date` neu. Dieser Datumsfehler
  stammt aus dem Core-Ablauf.
- PR #9041: Der direkte Sichtbarkeitswechsel vermeidet diese Speicherereignisse.
  Damit wird der Logbuch-Inhalt privat, ohne dass Sociolog seine eigene
  Lesepolitik erneut anwenden kann. Der berechtigte Nicht-Space-Mitglied
  `User2` verliert im reproduzierten Test den Zugriff. Das ist ein
  Anpassungsbedarf der Modul-Anbindung, kein Beleg für falsche native
  Space-Mitgliedschaftsrechte im Core.
- Die Modi «Space-Mitglieder» und «ausgewählte Personen» verwenden bereits
  unabhängige Logbuch-Container und bestehen den Ablauf schon vor der Korrektur.

## Lokale Anpassung

`config.php` registriert einen zusätzlichen nativen Queue-BEFORE_EXEC-Handler.
`Events::onSpaceVisibilityJobExecute()` reagiert ausschliesslich auf einen nicht
bereits behandelten `ChangeContentVisibilityJob` mit Zielsichtbarkeit privat.
`ReadAccess::protectBeforeSpacePrivacyJob()` verschiebt nur die noch im
betroffenen Container liegenden Sociolog-Einträge transaktional in die bereits
vorhandenen privaten `ReadScope`-Container. Die bisherige Space-Zuordnung bleibt
in `original_container_id` erhalten. Fremde Inhaltstypen und andere Spaces werden
nicht verändert; deren Verarbeitung bleibt vollständig beim Core-Job.

Gespeichert werden nur Container, Sichtbarkeit und Hidden-Status mit
`updateAttributes()`. Keine neuen Bearbeitungs-/Sortierdaten und kein
unberechtigter Autorwechsel. Native Aktivitäts- und Suchaktualisierung folgen
wie im Core. Bei einem Fehler wird zurückgerollt und der Job abgebrochen;
ein fehlgeschlagener Rechteschutz wird nicht stillschweigend übergangen.

Neue oder erneut bearbeitete Einträge in privaten Spaces verwenden ebenfalls
den unabhängigen Logbuch-Container. Damit bleiben sie auch bei verzögerten oder
wiederholten Jobs geschützt. Der normale Space-Stream wird nicht zur Umgehung
privater Space-Rechte geöffnet: diese Einträge folgen dem vorhandenen
Logbuch-Container-Verhalten (`hidden=1`); die globale Logbuch-Ansicht bleibt
für die eingestellten Leser zugänglich.

Keine neue Tabelle, Migration, UI, externe Datenübermittlung oder
Versionsanhebung. Modulversion weiterhin 1.0.40, unveröffentlichte lokale
Änderung. Kein Commit, Push, PR oder Release dieses Auftrags.

## Quellen und Regeln

Gelesen/verglichen am 01.01.2027:

- [HumHub 1.19.6](https://github.com/humhub/humhub/tree/52e49dbab8b0bffd2c32f33b68967f446381e1ee):
  CLAUDE.md, relevante 1.19-Migrationskapitel; Space/SecurityController,
  ChangeContentVisibilityJob, Content/ContentSearchService/ActivityManager,
  CommentController/Comment und DownloadAction; Queue ActiveJob und
  Yii Queue/Sync-Queue. Die drei installierten Core-Dateien Space.php,
  Content.php und ChangeContentVisibilityJob.php sind bytegleich zum offiziellen
  Release-Commit. Der MAMP-Core wurde nicht verändert.
- [PR #9041](https://github.com/humhub/humhub/pull/9041), weiterhin offen;
  geprüfter Job-Stand `aa8aef9e6eb93dd97b607027f5376c6a5dd399e1`.
  Der Run-Methodenkörper liegt mit Herkunft/Lizenz in einem Test-Subclass
  `ProposedChangeContentVisibilityJob`, nur für die Vergleichsprüfung.
  Dies ist kein installierter oder vollständig getesteter 1.19.7-Core.
- [Aktuelle Modulanleitung](https://github.com/humhub/humhub/blob/6ab09a979fb62e456d3b55cafda3aa5a75782488/docs/develop/module-development.md):
  globale Module, statische Eventregistrierung, native Container-/Dateirechte;
  mit den tatsächlich vorhandenen 1.19.6-Schnittstellen abgeglichen.
- Offizielles `humhub/example-basic`, module.json/config.php auf master:
  statische Events, deklarierter Bereich 1.18 bis 1.19; keine Aussage zur
  Unterstützung von 1.18 durch das Logbuch abgeleitet.
- Zentrale Regeln `Kilian70/humhub-ai-dev`, Commit
  `099abf7e79d8014b513b8a2ce85c96e92a889775`; updates.py mit aktuellem Framework
  ausgeführt. 27 allgemeine offene Katalogpunkte bleiben offen. Keine pauschale
  Regel- oder Sicherheitsfreigabe aus diesem gezielten Auftrag.
- Der Quellen-/Verständnisnachweis wurde vor der ersten Test-/Codeänderung im
  Chat gegeben. Keine Delegation, keine zusätzliche Testinstallation.

## Tatsächliche MAMP-Prüfung

Gemeinsamer zentraler Runner, vorhandene HumHub-1.19-Testkopie, isolierte
`humhub_auto_119`, MySQL 8.0.44, PHP 8.3.30. Vor Übernahme der Anwendungskorrektur
zentrale Sicherung `backups/20270101-095005`; manuelle Daten unverändert. Nach Übernahme den Cache der manuellen
1.19-Instanz über `cache/flush-all` geleert, damit die neue Eventregistrierung
auch dort geladen wird.
Nur das installierte Sociolog-Modul bewusst aktualisiert. HumHub 1.18 nicht
getestet oder geändert. `prepare --version 1.19` nach Codeübernahme ausgeführt.

Vorherlauf mit unverändertem Anwendungscode: sechs Fälle, vier erfolgreich,
zwei erwartete Fehler (Datumsänderung beim bisherigen Job; Rechteverlust beim
vorgeschlagenen Job), 426 Assertions. Entwicklungsfehler beim Aufsetzen der
neuen Tests sind vor diesem dokumentierten Reproduktionslauf behoben worden.

Nachher:

- Neuer gezielter Test: **8 Tests / 953 Assertions erfolgreich**.
- Vollständige vorhandene Unit-Suite einschliesslich neuer Tests:
  **144 Tests / 7 828 Assertions, ein bestehender versionsabhängiger Skip**,
  keine Fehler. Der Skip betrifft die nur im neueren Core vorhandene
  Benachrichtigungs-Record-API.
- Beide Jobs wirklich durch die native Yii-Sync-Queue ausgeführt, ohne
  angemeldeten Benutzer im Worker. Die Queue verarbeitet auch andere native
  Beiträge weiterhin privat. Wiederholung und zurückgerollter Fehler geprüft.
- Je Modus: Autor, zusätzliches nicht schreibendes Space-Mitglied,
  Nicht-Space-Mitglied und Gast (auch bei eingeschaltetem Gastzugang).
  Detailaktion, native Content-ACL, Logbuch-Abfrage, Kommentaransicht,
  direkte DownloadAction für Eintrags- und Kommentaranhang geprüft.
- Originaltexte/Zuordnungen, Dateidatensätze und Bildbytes erhalten. Nach
  erneutem Bearbeiten bleiben die Leserechte korrekt; erst die echte Änderung
  erhält ein aktuelles Änderungsdatum. Neuer privater Eintrag und unbeteiligter
  anderer Space separat geprüft.
- Der vorhandene Löschtest ohne ReadScope verwendet nun einen
  REGISTERED_ONLY-Space, da private Spaces absichtlich einen Scope bekommen.
  Sein ursprünglicher Zweck (Löschen eines Eintrags ohne Scope) bleibt geprüft;
  privater Neuanlagefall ist zusätzlich separat abgedeckt.
- Metadaten, PHP-Syntax und Basisprüfung erfolgreich. HH-API-001 am offiziellen
  1.19.6-Commit: 162 PHP-Dateien, 44 Hinweise, keine METHOD/CONST/PARSE-Fehler.
  Vier zusätzliche Hinweise betreffen den durch class_exists abgeschirmten
  Develop-Kommentarcontroller im Test, der unter 1.19.6 fehlt. Bestehende
  dynamische Benachrichtigungsklassen, optionale Kalenderintegration und
  Test-Doubles bleiben wie zuvor als statische Hinweise nachvollziehbar.

Zentrale Befehle (im gemeinsamen Testordner):

```sh
python3 tools/codeception-lab.py status --version 1.19
python3 tools/codeception-lab.py prepare --version 1.19
python3 tools/codeception-lab.py run --version 1.19 --module sociolog --suite unit --test SpaceVisibilityReadAccessTest
python3 tools/codeception-lab.py run --version 1.19 --module sociolog --suite unit
```

Keine neue Oberfläche; kein zusätzlicher Selenium-, Tastatur- oder
Screenreader-Lauf. Die direkten Controller-/Downloadprüfungen laufen serverseitig
in der echten HumHub-Anwendung, nicht als Netzwerk-/Proxy-/HTTPS-CSP-Prüfung.
Keine Behauptung eines vollständigen 1.19.7-Laufzeittests. Nach Freigabe der
endgültigen Core-Korrektur den Fall am tatsächlichen Release erneut prüfen.
Stream-Paginierung aus PR #9040 ist nicht Gegenstand dieser Anpassung.

## Datenschutz im Änderungsumfang

| Punkte | Ergebnis / Grenze |
|---|---|
| DP-01, DP-03 | Keine neuen Nutzdatenfelder oder sensiblen Daten; nur vorhandene ACL-Zuordnung verwendet. |
| DP-02, DP-11 | Rollenabhängige Detail-, Kommentar- und Downloadrechte sowie Dateierhalt getestet. Kein zusätzlicher öffentlicher Zugriff. |
| DP-04 | Container-Löschfälle und bestehende Benutzerlöschschutzfälle in der Gesamtsuite erfolgreich; keine neue Löschfunktion. |
| DP-05, DP-06 | Keine Aufbewahrungs-, Auskunfts- oder Exportänderung; Betreiberfristen und Rechtsfragen bleiben ausserhalb dieses Auftrags. |
| DP-07 | Keine neue externe Anbindung. |
| DP-08 | Synthetischer Fehler bestätigt Abbruch/Rollback; keine echten Inhalte/Secrets in neue Meldungen oder Berichte aufgenommen. Allgemeine Logfristen nicht geprüft. |
| DP-09 | Kein neuer Benachrichtigungsversand beim Rechteabgleich; vorhandene Benachrichtigungstests Teil der Gesamtsuite, kein kompletter Mail-/Push-Audit. |
| DP-10 | Lesemodus-Voreinstellung unverändert; neue Einträge in privaten Spaces gezielt geprüft. |
| DP-12 | Ausschliesslich synthetische Konten, Kommentare und PNG-Dateien, getrennte automatische Datenbank. |
| DP-13 | Quellen, Versionen, Abweichungen und Tests hier dokumentiert; keine rechtliche oder umfassende Datenschutzfreigabe. |

## Kurze manuelle Nachprüfung vor Produktiveinsatz

1. Mit Testeintrag einen zuständigen Space privat stellen und die Warteschlange
   ausführen: Logbuch-Änderungsdatum bleibt bestehen, gewöhnlicher Space-Beitrag
   ist danach privat.
2. Als konfigurierter Leser ohne Space-Mitgliedschaft Eintrag, Kommentar und
   Anhänge öffnen; als Gast beziehungsweise nicht berechtigtes Konto dieselben
   Direktlinks prüfen: Zugriff muss verweigert bleiben.
3. Als zuständige Person eine echte Eintragsänderung speichern: Leserechte und
   Anhänge bleiben erhalten, das Änderungsdatum wird regulär aktualisiert.
