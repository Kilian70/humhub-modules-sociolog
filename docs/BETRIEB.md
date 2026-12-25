# Logbuch einrichten und nutzen

## Vor dem Einsatz

1. In den Moduleinstellungen festlegen, wer das Logbuch betreibt und wer lesen darf.
   Unter **Betrieb des Logbuches** die verantwortlichen Personen oder Gruppen eintragen.
2. Je Space einstellen, ob alle Space-Administrator:innen oder nur ausgewählte
   zuständige Personen Einträge erfassen dürfen. Globale Schreibrechte ergänzen
   diese Space-Zuständigkeit und sollten gezielt vergeben werden.
3. Für ein dauerhaftes Beschlussarchiv unter **Archiv** den Schutz aktivieren und
   ein dauerhaftes, aktives Archiv-Benutzerkonto auswählen. Die Einstellung ist
   standardmässig aus. Personenbezogene Angaben in Texten werden durch die
   Zuordnung zum Archivkonto nicht anonymisiert.
4. Für veröffentlichte Beschlüsse den Veröffentlichungsschutz und die
   eingeschränkte Pflege bei fälliger Überprüfung passend zum eigenen Ablauf
   einstellen. Überprüfungsdatum als Pflichtfeld und die erweiterten Statuswerte
   bei Bedarf einschalten. Rechte für Statusänderungen bewusst vergeben.
5. Den Empfängerkreis für Benachrichtigungen wählen. Voreinstellung sind alle
   aktiven Benutzer; die Leseberechtigung wird zusätzlich geprüft.
6. Mit einem zuständigen Konto und einem normalen Lesekonto Erstellen, Anzeigen,
   Überprüfung und die Verweigerung fremder Änderungen kontrollieren.

## Einen Grundsatzentscheid erfassen

1. Im Logbuch **Neuer Eintrag** öffnen.
2. Einen eindeutigen Titel, das zuständige Organ und den Beschlusstext eintragen.
   Die Entscheidungsart kann durch den Betrieb des Logbuches vorgegeben sein.
3. Begründen, weshalb der Entscheid getroffen wurde. Bei Bedarf festhalten,
   welche Gruppe ihn ausführt.
4. Inkrafttreten und **Überprüfung ab** festlegen. Das Veröffentlichungsdatum
   richtet sich nach den Vorgaben der Installation.
5. Das zugehörige Protokoll mit einem verständlichen Titel und Link ergänzen.
   Die Zugriffsrechte des verlinkten Dokuments an dessen Speicherort prüfen.
6. Speichern und den angezeigten Eintrag nochmals lesen.

## Eine Überprüfung dokumentieren

1. Den fälligen Beschluss öffnen und **Überprüfung dokumentieren** wählen.
2. Das Ergebnis auswählen: Der Entscheid bleibt bestehen, ist nicht mehr gültig
   oder wurde ersetzt. Die verfügbaren Aktionen richten sich nach den Rechten.
3. Eine **neue Begründung der Überprüfung** erfassen. Die ursprüngliche
   Begründung und der ursprüngliche Beschlusstext bleiben dabei erhalten.
4. Bleibt der Entscheid bestehen, ein nächstes Überprüfungsdatum in der Zukunft
   setzen. Wurde er ersetzt, den neuen Beschluss verlinken.
5. Bei Bedarf ein zusätzliches Protokoll mit Titel und Link erfassen.
6. **Überprüfung speichern** und Ergebnis sowie Verlauf kontrollieren.

Bei eingeschränkter Pflege bleiben die übrigen Felder gesperrt. Fehlt die
Schaltfläche, Zuständigkeit, Rechte und Fälligkeit vom Betrieb prüfen lassen.
Die Überprüfung benutzt auch ohne eingeschränkte Pflege eine neue Begründung.

## Infotafel und Kacheln

In den Moduleinstellungen die Informationsseite aktivieren und zwischen
**Infotafel** und **Kacheln** wählen. Beide Inhalte werden getrennt gespeichert;
Umschalten entfernt weder den anderen Text noch die hochgeladenen Bilder.
Informative Bilder mit einer passenden Bildbeschreibung versehen.

Bei aktiviertem Archivschutz bleiben zugeordnete Infotafel-Bilder und ihre
Dateiversionen auch nach Benutzerlöschung erhalten. Das gilt ebenfalls, wenn
gerade die Kacheln angezeigt werden oder die Informationsseite ausgeblendet ist.

## Benutzerwechsel, Sicherungen und laufender Betrieb

- Vor einer Benutzerlöschung das Archivkonto kontrollieren und das Eigentum
  betroffener Spaces übergeben. Beim Löschen keine Logbuch-Spaces mitlöschen.
- Nur direkt zugeordnete Logbuch-Anhänge und Infotafel-Bilder sind geschützt.
  Nur verlinkte Protokolle und fremde Dateien an ihrem Speicherort separat
  sichern oder übertragen.
- Aufbewahrung, verantwortliche Person und zulässige personenbezogene Angaben
  festlegen. Texte und Dokumente nur mit erforderlichen Angaben erfassen.
- Die regulären HumHub-Cronjobs und die Warteschlange betreiben; den letzten
  erfolgreichen Statuslauf in der Modulverwaltung kontrollieren.
- Datenbank und Uploads gemeinsam sichern und eine Wiederherstellung in einer
  getrennten Umgebung erproben. CSV-Exporte ersetzen keine vollständige Sicherung.
- Moduldeaktivierung ist kein Archivverfahren: HumHub entfernt dabei
  Moduleinstellungen. Vor Deaktivierung oder Entfernung vollständig sichern.
