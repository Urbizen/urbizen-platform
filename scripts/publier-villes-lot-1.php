<?php
/**
 * Publication du lot local 1 — un hub et 20 Pages par ville.
 *
 *     wp eval-file scripts/publier-villes-lot-1.php simulation
 *     wp eval-file scripts/publier-villes-lot-1.php
 *
 * Les URL produites sont `/villes/` et `/villes/<ville>/`. Le script est
 * idempotent, ne crée aucun média et ne touche pas aux Articles du guide.
 *
 * @package Urbizen
 */

defined( 'ABSPATH' ) || exit;

$simulation = in_array( 'simulation', (array) ( $args ?? array() ), true );
$source     = getenv( 'URBIZEN_CONTENU' ) ?: dirname( __DIR__ ) . '/content/villes/lot-1.php';

if ( is_dir( $source ) ) {
	$source = trailingslashit( $source ) . 'lot-1.php';
}

if ( ! is_file( $source ) ) {
	WP_CLI::error( "Source éditoriale introuvable : $source" );
}

$villes = require $source;

if ( ! is_array( $villes ) || 20 !== count( $villes ) ) {
	WP_CLI::error( 'Le lot doit contenir exactement 20 villes.' );
}

/**
 * Construit le corps d'une page locale avec des blocs Gutenberg valides.
 *
 * @param array<string,mixed> $ville Données éditoriales d'une ville.
 * @return string
 */
function urbizen_villes_corps( $ville ) {
	$nom       = esc_html( $ville['ville'] );
	$lieu      = 'Le Havre' === $ville['ville'] ? 'au Havre' : 'à ' . $nom;
	$document  = esc_html( $ville['document'] );
	$plan_url  = esc_url( $ville['plan_url'] );
	$depot_url = esc_url( $ville['depot_url'] );
	$faq       = '';

	foreach ( $ville['faq'] as $question => $reponse ) {
		$faq .= '<details><summary>' . esc_html( $question ) . '</summary><p>' . esc_html( $reponse ) . '</p></details>';
	}

	return '<!-- wp:paragraph --><p>Vous préparez une extension, une piscine, des panneaux solaires, une clôture ou une modification de façade ' . $lieu . '&nbsp;? La formalité dépend du projet, mais la qualité du dossier dépend toujours d’une lecture précise de la parcelle. Cette page rassemble les repères locaux utiles, sans remplacer l’avis du service instructeur.</p><!-- /wp:paragraph -->' .
		'<!-- wp:html --><aside class="projet-reponse"><strong>La réponse en bref</strong><p>Avant une déclaration préalable ' . $lieu . ', identifiez le terrain, consultez ' . $document . ', contrôlez les servitudes et protections, puis préparez des plans cohérents avec le formulaire. Urbizen réalise cet accompagnement à distance&nbsp;: il ne s’agit ni d’une mairie ni d’une agence locale.</p></aside><!-- /wp:html -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Quel document d’urbanisme consulter ' . $lieu . '&nbsp;?</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>' . esc_html( $ville['plan_detail'] ) . '</p><!-- /wp:paragraph -->' .
		'<!-- wp:paragraph --><p>Commencez par la <a href="' . $plan_url . '" target="_blank" rel="noopener">source officielle du document local</a>, puis confrontez-la au <a href="https://www.geoportail-urbanisme.gouv.fr/" target="_blank" rel="noopener">Géoportail de l’urbanisme</a>. La couleur de la zone ne suffit pas&nbsp;: le règlement écrit, les prescriptions graphiques, les orientations et les annexes peuvent tous modifier la réponse.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Comment lire la parcelle avant de dessiner le projet&nbsp;?</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>' . esc_html( $ville['terrain_detail'] ) . '</p><!-- /wp:paragraph -->' .
		'<!-- wp:paragraph --><p>Le point de départ est la référence cadastrale, pas une estimation faite depuis une annonce immobilière. Le plan cadastral localise les limites mais ne prouve ni leur bornage ni les niveaux. Notre guide explique <a href="/guides/lire-le-plu-de-son-terrain/">comment lire le PLU de son terrain</a> et celui sur <a href="/guides/unite-fonciere-regles-plu-permis-construire/">l’unité foncière</a> aide à déterminer la bonne surface de référence.</p><!-- /wp:paragraph -->' .
		'<!-- wp:html --><div class="ville-reperes"><div><strong>1. Localiser</strong><span>Adresse, cadastre, zone et prescriptions.</span></div><div><strong>2. Mesurer</strong><span>Existant, emprise, hauteur, recul et espaces libres.</span></div><div><strong>3. Montrer</strong><span>Plans, façades, coupe, photos et insertion cohérentes.</span></div></div><!-- /wp:html -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Quelles pièces préparer pour une déclaration préalable&nbsp;?</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>' . esc_html( $ville['project_detail'] ) . '</p><!-- /wp:paragraph -->' .
		'<!-- wp:paragraph --><p>La liste exacte dépend de la nature et de la localisation des travaux. Elle comprend généralement un plan de situation, un plan de masse si le volume ou l’emprise change, des façades et toitures, une représentation de l’aspect extérieur et des photographies. Lisez aussi <a href="/guides/dp-ou-permis-de-construire/">DP ou permis de construire</a> et <a href="/guides/dossier-declaration-prealable-pieces-dp1-dp8/">les pièces DP1 à DP8</a> avant de figer le dossier.</p><!-- /wp:paragraph -->' .
		'<!-- wp:html --><aside class="projet-note"><strong>Point de vigilance</strong><p>Une autorisation d’urbanisme contrôle les règles publiques. Elle ne remplace ni le droit des tiers, ni l’accord de copropriété, ni un bornage, ni les validations techniques nécessaires aux travaux.</p></aside><!-- /wp:html -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Où déposer le dossier ' . $lieu . '&nbsp;?</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>' . esc_html( $ville['depot_detail'] ) . '</p><!-- /wp:paragraph -->' .
		'<!-- wp:paragraph --><p>Consultez toujours la <a href="' . $depot_url . '" target="_blank" rel="noopener">procédure officielle de dépôt</a> juste avant l’envoi&nbsp;: adresses, portail et formats acceptés peuvent évoluer. La date de dépôt recevable et les accusés déterminent le calendrier administratif. Les délais généraux sont présentés par <a href="https://www.service-public.fr/particuliers/vosdroits/N319" target="_blank" rel="noopener">Service-Public.fr</a>, mais une consultation ou une demande de pièce peut influer sur le dossier concret.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Comment Urbizen accompagne votre projet ' . $lieu . '&nbsp;?</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>Urbizen intervient à distance dans toute la France métropolitaine. Vous transmettez adresse, photographies, croquis, mesures et documents disponibles. Nous vérifions les règles utiles, signalons les points à arbitrer et réalisons les plans et pièces graphiques correspondant à votre projet. Vous relisez et validez le dossier avant de le déposer auprès de la mairie.</p><!-- /wp:paragraph -->' .
		'<!-- wp:paragraph --><p>Cette organisation évite toute ambiguïté&nbsp;: Urbizen n’a pas besoin d’une agence ' . $lieu . ' pour préparer les documents et ne se présente jamais comme le service urbanisme local. Une visite ou un relevé par un professionnel sur place peut être recommandé lorsque les dimensions, limites, niveaux ou désordres ne peuvent pas être établis de façon fiable à distance.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Questions fréquentes ' . $lieu . '</h2><!-- /wp:heading -->' .
		'<!-- wp:html --><div class="projet-faq">' . $faq . '</div><!-- /wp:html -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Sources officielles</h2><!-- /wp:heading -->' .
		'<!-- wp:html --><div class="projet-sources"><p><strong>Sources consultées le 1er septembre 2026.</strong> Les documents évoluent&nbsp;: vérifiez leur version au jour du dépôt.</p><ul><li><a href="' . $plan_url . '" target="_blank" rel="noopener">Document et règles d’urbanisme — source locale officielle</a></li><li><a href="' . $depot_url . '" target="_blank" rel="noopener">Dépôt des autorisations — source locale officielle</a></li><li><a href="https://www.geoportail-urbanisme.gouv.fr/" target="_blank" rel="noopener">Géoportail de l’urbanisme</a></li><li><a href="https://www.service-public.fr/particuliers/vosdroits/N319" target="_blank" rel="noopener">Autorisations d’urbanisme — Service-Public.fr</a></li></ul></div><!-- /wp:html -->';
}

/**
 * Construit le corps du hub `/villes/`.
 *
 * @param array<int,array<string,mixed>> $villes Données du lot.
 * @return string
 */
function urbizen_villes_hub( $villes ) {
	$grille = '';
	foreach ( $villes as $ville ) {
		$grille .= '<a href="/villes/' . esc_attr( $ville['slug'] ) . '/">' . esc_html( $ville['ville'] ) . '<span>Règles locales, document d’urbanisme et dépôt</span></a>';
	}

	return '<!-- wp:paragraph --><p>Un dossier d’urbanisme suit le Code national, mais il est aussi contrôlé avec les règles qui s’appliquent à sa parcelle. PLU ou PLUi, protections patrimoniales, risques, pleine terre, aspect des façades et portail de dépôt changent d’une ville à l’autre. Ce répertoire donne un point de départ local pour vingt grandes villes françaises.</p><!-- /wp:paragraph -->' .
		'<!-- wp:html --><aside class="projet-reponse"><strong>Un service national, une analyse locale</strong><p>Urbizen prépare les déclarations préalables et permis à distance dans toute la France métropolitaine. Les pages ci-dessous ne désignent pas des agences locales&nbsp;: elles réunissent les règles et démarches officielles à contrôler pour chaque commune.</p></aside><!-- /wp:html -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Choisir la ville du projet</h2><!-- /wp:heading -->' .
		'<!-- wp:html --><nav class="villes-grille" aria-label="Pages locales par ville">' . $grille . '</nav><!-- /wp:html -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Pourquoi la ville change-t-elle l’analyse&nbsp;?</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>Deux extensions de même surface peuvent relever de contraintes très différentes. Le document local fixe l’implantation, la hauteur, la part de sol libre ou l’aspect. Une servitude, un plan de prévention des risques ou un secteur patrimonial peut ajouter une consultation et des prescriptions. Il faut donc partir de l’adresse et de la référence cadastrale, puis lire les pièces en vigueur.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Ce que vous trouverez dans chaque page</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>Chaque fiche indique le document d’urbanisme à consulter, les particularités utiles du territoire, la procédure officielle de dépôt et les pièces à soigner. Les liens pointent vers la ville, la métropole ou l’État. Ils ont été vérifiés avant publication, mais une règle peut évoluer&nbsp;: la source officielle du jour du dépôt reste prioritaire.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Préparer le dossier avec les guides Urbizen</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>Pour cadrer la formalité, commencez par <a href="/guides/dp-ou-permis-de-construire/">choisir entre déclaration préalable et permis</a>. Poursuivez avec la méthode pour <a href="/guides/lire-le-plu-de-son-terrain/">lire le PLU de votre terrain</a>, puis contrôlez <a href="/guides/dossier-declaration-prealable-pieces-dp1-dp8/">les pièces DP1 à DP8</a>. Ces contenus expliquent la méthode générale&nbsp;; la page de la ville apporte le contexte local.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Une couverture appelée à s’élargir</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>Votre commune n’apparaît pas encore&nbsp;? Urbizen peut tout de même étudier le projet à distance. Le répertoire sera élargi progressivement en privilégiant des pages sourcées et réellement utiles, plutôt qu’une série de textes identiques où seul le nom de la ville changerait.</p><!-- /wp:paragraph -->';
}

/**
 * Pose les métadonnées AIOSEO si sa table existe.
 *
 * @param int    $id        ID de Page.
 * @param string $titre     Titre SEO.
 * @param string $desc      Description SEO.
 * @param string $mot_cle   Expression cible.
 * @return void
 */
function urbizen_villes_aioseo( $id, $titre, $desc, $mot_cle ) {
	global $wpdb;

	$table = $wpdb->prefix . 'aioseo_posts';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
		WP_CLI::warning( 'Table AIOSEO absente — métadonnées non posées.' );
		return;
	}

	$ligne      = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM `$table` WHERE post_id = %d", $id ) ); // phpcs:ignore WordPress.DB
	$keyphrases = wp_json_encode( array( 'focus' => array( 'keyphrase' => $mot_cle ), 'additional' => array() ) );
	$donnees    = array(
		'title'       => $titre,
		'description' => $desc,
		'keyphrases'  => $keyphrases,
		'updated'     => current_time( 'mysql' ),
	);

	if ( $ligne ) {
		$wpdb->update( $table, $donnees, array( 'post_id' => $id ), array( '%s', '%s', '%s', '%s' ), array( '%d' ) ); // phpcs:ignore WordPress.DB
	} else {
		$donnees['post_id'] = $id;
		$donnees['created'] = current_time( 'mysql' );
		$wpdb->insert( $table, $donnees, array( '%s', '%s', '%s', '%s', '%d', '%s' ) ); // phpcs:ignore WordPress.DB
	}
}

$slugs = array_column( $villes, 'slug' );
if ( count( $slugs ) !== count( array_unique( $slugs ) ) ) {
	WP_CLI::error( 'Les slugs du lot ne sont pas uniques.' );
}

$hub         = get_page_by_path( 'villes', OBJECT, 'page' );
$article_hub = get_page_by_path( 'villes', OBJECT, 'post' );
if ( $article_hub ) {
	WP_CLI::error( 'Un Article utilise déjà le slug `villes`.' );
}

WP_CLI::log( $simulation ? "\n=== SIMULATION VILLES LOT 1 — aucune écriture ===\n" : "\n=== PUBLICATION VILLES LOT 1 ===\n" );
WP_CLI::log( sprintf( '%-24s %s', 'villes', $hub ? "mise à jour Page (ID {$hub->ID})" : 'création Page' ) );

if ( ! $simulation ) {
	$hub_data = array(
		'post_title'   => 'Autorisations d’urbanisme par ville',
		'post_name'    => 'villes',
		'post_content' => urbizen_villes_hub( $villes ),
		'post_excerpt' => 'Retrouvez les règles locales, documents d’urbanisme et démarches de dépôt dans vingt grandes villes françaises.',
		'post_status'  => 'publish',
		'post_type'    => 'page',
		'post_parent'  => 0,
		'post_author'  => $hub ? $hub->post_author : 1,
	);
	if ( $hub ) {
		$hub_data['ID'] = $hub->ID;
		$id_hub         = wp_update_post( $hub_data, true );
	} else {
		$id_hub = wp_insert_post( $hub_data, true );
	}
	if ( is_wp_error( $id_hub ) ) {
		WP_CLI::error( 'Échec de la page Villes : ' . $id_hub->get_error_message() );
	}
	$id_hub = (int) $id_hub;
	update_post_meta( $id_hub, '_wp_page_template', 'page-ville' );
	urbizen_villes_aioseo( $id_hub, 'Autorisations d’urbanisme par ville | Urbizen', 'PLU, règles locales et dépôt : retrouvez les repères officiels pour préparer votre dossier d’urbanisme dans 20 grandes villes.', 'autorisation urbanisme par ville' );
	if ( untrailingslashit( get_permalink( $id_hub ) ) !== untrailingslashit( home_url( '/villes/' ) ) ) {
		WP_CLI::error( 'La page Villes ne répond pas sur /villes/.' );
	}
} else {
	$id_hub = $hub ? (int) $hub->ID : 0;
}

foreach ( $villes as $ville ) {
	$trouvees = get_posts(
		array(
			'name'           => $ville['slug'],
			'post_type'      => 'page',
			'post_status'    => 'any',
			'posts_per_page' => -1,
		)
	);
	$existante = null;
	foreach ( $trouvees as $candidate ) {
		if ( ( $id_hub && (int) $candidate->post_parent === $id_hub ) || ( $hub && (int) $candidate->post_parent === (int) $hub->ID ) ) {
			$existante = $candidate;
			break;
		}
	}
	if ( ! $existante && $trouvees ) {
		WP_CLI::error( "Une autre Page utilise déjà le slug `{$ville['slug']}` hors de /villes/." );
	}

	WP_CLI::log( sprintf( '%-24s %s', $ville['slug'], $existante ? "mise à jour Page (ID {$existante->ID})" : 'création Page' ) );
	if ( $simulation ) {
		continue;
	}

	$donnees = array(
		'post_title'   => $ville['titre'],
		'post_name'    => $ville['slug'],
		'post_content' => urbizen_villes_corps( $ville ),
		'post_excerpt' => $ville['extrait'],
		'post_status'  => 'publish',
		'post_type'    => 'page',
		'post_parent'  => $id_hub,
		'post_author'  => $existante ? $existante->post_author : 1,
	);
	if ( $existante ) {
		$donnees['ID'] = $existante->ID;
		$resultat      = wp_update_post( $donnees, true );
	} else {
		$resultat = wp_insert_post( $donnees, true );
	}
	if ( is_wp_error( $resultat ) ) {
		WP_CLI::error( "Échec sur {$ville['slug']} : " . $resultat->get_error_message() );
	}

	$id = (int) $resultat;
	update_post_meta( $id, '_wp_page_template', 'page-ville' );
	urbizen_villes_aioseo( $id, $ville['seo_titre'], $ville['seo_desc'], $ville['mot_cle'] );
	$url_attendue = home_url( '/villes/' . $ville['slug'] . '/' );
	if ( untrailingslashit( get_permalink( $id ) ) !== untrailingslashit( $url_attendue ) ) {
		WP_CLI::error( "URL inattendue pour {$ville['slug']} : " . get_permalink( $id ) );
	}
}

if ( ! $simulation ) {
	$theme_actif = wp_get_theme();
	if ( method_exists( $theme_actif, 'delete_pattern_cache' ) ) {
		$theme_actif->delete_pattern_cache();
	}
	flush_rewrite_rules( false );
	WP_CLI::success( 'Le hub et les 20 Pages locales sont publiés sous /villes/.' );
}
