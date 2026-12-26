# Support Export Masker

[Übung zum Datenschutz-Check](https://www.dasta-gmbh.de/wissen/datenschutz-check/#support-export-masker)

Ticket und Bestellung haben beide die Nummer 1042. Ein Ersetzen aller Treffer würde den Bestellbezug löschen. Die Bibliothek entscheidet anhand der Spaltennamen und arbeitet lokal.

Im entpackten Verzeichnis reichen PHP 8.2 bis 8.x und zwei Befehle.

```sh
php bin/mask.php examples/support.csv
php bin/mask.php examples/reordered.csv
```

Im ersten Ergebnis steht unter ticket_id die Markierung [TICKET]. Unter order_id bleibt 1042 erhalten. Im zweiten Beispiel steht die Bestellnummer 001042 vorn. Beim Import in eine Tabellenkalkulation diese Spalte als Text einlesen.

Nach der Aufnahme in Packagist lässt sich die Bibliothek mit `composer require dasta-gmbh/support-export-masker:0.1.0` einbinden. Das [PHP-Beispiel](README.md) verwendet die Methode `Masker::maskCsv`.

## Voraussetzungen und Grenzen

Erwartet werden genau die Spalten email, ticket_id und order_id in beliebiger Reihenfolge und in der angegebenen Schreibweise. Die Datei enthält 1 bis 10.000 Datenzeilen und höchstens 2 MiB. UTF-8 mit optionaler BOM, Komma als Trennzeichen und LF oder CRLF als Zeilenende verwenden. Anführungszeichen innerhalb eines in Anführungszeichen gesetzten Feldes verdoppeln. Leerzeilen, mehrzeilige Felder und Tabulatoren werden abgelehnt.

Auch leere E-Mail- und Ticketfelder erhalten feste Markierungen. Die Bestellnummer muss aus 1 bis 32 Ziffern von 0 bis 9 bestehen. Das Ergebnis behält die Spaltenfolge und verwendet LF ohne BOM. Bei fehlenden, doppelten oder zusätzlichen Feldern und anderen Eingabefehlern gibt es kein Teilergebnis. Die Bibliothek wirft eine InvalidArgumentException. Das Kommandozeilenprogramm meldet Erfolg mit 0, Eingabefehler mit 2 und erkannte Schreibfehler mit 3. Ausgabe nie auf die Eingabedatei umleiten.

Prüfen Sie zuerst die Zuordnung der Spalten. Eine Telefonnummer im Feld order_id könnte die Ziffernprüfung bestehen. Auch die Bestellnummer kann eine Person identifizierbar machen. Eine Weitergabe erfordert daher eine eigene Prüfung. Die Maskierung gewährleistet keine Anonymisierung. Verwenden Sie für öffentliche Fehlerberichte ausschließlich erfundene Daten.
