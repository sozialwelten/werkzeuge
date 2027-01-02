# werkzeuge

Kleine Kommandozeilenwerkzeuge für den Alltag unter Linux.

| Werkzeug | Zweck | Braucht |
|---|---|---|
| `bestand` | Bestandsaufnahme eines Archivordners: erfasst jede Datei mit Größe, SHA-256 und, wo vorhanden, Aufnahmedatum und Kamera in einer SQLite-Datei, schreibt einen Strukturbericht (Dateiarten, Zeiträume, RAW-JPG-Paare, Doppelungen innerhalb und zwischen Ordnern) und prüft andere Ordner gegen den Katalog. Ein abgebrochener Lauf macht beim nächsten Aufruf weiter. Ausführlich in `man bestand` | `python3`, für die Aufnahmedaten `exiftool` (Paket `libimage-exiftool-perl`) |
| `trialog_abende` | Katalog je Trialog-Abend: ordnet Fotos aus dem Katalog von `bestand`, Abendordner, gescannte Blätter und Beiträge einer WordPress-Sicherung den Abenden zu und listet Tage mit vielen Fotos, die keinem Abend zugeordnet sind. Ausführlich in `man trialog_abende` | `python3` |
| `obsidian_ordnen` | benennt und verschiebt Notizen eines Obsidian-Vaults nach einer Plan-Datei, zieht dabei alle Links nach, wandelt YAML-Köpfe in eine schlichte Zeile um und setzt Hashtags. Zeigt ohne `--ausfuehren` nur an, was geschehen würde, und legt vor dem Ausführen eine Sicherung an. Ausführlich in `man obsidian_ordnen` | `python3` |
| `ablage_bericht` | schreibt eine Obsidian-Notiz mit der obersten Ebene von Ordnern, je Eintrag Größe und letzte Änderung, dazu den freien Platz des Laufwerks. Ab dem zweiten Lauf steht oben, was neu, verschwunden oder deutlich größer oder kleiner geworden ist. Ausführlich in `man ablage_bericht` | `python3`, `du` |
| `kontoauswertung` | wertet CSV-Exporte eines Girokontos (Santander/Openbank) aus: erkennt wiederkehrende Zahlungen und zeigt jede im Monat ihrer tatsächlichen Fälligkeit, auch jährliche, prüft jeden Export und die zusammengeführten Umsätze über die Saldenkette auf fehlende und doppelte Buchungen, rechnet den Kontostand für die kommenden Monate voraus und liefert Tilgungspläne, Kontoverlauf, Ausgaben je Kategorie und nicht zugeordnete Zahlungen. Persönliche Zuordnungen stehen in einer eigenen Regeldatei, ein Muster liegt als `regeln.beispiel.toml` bei. Ausführlich in `man kontoauswertung` | `python3` ab 3.11 |
| `post` | durchsucht die lokale Mailablage von Thunderbird nach Absender, Empfänger, Betreff, Inhalt und Zeitraum, zeigt Mails als Text oder legt sie in die Zwischenablage, speichert Anhänge und .eml-Dateien, öffnet fertige Entwürfe mit Text aus der Zwischenablage und Anhängen und verschiebt Mails per IMAP in andere Ordner. Schreibt nie ins Profil, abgeschickt wird von Hand in Thunderbird. Nur `verschiebe` fragt nach dem Passwort des Kontos. Ausführlich in `man post` | `python3` ab 3.9, Thunderbird mit offline gespeicherten Mails, für die Zwischenablage `wl-copy` und `wl-paste` (Paket `wl-clipboard`) |
| `brief` | füllt eine LibreOffice-Briefvorlage mit Anschrift, Betreff, Datum und Text aus der Zwischenablage oder einer Pipe und legt den Brief als ODT und PDF ab. Zeigt vorher alle Angaben und fragt nach, prüft danach das PDF und überschreibt nichts. Ausführlich in `man brief` | `python3` ab 3.9, LibreOffice, für `-z` `wl-paste` (Paket `wl-clipboard`), für die Prüfung `pdftotext` (Paket `poppler-utils`) |
| `cr2` | wandelt alle CR2-Rohdateien im aktuellen Ordner in JPEG um, vorhandene JPEGs bleiben unangetastet. Ausführlich in `man cr2` | `darktable-cli` (Paket `darktable`) |
| `pdf_reduktion` | verkleinert eine PDF durch verlustbehaftete Neukomprimierung: `pdf_reduktion eingabe.pdf [ausgabe.pdf] [dpi]`, Standard 90 dpi. Ohne Ausgabedatei geht das Ergebnis auf die Standardausgabe. Wird die Datei nicht kleiner, steht in der Ausgabe eine Kopie des Originals. Ausführlich in `man pdf_reduktion` | `gs` (Paket `ghostscript`) |
| `jahresuebersicht` | druckt aus einer Konferenzliste im Obsidian-Vault eine Jahresübersicht im Querformat A4: Monate als Zeilen, Tage als Spalten, Events als getönte Kästchen je Kategorie mit Farbe und Symbol, erwartete Termine gestrichelt, vom Vorjahr geschätzte gepunktet, Einreichungsfristen als Stift im Tag. Ausführlich in `man jahresuebersicht` | `python3`, `reportlab` (Paket `python3-reportlab`) |
| `matrix-commander-aktualisieren` | installiert und aktualisiert [matrix-commander-rs](https://github.com/8go/matrix-commander-rs), einen Matrix-Client für die Kommandozeile, aus den fertigen Dateien der GitHub-Releases. Prüft die SHA-256-Summe gegen die von GitHub veröffentlichte, behält die vorige Fassung. `--pruefen` meldet nur, ob es eine neuere gibt. Ausführlich in `man matrix-commander-aktualisieren` | `python3`, x86_64 oder aarch64 |
| `matrix-senden` | schickt Text aus der Zwischenablage oder einer Pipe in einen Matrix-Raum, gefunden über ID, Alias oder Namensteil, Direktchats über `@person`. Zeigt Raum und Text vor dem Senden und fragt nach, `--raeume` listet die Räume. Ausführlich in `man matrix-senden` | `python3`, Zugangsdaten von `matrix-commander-rs`, für `--markdown` `python3-markdown`, für `-z` `wl-paste` |
| `repos-abgleich` | bringt die Git-Repos auf zwei Rechnern und bei origin auf denselben Stand, nur vorwärts. Eine Liste sagt, welches Repo auf welchen Rechner gehört, fehlende werden vom anderen Rechner übertragen. Zeigt erst eine Übersicht und führt nach Rückfrage aus, lässt nicht committete Änderungen und auseinandergelaufene Stände liegen und meldet sie. Ausführlich in `man repos-abgleich` | `python3` ab 3.11, `ssh` ohne Passwortabfrage zum anderen Rechner, für origin ein `ssh-agent` mit den Schlüsseln |
| `mailregeln-abgleich` | gleicht die Filterregeln von Thunderbird (`msgFilterRules.dat`) zwischen zwei Rechnern per ssh ab. Ordnet die Konten über Benutzername und Server aus der `prefs.js` zu, zeigt Unterschiede als diff und kopiert die neuere Fassung erst nach Rückfrage, nie auf einen Rechner, auf dem Thunderbird läuft. Ausführlich in `man mailregeln-abgleich` | `ssh` und `scp` ohne Passwortabfrage zum anderen Rechner |
| `kontoabruf` | holt die Umsätze des Girokontos über die PSD2-Schnittstelle von [Enable Banking](https://enablebanking.com) und schreibt sie als CSV im Format, das `kontoauswertung` liest. Die Bank liefert keinen Saldo nach jeder Buchung, deshalb setzt es am letzten Tag der vorhandenen Exporte an, prüft die Tage, die in beiden Quellen stehen, und schreibt nur, wenn am Ende ein Saldo der Bank herauskommt. Ausführlich in `man kontoabruf` | `python3` ab 3.9, `openssl`, ein eigenes Konto bei Enable Banking |
| `mbox-suche` | durchsucht Mailarchive im mbox-Format, etwa die Monatsarchive einer Mailman-Liste, mit einem regulären Ausdruck in Betreff, Absender und Text. Gibt je Treffer eine Zeile, ganze Mails oder eine interaktive Liste mit Vorschau aus. Ausführlich in `man mbox-suche` | `python3`, für `-i` `fzf` und `less` |
| `mailman-archiv-holen` | lädt das Archiv einer Mailman-2-Liste herunter, öffentlich, privat mit Anmeldung bei Mailman oder hinter einer Anmeldung des Webservers, und legt die Monats- oder Quartalsdateien entpackt als `.txt` ab, lesbar mit `mbox-suche`. Das Passwort wird verdeckt abgefragt und nirgends gespeichert. Ausführlich in `man mailman-archiv-holen` | `curl`, `gzip` |
| `mailman-suche` | durchsucht abonnierte Mailinglisten einzeln oder gemeinsam über `mbox-suche`. Kennt Listen, Archivordner und Freigabe aus `mailman-listen.toml`, kennzeichnet Treffer mit dem Listennamen und bringt mit `holen` die Archive auf den aktuellen Stand. Ausführlich in `man mailman-suche` | `python3` ab 3.11, für `-i` `fzf` und `less` |
| `daten-sichern` | sichert einen Datenordner verschlüsselt mit [restic](https://restic.net) auf eine zweite Platte, als täglicher Schnappschuss mit Ablaufregel, und legt die Textdateien daraus zusätzlich als ein gepacktes Archiv in einen Nextcloud-Ordner. Prüft vorher, ob die zweite Platte wirklich eingehängt ist. Ausführlich in `man daten-sichern` | `restic`, `zstd` |
| `castopod-sichern` | sichert eine [Castopod](https://castopod.org)-Installation von einem Webspace ohne eigenen Server: Datenbank über ein kleines PHP-Skript, Medien und Einstellungen über FTPS. Prüft die Datenbank auf Vollständigkeit, bevor sie die vorige ersetzt. Ausführlich in `man castopod-sichern` | `lftp`, `curl`, auf dem Server PHP 8 und `mariadb-dump` |
| `wordpress-sichern` | sichert eine WordPress-Installation von einem Webspace ohne eigenen Server: Datenbank über ein kleines PHP-Skript, Dateien über FTPS mit einem Konto, das nur lesen darf. Prüft die Datenbank auf Vollständigkeit, bevor sie die vorige ersetzt. Ausführlich in `man wordpress-sichern` | `lftp`, `curl`, auf dem Server PHP 8 und `mariadb-dump` |
| `musik-player` | bringt eine Musikbibliothek auf einen MP3-Player mit Speicherkarte: kopiert nur Neues und Geändertes, löscht Überzähliges nach Rückfrage, liest auf Wunsch alles zurück und hängt den Player aus. Ausführlich in `man musik-player` | Python 3, `udisksctl` |
| `tonspur` | zieht die Tonspur aus Videodateien und legt sie als `.m4a` im Ordner `audio` neben dem Videoordner ab, ohne neu zu kodieren, also schnell und ohne Verlust. Überschreibt nichts. Ausführlich in `man tonspur` | `ffmpeg` |
| `noscribe` | startet [noScribe](https://github.com/kaixxx/noScribe) von Kai Dröge, ein Programm zur lokalen Transkription, aus seiner Installation mit eigener venv, im aktuellen Ordner oder in dem, den `NOSCRIBE_ORDNER` nennt. noScribe selbst steht unter GPL-3.0 und gehört nicht zu diesem Repo. Ausführlich in `man noscribe` | eine noScribe-Installation, Standard `~/opt/noScribe` mit venv |

`notiz`, `vault-statistik` und `vault-pruefung` für die Arbeit mit einem Markdown-Vault sind nach [vault-assistenz](https://github.com/sozialwelten/vault-assistenz) umgezogen, dort mit der Arbeitsweise, für die sie gebaut sind.

## bestand

    bestand erfassen  ORDNER --db katalog.sqlite
    bestand bericht   --db katalog.sqlite --aus bericht.md [--tiefe 2] [--beispiele 30]
    bestand vergleich ANDERER_ORDNER --db katalog.sqlite --aus vergleich.md

`erfassen` liest jede Datei einmal ganz, um die Prüfsumme zu bilden; bei einer Festplatte sind das grob 100 bis 150 MB/s. Ein zweiter Lauf erfasst nur neue oder geänderte Dateien und entfernt verschwundene aus dem Katalog. Die Katalogdatei gehört neben den erfassten Ordner, nicht hinein.

`bericht` gibt nur Struktur aus, keine Dateiinhalte: je Ordner bis zur gewählten Tiefe Dateizahl, Größe, häufigste Dateiarten, Zeitraum, Kameramodelle, RAW-JPG-Paare und Doppelungen, dazu eine Tabelle der Ordnerpaare mit gemeinsamen Inhalten, die größten Doppelungen mit Pfaden und eine Übersicht der Aufnahmen nach Monat, in der Tage mit vielen Aufnahmen hervorgehoben sind. Zeiträume stammen aus den Kameradaten; fehlen sie, aus dem Änderungsdatum der Datei, dann mit * markiert, weil das bei Kopien oft das Kopierdatum ist.

`vergleich` bildet die Prüfsummen eines anderen Ordners und meldet, welche Dateien inhaltsgleich im Katalog liegen und wo, und welche fehlen.

## obsidian_ordnen

    obsidian_ordnen VAULT PLAN.tsv                 Vorschau
    obsidian_ordnen VAULT PLAN.tsv --ausfuehren    Sicherung, dann ausführen

Die Plan-Datei hat je Notiz eine Zeile mit drei durch Tabulatoren getrennten Spalten: alter Pfad, neuer Pfad (leer heißt unverändert) und Hashtags, Pfade relativ zum Vault und ohne `.md`. Links der Formen `[[Name]]`, `[[Name|Text]]`, `[[Name#Abschnitt]]`, `![[Name]]` und `[[Ordner/Name]]` werden auf den neuen Namen umgestellt, Dateinamen in Backticks wie `` `name.md` `` werden zu `[[neuer Name]]`. Ein YAML-Kopf wird entfernt, Termin, Stand, Beteiligte und Quelle bleiben als eine Zeile am Anfang der Notiz, bei einer vorhandenen Überschrift direkt darunter. Die Hashtags stehen danach in der letzten Zeile; eine vorhandene Hashtag-Zeile am Ende wird ergänzt. Der Plan wird vorher geprüft: fehlende Dateien, doppelte Ziele und doppelte Dateinamen brechen ab, bevor etwas geändert wird. Obsidian sollte währenddessen geschlossen sein.

## kontoauswertung

    kontoauswertung CSV-ORDNER --regeln regeln.toml --aus bericht.md [--monate 12] [--sicherung ORDNER]

Liest alle CSV-Exporte im Ordner, auch überlappende, und schreibt einen Markdown-Bericht. Gleich sind zwei Buchungen, wenn Datum, Betrag und Saldo danach übereinstimmen. Steht eine solche Buchung in einem Export mehrfach, zählt sie so oft wie im Export mit den meisten Vorkommen, den Text liefert der neueste Export.

Ganz oben steht die Prüfung. Jede Buchung trägt den Saldo danach, also muss der Saldo davor, Saldo minus Betrag, dem Saldo nach der vorigen Buchung gleichen. Für jeden Export einzeln und für alle zusammen ordnet das Programm die Buchungen in diese Kette, innerhalb eines Tages allein nach den Salden, weil die Reihenfolge im Export dort nicht verlässlich ist. Wo die Kette reißt, nennt die Prüfung Datum, beide Salden und die Summe der fehlenden Buchungen. Gleicht die Buchung an der Bruchstelle einer schon eingereihten in Datum, Betrag und Saldo, steht sie doppelt im Export und zählt in der Auswertung einmal. Exporte, die sich zeitlich überschneiden, werden außerdem im gemeinsamen Zeitraum ohne die beiden Randtage verglichen, die ein Export nur zum Teil enthalten kann. Zeilen nach der Kopfzeile, die sich nicht lesen lassen, werden gezählt und gemeldet. Was vor der Kopfzeile steht, Kontonummer und Inhaber, liest das Programm nicht.

Vor dem Überschreiben kopiert das Programm die bisherige Fassung des Berichts mit dem Datum ihrer letzten Änderung in den Ordner `--sicherung`, ohne Angabe in `Berichte` neben dem CSV-Ordner. Ein unveränderter Bericht wird nicht gesichert. So bleiben frühere Stände vergleichbar, auch wenn ein späterer Export unvollständig ist.

Die Regeldatei vergibt lesbare Namen und Kategorien, ergänzt Verträge, die das Programm nicht selbst erkennt, und trägt Termine und Kredite ein. Sie enthält persönliche Daten und gehört deshalb nicht in dieses Repo, sondern zu den Kontoauszügen.

## post

    post ordner
    post suche [BEGRIFF …] [--von X] [--an X] [--betreff X] [--text X] [--ordner X] [--seit TT.MM.JJJJ] [--bis TT.MM.JJJJ] [-n 20]
    post zeige ID [--kopieren]
    post anhaenge ID [--ziel ORDNER]
    post eml ID [--ziel ORDNER]
    post entwurf --an ADRESSE [--cc ADRESSE] --betreff TEXT [--anhang PFAD …] (-z | --text DATEI)
    post verschiebe (ID … --nach ORDNER | --liste DATEI) [--anlegen] [--schreiben]

Gedacht für die Arbeit mit einer Assistenz im Chat, wie `notiz` aus vault-assistenz: Einzelne Mails lassen sich gezielt in die Zwischenablage legen, Entwürfe kommen als Text aus der Zwischenablage zurück. `post` liest die mbox-Dateien von Thunderbird nur und schreibt nie in das Profil. Einzig `verschiebe` arbeitet auf dem Server: Es meldet sich per IMAP mit den Kontodaten aus `prefs.js` und dem verdeckt abgefragten Passwort an, sucht jede Mail über ihre Message-ID und verschiebt sie in den Zielordner, ohne `--schreiben` nur zur Probe. Mit `--liste DATEI` gehen Mails mit verschiedenen Zielen in einem Lauf, je Zeile ID und Zielordner. `--anlegen` legt fehlende Zielordner auf dem Server an. Gefunden werden Profile unter `~/snap/thunderbird/current`, `~/.thunderbird` und im Flatpak-Pfad, ein anderes setzt die Umgebungsvariable `POST_PROFIL`. Konten erscheinen mit ihrem Namen aus `prefs.js`, Ordnernamen in modifiziertem UTF-7 wie `Entw&APw-rfe` lesbar.

Beim ersten Aufruf liest `post` alle Kopfzeilen und legt einen Index unter `~/.cache/post/index.json` an, bei rund einem Gigabyte Mails dauert das ein bis zwei Minuten. Danach liest es nur geänderte Ordner neu, bei neu angehängten Mails nur den neuen Teil. Gelöschte, aber noch nicht komprimierte Mails werden übersprungen.

`suche` zeigt die neuesten Treffer zuerst, jede Mail mit einer sechsstelligen ID, die `zeige`, `anhaenge` und `eml` nehmen. Ohne Filter durchsucht `suche` Von, An, Cc und Betreff, `--text` zusätzlich den Inhalt, das ist langsamer.

`entwurf -z` läuft wie bei `notiz`: erst den Befehl starten, dann den Mailtext kopieren und Enter drücken. `post` prüft, ob die Anhänge existieren, zeigt Empfänger, Betreff, Anhänge und den Anfang des Textes und öffnet den Entwurf in Thunderbird. Text und Kopien der Anhänge legt es dafür in `~/snap/thunderbird/common/post-entwurf` ab, weil ein Snap-Thunderbird weder `/tmp` noch versteckte Ordner lesen kann. Kommas in Dateinamen werden dabei ersetzt, weil Thunderbird sie als Trenner liest, Apostrophe in Betreff und Adressen lehnt `post` ab. Thunderbird startet im Hintergrund ohne Ausgabe, das Terminal bleibt frei.

## brief

    brief NAME -z [--ordner ORDNER] [--vorlage DATEI] [--datum TT.MM.JJJJ] [--probe]
    brief NAME < brief.txt
    brief --felder

Der Text beginnt mit einem Kopf, je Zeile ein Feld, nach einer Leerzeile folgt der Brief ab der Anrede:

    An: Beispiel GmbH
    Zusatz: Kundenservice
    Straße: Musterweg 1
    Ort: 12345 Musterstadt
    Betreff: Vertrag 4711

    Sehr geehrte Damen und Herren,

    erster Absatz.

`Zusatz` darf fehlen. Die Vorlage braucht Platzhalterfelder mit den Namen `<Empfänger>`, `<Abteilung oder z. Hd.>`, `<Straße Hausnummer>`, `<PLZ Ort>`, `<Betreff>` und `<Text>`, `--felder` listet die vorhandenen auf. Grußformel und Unterschrift stehen fest in der Vorlage. LibreOffice druckt Platzhalterfelder nicht mit und lässt sie auch im PDF weg, selbst wenn ihr Inhalt geändert wurde. `brief` ersetzt deshalb das ganze Feld durch Text und sucht die Angaben danach mit `pdftotext` im fertigen PDF.

## jahresuebersicht

    jahresuebersicht [JAHR | NOTIZ] [--aus DATEI.pdf] [--anzeigen]

Gebaut nach dem Vorbild der Jahresübersichten aus der Hotellerie, auf denen Messen und Großveranstaltungen eines Jahres auf einer Seite stehen. Ohne Angabe nimmt es die Notiz `Konferenzen JJJJ` mit dem höchsten Jahr im Vault, den die Umgebungsvariable `OBSIDIAN_VAULT` nennt, mit einer Jahreszahl die Notiz dieses Jahres, mit einem Pfad genau diese Datei. Das PDF landet neben der Notiz unter gleichem Namen, `--anzeigen` öffnet es danach.

Jeder Abschnitt `## …` der Notiz ist eine Kategorie. Chaos, FOSS, Fediverse, Netzpolitik und Soziologie haben feste Farben und Symbole, andere Überschriften bekommen eine Ersatzfarbe ohne Symbol. Eine Zeile pro Event, etwa `- 30.–31.01.2027: FOSDEM, Brüssel, ULB Solbosch` oder `- 30.09.–02.10.2027: …` über ein Monatsende. Vor dem ersten Komma steht der Name, danach der Ort. Der Zusatz am Zeilenende sagt, wie sicher ein Termin ist: ohne Zusatz bestätigt, kräftig getönt mit durchgezogenem Rahmen, `(erwartet)` aus einem festen Rhythmus wie Ostern abgeleitet und gestrichelt, `(geschätzt)` der Vorjahrestermin auf dieselben Wochentage übertragen, blass und gepunktet, `(Info)` grau. Zeilen mit nur einem Monat wie `- August 2027: …` stehen am rechten Rand neben dem Monat. Die Zeilen im Abschnitt `## Calls for Participation` setzen einen Stift in den Tag der Frist, `## Termin unbekannt` erscheint nur in der Legende. Denselben Abschnitt mit den Calls kann `vault-fristen` aus vault-assistenz in einen Kalender spiegeln.

Neben jedem Monatsnamen steht ein Symbol der Jahreszeit. Bekannte Events wie Camp, Easterhegg, GPN, Congress oder FOSDEM bekommen ein eigenes Symbol, gesucht wird im Namen, die Liste steht oben in der Datei. Kästchen, deren Name nicht zwischen ihre Tage passt, werden breiter gezeichnet. Überschneiden sich zwei, rückt eines in eine zweite Bahn, ist auch die belegt, wandert das Event an den rechten Rand. Sonn- und Feiertage sind rot, gezählt werden die gesetzlichen Feiertage in Berlin. Zeilen, deren Datum das Programm nicht lesen kann, meldet es, statt sie still auszulassen.

Die Symbole stammen aus [Tabler Icons](https://github.com/tabler/tabler-icons) und sind als Pfade in die Datei eingebettet, das Programm lädt nichts nach.

## matrix-commander-aktualisieren

    matrix-commander-aktualisieren [--pruefen]

matrix-commander-rs ist die Rust-Fassung von matrix-commander. Die Python-Fassung hängt über matrix-nio an libolm, das die Matrix Foundation 2024 zugunsten von vodozemac als veraltet erklärt hat, für sie gibt es dazu die Warnung [GHSA-wchh-9x6h-7f6p](https://advisories.gitlab.com/pypi/matrix-commander/GHSA-wchh-9x6h-7f6p/). Die Rust-Fassung nutzt matrix-rust-sdk und damit vodozemac. Debian liefert sie nicht als Paket, das Projekt hängt aber an jedes Release fertige Dateien für x86_64 und aarch64. Dieses Werkzeug holt die passende, vergleicht ihre SHA-256-Summe mit der Angabe, die GitHub zu jeder angehängten Datei führt, und legt sie als `~/.local/share/matrix-commander-rs/matrix-commander-rs-VERSION` ab. `~/bin/matrix-commander-rs` zeigt auf die neueste, die vorige bleibt für den Fall liegen, dass eine neue Fassung nicht funktioniert. Ohne passende Prüfsumme wird nichts installiert.

## matrix-senden

    matrix-senden RAUM -z [--markdown]
    echo "Text" | matrix-senden RAUM
    matrix-senden --raeume [SUCHE]
    matrix-senden --direkt [SUCHE]

Gedacht für Entwürfe, die anderswo entstehen, etwa in einem Chat mit einer Assistenz: Text kopieren, `matrix-senden Raumname -z` aufrufen, prüfen, mit „j“ bestätigen. Text und Befehl lassen sich auch in einem Block weitergeben, mit einem Here-Document nach `matrix-senden RAUM <<'ENDE'`. RAUM ist eine Raum-ID, ein Alias oder ein Teil des Raumnamens. Passt ein Name auf mehrere Räume, bricht das Werkzeug ab und listet sie, Spaces nimmt es nie als Ziel. Beginnt RAUM mit `@`, sucht es den Direktchat mit dieser Person, also einen Raum ohne eigenen Namen, in dem außer dem eigenen Konto genau diese Person Mitglied ist. Der Anfang der Matrix-ID oder ein Teil des Anzeigenamens reicht, solange er eindeutig ist, `--direkt` listet alle Direktchats. Einen neuen Direktchat legt das Werkzeug nicht an. Das Werkzeug spricht den Homeserver direkt über die Client-Server-API an, ohne Sync: `GET /joined_rooms` und der Raumzustand je Raum für die Liste, `GET /rooms/{id}/joined_members` für Direktchats, `GET /directory/room/{alias}` für Aliase, die nicht Hauptalias sind, und `PUT /rooms/{id}/send/m.room.message/{txn}` zum Senden. Früher lief es über `matrix-commander-rs --joined-rooms`, dessen Sync gegen synapse.c-base.org nach 60 Sekunden mit `TimedOut` abbrach. Über die API kommen 53 Räume in einer Zehntelsekunde, und Räume ab Raumversion 12 mit IDs ohne Serverteil, etwa `!9jgx65CdGz1ZuqZ1DIS8Gj_zkCo2osIxxiZCuFBUzac`, gehen wie alle anderen. Die Nachrichten gehen unverschlüsselt hinaus. Ist der Zielraum verschlüsselt, was bei Direktchats häufig ist, bricht das Werkzeug vor der Rückfrage ab. Eine Raum-ID gehört in einfache Anführungszeichen, weil die Bash `!` sonst als Verweis auf frühere Befehle liest. Abgeschickt wird nur nach der Rückfrage im Terminal, ohne Terminal gar nicht. Jede gesendete Nachricht kommt mit Zeit, Raum und Zeichenzahl, ohne den Text, in `gesendet.log` neben den Zugangsdaten.

Die Zugangsdaten liegen in `~/.local/state/matrix-commander-rs` (`credentials.json` und `store`, `matrix-senden` liest daraus nur Homeserver, Matrix-ID und Zugangstoken), getrennt von den Programmdateien, die `matrix-commander-aktualisieren` verwaltet. Angelegt werden sie einmal mit `matrix-commander-rs -c … -s … --login password`, danach das Gerät mit `--verify emoji` aus einem anderen Client heraus bestätigen. Für alle übrigen Aufrufe setzt der Alias `matrix` aus `aliase` die beiden Pfade, etwa `matrix --joined-rooms`.

## kontoabruf

    kontoabruf anmelden [--anwendung APPLICATION_ID]
    kontoabruf status
    kontoabruf rohdaten [--seit TT.MM.JJJJ]
    kontoabruf csv [--probe] [--datei ROHDATEN.json]

Enable Banking vermittelt den Zugriff auf Konten nach PSD2. Im kostenlosen eingeschränkten Modus lassen sich nur eigene, mit der Anwendung verknüpfte Konten abrufen. Die Anwendung wird im Kontrollzentrum von Enable Banking angelegt, der private Schlüssel liegt nur lokal unter `~/.config/kontoabruf/APPLICATION_ID.pem` mit Rechten 600 und gehört in kein Repo. Daraus baut das Programm für jede Anfrage ein kurzlebiges, mit `openssl` signiertes JWT.

`anmelden` holt die Zustimmung bei der Bank ein, gültig bis zu 180 Tage. Es gibt eine Adresse aus, die im Browser geöffnet wird, und erwartet danach die Adresse, auf die die Bank zurückleitet. Einstellungen und Sitzung stehen in `kontoabruf.json` im Ordner der Kontoexporte, den `KONTOABRUF_ORDNER` nennt (siehe Persönliche Pfade). `rohdaten` speichert Umsätze und Salden als JSON unter `~/.local/state/kontoabruf`, Standard sind die letzten 30 Tage.

`csv` schreibt die gebuchten Umsätze der neuesten Rohdaten als `kontoabruf_VON_BIS.csv` in den CSV-Ordner, Standard `CSV` im Ordner der Kontoexporte, änderbar mit `KONTOABRUF_CSV`. Weil die Bank keinen Saldo nach jeder Buchung liefert, setzt es am Schlusssaldo des letzten Tages an, den die vorhandenen Exporte enthalten, und rechnet von dort fort. Buchungen dieses Tages, die schon im Export stehen, werden übersprungen. Vorher vergleicht es jeden Tag, der in beiden Quellen steht, Betrag für Betrag und mit den Tagessalden. Am Ende muss einer der Salden herauskommen, die die Bank meldet. Passt etwas nicht, schreibt es nichts und nennt die Stelle. Vorgemerkte Umsätze bleiben draußen. Der Verwendungszweck wird wie bei Santander aufgebaut, damit Namen und Kategorien der Regeldatei von `kontoauswertung` weiter greifen.

Alle Befehle und Optionen, die Bedeutung der Saldentypen, die die Bank meldet, und der wöchentliche Lauf über `konto-aktualisieren` stehen in der Manpage `man/kontoabruf.1`, die `einrichten` nach `~/.local/share/man/man1` verlinkt.

## mailregeln-abgleich

Ohne Angabe gleicht es zwischen `strategy` und `medienlabor` ab, jeweils mit dem anderen Rechner. Gesucht wird auf beiden Seiten das Thunderbird-Profil mit `ImapMail` und der jüngsten `prefs.js`, in `~/.thunderbird` und in der Snap-Installation.

Die Ordner unter `ImapMail` heißen nicht auf jedem Rechner gleich, Thunderbird vergibt sie in der Reihenfolge, in der die Konten angelegt wurden. Das Werkzeug ordnet deshalb über `userName` und `hostname` der eingerichteten Konten zu. Konten, die nur auf einem Rechner eingerichtet sind, werden genannt und nicht angefasst.

Sind die Regeln eines Kontos verschieden, zeigt es den Unterschied und beide Änderungszeiten und schlägt die neuere Fassung als Quelle vor. Die Änderungszeit ist nur ein Hinweis, Thunderbird schreibt die Datei auch neu, wenn ein Ordner umbenannt wird. Kopiert wird nur nach Rückfrage und nicht, wenn Thunderbird auf dem Zielrechner läuft, weil es die Regeln beim Beenden aus dem Speicher zurückschreibt. Vor jedem Überschreiben liegt die bisherige Datei mit Zeitstempel unter `~/.local/state/mailregeln/` auf dem Zielrechner.

## repos-abgleich

    repos-abgleich [--nur-zeigen] [--ja] [--liste DATEI]

Entstanden, weil zwei Rechner abwechselnd an derselben Dockingstation hängen und sich schlecht merken lässt, auf welchem zuletzt an welchem Repo gearbeitet wurde. Das Werkzeug läuft auf einem der beiden Rechner. Es liest den Stand der eigenen Repos, fragt den anderen Rechner mit einem ssh-Aufruf nach seinem, holt origin und den ausgecheckten Zweig des anderen Rechners nach `refs/remotes/RECHNER/ZWEIG` und sucht je Repo den Commit, der die Stände aller drei Seiten enthält. Dorthin wird jede Seite gebracht: der eigene Rechner mit `merge --ff-only`, origin mit `push`, der andere Rechner, indem der Commit nach `refs/remotes/DIESER-RECHNER/ZWEIG` geschoben und dort per ssh mit `merge --ff-only` übernommen wird. Ein Push in einen ausgecheckten Zweig wäre auf dem anderen Rechner abgewiesen.

Angefasst wird nur, was sich ohne Zusammenführen lösen lässt. Unter „Bleibt liegen“ stehen auseinandergelaufene Stände mit der Zahl eigener Commits je Seite, Seiten, die zurückliegen und nicht committete Änderungen haben, verschiedene ausgecheckte Zweige und Repos ohne ausgecheckten Zweig. Nicht committete Änderungen nennt die Übersicht auch sonst unter „Hinweise“, ebenso Repos, die unter dem Basisordner liegen, aber nicht in der Liste stehen.

Fehlt ein Repo auf einem Rechner, auf den es laut Liste gehört, wird es vom anderen übertragen, nicht von origin geklont, damit auch nicht gepushte Commits mitkommen. origin zeigt danach auf dieselbe Adresse wie auf dem anderen Rechner. Nicht committete Änderungen reisen dabei nicht mit.

Ein Rechner ohne `ssh-agent` in der ssh-Sitzung erreicht origin nicht selbst. Deshalb trägt das Werkzeug dort auch den Stand von origin nach (`refs/remotes/origin/ZWEIG`), sobald origin nachweislich auf dem abgeglichenen Commit steht. Ist der andere Rechner nicht erreichbar, wird nur mit origin abgeglichen. Alle ssh-Verbindungen zum anderen Rechner laufen über eine gemeinsame Verbindung (`ControlMaster`), die eine Minute nach dem Lauf schließt.

Die Liste ist eine TOML-Datei, die `--liste` oder `REPOS_ABGLEICH_LISTE` nennt (siehe Persönliche Pfade). Sie liegt am besten in einem Ordner, den beide Rechner sehen, etwa in einer Cloud, damit beide dieselbe lesen. Pfade gelten relativ zum Home-Verzeichnis und sind auf beiden Rechnern gleich. Den Namen dieses Rechners liefert `hostname`, ersetzen lässt er sich mit `REPOS_ABGLEICH_RECHNER`.

    basis = "Arbeitsmappe_Lokal/Code"

    [rechner]                  # Rechnername = ssh-Ziel, genau zwei
    laptop = "laptop"
    werkstatt = "werkstatt.local"

    [repos]
    beide = ["werkzeuge", "notizen"]
    werkstatt = ["gpu-dienst"]  # nur dort
    laptop = []

    [pfade]                    # Repos außerhalb von basis
    notizen = "Dokumente/notizen"

    [pruefung]                 # Textstücke, die in öffentlichen Repos nicht vorkommen sollen
    muster = ["Cloud/", "PersoenlicherOrdner"]

Mit `[pruefung]` sucht `repos-abgleich` bei jedem Lauf die Muster im ausgecheckten Stand der Repos, deren origin ohne Anmeldung lesbar ist, und zeigt Fundstellen unter „Persönliche Pfade in öffentlichen Repos“. Öffentlich heißt hier: `git ls-remote` über https klappt ohne Zugangsdaten. Die Muster stehen nur in der Liste, damit sie selbst nicht im öffentlichen Code landen. `--nur-pfade` sucht nur, ohne Abgleich.

Der Rückgabewert ist 0, wenn danach alles gleich ist, sonst 1. Mit `--nur-pfade` ist er 1, wenn etwas gefunden wurde.

## ablage_bericht

    ablage_bericht --aus DATEI [--name NAME] [--eingehaengt PFAD] [--verweis NOTIZ] [--probe] ORDNER [ORDNER …]

Schreibt eine Obsidian-Notiz mit der obersten Ebene der angegebenen Ordner: je Eintrag Größe und letzte Änderung, dazu Größe und freier Platz des Laufwerks. Den Stand merkt sich das Programm unter `~/.local/state/ablage_bericht/`. Ab dem zweiten Lauf steht oben, was neu ist, was verschwunden ist und was um mindestens 1 GB und ein Viertel größer oder kleiner wurde. Jede dieser Änderungen kommt außerdem in einen Verlauf am Ende der Notiz, damit sie auch nach weiteren Läufen sichtbar bleibt.

`--eingehaengt` markiert Ordner, die ein eingehängtes Laufwerk sein müssen. Fehlt das Laufwerk, steht oben eine Warnung, und der alte Stand bleibt für den Vergleich erhalten, statt dass alles als verschwunden gilt. `lost+found` wird ausgelassen, die Größen ermittelt `du`. Die Notiz wird bei jedem Lauf ganz ersetzt. `--probe` gibt den Bericht nur aus.

Entstanden, nachdem auf einem Rechner Ordner gelöscht wurden, die eine Notiz danach noch als vorhanden beschrieb. Eine Notiz sagt, wozu die Ordner da sind, der Bericht zeigt, was tatsächlich da ist.

## mbox-suche

Durchsucht Mailarchive im mbox-Format, etwa die Monatsdateien, die Mailman für private Listen zum Herunterladen anbietet (`2024-March.txt`). Den Ordner gibt `-o` an oder die Umgebungsvariable `MBOX_ARCHIV`. Der Suchbegriff ist ein regulärer Ausdruck ohne Unterscheidung von Groß- und Kleinschreibung und wird in Betreff, Absender und Text gesucht. Ein zweites Argument grenzt die Dateien über den Anfang ihres Namens ein, etwa `2019` oder `2019-March`.

```
mbox-suche -o ~/archiv kinder          # je Treffer Datum | Name | Betreff und die erste passende Zeile ohne Zitate
mbox-suche -o ~/archiv kinder 2015     # nur Dateien, deren Name mit 2015 beginnt
mbox-suche -o ~/archiv -v kinder       # ganze Mails
mbox-suche -o ~/archiv -i kinder       # Trefferliste in fzf mit Vorschau
mbox-suche -o ~/archiv -r -i kinder    # dieselbe Liste, neueste zuerst (-r gilt auch ohne -i)
mbox-suche -o ~/archiv -b kinder       # Überblick: Datum und Betreff, jeder Betreff nur einmal
mbox-suche -o ~/archiv -k 3 kinder     # alle Fundstellen je Mail mit drei Zeilen Umgebung, ohne Zitate
mbox-suche -o ~/archiv -v --ohne-zitate kinder > ~/Downloads/kinder.txt   # ganze Mails ohne zitierte Zeilen
mbox-suche -o circle=~/archiv/circle -o afra=~/archiv/afra kinder   # mehrere Ordner gemeinsam, nach Datum gemischt, Treffer mit [circle] oder [afra]
```

Für eine Recherche über viele Jahre empfiehlt sich diese Reihenfolge: zuerst `-b` mit einem breiten Ausdruck, um zu sehen, welche Themen und Protokolle es gibt. Dann `-k` mit kleinem Fenster für alle Fundstellen und zuletzt `-k` mit großem Fenster und engerem Ausdruck oder Präfix für einzelne Protokolle. Zitierte Zeilen lassen `-k` und `--ohne-zitate` weg, damit jede Aussage nur einmal und bei ihrer Urheberin erscheint. `-b` fasst Betreffe zusammen, die sich nur durch `Re:`, `AW:`, `WG:`, `Fwd:` oder ein Listenkürzel in eckigen Klammern unterscheiden.

Im interaktiven Modus öffnet Enter oder ein Doppelklick die Mail in `less`, `q` führt zurück zur Liste, Esc beendet. Tippen in der Liste filtert die Treffer weiter. Die Fundstellen sind in Vorschau und `less` markiert. Sollen zwei Begriffe irgendwo in derselben Mail stehen, hilft `(?s)` am Anfang des Ausdrucks: `'(?s)kinder.*antrag|antrag.*kinder'`.

Mailman liefert die gepackten Monatsarchive (`.txt.gz`) je nach Server schon entpackt aus. Dann genügt es, sie als `.txt` zu speichern.

Laden lässt sich ein solches Archiv mit `mailman-archiv-holen`, siehe unten. Alle Optionen und weitere Beispiele stehen in der Manpage `man/mbox-suche.1`.

## mailman-suche

Durchsucht Mailinglisten, die in einem Listenverzeichnis eingetragen sind, einzeln, zu mehreren oder alle gemeinsam. Die Suche selbst macht `mbox-suche`, alle seine Optionen gelten. Bei mehreren Listen stehen die Treffer nach Datum gemischt und tragen den Listennamen. Jede Liste hat eine Freigabe, `chat` oder `lokal`, die festhält, ob ihre Inhalte mit einer Assistenz ausgewertet werden dürfen. Listen mit `lokal` nennt das Werkzeug nach jeder Suche, mit `--chat` werden sie ausgelassen.

```sh
mailman-suche                          # Übersicht: Listen, Freigabe, Archivdateien, jüngste Datei
mailman-suche circle -i kinder         # eine Liste, interaktiv
mailman-suche circle,afra -b kasse     # zwei Listen, Überblick der Betreffe
mailman-suche alle -r -k 2 spende      # alle Listen, neueste zuerst, Fundstellen mit Umgebung
mailman-suche --chat alle -b fediday   # nur freigegebene Listen
mailman-suche holen                    # alle Archive auf den aktuellen Stand bringen
mailman-suche holen freifunk           # nur ein Archiv
```

`holen` ruft für jede Liste `mailman-archiv-holen` mit den Angaben `archiv`, `ordner` und `benutzer` aus dem Listenverzeichnis auf. Listen ohne `archiv` lässt es aus und nennt sie. Die Adresse eines Archivs steht damit an genau einer Stelle, Aliase je Liste zum Laden braucht es nicht mehr.

Das Listenverzeichnis ist eine TOML-Datei, Vorlage `mailman-listen.beispiel.toml`. Seinen Ort nennt `MAILMAN_LISTEN` (siehe Persönliche Pfade). Alle Optionen, das Format und weitere Beispiele stehen in der Manpage `man/mailman-suche.1`, die `einrichten` nach `~/.local/share/man/man1` verlinkt.

## mailman-archiv-holen

    mailman-archiv-holen [-a] [-b] ARCHIV-URL ZIELORDNER [BENUTZER]

ARCHIV-URL ist die Übersichtsseite des Archivs, bei öffentlichen Listen `.../pipermail/LISTE/`, bei privaten `.../mailman/private/LISTE/`. Mit BENUTZER, der Mailadresse des Abos, meldet sich das Werkzeug an. Das Passwort fragt es verdeckt ab und gibt es über die Standardeingabe an `curl` weiter, damit es weder in der Befehlszeile noch in der Prozessliste steht. Gespeichert wird es nicht, die Anmeldung gilt nur für den Lauf. Manche Vereine schützen das Archiv zusätzlich oder stattdessen über den Webserver, mit dem Konto des Vereins. Dann antwortet die Adresse ohne Anmeldung mit Status 401 und `WWW-Authenticate: Basic`, und `-b` meldet mit Kontoname und Kontopasswort an. Im Listenverzeichnis von `mailman-suche` steht dafür `anmeldung = "basic"`.

Geladen werden alle verlinkten `.txt.gz`-Dateien, Monatsarchive wie `2024-March.txt.gz` ebenso wie Quartalsarchive wie `2026q4.txt.gz`. Sie landen entpackt als `.txt` in ZIELORDNER. Liefert der Server sie schon entpackt, werden sie unverändert übernommen. Vorhandene Dateien überspringt das Werkzeug, außer der neuesten, weil sie noch wächst. `-a` lädt alle neu.

Für Listen, die im Listenverzeichnis von `mailman-suche` stehen, ist `mailman-suche holen` der kürzere Weg. Alle Angaben und der Rückgabewert stehen in der Manpage `man/mailman-archiv-holen.1`.

## daten-sichern

    daten-sichern --einrichten    einmalig: Passwortdatei erzeugen, restic-Repository anlegen
    daten-sichern                 Sicherung und Textarchiv
    daten-sichern --stand         Schnappschüsse, Textarchiv, letzte Protokollzeilen

Gedacht für einen Rechner mit einem verschlüsselten Datenlaufwerk (`/mnt/daten`) und einer zweiten, unverschlüsselten Platte (`/mnt/archiv`). Eine einfache Spiegelung mit rsync würde die Daten unverschlüsselt auf die zweite Platte legen. restic verschlüsselt das Repository, speichert gleiche Inhalte nur einmal und hält Schnappschüsse: 14 tägliche, 8 wöchentliche, 12 monatliche. Was auf dem Datenlaufwerk gelöscht oder überschrieben wird, steckt noch in den älteren Schnappschüssen. Sonntags prüft `restic check` das Repository.

Das Passwort steht in `~/.config/daten-sichern/restic-passwort` (Rechte 600) und gehört zusätzlich in einen Passwortmanager, sonst ist die Sicherung mit dem Rechner verloren.

Ist `/mnt/archiv` nicht eingehängt, wäre der Ordner nur ein leeres Verzeichnis auf der Systemplatte, und eine Sicherung würde dort landen. `daten-sichern` prüft das mit `mountpoint` und lässt die restic-Sicherung dann aus.

Das Textarchiv enthält alle Dateien mit den Endungen md, txt, json, jsonl, tsv, csv, srt, vtt, html, xml, toml, yaml, yml, log, sqlite und db unter 50 MB als eine einzige Datei `daten-text.tar.zst`. Eine Datei statt Zehntausender kleiner hält den Nextcloud-Client ruhig, ältere Fassungen bewahrt die Nextcloud selbst auf. Das ist die Kopie außer Haus für alles, was Rechenzeit gekostet hat, etwa Transkripte. Große Aufnahmen liegen nur auf den beiden Platten.

Ausgeschlossen sind `lost+found`, `lesesaal/seite` (lässt sich neu bauen) und Sperrdateien. Ordner und Ziele lassen sich über Umgebungsvariablen ändern, siehe Kopf des Skripts. `TEXTZIEL` für das Textarchiv hat keine Vorgabe und muss gesetzt sein (siehe Persönliche Pfade). Protokoll in `~/.local/state/daten-sichern/protokoll.log`.

## castopod-sichern

    castopod-sichern            Datenbank, Einstellungen und Medien holen
    castopod-sichern --stand    Zielordner und letzte Protokollzeilen

Bei vielen Webspace-Anbietern ist die Datenbank nur vom Server selbst erreichbar. Ein Shell-Zugang käme zwar heran, sieht aber meist den ganzen Webspace und bräuchte für einen unbeaufsichtigten Lauf einen Schlüssel ohne Passphrase. `castopod-sichern` kommt mit einem FTP-Konto aus, das nur den Ordner von Castopod sieht. Die Datenbank schreibt `castopod/sicherung.php` auf dem Server in eine Datei außerhalb des öffentlichen Ordners.

Einrichten:

1. `castopod/sicherung.php` nach `public/cron/` auf den Server legen und den Ordner mit einem Verzeichnisschutz versehen. Können die Cronjobs des Anbieters nur Webadressen aufrufen, kommt `castopod/tasks.php` dazu, es startet `spark tasks:run`.
2. In `~/.config/castopod` (Rechte 700) die Dateien `zugang.env`, `ftp-passwort` und `cron-passwort` anlegen (Rechte 600). Die Angaben in `zugang.env` beschreibt die Manpage.

Alte Stände hebt das Programm nicht auf. Liegt der Zielordner auf dem Datenlaufwerk, übernimmt das `daten-sichern`. Protokoll in `~/.local/state/castopod-sichern/protokoll.log`.

## wordpress-sichern

    wordpress-sichern            Datenbank und Dateien holen
    wordpress-sichern --stand    Zielordner und letzte Protokollzeilen

Arbeitet wie `castopod-sichern`. Die Datenbank schreibt `wordpress/sicherung.php` auf dem Server in einen Ordner, der für den Abruf im Netz gesperrt ist. WordPress selbst (`wp-admin`, `wp-includes`) wird nicht geholt. Das FTP-Konto braucht nur die Rechte zum Lesen und Auflisten.

Einrichten:

1. Im Ordner von WordPress einen Ordner `sicherung` anlegen. Hinein kommen `wordpress/sicherung.php`, `wordpress/htaccess.beispiel` als `.htaccess` mit angepasstem Pfad und eine `.htpasswd`.
2. In `~/.config/wordpress` (Rechte 700) die Dateien `zugang.env`, `ftp-passwort` und `sicherung-passwort` anlegen (Rechte 600). Die Angaben in `zugang.env` beschreibt die Manpage, ebenso das Zurückspielen.

### wordpress/blog-datensparsam.php

Ein kleines Plugin für einen Blog, der über das Plugin [ActivityPub](https://github.com/Automattic/wordpress-activitypub) am Fediverse teilnimmt. Es kommt nach `wp-content/mu-plugins/` und ist dort ohne Einschalten aktiv. Einmal am Tag löscht es zwischengespeicherte Profile fremder Konten, wenn sie älter als ein Tag sind und mit dem Blog nichts zu tun haben, und Nachrichten im Eingang nach 30 Tagen. Profile von Followern, Gefolgten, Blockierten und Kommentierenden bleiben. Außerdem schaltet es das Emoji-Skript von WordPress ab, das im Browser etwas zwischenspeichert und bei älteren Browsern Bilder von `s.w.org` lädt.

## musik-player

    musik-player              übertragen, mit Übersicht und Rückfrage
    musik-player --probe      nur zeigen, was geschehen würde
    musik-player --pruefen    danach alles zurücklesen und vergleichen

Auf dem Player gehört dem Programm nur der Ordner `Musik`. Übertragen werden nur Musikdateien, Hörbuchordner, Videos und Cover bleiben weg. Größe und Änderungszeit jeder Vorlage stehen in einer kleinen Datei auf dem Player, weil FAT Zeiten ohne Zeitzone speichert und nach der Zeitumstellung sonst alles neu kopiert würde.

Der Player wird an seinem Modellnamen oder am Namen der Karte erkannt. Voreingestellt ist der Surfans F20, andere Geräte lassen sich über `MUSIK_PLAYER_MODELL` und `MUSIK_PLAYER_NAME` eintragen.

## aliase

Kleine Shell-Aliase, die auf allen Rechnern gelten sollen. Einbinden mit einer Zeile in `~/.bash_aliases`:

    [ -f ~/Arbeitsmappe_Lokal/Code/werkzeuge/aliase ] && . ~/Arbeitsmappe_Lokal/Code/werkzeuge/aliase

Gebraucht werden je nach Alias `nmcli`, `cava`, `arecord`, `toot` und `play` (Paket `sox`). `temps` zeigt Temperaturen alle 2 Sekunden mit `sensors` (Paket `lm-sensors`), ohne das Paket die Fühler aus `/sys/class/thermal`, und die Grafikkarten nur, wo `nvidia-smi` vorhanden ist. Die tmux-Befehle `sitzung`, `sitzungen` und `ausgabe` beschreibt der Abschnitt tmux, `matrix` der Abschnitt matrix-senden. Jeder dieser Befehle hat eine Manpage in `man/`, etwa `man temps` oder `man github-beitraege`.

## trialog_abende

    trialog_abende --db bestand.sqlite --aus abende.md [--katalog scans.csv] [--liste abende.md] [--website ordner] [--dateien zuordnung.csv]

Abende kommen aus Ordnern, deren Name ein Datum JJMMTT trägt, mit oder ohne vorangestelltes `∆`, `∆1`, `∆C` oder `∆Ort` und mit oder ohne Zyklus, etwa `∆1_090624_1.1`, `∆_090708` oder `121017_1.23`, und aus Markdown-Tabellen mit einer Spalte „Datum“; `--liste` lässt sich mehrfach angeben. Abende werden über das Datum zusammengeführt, zwei Abende am selben Tag bleiben getrennt, wenn ihr Zyklus verschieden ist. Weicht das Datum der Liste von dem der Kennung ab, meldet der Bericht das unter „Zu prüfen“, ebenso Nummern wie `#161`, die nicht zur Reihenfolge der Daten passen. Abende, die nicht aus der Liste stammen, werden einem Nachbarn zugeschlagen, wenn derselbe Zyklus innerhalb von drei Wochen schon vorkommt; Abende aus Ordnernamen auch am selben Tag oder ohne Zyklus und ohne eigene Fotos am Tag nach einem Abend. Auch das steht unter „Zu prüfen“. `--website` liest eine WordPress-Sicherung als JSON (`posts_*.json` und `categories_*.json`, etwa aus `/wp-json/wp/v2/posts`) und übernimmt je Beitrag Kennung, Nummer, Bildtitel, Ort und Link. Passt das Datum einer Kennung nicht zur Veröffentlichung, wird der Abend über die Adresse des Beitrags oder ein berichtigtes Jahr eingeordnet und gemeldet, ebenso Nummern, die auf der Website doppelt vergeben sind. Fotos zählen zu einem Abend, wenn sie ein Kameramodell in den Bilddaten haben und zwischen 12 Uhr und 6 Uhr am Morgen danach aufgenommen sind, gleiche Inhalte einmal. Scanner nimmt `--ohne-kamera` aus, voreingestellt ist `oj_g510n`. Aus einem Scankatalog kommen Blätter mit passendem Datum oder passender Kennung dazu, vermutete Daten werden als unsicher markiert. Der Bericht enthält nur Struktur und Titel. `--dateien` schreibt alle Zuordnungen als CSV.

## tmux

`tmux.conf` enthält die gemeinsamen Einstellungen für tmux: Maus an (das Mausrad blättert im Verlauf, Markieren kopiert über `wl-copy` in die Zwischenablage), 50.000 Zeilen Verlauf, Fenster ab 1 gezählt, Sitzungsname fett links im Statusbalken. Einbinden mit einer Zeile in `~/.tmux.conf`:

    source-file ~/Arbeitsmappe_Lokal/Code/werkzeuge/tmux.conf

Gearbeitet wird mit einer benannten Sitzung je Assistenz oder Thema, etwa `gesamt`, `anoxinon` oder `bilanz`. Dafür stehen in `aliase` drei Befehle:

    sitzung NAME   öffnet die Sitzung NAME oder holt sie zurück, innerhalb von tmux wird dorthin gewechselt
    sitzung        listet die laufenden Sitzungen
    sitzungen      dasselbe
    ausgabe [N]    kopiert die letzten N Zeilen des aktuellen Fensters in die Zwischenablage, Vorgabe 40

Die wichtigsten Tasten, jeweils nach Strg+b: `d` koppelt ab, die Sitzung läuft im Hintergrund weiter. `$` benennt die Sitzung um. `[` schaltet in den Blättermodus, Bild hoch und Bild runter blättern, `q` beendet ihn. `c` öffnet ein neues Fenster, `n` und `p` wechseln zwischen den Fenstern. `y` kopiert die Ausgabe seit dem letzten `clear` in die Zwischenablage, auch wenn sie länger als das Fenster ist, `Y` nur den sichtbaren Inhalt. Bleibt nach dem Markieren mit der Maus die Markierung stehen, hat tmux das Loslassen nicht mitbekommen und noch nicht kopiert: Enter oder Alt+w kopiert sie und beendet den Kopiermodus, `q` oder Esc beendet ohne Kopieren. Hängt die grafische Oberfläche, geht es auf einer Textkonsole (Strg+Alt+F3) mit `tmux attach -t NAME` weiter.

Gebraucht werden `tmux` und `wl-copy` (Paket `wl-clipboard`).

## systemd

Im Ordner `systemd` liegen Einheiten, die als Benutzer laufen, ohne `sudo`. `einrichten` kopiert sie nach `~/.config/systemd/user` und schaltet die Timer ein.

`vault-fristen`, `konto-aktualisieren` und `daten-sichern` brauchen persönliche Pfade. Sie laden dafür die persönliche Alias-Datei (siehe Persönliche Pfade). Wo diese liegt, steht nicht in der Einheit, sondern je Rechner in einer Ergänzungsdatei `~/.config/systemd/user/NAME.service.d/umgebung.conf`:

    [Service]
    Environment=GEMEINSAME_ALIASE=/home/NAME/Pfad/zur/alias-datei

`einrichten` legt sie an, wenn `GEMEINSAME_ALIASE` in der Shell gesetzt ist, sonst nennt es die fehlende Datei. Eine vorhandene Ergänzung lässt es stehen. Fehlt sie, bricht der Dienst mit „GEMEINSAME_ALIASE: nicht gesetzt“ ab.

`vault-fristen.timer` startet täglich um 7:30 Uhr und zehn Minuten nach dem Anmelden `vault-fristen.service`. Der Dienst ruft `vault-fristen --schreiben` aus dem Repo `vault-assistenz` auf und spiegelt die Fristen aus „Lage“ in den Nextcloud-Kalender „Fristen“. Die zehn Minuten lassen der Nextcloud Zeit, „Lage“ abzugleichen. Mit `Persistent=true` holt systemd einen verpassten Lauf nach, wenn der Rechner um 7:30 Uhr aus war. Der Dienst darf auf mehreren Rechnern laufen, weil `vault-fristen` nur ändert, was abweicht.

    systemctl --user list-timers           # alle Timer mit nächstem Lauf
    journalctl --user -u vault-fristen     # Verlauf der Läufe

`konto-aktualisieren.timer` startet montags um 9 Uhr `konto-aktualisieren.service`, ein verpasster Lauf wird mit `Persistent=true` beim nächsten Anmelden nachgeholt. Der Dienst ruft die Funktion `_konto_aktualisieren` aus einer persönlichen Alias-Datei in der Nextcloud auf, die nacheinander `kontoabruf rohdaten`, `kontoabruf csv` und `kontoauswertung` aufruft. Weil die Bank ohne Angabe nur die letzten 30 Tage liefert, reicht ein Lauf in der Woche mit Abstand. Vorher wartet er bis zu fünf Minuten, bis die API erreichbar ist. Er läuft nur auf `strategy` (`ConditionHost`), damit nicht zwei Rechner zugleich in den CSV-Ordner schreiben. Schlägt ein Lauf fehl, etwa weil die Zustimmung bei der Bank abgelaufen ist, erscheint eine Desktop-Benachrichtigung, die stehen bleibt, bis sie weggeklickt wird. Sie geht über `gdbus` an den Benachrichtigungsdienst, weil `notify-send` nicht überall installiert ist.

    journalctl --user -u konto-aktualisieren     # Verlauf der Läufe
    systemctl --user start konto-aktualisieren   # sofort einmal laufen lassen

`daten-sichern.timer` startet `daten-sichern.service` täglich um 21:15 Uhr, nach dem Ende der Tagesarbeit. Mit `Persistent=true` holt systemd einen verpassten Lauf nach dem nächsten Hochfahren nach. Die Einheit hat `ConditionPathIsMountPoint=/mnt/daten`: Auf einem Rechner ohne dieses Laufwerk überspringt systemd sie, deshalb kann `einrichten` sie überall installieren. Der Dienst läuft mit niedriger Priorität für Rechenzeit und Plattenzugriffe.

`castopod-sichern.service` und `wordpress-sichern.service` haben keinen eigenen Timer. Einmal eingeschaltet, laufen sie jedes Mal vor `daten-sichern.service`, damit der frische Stand mitgesichert wird. Scheitert einer, läuft `daten-sichern` trotzdem. Ohne `~/.config/castopod/zugang.env` oder `~/.config/wordpress/zugang.env` überspringt systemd den jeweiligen Dienst.

    systemctl --user enable castopod-sichern.service wordpress-sichern.service

## Persönliche Pfade

Persönliche Ordner stehen nicht im Repo, weder im Code noch in den Einheiten oder in dieser Beschreibung. Die Werkzeuge lesen sie aus Umgebungsvariablen und brechen mit einem Hinweis ab, wenn eine fehlt:

| Variable | Werkzeug | Inhalt |
|---|---|---|
| `BRIEFVORLAGE` | `brief` | Pfad der Briefvorlage, alternativ `--vorlage` |
| `KONTOABRUF_ORDNER` | `kontoabruf` | Ordner der Kontoexporte mit `kontoabruf.json` |
| `MAILMAN_LISTEN` | `mailman-suche` | Listenverzeichnis |
| `MUSIK_ORDNER` | `musik-player` | Ordner der Musikbibliothek, alternativ `--quelle` |
| `REPOS_ABGLEICH_LISTE` | `repos-abgleich` | Liste der Repos, alternativ `--liste` |
| `TEXTZIEL` | `daten-sichern` | Ordner für das Textarchiv |
| `GEMEINSAME_ALIASE` | `einrichten`, systemd | Ort der persönlichen Alias-Datei, siehe systemd |

Gesetzt werden sie mit `export` in einer persönlichen Alias-Datei, die `~/.bash_aliases` lädt und die auf allen Rechnern gleich ist, etwa in einer Cloud. Ob dabei etwas ins Repo rutscht, zeigt `repos-abgleich` mit `[pruefung]` in seiner Liste.

## Einrichtung

    git clone git@github.com:sozialwelten/werkzeuge.git
    cd werkzeuge
    ./einrichten

`einrichten` legt für jedes Werkzeug einen Verweis in `~/bin` an. Debian und Ubuntu nehmen `~/bin` beim Anmelden automatisch in den Suchpfad auf. Wurde `~/bin` gerade erst angelegt, einmal ab- und wieder anmelden.

Neue Werkzeuge: Datei ohne Endung in diesen Ordner legen, mit `chmod +x` ausführbar machen, committen und `./einrichten` erneut ausführen.

## Lizenz

- `pdf_reduktion`: shrinkpdf von Alfred Klomp, angepasst von Vivek Gite, BSD-3-Clause (Lizenztext in der Datei)
- `jahresuebersicht`: GPL-3.0-or-later, die eingebetteten Symbole aus Tabler Icons von Paweł Kuna unter MIT-Lizenz (Hinweis in der Datei)
- `bestand`, `obsidian_ordnen`, `kontoauswertung`, `kontoabruf`, `post`, `brief`, `cr2`, `matrix-commander-aktualisieren`, `matrix-senden`, `einrichten`, `aliase`, `trialog_abende`, `ablage_bericht`, `mailregeln-abgleich`, `repos-abgleich`, `mbox-suche`, `mailman-suche`, `mailman-archiv-holen`, `man/`, `daten-sichern`, `castopod-sichern`, `castopod/`, `wordpress-sichern`, `wordpress/`, `musik-player`, `tonspur`, `noscribe`, `tmux.conf`, `systemd/`: GPL-3.0-or-later, Lizenztext in `LICENSE`
