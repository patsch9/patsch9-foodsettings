# Umsetzung des Reviews vom 01.12.2026

Releaseziel: 2026.12.1. Kein Release-Tag und keine produktive Veröffentlichung wurden durch diese Implementierung ausgelöst.

## Vorgehensweise

Ausgangsstand des main-Branches dokumentiert, vorhandene Prüfungen ausgeführt und den Originalbericht jeder Korrektur zugrunde gelegt. Änderungen erfolgen in einem eigenen Branch. Fachliche Schutzmechanismen werden serverseitig durchgesetzt.

## Finding-Zuordnung

| Finding | Umsetzung | Validierung |
| --- | --- | --- |
| FS-01 | Minimaler versionsunabhängiger SalesGuard wird bei nicht unterstütztem WooCommerce vor dem Bootstrap-Abbruch registriert; er schützt erforderliche Produkte/Varianten und bestehende Warenkörbe. | tests/test-review-20261201.php |
| FS-02 | Gemeinsamer Optionsindex entfällt als Entscheidungsgrundlage. Produkt- und Elternmetadaten der tatsächlichen Warenkorbpositionen bestimmen die Pflichtbestätigung. | tests/test-review-20261201.php; tests/test-checkout-integration.php |
| FS-03 | Konstant großes Checkout-Schema verwendet serverseitige Cart-Erweiterungsdaten. Keine vollständige Produkt-/Variantenabfrage beim WooCommerce-Start. | tests/test-review-20261201.php |
| FS-04 | Optionale Verkaufssperre verwendet Freigabe und vorhandene publication_errors; eine vollständig weggelassene optionale Nährwerttabelle bleibt zulässig. Editor zeigt Prüfbedarf. | tests/test-review-20261201.php |
| FS-05 | Frontend, Nährwert-/Allergenlabels und Quellenmeldungen haben englische übersetzbare Quelltexte mit deutschem PO/MO/POT. Frischer WP-CLI-POT wird in CI abgeglichen. Bestehende deutsche Admin-msgids bleiben übersetzbar und können redaktionell weiter vereinheitlicht werden. | tests/check-translations.py; frischer WP-CLI-POT |
| FS-06 | Explizite Deinstallation mit optionaler Löschung von Einstellungen, Produktdaten und gespeicherten Entwürfen/Transients. Bestell-Snapshots bleiben erhalten. | Paketgrenzen und uninstall.php |
| BASE-CI-01 | Kompatible Aktualisierung des Testwerkzeugs und eng begrenzter isomorphic-git-Override. High-/Critical-Auditgrenze bleibt unverändert. | Frisches npm ci; npm audit --audit-level=high; drei DOM-Suites |

## Gemeinsame Findings

- ALL-01: HPOS-/Block-Deklarationen vervollständigt. Ein Versionsheader allein gilt nicht als Kompatibilitätsnachweis; das Produktionsprofil prüft WordPress 7.1.5/WooCommerce 11.3.1.
- ALL-02: Syntax-/Domänentests umfassen zusätzlich PHP 8.5/8.6. Die bisherigen Mindestversionen bleiben zunächst erhalten; eine Anhebung ist eine gesondert anzukündigende inkompatible Änderung.
- CI-01: Wöchentlicher Kompatibilitätslauf auf main, zusätzlich zu Pull Requests und manuellem Start.
- CI-02: Releaseprüfungen installieren das tatsächlich erzeugte versionierte Paket; Veröffentlichung hängt von bestandenen Prüfungen ab.
- CI-03: Festes Produktionsprofil, Minimum, aktuelles/neues PHP, Latest und WordPress-Vorabprofil. CPT und HPOS werden getrennt geprüft; ausgeführte Versionen stehen im Jobprotokoll.

## Sicherheit und Grenzen

Die Verschlüsselung gespeicherter API-Schlüssel schützt einen isolierten Datenbankabzug. Wer Datenbank und WordPress-Salts bzw. den gesamten Host besitzt, kann die Schlüssel weiterhin entschlüsseln. Bei Salt-Wechsel müssen sie neu eingegeben werden; fehlerhafte Entschlüsselung verwendet keinen unlesbaren Wert als Schlüssel. Konstanten in wp-config.php bleiben eine unterstützte Bereitstellungsoption.

Google-Routes-Schlüssel zusätzlich im Google-Projekt auf die tatsächlich benötigte API und, wo möglich, Server-IP beschränken. Quoten und Budgetbenachrichtigungen im Google-Projekt konfigurieren; eine Budgetbenachrichtigung ist keine garantierte harte Kostensperre.

Historische Bestellmetadaten werden bei optionaler Datenbereinigung erhalten. Transients in einem externen Cache laufen nach ihrer bestehenden TTL aus; fremde Cache-Inhalte werden nicht pauschal gelöscht.

## Prüfnachweis

Lokale Syntax-/Fach-/DOM-/Paketprüfungen und GitHub-Integrationsprüfungen werden getrennt dokumentiert. Der vollständige Abschlussnachweis folgt nach den CI-Läufen des finalen Commits. Noch laufende oder fehlende Prüfungen gelten nicht als bestanden.
