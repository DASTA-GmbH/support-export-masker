# One order, two email mentions · Eine Bestellung, zwei Adressvorkommen

[English](#english) · [Deutsch](#deutsch)

## English

Run these commands from the repository root with PHP 8.2–8.x.

```sh
php bin/mask.php examples/support.csv
php bin/mask.php examples/reordered.csv
```

Check the headers. The ticket becomes `[TICKET]` in both files. The order stays `1042` in the last column of the first file and `001042` in the first column of the second. Import that column as text.

**What if the ticket also has a note?** Keep it separate. The CLI rejects a fourth column. Mark the name and both email occurrences in this fictional note by hand.

> Alex Example asked about order 1042. Reply to alex@example.org and send a copy to alex@example.org.

If a text filter masks only the addresses, score two exact matches, one missed name and zero false positives. If it also masks `1042`, count one false positive because this exercise requires the order reference. Keeping that reference can still identify someone. Review the note and order before sharing. The [text masking benchmark](https://www.dasta-gmbh.de/en/insights/text-masking-benchmark/) explains how to score each occurrence separately.

## Deutsch

Führen Sie die beiden Befehle oben mit PHP 8.2 bis 8.x im Projektverzeichnis aus. Prüfen Sie die Spaltennamen. In beiden Dateien wird das Ticket zu `[TICKET]`. Die Bestellung bleibt in [support.csv](support.csv) als `1042` in der letzten Spalte und in [reordered.csv](reordered.csv) als `001042` in der ersten erhalten. Importieren Sie die Spalte als Text.

**Was passiert mit einer Ticketnotiz?** Prüfen Sie sie separat. Das Kommandozeilenprogramm lehnt eine vierte Spalte ab. Markieren Sie in dieser fiktiven Notiz von Hand den Namen und beide Vorkommen der Adresse.

> Alex Beispiel fragt nach Bestellung 1042. Antwort an alex@example.org und Kopie an alex@example.org.

Maskiert ein Textfilter nur die Adressen, zählen Sie zwei exakte Treffer, einen übersehenen Namen und keinen Fehlalarm. Ersetzt er zusätzlich `1042`, kommt ein Fehlalarm hinzu, weil der Abgleich die Bestellnummer braucht. Sie kann dennoch eine Person erkennbar machen. Prüfen Sie Notiz und Bestellung vor der Weitergabe. Der [Prüfsatz zur Textmaskierung](https://www.dasta-gmbh.de/wissen/datenschutz-benchmark/) zeigt, wie Sie jede Textstelle einzeln bewerten.
