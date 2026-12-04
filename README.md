# Rahel Schmid Hypnosetherapie – WordPress-Theme

Eigenes Theme für die neue Webseite von Dr. Rahel Schmid, Hypnosetherapie St. Gallen (rahel-schmid.ch).
Umsetzung des abgenommenen Entwurfs «Website – Variante C» (Salbei), für Desktop, Tablet und Mobile.

## Lokal
- Local-Seite: `rahel-schmid` → http://rahel-schmid.local
- Theme-Ordner: `app/public/wp-content/themes/rahel-schmid` (dieses Repo)
- Beim Aktivieren legt das Theme alle Seiten an (inkl. der zehn Themenseiten unter `/hypnosetherapie/…`),
  setzt die Startseite und schöne Permalinks.

## Inhalte pflegen (ohne Plugins)
- **Live bearbeiten:** eingeloggt die Webseite öffnen → unten rechts «Seite bearbeiten».
- **Formular:** Seiten → Seite öffnen → «Inhalte dieser Seite». Leere Felder zeigen den Text aus dem Entwurf.
- **Rabatt-Banner:** Seiten → Startseite → Rabatt-Banner. Verschwindet nach dem Enddatum automatisch, lässt sich auch von Hand ausblenden.
- **Kontaktdaten & Empfänger des Formulars:** Seiten → Kontakt.
- **FAQ:** Antworten, die mit `[` beginnen (Platzhalter), werden nicht angezeigt.

## Aufbau
- `inc/themen.php` – die zehn Themen mit Rahels Texten, Studien und Quellen
- `inc/inhalte.php` – alle Felder und Standardtexte der Seiten
- `inc/felder.php` – Feldsystem und Live-Bearbeitung
- `inc/seo.php` – Titel, Beschreibung, Canonical, Open Graph, JSON-LD (LocalBusiness, Person, FAQ, Service, Brotkrumen), Sitemap, llms.txt, Weiterleitungen der alten Adressen (/about, /faqs)
- `inc/kontaktformular.php` – Formular mit Spamschutz (Versand per wp_mail; für zuverlässigen Versand «WP Mail SMTP» mit dem Postfach der Domain)
- Schriften Inter / Inter Tight lokal (SIL Open Font License), keine externen Dienste. Google Maps lädt erst nach Klick.

## Deployment
Push auf `main` → GitHub Action überträgt das Theme per rsync/SSH zum Hosting.
Die Action ist vorbereitet, aber deaktiviert, bis Hosting und Secrets eingerichtet sind.

Nur Code liegt im Repo. Inhalte, Uploads, Plugins und Datenbank bleiben in WordPress.
