=== Patsch9 Food Settings – Lebensmittel ===
Contributors: patsch9
Tags: woocommerce, food, nutrition, ingredients, allergens
Requires at least: 6.7
Tested up to: 7.2
Requires PHP: 8.1
Requires Plugins: woocommerce
WC requires at least: 9.9
Stable tag: 2026.12.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lebensmittelangaben, lokale BLS-Nährwertsuche, Barcodeimport und Rezeptberechnung für WooCommerce.

== Description ==

Erste testbare Version. Zutaten, Allergene, Nährwertdeklaration und weitere Lebensmittelangaben im klassischen WooCommerce-Produkteditor pflegen. Germanized Pro wird nicht benötigt.

Lebensmittel werden direkt über die Produktoption „Lebensmittel (P9)“ in der Kopfzeile der WooCommerce-Produktdaten aktiviert. Erst dann wird der Lebensmitteldaten-Reiter eingeblendet. Für tatsächlich individuell nach Kundenauswahl oder -bestimmung angefertigte Waren kann pro Produkt optional eine verpflichtende Checkout-Bestätigung zum fehlenden Widerrufsrecht nach § 312g Abs. 2 Nr. 1 BGB aktiviert werden. Der Lebensmittelstatus allein aktiviert diese Bestätigung nicht und schließt ein Widerrufsrecht nicht automatisch aus.

Das zusätzliche mehrzeilige Feld „Zutatenhinweise“ nimmt ergänzende Warntexte oder Kakaoangaben auf. Freigegebene Hinweise erscheinen unter der Zutatenliste; Zeilenumbrüche bleiben erhalten. Hinweise werden manuell gepflegt und mit der Deklaration in Bestellpositionen archiviert. Neue oder geänderte Hinweise erfordern eine erneute Freigabe. Ein leeres Feld verändert vorhandene Freigaben nicht.

7.140 BLS-4.0-Einträge (Max Rubner-Institut, CC BY 4.0) sind lokal enthalten. Open Food Facts kann für bewusste Barcodeabfragen aktiviert werden. Nährwerte eigener Rezepturen lassen sich mit Zutatenmengen und fertigem Produktgewicht berechnen. Fehlende Werte werden nicht als null angenommen.

Nutri-Score-Berechnung nach dem aktualisierten Algorithmus 2023. Für eine öffentliche Anzeige sind passende Nutzungsrechte und eigene offizielle Grafiken erforderlich. Importierte Angaben, Allergene und Rezeptvorschläge müssen vor Freigabe selbst überprüft werden.

Kein vollständiger Ersatz für sämtliche Germanized-Pro-Funktionen. Keine Pfandabrechnung, automatische rechtliche Prüfung oder Varianten mit abweichender Zusammensetzung. Umfang, Anleitung und Grenzen: README.md im Repository.

=== External services ===

Open Food Facts, nur nach Aktivierung und bewusstem Barcodeabruf: Barcode, Server-IP und Plugin-Kennung werden an https://world.openfoodfacts.org gesendet. Keine Kunden-, Bestell- oder Rezeptdaten. 24 Stunden Cache, keine Hintergrundsynchronisation oder Browseranfragen von Besuchern. Daten unter ODbL; Bedingungen: https://world.openfoodfacts.org/terms-of-use ; Datenschutz: https://world.openfoodfacts.org/privacy . Keine Bilder werden übernommen.

Die lokale BLS-Suche erzeugt keine externen Abfragen. Datenquelle: Max Rubner-Institut (2025): Bundeslebensmittelschlüssel (BLS), Version 4.0 – Deutsche Nährstoffdatenbank. Karlsruhe. DOI https://doi.org/10.25826/Data20251217-134202-0 ; Lizenz https://creativecommons.org/licenses/by/4.0/ . Auszug auf neun Nährwerte reduziert, fehlende Werte als null, numerische Werte unverändert.

Nutri-Score-Grafiken werden nicht von einem externen Dienst abgerufen. Offizielle Grafiken sind nach Klärung der Nutzungsrechte in der eigenen Mediathek zu hinterlegen. Informationen: https://www.santepubliquefrance.fr/en/nutrition-and-physical-activity/nutri-score .

== Installation ==

1. Installierbares ZIP mit dem Ordner patsch9-foodsettings hochladen und aktivieren.
2. WooCommerce 9.9 oder neuer aktivieren; klassischen Produkteditor verwenden.
3. Produkt öffnen und in der Kopfzeile der Produktdaten „Lebensmittel (P9)“ aktivieren. Danach Produktdaten > Lebensmittel (Patsch9) ausfüllen, Angaben prüfen, Prüffreigabe setzen und speichern.
4. Für tatsächlich individuell angefertigte Waren kann im Lebensmittel-Reiter optional die verpflichtende Checkout-Bestätigung aktiviert werden. Die rechtlichen Voraussetzungen müssen vom Shopbetreiber für das konkrete Produkt geprüft werden.
5. Bei Bedarf WooCommerce > Lebensmitteldaten konfigurieren.

== Frequently Asked Questions ==

= Ist Germanized erforderlich? =

Nein. Grundpreise und andere Shop-Pflichten müssen unabhängig davon eingerichtet werden.

= Schließt die Kennzeichnung als Lebensmittel das Widerrufsrecht aus? =

Nein. Die optionale Checkout-Bestätigung ist getrennt von der Lebensmittelkennzeichnung und darf nur für Waren aktiviert werden, bei denen die gesetzlichen Voraussetzungen tatsächlich erfüllt sind. Das Plugin trifft keine automatische rechtliche Einzelfallentscheidung.

= Funktioniert die Checkout-Bestätigung auch im Checkout-Block? =

Ja. Patsch9 Food Settings setzt dafür WooCommerce 9.9 oder neuer voraus, weil die produktabhängige Pflicht-/Sichtbarkeitslogik der Additional Checkout Fields API ab dieser Version verfügbar ist. Zusätzlich prüft das Plugin die Bestätigung serverseitig beim Store-API-Checkout. Der klassische Checkout wird ebenfalls unterstützt. Die Bestätigung wird mit Zeitpunkt, Wortlaut, Checkout-Typ und betroffenen Produkt-IDs an der Bestellung dokumentiert.

= Sind Zutaten und Allergene automatisch verlässlich? =

Nein. BLS-Daten enthalten keine belastbare Allergenliste, OFF ist eine Community-Datenbank. Zutaten und Allergene müssen fachlich geprüft und korrekt hervorgehoben werden.

= Funktioniert das mit variablen Produkten? =

Nur mit ausdrücklich bestätigten identischen Zutaten, Nährwerten und Füllmengen aller Varianten. Andernfalls getrennte einfache Produkte anlegen.

= Werden private Rezeptmengen öffentlich ausgegeben? =

Nein. Öffentlich erscheinen ausschließlich freigegebene Deklarationen und Quellenangaben. Administratoren und Benutzer mit Produktbearbeitungsrechten haben Zugriff auf die Rezeptur.

== Changelog ==

= 2026.12.1 =
* Verkaufsschutz bei inkompatiblem WooCommerce und optional für nicht freigegebene Lebensmittelangaben.
* Checkout-Bedingungen aus den tatsächlichen Warenkorbprodukten statt eines gemeinsam überschreibbaren Produktindex.
* Übersetzbares Frontend und Datenquellen mit deutschem Sprachkatalog; optionale Deinstallation erhält Bestell-Snapshots.
* CI-Prüfungen für PHP 8.5/8.6, feste Produktionsversionen, wöchentliche Kompatibilitätstests und Prüfung versionierter Releasepakete.

= 2026.11.1 =
* Lebensmittel-Aktivierung in die WooCommerce-Produktkopfzeile verschoben; der Lebensmitteldaten-Reiter erscheint nur für aktivierte Produkte.
* Optionale verpflichtende Checkout-Bestätigung für tatsächlich individuell angefertigte Waren im klassischen Checkout und Checkout Block ergänzt; finale Store-API-Prüfung erfolgt serverseitig.
* WooCommerce 9.9 ist Mindestversion; ältere Versionen werden fail-closed abgewiesen, damit die Checkout-Pflicht nicht umgangen werden kann.
* Produktindex und Editor-Wiederherstellung für Entwürfe, Varianten und Validierungsfehler gehärtet; Checkout-Rechtsoptionen entziehen nicht die Freigabe der Lebensmitteldaten.
* Open-Food-Facts-Fallbacks, AJAX-Fehlerbehandlung und Dezimaldarstellung sehr kleiner berechneter Werte verbessert; widersprüchliche Dichteumrechnungen werden abgewiesen.
* Mehrzeilige Zutatenhinweise für Warntexte/Kakaoangaben ergänzt und in Freigabe sowie Bestell-Snapshots integriert.
* Widersprüchliche BLS-Nährwerte bleiben sichtbar und editierbar; passwortgeschützte Produktangaben und Logo-Auswahl weiter abgesichert.
* GitHub-Releases mit geprüftem Installationspaket, SHA-256-Prüfsumme, PHP-/WooCommerce-Integrationstests und strengem WordPress Plugin Check.

= 0.1.0 =
* Erste Implementierung: Lebensmittelfelder, BLS-4.0-Datensatz, OFF-v3-Import, Rezepteditor, Nutri-Score-2023-Rechner und Prüffreigabe.