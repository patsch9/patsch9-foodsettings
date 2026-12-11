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
| FS-06 | Explizite Deinstallation mit optionaler Löschung von Einstellungen, Produktdaten und gespeicherten Entwürfen/Transients. Bestell-Snapshots bleiben erhalten. | tests/test-lifecycle-integration.php am installierten Paket |
| BASE-CI-01 | Kompatible Aktualisierung des Testwerkzeugs und eng begrenzter isomorphic-git-Override. High-/Critical-Auditgrenze bleibt unverändert. | Frisches npm ci; npm audit --audit-level=high; drei DOM-Suites |

## Gemeinsame Findings

- ALL-01: HPOS-/Block-Deklarationen vervollständigt; WC tested up to nach erfolgreicher Prüfung auf 11.3.1 aktualisiert. Das Produktionsprofil prüft WordPress 7.1.5/WooCommerce 11.3.1.
- ALL-02: Syntax-/Domänentests umfassen zusätzlich PHP 8.5/8.6. Die bisherigen Mindestversionen bleiben zunächst erhalten; eine Anhebung ist eine gesondert anzukündigende inkompatible Änderung.
- CI-01: Wöchentlicher Kompatibilitätslauf auf main, zusätzlich zu Pull Requests und manuellem Start.
- CI-02: Releaseprüfungen installieren das tatsächlich erzeugte versionierte Paket; Veröffentlichung hängt von bestandenen Prüfungen ab.
- CI-03: Festes Produktionsprofil, Minimum, aktuelles/neues PHP, Latest und WordPress-Vorabprofil. CPT und HPOS werden getrennt geprüft; ausgeführte Versionen stehen im Jobprotokoll.

## Sicherheit und Grenzen

Die strengere Verkaufssperre und Datenlöschung sind ausdrücklich optional. Eine fehlende optionale Nährwerttabelle erzeugt keine pauschale Verkaufssperre. Historische Lebensmittelangaben in Bestellpositionen werden bei Deinstallation erhalten. Transients in externen Caches laufen nach ihrer bestehenden TTL aus. Das aktualisierte Testwerkzeug besitzt keine High-/Critical-Auditbefunde; sieben moderate Befunde verbleiben in Entwicklungsabhängigkeiten und werden nicht mit dem Plugin ausgeliefert. Die Auditgrenze bleibt unverändert.

## Prüfnachweis

- Native PHP-Syntax-/Domänentests PHP 8.1–8.6, drei DOM-Suites, frischer gettext-Abgleich, Paket-/Gate-Tests, npm Audit und strikter Plugin Check bestanden.
- Echte WordPress-/MariaDB-Tests prüfen Checkout-/Store-API-Pflichtbestätigung, konstantes Feldschema und Warenkorbdaten sowie Produkt-/Variantenregeln.
- Der Deinstallationstest prüft am installierten Paket, dass ausdrücklich freigegebene Produkt-/Optionsbereinigung historische Bestell-Snapshots erhält. Auch das Mindestprofil mit WooCommerce 9.9.0 wurde tatsächlich ausgeführt.

Die [vollständige Kompatibilitätsmatrix](https://github.com/patsch9/patsch9-foodsettings/actions/runs/46617034918) umfasst zwölf erfolgreiche native Integrationsjobs: sechs Profile jeweils in CPT und HPOS. Profile: deklariertes Minimum, Produktion (WP 7.1.5/WC 11.3.1/PHP 8.4), PHP 8.5, PHP 8.6, Latest sowie WP 7.2-RC3. Versionsstände stehen im jeweiligen Jobprotokoll. Pull Requests verwenden anschließend das kleinere verpflichtende Produktionsprofil; die vollständige Matrix läuft wöchentlich und manuell.

Die finalen PR-Prüfungen sind im Checks-Bereich des Pull Requests nachvollziehbar. Kein Release-Tag, WordPress.org-Upload oder produktiver Shoptest wurde ausgeführt. Releaseworkflows sind so verknüpft, dass das tatsächlich versionierte Paket vor Veröffentlichung installiert, in CPT/HPOS geprüft und dem strikten Plugin Check unterzogen wird.

CI-Werkzeuge: Jeder native WP-CLI-Prüfpfad kontrolliert die tatsächlich installierte Version. Falls setup-php den Tooldownload nicht erfolgreich abgeschlossen hat, wird ausschließlich WP-CLI 2.12.0 aus dem offiziellen Release mit festgelegter SHA-256-Prüfsumme geladen. Fehler beim Download, Hash oder Versionsabgleich bleiben verpflichtend fehlschlagend.
