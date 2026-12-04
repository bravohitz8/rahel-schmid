<?php
/**
 * Die zehn Themen (Unterseiten von «Hypnosetherapie») mit Rahels Texten als Standard.
 * Texte sind im Seiten-Editor jeder Themenseite überschreibbar.
 */
defined( 'ABSPATH' ) || exit;

function rs_themen(): array {
	return [
		'stress' => [
			'slug'         => 'hypnose-bei-stress',
			'label'        => 'Stress',
			'titel'        => 'Hypnose bei Stress',
			'stichworte'   => 'Stressbewältigung · Burnout-Prävention',
			'text'         => 'Stress gehört für viele Menschen zum Alltag. Doch wenn Anspannung, innere Unruhe und das Gefühl, ständig funktionieren zu müssen, überhandnehmen, kann dies Körper und Seele belasten.

Hypnose bei Stress kann dabei unterstützen, Stress abzubauen, zur Ruhe zu kommen und wieder mehr innere Ausgeglichenheit zu finden. Durch die Aktivierung deiner eigenen Ressourcen kannst du deine Stressbewältigung gezielt fördern. Auch zur Vorbeugung eines Burnouts kann Hypnose eine unterstützende Begleitung sein. Alles mit Hilfe deiner eigenen Ressourcen. Entdecke, was in dir steckt.',
			'hinweis'      => '',
			'studien'      => [],
			'beschreibung' => 'Hypnose bei Stress in St. Gallen: Stress abbauen, zur Ruhe kommen und Burnout vorbeugen – mit deinen eigenen Ressourcen. Dr. Rahel Schmid, Hypnosetherapeutin VSH, NGH.',
		],
		'schlaf' => [
			'slug'         => 'hypnose-bei-schlafstoerungen',
			'label'        => 'Schlaf',
			'titel'        => 'Hypnose bei Schlafstörungen',
			'stichworte'   => 'Einschlafen · Gedankenkarussell',
			'text'         => 'Erholsamer Schlaf ist wichtig für unser körperliches und seelisches Wohlbefinden. Doch Sorgen, Gedankenkarussell, innere Unruhe oder Stress können unseren Schlaf beeinflussen und zu Schlafstörungen führen.

Hypnose kann dabei unterstützen, zur Ruhe zu kommen, belastende Gedanken loszulassen, innere Anspannung abzubauen und so beim Einschlafen zu helfen. Alles mit Hilfe deiner eigenen Ressourcen. Entdecke, was in dir steckt.',
			'hinweis'      => '',
			'studien'      => [],
			'beschreibung' => 'Hypnose bei Schlafstörungen in St. Gallen: Gedankenkarussell stoppen, Anspannung lösen und leichter einschlafen. Praxis an der Linsebühlstrasse 48.',
		],
		'aengste' => [
			'slug'         => 'hypnose-bei-aengsten',
			'label'        => 'Ängste',
			'titel'        => 'Hypnose bei Ängsten und Prüfungsangst',
			'stichworte'   => 'Panikattacken · Prüfungsangst · Flugangst',
			'text'         => 'Angst ist eine normale Grundemotion und gehört zu unserem Leben. Sie schützt uns vor Gefahren und hilft uns, vorsichtig zu sein. Doch manchmal kann die Angst überhandnehmen und unser Leben zunehmend einschränken.

Angst kann sich auf unterschiedliche Weise zeigen: durch Atemnot, Herzklopfen, Zittern, Schwindel, Schwitzen oder ein Gefühl der Ohnmacht. Wenn die Angst sehr stark wird, können Panikattacken entstehen oder sich eine generalisierte Angststörung entwickeln. Betroffene fühlen sich dadurch häufig in ihrem Alltag und ihrer Lebensqualität eingeschränkt.

Leidest du unter Höhenangst, Platzangst, Flugangst, Präsentationsangst, Prüfungsangst, Angst vor Versagen, Angst vor Einsamkeit oder einer anderen Angst?

Hypnose kann dabei unterstützen, Ängste zu lösen und neue Erfahrungen zu verankern. Alles mit Hilfe deiner eigenen Ressourcen. Entdecke, was in dir steckt.',
			'hinweis'      => '',
			'studien'      => [1, 2, 3],
			'beschreibung' => 'Hypnose bei Ängsten, Panikattacken und Prüfungsangst in St. Gallen. Wissenschaftlich gut untersucht. Dr. Rahel Schmid, Hypnosetherapeutin VSH, NGH.',
		],
		'phobien' => [
			'slug'         => 'hypnose-bei-phobien',
			'label'        => 'Phobien',
			'titel'        => 'Hypnose bei Phobien',
			'stichworte'   => 'Spinnen · enge Räume · Spritzen',
			'text'         => 'Du leidest unter einer sehr starken und anhaltenden Angst wie beispielsweise der:

- Arachnophobie (Angst vor Spinnen)
- Klaustrophobie (Angst vor engen oder geschlossenen Räumen)
- Sozialphobie (Angst vor sozialen Situationen)
- Akrophobie (Angst vor Höhen)
- Trypanophobie (Spritzenphobie)
- Kynophobie (Hundephobie)
- Emetophobie (Angst vor dem Erbrechen)

Hypnose kann dabei unterstützen, Ängste zu lösen und neue Erfahrungen zu verankern. Alles mit Hilfe deiner eigenen Ressourcen. Entdecke, was in dir steckt.',
			'hinweis'      => '',
			'studien'      => [1],
			'beschreibung' => 'Hypnose bei Phobien in St. Gallen: Angst vor Spinnen, engen Räumen, Spritzen, Hunden oder Höhen lösen. Praxis Rahel Schmid, Linsebühlstrasse 48.',
		],
		'rauchstopp' => [
			'slug'         => 'rauchstopp-mit-hypnose',
			'label'        => 'Rauchstopp',
			'titel'        => 'Rauchstopp mit Hypnose',
			'stichworte'   => 'Rauchen aufhören · rauchfrei',
			'text'         => 'Möchtest du schon lange mit dem Rauchen aufhören und rauchfrei werden? Vielleicht hast du schon mehrere Versuche hinter dir und möchtest nun einen neuen Weg einschlagen.

Hypnose kann dabei unterstützen, alte Gewohnheiten und unbewusste Verknüpfungen mit dem Rauchen zu verändern. Alles mit Hilfe deiner eigenen Ressourcen. Entdecke, was in dir steckt.',
			'hinweis'      => '',
			'studien'      => [4],
			'beschreibung' => 'Rauchstopp mit Hypnose in St. Gallen: alte Gewohnheiten verändern und rauchfrei werden. Wirksamkeit in Studien belegt. Dr. Rahel Schmid.',
		],
		'zwaenge' => [
			'slug'         => 'hypnose-bei-zwaengen',
			'label'        => 'Zwänge',
			'titel'        => 'Hypnose bei Zwängen',
			'stichworte'   => 'Zwangsgedanken · Zwangshandlungen',
			'text'         => 'Hast du das Bedürfnis, Dinge wiederholt zu kontrollieren, zu ordnen oder bestimmte Abläufe immer wieder auszuführen? Zwangsgedanken und Zwangshandlungen können viel Zeit und Energie in Anspruch nehmen und den Alltag erheblich belasten.

Hypnose kann dabei unterstützen, belastende Gedanken- und Verhaltensmuster zu reduzieren. Alles mit Hilfe deiner eigenen Ressourcen. Entdecke, was in dir steckt.',
			'hinweis'      => '',
			'studien'      => [],
			'beschreibung' => 'Hypnose bei Zwängen in St. Gallen: belastende Zwangsgedanken und Zwangshandlungen reduzieren. Praxis Rahel Schmid, Hypnosetherapeutin VSH, NGH.',
		],
		'abnehmen' => [
			'slug'         => 'hypnose-zum-abnehmen',
			'label'        => 'Abnehmen',
			'titel'        => 'Hypnose zum Abnehmen',
			'stichworte'   => 'Wohlfühlgewicht · emotionales Essen',
			'text'         => 'Möchtest du dich in deinem Körper wieder wohler fühlen oder dein Gewicht reduzieren? Mit Hypnose können unbewusste Glaubenssätze und Verhaltensmuster verändert werden. So kann Hypnose einerseits dabei unterstützen, ein positiveres Körpergefühl zu erlangen. Andererseits kann Hypnose zum Abnehmen dich auf deinem persönlichen Weg zu deinem Wohlfühlgewicht begleiten. Bei der Gewichtsreduktion können u.a. emotionales Essen beispielsweise aus Stress oder Langeweile thematisiert werden. Alles mit Hilfe deiner eigenen Ressourcen. Entdecke, was in dir steckt.',
			'hinweis'      => '',
			'studien'      => [5],
			'beschreibung' => 'Hypnose zum Abnehmen in St. Gallen: emotionales Essen verändern und dein Wohlfühlgewicht erreichen. Dr. Rahel Schmid, Linsebühlstrasse 48.',
		],
		'schmerzen' => [
			'slug'         => 'hypnose-bei-schmerzen',
			'label'        => 'Schmerzen',
			'titel'        => 'Hypnose bei Schmerzen',
			'stichworte'   => 'chronische Schmerzen · Schmerztherapie',
			'text'         => 'Schmerzen können den Alltag erheblich beeinträchtigen und die Lebensqualität einschränken. Besonders chronische Schmerzen stellen für viele Betroffene eine grosse körperliche und seelische Belastung dar.

Hypnose bei Schmerzen kann eine ergänzende Unterstützung zur klassischen Schmerztherapie sein. Durch gezielte Entspannung und hypnotische Techniken kann die Wahrnehmung von Schmerzen beeinflusst werden. Gleichzeitig können innere Anspannung und stressbedingte Belastungen reduziert werden. Alles mit Hilfe deiner eigenen Ressourcen. Entdecke, was in dir steckt.',
			'hinweis'      => 'Wichtig: Schmerzen sollten vor einer Hypnosebehandlung immer ärztlich abgeklärt werden.',
			'studien'      => [6],
			'beschreibung' => 'Hypnose bei Schmerzen in St. Gallen: ergänzende Unterstützung bei chronischen Schmerzen, wissenschaftlich untersucht. Dr. Rahel Schmid.',
		],
		'sport' => [
			'slug'         => 'hypnose-im-sport',
			'label'        => 'Sport',
			'titel'        => 'Hypnose im Sport',
			'stichworte'   => 'mentale Stärke · Fokus · Selbstvertrauen',
			'text'         => 'Erfolg im Sport hängt nicht nur von körperlichem Training ab. Auch der Kopf spielt eine entscheidende Rolle. Mentale Stärke, Konzentration und Selbstvertrauen können entscheidend dazu beitragen, das eigene Potenzial auszuschöpfen.

Hypnose im Sport kann Sportler:innen dabei unterstützen, Blockaden zu lösen und mit Gelassenheit und Fokus an den Start zu gehen. Es können innere Ressourcen aktiviert und das Vertrauen in die eigenen Fähigkeiten gefördert werden. Alles mit Hilfe deiner eigenen Ressourcen. Entdecke, was in dir steckt.',
			'hinweis'      => '',
			'studien'      => [],
			'beschreibung' => 'Hypnose im Sport in St. Gallen: mentale Stärke, Fokus und Selbstvertrauen für Sportler:innen und Vereine. Dr. Rahel Schmid, Hypnosetherapeutin.',
		],
		'kinder' => [
			'slug'         => 'hypnose-fuer-kinder',
			'label'        => 'Kinder',
			'titel'        => 'Hypnose für Kinder und Jugendliche',
			'stichworte'   => 'Schulangst · Mobbing · Bettnässen',
			'text'         => 'Kinder und Jugendliche können im Alltag vor unterschiedlichen Herausforderungen stehen. Ängste, Unsicherheiten oder Themen wie Bettnässen können sie belasten. Auch Schwierigkeiten im Schulalltag wie beispielsweise Mobbing, Prüfungsangst oder Schulangst können das Wohlbefinden beeinträchtigen.

Hypnose für Kinder und Jugendliche bietet eine sanfte und altersgerechte Möglichkeit, sie bei solchen Herausforderungen zu unterstützen.',
			'hinweis'      => '',
			'studien'      => [0, 2],
			'beschreibung' => 'Hypnose für Kinder und Jugendliche in St. Gallen: sanfte Hilfe bei Schulangst, Prüfungsangst, Mobbing oder Bettnässen. Dr. Rahel Schmid.',
		],
	];
}

/** Thema der aktuellen Seite (oder eines Slugs). */
function rs_thema( string $slug = '' ): ?array {
	if ( '' === $slug ) {
		$p    = get_post( get_queried_object_id() );
		$slug = $p ? $p->post_name : '';
	}
	foreach ( rs_themen() as $id => $t ) {
		if ( $t['slug'] === $slug ) {
			return $t + [ 'id' => $id ];
		}
	}
	return null;
}

/** Link zu einer Themenseite. */
function rs_thema_url( array $t ): string {
	return rs_url( 'hypnosetherapie/' . $t['slug'] );
}

/** Titel/Label einer Themenseite, wie im Backend gepflegt. */
function rs_thema_feld( array $t, string $key ): string {
	return rs_t( $key, 'hypnosetherapie/' . $t['slug'] );
}

/** Studien (Wirkung und Wissenschaft). */
function rs_studien(): array {
	return [
		[ 'Stärkung des Selbstwertgefühls', 'Hazard et al., 2024' ],
		[ 'Behandlung von Angstzuständen', 'Valentine et al., 2019' ],
		[ 'Linderung der Prüfungsangst durch Hypnose', 'Pachaiappan et al., 2023a' ],
		[ 'Linderung der Prüfungsangst durch Selbsthypnose', 'Pachaiappan et al., 2023b' ],
		[ 'Rauchentwöhnung', 'Ekanayake & Elkins, 2025' ],
		[ 'Gewichtsreduktion', 'Milling et al., 2018' ],
		[ 'Linderung von klinischen Schmerzen', 'Milling et al., 2021' ],
	];
}

/** Quellenliste (HTML mit Kursivsetzung). */
function rs_quellen(): array {
	return [

		'Ekanayake, V., &amp; Elkins, G. R. (2025). Systematic Review on Hypnotherapy and Smoking Cessation. <i>International Journal of Clinical and Experimental Hypnosis, 73</i>(1), 4–78.',
		'Hazard, M., Perivier, M., Gaisne, C., Hicham, R. &amp; Castelnau, P. (2024). Hypnosis therapy for self-esteem in pediatric neurology practice: A pilot exploratory study. <i>Archives de Pédiatrie, 31</i>(1), 2–76.',
		'Milling, L. S., Gover, M. C. &amp; Moriarty, C. L. (2018). The Effectiveness of Hypnosis as an Intervention for Obesity: A Meta-Analytic Review. <i>Psychology of Consciousness: Theory, Research, and Practice, 5</i>(1), 29–45.',
		'Milling, L. S., Valentine, K. E., LoStimolo, L. M., Nett, A. M., &amp; McCarley, H. S. (2021). Hypnosis and the Alleviation of Clinical Pain: A Comprehensive Meta-Analysis. <i>International Journal of Clinical and Experimental Hypnosis, 69</i>(3), 297–322.',
		'Pachaiappan, S., Tee, M. Y., &amp; Low, W. Y. (2023a). Effect of Self-Hypnosis on Test Anxiety among Secondary School Students in Malaysia. <i>International Journal of Clinical and Experimental Hypnosis, 71</i>(4), 338–349.',
		'Pachaiappan, S., Tee, M. Y., &amp; Low, W. Y. (2023b). Hypnosis interventions for reducing test anxiety among students: A systematic review. <i>Cogent Psychology, 10</i>(1).',
		'Valentine, K. E., Milling, L. S., Clark, L. J., &amp; Moriarty, C. L. (2019). The Efficacy of Hypnosis as a Treatment for Anxiety: A Meta-Analysis. <i>International Journal of Clinical and Experimental Hypnosis, 67</i>(3), 336–363.',
	];
}

/** Studienzeilen ausgeben. */
function rs_studien_zeilen( array $indizes, bool $dunkel = true ): void {
	$all = rs_studien();
	echo '<div class="studien' . ( $dunkel ? ' studien--dunkel' : '' ) . '">';
	foreach ( $indizes as $i ) {
		if ( isset( $all[ $i ] ) ) {
			printf( '<div class="studien__row"><span>%s</span><span class="studien__q">z.B. %s</span></div>', esc_html( $all[ $i ][0] ), esc_html( $all[ $i ][1] ) );
		}
	}
	echo '</div>';
}
