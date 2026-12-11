<?php
/**
 * Felder der Seiten (Seiten-Editor → «Inhalte dieser Seite»).
 * Format je Feld: key => [ Bezeichnung, Typ, Standardtext, Hilfetext ]
 * Die Standardtexte sind die Texte aus dem abgenommenen Entwurf «Website – Variante C».
 */
defined( 'ABSPATH' ) || exit;

function rs_seiten_felder(): array {
	static $f = null;
	if ( null !== $f ) {
		return $f;
	}
	$h = fn( $l ) => [ $l, 'heading' ];
	$t = fn( $l, $d = '', $help = '' ) => [ $l, 'text', $d, $help ];
	$r = fn( $l, $d = '', $help = '' ) => [ $l, 'rich', $d, $help ];
	$a = fn( $l, $d = '', $help = '' ) => [ $l, 'textarea', $d, $help ];
	$i = fn( $l, $help = '' ) => [ $l, 'image', '', $help ];
	$c = fn( $l, $help = '' ) => [ $l, 'checkbox', '', $help ];

	$absatz = 'Leerzeile = neuer Absatz. Zeilen, die mit «- » beginnen, werden zur Aufzählung.';

	$f = [
		'startseite' => [ 'felder' => [
			'_rabatt'       => $h( 'Rabatt-Banner (oben auf allen Seiten)' ),
			'rabatt_aus'    => $c( 'Rabatt-Banner ausblenden' ),
			'rabatt_bis'    => $t( 'Anzeigen bis (Datum)', '31.12.2026', 'Format TT.MM.JJJJ. Nach diesem Tag verschwindet das Banner automatisch. Leer = ohne Enddatum.' ),
			'rabatt_wert'   => $t( 'Rabatt (fett)', '10 % Jubiläumsrabatt' ),
			'rabatt_text'   => $t( 'Text', 'auf deine Hypnosebuchung · Aktionszeitraum 01.12. – 31.12.2026' ),
			'rabatt_link'   => $t( 'Linktext', 'Termin sichern →' ),
			'_hero'         => $h( 'Kopfbereich' ),
			'portrait'      => $i( 'Porträt (wird auf allen Seiten verwendet)', 'Hochformat, etwa 4:5. Leer = Foto aus dem Theme.' ),
			'hero_eyebrow'  => $t( 'Überzeile', 'Dr. Rahel Schmid · Hypnosetherapeutin' ),
			'hero_titel'    => $t( 'Titel', 'Hypnose in St. Gallen' ),
			'hero_text'     => $a( 'Einleitung', 'Lerne Hypnose als sanfte, wirkungsvolle Methode kennen. Ich begleite Erwachsene, Kinder und Jugendliche bei Stress, Schlafstörungen, Ängsten und weiteren Anliegen – wissenschaftlich fundiert, achtsam und mit klarer ethischer Haltung. In meiner Praxis an der Linsebühlstrasse 48, für die ganze Region Wil bis Rorschach.' ),
			'hero_btn1'     => $t( 'Button 1', 'Kostenloses Erstgespräch buchen' ),
			'hero_btn2'     => $t( 'Button 2', 'Wobei Hypnose unterstützt' ),
			'_trust'        => $h( 'Leiste mit vier Angaben' ),
			'trust_1_titel' => $t( 'Angabe 1 – gross', 'Dr. rer. nat.' ),
			'trust_1_text'  => $t( 'Angabe 1 – klein', 'Universität Salzburg' ),
			'trust_2_titel' => $t( 'Angabe 2 – gross', 'VSH & NGH' ),
			'trust_2_text'  => $t( 'Angabe 2 – klein', 'Diplomierte Hypnosetherapeutin' ),
			'trust_3_titel' => $t( 'Angabe 3 – gross', 'SNF-Forschung' ),
			'trust_3_text'  => $t( 'Angabe 3 – klein', 'Prüfungsangst bei Jugendlichen' ),
			'trust_4_titel' => $t( 'Angabe 4 – gross', 'CHF 150 / Std.' ),
			'trust_4_text'  => $t( 'Angabe 4 – klein', 'Lernende & Studierende CHF 100' ),
			'_anliegen'        => $h( '«Wobei Hypnose unterstützen kann» (Themen selbst auf den Themenseiten pflegen)' ),
			'anliegen_titel'   => $t( 'Titel', 'Wobei Hypnose unterstützen kann' ),
			'anliegen_hinweis' => $t( 'Hinweis', 'Klicke auf ein Thema, um mehr zu erfahren.' ),
			'_angebot'         => $h( 'Angebot' ),
			'angebot_eyebrow'  => $t( 'Überzeile', 'Angebot' ),
			'angebot_titel'    => $t( 'Titel', 'Für Privatpersonen, Unternehmen und Sportvereine' ),
			'ang_1_titel'      => $t( 'Karte 1 – Titel', 'Privatpersonen' ),
			'ang_1_text'       => $r( 'Karte 1 – Text', 'Hypnosetherapie für Erwachsene, Kinder und Jugendliche – und Wellnesshypnose für mehr Ruhe, Vertrauen oder Zuversicht.' ),
			'ang_1_preis'      => $t( 'Karte 1 – Preis', 'ab CHF 100 / Std.' ),
			'ang_1_link'       => $t( 'Karte 1 – Link', 'Zum Angebot →' ),
			'ang_2_titel'      => $t( 'Karte 2 – Titel', 'Unternehmen' ),
			'ang_2_text'       => $r( 'Karte 2 – Text', '*Vorträge & Workshops* zu mentaler Gesundheit, Resilienz und Hypnose – sowie vertrauliche Hypnosetherapie für Mitarbeitende.' ),
			'ang_2_preis'      => $t( 'Karte 2 – Preis', 'Preis auf Anfrage · ab CHF 500 / Halbtag' ),
			'ang_2_link'       => $t( 'Karte 2 – Link', 'Vortrag oder Workshop anfragen →' ),
			'ang_3_titel'      => $t( 'Karte 3 – Titel', 'Sportvereine' ),
			'ang_3_text'       => $r( 'Karte 3 – Text', 'Hypnose im Sport: mentale Stärke, Fokus und Gelassenheit für Sportler:innen – einzeln oder als Team-Workshop.' ),
			'ang_3_preis'      => $t( 'Karte 3 – Preis', 'ab CHF 150 / Std.' ),
			'ang_3_link'       => $t( 'Karte 3 – Link', 'Zum Angebot →' ),
			'_wissen'          => $h( 'Grüner Bereich «Hypnose ist ein natürlicher Zustand»' ),
			'wissen_titel'     => $t( 'Titel', 'Hypnose ist ein natürlicher Zustand.' ),
			'wissen_text'      => $a( 'Text', 'In Hypnose bist du entspannt und zugleich fokussiert – ähnlich wie kurz vor dem Einschlafen. Du bleibst ansprechbar und behältst jederzeit die Kontrolle. Hypnosetherapie stützt sich auf Psychologie, Medizin und Neurowissenschaft und ergänzt ärztliche Behandlung, ohne sie zu ersetzen.' ),
			'wissen_link'      => $t( 'Link', 'Mehr über Hypnosetherapie →' ),
			'studien_titel'    => $t( 'Studienlage – Überschrift', 'Studienlage' ),
			'studienlage'      => $a( 'Studienlage (eine Zeile pro Studie: Thema | Quelle)', "Prüfungsangst | z.B. Pachaiappan et al., 2023\nAngstzustände | z.B. Valentine et al., 2019\nRauchstopp | z.B. Ekanayake & Elkins, 2025\nKlinische Schmerzen | z.B. Milling et al., 2021" ),
			'_ueber'           => $h( 'Über mich' ),
			'ueber_eyebrow'    => $t( 'Überzeile', 'Über mich' ),
			'ueber_titel'      => $t( 'Titel', 'Dr. Rahel Schmid' ),
			'ueber_text'       => $a( 'Text', "Ich bin ausgebildete Oberstufenlehrerin, habe in Didaktik der Naturwissenschaften an der Universität Salzburg promoviert und lehre und forsche an der Pädagogischen Hochschule St. Gallen – zuletzt in einem SNF-Projekt zu Prüfungsangst, Schulabsentismus und Wohlbefinden von Jugendlichen.\n\nAls diplomierte Hypnosetherapeutin (VSH, NGH) arbeite ich nach dem Ethik-Codex des VSH. Mein Grundsatz: Jeder Mensch bringt die Fähigkeiten für positive Veränderung bereits mit.", $absatz ),
			'ueber_link'       => $t( 'Link', 'Werdegang & Diplome →' ),
			'_praxis'          => $h( 'Praxis' ),
			'praxis_eyebrow'   => $t( 'Überzeile', 'Praxis' ),
			'praxis_titel'     => $r( 'Titel', "Linsebühlstrasse 48,\n9000 St. Gallen" ),
			'praxis_text'      => $a( 'Text', 'Gut erreichbar mit dem ÖV (Marktplatz Bohl, S21 bis Spisertor) und mit dem Auto über die Parkhäuser Spisertor, Burggraben oder Brühltor.' ),
			'praxis_link'      => $t( 'Link', 'Anreise & Kontakt →' ),
		] ],

		'hypnosetherapie' => [ 'felder' => [
			'_hero'          => $h( 'Kopfbereich' ),
			'hero_eyebrow'   => $t( 'Überzeile', 'Hypnosetherapie' ),
			'hero_titel'     => $t( 'Titel', 'Hypnosetherapie in St. Gallen' ),
			'hero_text'      => $a( 'Einleitung', "Hypnose ist ein natürlicher Zustand, in dem man geistig entspannt und gleichzeitig fokussiert ist. Dabei ist die kritische Instanz des Bewusstseins weniger aktiv, wodurch persönliche Themen und Anliegen im Unterbewusstsein neu bewertet und bearbeitet werden können.\n\nDie sogenannte Trance beschreibt den Zustand zwischen Wachsein und Schlaf, den wir täglich ganz natürlich erleben: Beim Einschlafen, Aufwachen oder auch während repetitiver Tätigkeiten wie Putzen, Joggen oder Gartenarbeit. In der Hypnosetherapie wird dieser Zustand gezielt genutzt, um positive innere Prozesse zu fördern.", $absatz ),
			'_themen'        => $h( 'Themen (Texte auf den Themenseiten pflegen)' ),
			'themen_titel'   => $t( 'Titel', 'Wobei Hypnose unterstützen kann' ),
			'themen_text'    => $a( 'Text', 'Hypnose ist vielseitig einsetzbar, sowohl bei Erwachsenen als auch bei Kindern. Auch im Sportbereich wird sie erfolgreich genutzt.' ),
			'_wissen'        => $h( 'Wirkung und Wissenschaft' ),
			'wissen_titel'   => $t( 'Titel', 'Wirkung und Wissenschaft' ),
			'wissen_text'    => $a( 'Text', 'Hypnose ist eine komplementärmedizinische Methode, die auf wissenschaftlichen Erkenntnissen aus Psychologie, Medizin und Neurowissenschaft basiert. Ihre Wirksamkeit ist in vielen Bereichen gut erforscht und belegt, etwa bei der:' ),
			'studien'        => $a( 'Studien (eine Zeile pro Studie: Thema | Quelle)', rs_studien_text() ),
			'quellen_titel'  => $t( 'Quellen – Überschrift', 'Quellen' ),
			'quellen'        => $a( 'Quellen (eine pro Zeile, _kursiv_ zwischen Unterstrichen)', rs_quellen_standard() ),
		] ],

		'angebot' => [ 'felder' => [
			'_hero'           => $h( 'Kopfbereich' ),
			'hero_eyebrow'    => $t( 'Überzeile', 'Angebot' ),
			'hero_titel'      => $t( 'Titel', 'Angebot – Hypnosetherapie St. Gallen' ),
			'seg_1'           => $t( 'Umschalter 1', 'Privatpersonen' ),
			'seg_2'           => $t( 'Umschalter 2', 'Unternehmen' ),
			'seg_3'           => $t( 'Umschalter 3', 'Sportvereine' ),
			'_privat'         => $h( '01 Privatperson' ),
			'privat_titel'    => $t( 'Titel', 'Privatperson' ),
			'hyp_titel'       => $t( 'Hypnosetherapie – Titel', 'Hypnosetherapie' ),
			'hyp_text'        => $a( 'Hypnosetherapie – Text', 'Möchtest du Ängste oder Phobien loswerden, persönlich wachsen, Blockaden lösen, Gewicht verlieren oder mit dem Rauchen aufhören? Hypnosetherapie ermöglicht es, tief verankerte Muster, Überzeugungen und Blockaden dort zu erreichen, wo sie entstanden sind – im Unterbewusstsein. Hypnose ist vielseitig einsetzbar, sowohl bei Erwachsenen als auch bei Kindern.' ),
			'hyp_text2'       => $a( 'Hypnosetherapie – Text unter den Themen', 'Kontaktiere mich bei Fragen gerne kostenlos.' ),
			'hyp_btn'         => $t( 'Hypnosetherapie – Button', 'Kostenloses Erstgespräch buchen' ),
			'well_badge'      => $t( 'Wellnesshypnose – Etikett', 'rund 30 Minuten' ),
			'well_titel'      => $t( 'Wellnesshypnose – Titel', 'Wellnesshypnose' ),
			'well_text'       => $a( 'Wellnesshypnose – Text', "Welches Gefühl möchtest du wieder mehr in dein Leben einladen? Wünschst du dir mehr Ruhe im Alltag, mehr Vertrauen in dich selbst oder eine Extraportion Zuversicht? Die Wellnesshypnose ist dein persönliches Spa für den Geist – ein Kurzurlaub für die Seele, bei dem du dir rund 30 Minuten Zeit ganz für dich nimmst.\n\nIn einer wohltuenden Entspannung lenken wir deine Aufmerksamkeit nach innen und widmen uns deinem persönlichen Wunschgefühl. Mithilfe deiner eigenen Ressourcen kannst du dieses bewusst erleben und in dir stärken, damit es dich auch im Alltag begleiten kann. Schenke dir diesen Moment – ganz für dich.", $absatz ),
			'well_btn'        => $t( 'Wellnesshypnose – Button', 'Wellnesshypnose buchen' ),
			'privat_preise'   => $a( 'Preise (eine Zeile pro Preis: Bezeichnung | Preis)', "Erwachsene und Kinder (mit Eltern) | Pro Stunde CHF 150\nLernende, Gymnasiast:innen und Studierende | Pro Stunde CHF 100" ),
			'_unternehmen'    => $h( '02 Unternehmen' ),
			'unt_titel'       => $t( 'Titel', 'Unternehmen' ),
			'vw_titel'        => $t( 'Vorträge – Titel', 'Vorträge & Workshops' ),
			'vw_text'         => $a( 'Vorträge – Text', "Mentale Gesundheit, Resilienz und ein bewusster Umgang mit den eigenen Ressourcen gewinnen in der heutigen Arbeitswelt zunehmend an Bedeutung. Mit meinen Vorträgen und Workshops rund um das Thema Hypnose eröffne ich Ihren Mitarbeitenden neue Perspektiven und zeige auf, wie sie die Kraft des eigenen Unterbewusstseins für sich nutzen können.\n\nDabei verbinde ich fundierte theoretische Einblicke mit praktischen Erfahrungen. Die Teilnehmenden erfahren, was Hypnose eigentlich ist, wie sie funktioniert und welches Potenzial in unseren eigenen Ressourcen steckt. Sie erhalten die Möglichkeit, Hypnose selbst zu erleben und zu entdecken, wie sie positive Gefühle bewusst stärken und gezielt abrufen können.\n\nMeine Vorträge und Workshops eignen sich ideal als Impuls im Rahmen des betrieblichen Gesundheitsmanagements, für Gesundheitstage, Teamanlässe oder interne Weiterbildungen. Gerne gestalte ich den Inhalt passend zu Ihrem Unternehmen und Ihren individuellen Bedürfnissen.", $absatz ),
			'vw_preise'       => $a( 'Vorträge – Preis (Bezeichnung | Preis)', 'Der Preis richtet sich nach Umfang und Dauer. | Individuelles Angebot' ),
			'vw_btn'          => $t( 'Vorträge – Button', 'Vortrag oder Workshop anfragen' ),
			'ma_titel'        => $t( 'Mitarbeitende – Titel', 'Hypnosetherapie für Mitarbeitende' ),
			'ma_text'         => $a( 'Mitarbeitende – Text', "In einer Arbeitswelt, die von stetigem Wandel und hohen Anforderungen geprägt ist, wird mentale Gesundheit zunehmend zum Erfolgsfaktor. Mit Hypnosetherapie bieten Sie Ihrem Team eine wirksame Möglichkeit, mentale Stärke, Resilienz und Wohlbefinden zu fördern.\n\nIhre Mitarbeitenden haben die Möglichkeit, vertraulich Hypnosesitzungen in Anspruch zu nehmen. Dieses Angebot schafft Raum für individuelle Themen, unterstützt die persönliche Entwicklung und stärkt die mentale Gesundheit. Gleichzeitig positionieren Sie sich als moderne Arbeitgebende, die die Bedeutung psychischer Gesundheit ernst nehmen.\n\nIhr Unternehmen kann mich stunden- oder tageweise buchen. Zu diesen festgelegten Terminen bin ich ausschliesslich für Ihre Mitarbeitenden da, vor Ort oder bei mir im Praxisraum.", $absatz ),
			'ma_preise'       => $a( 'Mitarbeitende – Preise (Bezeichnung | Preis)', "Pro Stunde | CHF 150\nHalbtag (4 Std.) | CHF 500\nGanztag (8 Std.) | CHF 1000" ),
			'ma_btn'          => $t( 'Mitarbeitende – Button', 'Für Mitarbeitende buchen' ),
			'_sport'          => $h( '03 Sportvereine' ),
			'sport_titel'     => $t( 'Titel', 'Sportvereine' ),
			'sp_titel'        => $t( 'Karte – Titel', 'Hypnosetherapie für Sportler:innen' ),
			'sp_text'         => $a( 'Karte – Text', "Erfolg im Sport hängt nicht nur von körperlichem Training ab. Auch der Kopf spielt eine entscheidende Rolle. Hypnosetherapie unterstützt Sportler:innen dabei, ihr mentales Potenzial auszuschöpfen, innere Blockaden zu lösen und mit Gelassenheit und Fokus an den Start zu gehen. Ihre Mitglieder haben die Möglichkeit, vertraulich Hypnosesitzungen in Anspruch zu nehmen, um an individuellen Themen zu arbeiten.\n\nIhr Verein kann mich stunden- oder tageweise buchen. An diesen Terminen bin ich ausschliesslich für Ihre Sportler:innen da, vor Ort oder bei mir im Praxisraum.", $absatz ),
			'sp_link'         => $t( 'Karte – Link', 'Mehr zu Hypnose im Sport →' ),
			'sp_btn'          => $t( 'Karte – Button', 'Kostenloses Erstgespräch buchen' ),
			'sp_preise_titel' => $t( 'Preise – Titel', 'Preise' ),
			'sp_preise'       => $a( 'Preise (Bezeichnung | Preis)', "Pro Stunde | CHF 150\nHalbtag (4 Std.) | CHF 500\nGanztag (8 Std.) | CHF 1000" ),
			'sp_preise_btn'   => $t( 'Preise – Button', 'Anfrage für den Verein' ),
			'hinweis'         => $a( 'Hinweis zu Bezahlung und Absagen', 'Hinweis: Die Bezahlung erfolgt mittels Rechnung, welche per E-Mail zugestellt wird. Terminabsagen oder -verschiebungen sind bis spätestens 48 Stunden im Voraus kostenlos möglich. Bei späteren Absagen oder Nichterscheinen wird der volle Betrag in Rechnung gestellt.' ),
		] ],

		'ueber-mich' => [ 'felder' => [
			'_hero'           => $h( 'Kopfbereich' ),
			'hero_eyebrow'    => $t( 'Überzeile', 'Über mich' ),
			'hero_titel'      => $t( 'Titel', 'Ich bin Rahel Schmid, Hypnosetherapeutin aus Leidenschaft' ),
			'hero_text'       => $t( 'Untertitel', 'und in Lehre und Forschung im Bildungsbereich tätig.' ),
			'_text'           => $h( 'Text' ),
			'text_links'      => $a( 'Text linke Spalte', "Seit meinem Studium zur Oberstufenlehrerin arbeite ich als wissenschaftliche Mitarbeiterin und Dozentin an der Pädagogischen Hochschule St.Gallen. Ich habe an der Universität Salzburg in der Didaktik der Naturwissenschaften promoviert. Aktuell forsche ich als Postdoktorandin in einem vom Schweizerischen Nationalfonds (SNF) geförderten Projekt zu Themen wie Prüfungsangst, Schulabsentismus und dem Wohlbefinden von Jugendlichen. Daneben bin ich unter anderem in der Begabungs- und Begabtenförderung tätig. Die Verbindung von Wissenschaft und der achtsamen Arbeit mit dem Unterbewusstsein bereichert mich täglich, auf fachlicher wie auf menschlicher Ebene.\n\nZur Hypnose fand ich in einer herausfordernden Lebensphase, in der ich selbst erleben durfte, wie kraftvoll und unterstützend die Arbeit mit dem Unterbewusstsein sein kann. Diese Erfahrung hat in mir den Wunsch geweckt, tiefer in die Methode einzutauchen und sie professionell weiterzugeben.", $absatz ),
			'text_rechts'     => $a( 'Text rechte Spalte', "Als jemand, die sich als lebenslange Lernerin versteht, fasziniert mich das Unterbewusstsein als Schlüssel zu tiefgreifender Entwicklung. Hypnose bietet einen wissenschaftlich fundierten Zugang zu unbewussten Prozessen und ermöglicht es, Blockaden zu lösen und Ressourcen zu aktivieren – immer aus der eigenen Kraft heraus.\n\nIch arbeite nach der Methode von Gabriel Palacios, bei der die Klientin oder der Klient stets die eigene Ressource bleibt. Diese Haltung entspricht meiner persönlichen Philosophie und meinem Menschenbild: Jeder Mensch trägt bereits alles in sich, was er oder sie für eine positive Veränderung braucht. Als Hypnosetherapeutin begleite ich diesen Prozess achtsam, wobei der Weg, das Tempo und das Ergebnis bei der Klientin oder dem Klienten liegen.\n\nIch freue mich, dich auf deinem Weg zu begleiten – beim Lösen innerer Blockaden und bei deinem geistigen Wachstum.", $absatz ),
			'signatur'        => $t( 'Unterschrift', 'Rahel Schmid, Dr. rer. nat.' ),
			'_praxis'         => $h( 'Meine Praxis' ),
			'praxis_bild'     => $i( 'Foto Praxisraum', 'Leer = Foto aus dem Theme.' ),
			'praxis_eyebrow'  => $t( 'Überzeile', 'Meine Praxis' ),
			'praxis_titel'    => $t( 'Titel', 'Ein ruhiger Raum für dich' ),
			'praxis_text'     => $a( 'Text', 'Meine Praxis befindet sich an der Linsebühlstrasse 48 in 9000 St. Gallen – gut erreichbar mit dem ÖV und mit dem Auto über die nahen Parkhäuser.' ),
			'praxis_link'     => $t( 'Link', 'Anreise & Kontakt →' ),
			'_diplome'        => $h( 'Diplome & Zertifikate' ),
			'diplome_eyebrow' => $t( 'Überzeile', 'Qualifikation' ),
			'diplome_titel'   => $t( 'Titel', 'Diplome & Zertifikate' ),
			'diplom_1_bild'   => $i( 'Diplom 1 – Bild', 'Leer = Bild aus dem Theme.' ),
			'diplom_1_name'   => $t( 'Diplom 1 – Beschriftung', 'Verbandsmitgliedschaft VSH', 'Leer lassen und Bild entfernen = ausblenden.' ),
			'diplom_2_bild'   => $i( 'Diplom 2 – Bild', 'Leer = Bild aus dem Theme.' ),
			'diplom_2_name'   => $t( 'Diplom 2 – Beschriftung', 'Diplom VSH' ),
			'diplom_3_bild'   => $i( 'Diplom 3 – Bild', 'Leer = Bild aus dem Theme.' ),
			'diplom_3_name'   => $t( 'Diplom 3 – Beschriftung', 'Diplom NGH' ),
			'diplome'         => [ 'Weitere Diplome (Bilder)', 'gallery', '', 'Werden nach den drei Diplomen aus dem Theme angezeigt. Bildbeschreibung = Beschriftung.' ],
			'_grundsatz'      => $h( 'Hypnotherapeutischer Grundsatz' ),
			'grundsatz_titel' => $t( 'Titel', 'Hypnotherapeutischer Grundsatz' ),
			'grundsatz_hinweis' => $a( 'Hinweis', 'Meine Arbeit orientiert sich am Ethik-Codex des Verbandes für Schweizer Hypnosetherapeut:innen (nachzulesen unter palacios-relations.ch/ethik).' ),
			'grundsatz_text'  => $a( 'Text', 'Die Hypnosetherapie versteht sich als komplementäre Methode und soll keine medizinische oder psychotherapeutische Grundtherapie ersetzen oder mit ihr konkurrieren, sondern diese ergänzen. Bitte wende dich bei psychischen oder körperlichen Erkrankungen zunächst an eine medizinische oder psychotherapeutische Fachperson. In Absprache mit dieser kann geklärt werden, ob eine begleitende Hypnosetherapie deinen Prozess unterstützend fördern kann.' ),
		] ],

		'faq' => [ 'felder' => rs_faq_felder( $h, $t, $a ) ],

		'kontakt' => [ 'felder' => [
			'_hero'        => $h( 'Kopfbereich' ),
			'hero_eyebrow' => $t( 'Überzeile', 'Kontakt' ),
			'hero_titel'   => $t( 'Titel', 'Kontakt & Termin' ),
			'hero_text'    => $a( 'Einleitung', 'Vereinbare einen Termin oder informiere dich kostenlos – ich melde mich rasch bei dir.' ),
			'l_praxis'     => $t( 'Beschriftung Praxis', 'Praxis' ),
			'l_tel'        => $t( 'Beschriftung Telefon', 'Telefon' ),
			'l_mail'       => $t( 'Beschriftung E-Mail', 'E-Mail' ),
			'l_social'     => $t( 'Beschriftung Social Media', 'Social' ),
			'_daten'       => $h( 'Kontaktdaten (gelten für die ganze Webseite)' ),
			'praxisname'   => $t( 'Praxis', 'Rahel Schmid Hypnosetherapie' ),
			'strasse'      => $t( 'Strasse', 'Linsebühlstrasse 48' ),
			'ort'          => $t( 'PLZ und Ort', '9000 St. Gallen' ),
			'telefon'      => $t( 'Telefon', '+41 79 368 92 32' ),
			'email'        => $t( 'E-Mail', 'info@rahel-schmid.ch' ),
			'instagram'    => [ 'Instagram', 'url', 'https://www.instagram.com/rah.el_sch.mid/' ],
			'linkedin'     => [ 'LinkedIn', 'url', 'https://ch.linkedin.com/in/rahel-schmid-325309201' ],
			'facebook'     => [ 'Facebook', 'url', 'https://www.facebook.com/people/Rahel-Schmid/61588874127019/' ],
			'_google'      => $h( 'Google-Unternehmensprofil (Karte)' ),
			'google_name'  => $t( 'Name wie im Google-Profil', 'Rahel Schmid Hypnosetherapie', 'Genau so schreiben wie im Google-Profil, dann zeigt die Karte das Profil statt nur die Adresse.' ),
			'google_link'  => [ 'Link zum Google-Profil', 'url', '', 'In Google Maps beim Profil auf «Teilen» → «Link kopieren» (z. B. https://maps.app.goo.gl/…).' ],
			'_formular'    => $h( 'Kontaktformular' ),
			'form_titel'   => $t( 'Titel', 'Nachricht senden' ),
			'f_name'       => $t( 'Feld Name', 'Name' ),
			'f_mail'       => $t( 'Feld E-Mail', 'E-Mail-Adresse' ),
			'f_tel'        => $t( 'Feld Telefon', 'Telefonnummer' ),
			'f_msg'        => $t( 'Feld Nachricht', 'Nachricht' ),
			'f_btn'        => $t( 'Button', 'Senden' ),
			'f_note'       => $t( 'Hinweis unter dem Button', 'Deine Angaben verwende ich nur, um deine Anfrage zu beantworten. Mehr in der Datenschutzbestimmung.', 'Das Wort «Datenschutzbestimmung» wird automatisch verlinkt.' ),
			'msg_danke'    => $t( 'Meldung nach dem Senden', 'Vielen Dank für deine Nachricht. Ich melde mich bald bei dir.' ),
			'msg_fehlt'    => $t( 'Meldung bei fehlenden Angaben', 'Bitte fülle Name, E-Mail-Adresse und Nachricht aus.' ),
			'msg_fehler'   => $t( 'Meldung bei Fehler', 'Leider ist etwas schiefgelaufen. Bitte versuche es erneut oder schreibe mir eine E-Mail.' ),
			'empfaenger'   => $t( 'Empfänger der Anfragen', 'info@rahel-schmid.ch' ),
			'_anreise'     => $h( 'Anreise' ),
			'anreise_titel' => $t( 'Titel', 'Anreise' ),
			'auto_titel'   => $t( 'Auto – Titel', 'Mit dem Auto' ),
			'auto_text'    => $a( 'Auto – Text', 'Am besten parkierst du in einem der Parkhäuser Spisertor, Burggraben oder Brühltor und gehst die letzten Minuten zu Fuss. Die Parkplätze direkt vor der Praxis sind leider zu kurz.' ),
			'oev_titel'    => $t( 'ÖV – Titel', 'Mit dem ÖV' ),
			'oev_text'     => $a( 'ÖV – Text', 'Ab Haltestelle Marktplatz Bohl sind es rund 10 Minuten zu Fuss. Alternativ mit der S21 bis Spisertor, von dort etwa 5 Minuten. Nächste Bushaltestelle: Kantonsschule.' ),
		] ],

		'impressum'   => [ 'inhalt' => true, 'felder' => [
			'_hinweis' => $h( 'Eigener Text im Editor oben ersetzt den Standardtext des Themes.' ),
		] ],
		'datenschutz' => [ 'inhalt' => true, 'felder' => [
			'_hinweis' => $h( 'Eigener Text im Editor oben ersetzt die Standard-Datenschutzerklärung des Themes.' ),
		] ],
	];

	// Themenseiten
	foreach ( rs_themen() as $tid => $th ) {
		$f[ $th['slug'] ] = [ 'felder' => [
			'_thema'     => $h( 'Thema' ),
			'label'      => $t( 'Kurzname (Kacheln, Navigation)', $th['label'] ),
			'titel'      => $t( 'Titel (H1)', $th['titel'] ),
			'stichworte' => $t( 'Stichworte unter dem Titel', $th['stichworte'] ),
			'kurztext'   => $a( 'Kurztext (Startseite, Feld unter den Kacheln)', $th['kurztext'] ?? preg_split( "/\n\s*\n/", $th['text'] )[0] ),
			'text'       => $a( 'Text', $th['text'], $absatz ),
			'hinweis'    => $a( 'Hinweis (grau hinterlegt, optional)', $th['hinweis'] ),
			'_seite'     => $h( 'Seitenleiste' ),
			'preis'      => $r( 'Preis (leer = allgemeiner Preis von der Startseite)', 'kinder' === $tid ? "Kinder und Jugendliche (mit Eltern): CHF 150 / Std.\nLernende, Gymnasiast:innen und Studierende CHF 100" : '' ),
			'studien'    => $a( 'Studienlage (Thema | Quelle, leer = ausblenden)', rs_studien_text( $th['studien'] ) ),
		] ];
	}

	// Suchmaschinen-Felder für alle Seiten
	$seo = [
		'startseite'      => [ 'Hypnose St. Gallen – Dr. Rahel Schmid, Hypnosetherapie', 'Hypnosetherapie in St. Gallen bei Stress, Schlafstörungen, Ängsten, Rauchstopp und mehr. Dr. Rahel Schmid, diplomierte Hypnosetherapeutin VSH, NGH. Linsebühlstrasse 48.' ],
		'hypnosetherapie' => [ 'Hypnosetherapie St. Gallen – Themen & Wirkung | Rahel Schmid', 'Was ist Hypnose und wobei hilft Hypnosetherapie? Zehn Themen von Stress bis Rauchstopp, mit aktueller Studienlage. Praxis Rahel Schmid in St. Gallen.' ],
		'angebot'         => [ 'Angebot & Preise – Hypnose St. Gallen | Rahel Schmid', 'Hypnosetherapie und Wellnesshypnose für Privatpersonen, Vorträge und Workshops für Unternehmen, Hypnose im Sport für Vereine. CHF 150 pro Stunde.' ],
		'ueber-mich'      => [ 'Über mich – Dr. Rahel Schmid, Hypnosetherapeutin St. Gallen', 'Dr. Rahel Schmid: Hypnosetherapeutin VSH, NGH, Forscherin an der PH St. Gallen. Werdegang, Diplome und Praxisraum an der Linsebühlstrasse 48.' ],
		'faq'             => [ 'Häufige Fragen zur Hypnose | Rahel Schmid, St. Gallen', 'Kann jeder hypnotisiert werden? Behalte ich die Kontrolle? Was kostet eine Sitzung? Antworten auf die häufigsten Fragen zur Hypnosetherapie.' ],
		'kontakt'         => [ 'Kontakt & Termin – Hypnose St. Gallen | Rahel Schmid', 'Termin für Hypnosetherapie in St. Gallen vereinbaren: Linsebühlstrasse 48, 9000 St. Gallen, +41 79 368 92 32. Anreise mit Auto und ÖV.' ],
		'impressum'       => [ 'Impressum | Rahel Schmid Hypnosetherapie', '' ],
		'datenschutz'     => [ 'Datenschutzbestimmung | Rahel Schmid Hypnosetherapie', '' ],
	];
	foreach ( rs_themen() as $th ) {
		$seo[ $th['slug'] ] = [ $th['titel'] . ' – St. Gallen | Rahel Schmid', $th['beschreibung'] ];
	}
	$f['startseite']['felder'] += [
		'_allg'          => $h( 'Allgemeine Texte (gelten auf allen Seiten)' ),
		'nav_btn'        => $t( 'Button in der Navigation', 'Termin vereinbaren' ),
		'footer_titel'   => $t( 'Fusszeile – Satz', 'Ein erstes Gespräch – kostenlos und unverbindlich.' ),
		'footer_btn'     => $t( 'Fusszeile – Button', 'Kostenloses Erstgespräch buchen' ),
		'footer_praxis'  => $t( 'Fusszeile – Überschrift Praxis', 'Praxis' ),
		'footer_kontakt' => $t( 'Fusszeile – Überschrift Kontakt', 'Kontakt' ),
		'footer_seiten'  => $t( 'Fusszeile – Überschrift Seiten', 'Seiten' ),
		'footer_social'  => $t( 'Fusszeile – Überschrift Social Media', 'Folge mir' ),
		'footer_copy'    => $t( 'Fusszeile – Copyright (nach © Jahr)', 'Rahel Schmid · Hypnose in St. Gallen und Region Wil bis Rorschach' ),
		'_kacheln'       => $h( 'Themen-Kacheln und Themenkarten' ),
		'kachel_mehr'    => $t( 'Kachel – Hinweis', 'Mehr erfahren +' ),
		'kachel_aktiv'   => $t( 'Kachel – ausgewählt', 'Wird angezeigt ↓' ),
		'panel_btn1'     => $t( 'Textfeld – Button 1', 'Kostenloses Erstgespräch buchen' ),
		'panel_btn2'     => $t( 'Textfeld – Button 2', 'Weiterlesen →' ),
		'tcard_link'     => $t( 'Themenkarte (Seite Hypnosetherapie) – Link', 'Mehr erfahren →' ),
		'_thema'         => $h( 'Themenseiten – Seitenleiste und Abschluss (für alle zehn Themen)' ),
		'thema_zurueck'  => $t( 'Zurück-Link', 'Alle Themen' ),
		'thema_name'     => $t( 'Name', 'Rahel Schmid' ),
		'thema_rolle'    => $t( 'Funktion', 'Hypnosetherapeutin VSH, NGH' ),
		'thema_preis'    => $r( 'Preis', "CHF 150 / Std.\nLernende, Gymnasiast:innen und Studierende CHF 100" ),
		'thema_praxis'   => $t( 'Praxis', 'Praxis an der Linsebühlstrasse 48, 9000 St. Gallen' ),
		'thema_btn'      => $t( 'Button', 'Kostenloses Erstgespräch buchen' ),
		'thema_tel'      => $t( 'Text vor der Telefonnummer', 'oder anrufen:' ),
		'thema_studien'  => $t( 'Studienlage – Überschrift', 'Studienlage' ),
		'thema_quellen'  => $t( 'Link zu den Quellen', 'Alle Quellen →' ),
		'thema_hinweis'  => $a( 'Hinweis unter der Seitenleiste', 'Hypnosetherapie ist eine komplementäre Methode und ersetzt keine medizinische oder psychotherapeutische Behandlung.' ),
		'thema_weitere'  => $t( 'Überschrift weitere Themen', 'Weitere Themen' ),
		'_404'           => $h( 'Seite nicht gefunden (404)' ),
		'nf_eyebrow'     => $t( 'Überzeile', 'Seite nicht gefunden' ),
		'nf_titel'       => $t( 'Titel', 'Diese Seite gibt es nicht (mehr).' ),
		'nf_text'        => $t( 'Text', 'Vielleicht findest du hier, was du suchst:' ),
		'_technik'            => $h( 'Google Search Console' ),
		'google_verification' => $t( 'Bestätigungscode', '', 'Nur den Code aus dem Meta-Tag (content="…") einfügen.' ),
	];
	foreach ( $seo as $slug => [ $titel, $desc ] ) {
		if ( isset( $f[ $slug ] ) ) {
			$f[ $slug ]['felder'] += [
				'_seo'             => $h( 'Suchmaschinen (Google)' ),
				'seo_titel'        => $t( 'Seitentitel', $titel, 'Rund 50–60 Zeichen.' ),
				'seo_beschreibung' => $a( 'Beschreibung', $desc, 'Rund 140–160 Zeichen.' ),
			];
		}
	}
	return $f;
}

/** FAQ: acht Fragen. Antworten, die mit «[» beginnen, werden nicht angezeigt (Platzhalter). */
function rs_faq_felder( $h, $t, $a ): array {
	$fragen = [
		[ 'Kann jeder Mensch hypnotisiert werden?', 'Grundsätzlich ja, da Hypnose ein natürlicher Zustand geistiger Entspannung ist, den wir täglich erleben: Beim Einschlafen, Aufwachen oder auch während repetitiver Tätigkeiten wie Putzen, Joggen oder Gartenarbeit. Einschränkungen können bei bestimmten hirnorganischen Erkrankungen auftreten oder wenn jemand sich innerlich bewusst gegen den Prozess entscheidet.' ],
		[ 'Was passiert während der Hypnose?', 'Nach einem Vorgespräch, in dem wir gemeinsam dein Anliegen und die Ziele der Sitzung besprechen, nimmst du auf einem gemütlichen Sessel Platz, sitzend oder liegend, ganz so, wie es sich für dich passend anfühlt. Von dort aus beginnen wir mit der Hypnose. Über eine verbale oder auch interaktive Einleitung wirst du sanft in einen Zustand tiefer Entspannung geleitet. In diesem Zustand begleite ich dich dabei, aus deiner inneren Ressource heraus dein Anliegen anzugehen und dich deinen Zielen anzunähern. Sobald der Prozess für dich stimmig abgeschlossen ist, wirst du aus der Hypnose ausgeleitet.' ],
		[ 'Behalte ich während der Hypnose die Kontrolle?', 'Ja, du behältst während der ganzen Zeit die volle Kontrolle. Hypnose ist lediglich ein Zustand geistiger Entspannung. Du entscheidest selbst, was für dich stimmig ist und was du mitteilen möchtest. Du kannst die Hypnose jederzeit selbst beenden, indem du beispielsweise einfach die Augen öffnest.' ],
		[ 'Schlafe ich während der Hypnose?', 'Nein, Hypnose ist ein Zustand geistiger Entspannung, der sich zwischen Wachbewusstsein und Schlaf bewegt. Während der Hypnose bekommst du alles mit: Du kannst hören, sprechen und wahrnehmen, was geschieht. Im Verlauf kannst du Phasen erleben, in denen du etwas mehr im Wachbewusstsein bist oder dem Schlaf näherkommst.' ],
		[ 'Was kostet eine Hypnosesitzung?', 'Für Erwachsene und Kinder (mit Eltern) kostet eine Stunde CHF 150, für Lernende, Gymnasiast:innen und Studierende CHF 100. Die Bezahlung erfolgt mittels Rechnung, welche per E-Mail zugestellt wird. Terminabsagen oder -verschiebungen sind bis spätestens 48 Stunden im Voraus kostenlos möglich.' ],
		[ 'Ist Hypnose wissenschaftlich belegt?', 'Hypnose ist eine komplementärmedizinische Methode, die auf wissenschaftlichen Erkenntnissen aus Psychologie, Medizin und Neurowissenschaft basiert. Ihre Wirksamkeit ist in vielen Bereichen gut erforscht und belegt, etwa bei Angstzuständen, Prüfungsangst, Rauchentwöhnung, Gewichtsreduktion und klinischen Schmerzen.' ],
		[ 'Übernimmt die Krankenkasse die Kosten?', '[Von Rahel zu ergänzen: EMR-/ASCA-Anerkennung]' ],
		[ 'Wie viele Sitzungen braucht es?', '[Von Rahel zu ergänzen: Richtwert]' ],
	];
	$out = [
		'_hero'        => $h( 'Kopfbereich' ),
		'hero_eyebrow' => $t( 'Überzeile', 'FAQ' ),
		'hero_titel'   => $t( 'Titel', 'Häufige Fragen zur Hypnose' ),
		'hero_text'    => $t( 'Text vor dem Link', 'Deine Frage ist nicht dabei?' ),
		'hero_link'    => $t( 'Link', 'Kontaktiere mich' ),
		'hero_text2'   => $t( 'Text nach dem Link', '– ich beantworte sie gerne.' ),
	];
	foreach ( $fragen as $n => [ $q, $ans ] ) {
		$k                    = $n + 1;
		$out[ "_faq_$k" ]     = $h( "Frage $k" );
		$out[ "faq_{$k}_q" ]  = $t( 'Frage', $q );
		$out[ "faq_{$k}_a" ]  = $a( 'Antwort', $ans, 'Leer lassen oder mit [ beginnen = Frage wird nicht angezeigt.' );
	}
	return $out;
}

/** FAQ-Einträge, die angezeigt werden. */
function rs_faqs(): array {
	$out = [];
	for ( $k = 1; $k <= 8; $k++ ) {
		$q   = trim( rs_t( "faq_{$k}_q", 'faq' ) );
		$ans = trim( rs_t( "faq_{$k}_a", 'faq' ) );
		if ( '' !== $q && '' !== $ans && ! str_starts_with( $ans, '[' ) ) {
			$out[ $k ] = [ $q, $ans ];
		}
	}
	return $out;
}

/** Zeilen «A | B» aus einem Feld lesen. */
function rs_zeilen( string $key, string $slug = '' ): array {
	$rows = [];
	foreach ( explode( "\n", rs_t( $key, $slug ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( '' !== $parts[0] ) {
			$rows[] = [ esc_html( $parts[0] ), esc_html( $parts[1] ?? '' ) ];
		}
	}
	return $rows;
}
