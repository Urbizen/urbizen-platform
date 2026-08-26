<?php
/**
 * Publication du lot SEO 3 — 20 guides informationnels.
 *
 *     wp eval-file scripts/publier-guides-lot-3.php simulation
 *     wp eval-file scripts/publier-guides-lot-3.php
 *
 * Chaque guide est publié comme Page enfant de « Guides », donc servi sur la
 * même ligne éditoriale et la même URL `/guides/<slug>/` que le lot 2.
 * La source de vérité de chaque corps reste `content/guides/<slug>.html`.
 * Ce lot ne crée ni ne remplace aucun média : une éventuelle vignette posée
 * manuellement est toujours conservée.
 *
 * Garde-fous :
 * - idempotence par slug, tous statuts confondus ;
 * - simulation sans aucune écriture ;
 * - catégories obligatoirement préexistantes ;
 * - AIOSEO limité au title, à la description et au focus keyphrase ;
 * - aucun cache purgé automatiquement.
 *
 * @package Urbizen
 */

defined( 'ABSPATH' ) || exit;

$simulation = in_array( 'simulation', (array) ( $args ?? array() ), true );
$source     = getenv( 'URBIZEN_CONTENU' ) ?: dirname( __DIR__ ) . '/content/guides';

if ( ! is_dir( $source ) ) {
	WP_CLI::error( "Répertoire de contenu introuvable : $source" );
}

$id_index = (int) get_option( 'page_for_posts' );
$index    = $id_index ? get_post( $id_index ) : null;

if ( ! $index || 'page' !== $index->post_type || 'publish' !== $index->post_status || 'guides' !== $index->post_name ) {
	WP_CLI::error( 'La page publiée « Guides » doit être affectée à page_for_posts avant toute publication.' );
}

if ( untrailingslashit( get_permalink( $id_index ) ) !== untrailingslashit( home_url( '/guides/' ) ) ) {
	WP_CLI::error( 'La page d’index ne répond pas sur /guides/ — publication interrompue pour préserver les URL.' );
}

$guides = array(
	array(
		'slug'      => 'installer-tiny-house-caravane-mobil-home-terrain-prive',
		'titre'     => 'Tiny house sur terrain privé : quelle autorisation ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Tiny house, caravane ou mobil-home ne suivent pas automatiquement les mêmes règles : le statut, la mobilité, la durée et le PLU doivent être vérifiés.',
		'mot_cle'   => 'tiny house terrain privé autorisation',
		'seo_titre' => 'Tiny house sur terrain privé : quelle autorisation ? | Urbizen',
		'seo_desc'  => 'Tiny house, caravane ou mobil-home : identifiez le statut de l’installation, la durée admise et l’autorisation à vérifier avant de l’installer.',
	),
	array(
		'slug'      => 'permis-demolir-quand-obligatoire',
		'titre'     => 'Permis de démolir : quand est-il obligatoire ?',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Une démolition totale ou partielle peut exiger un permis selon la commune et la protection du secteur, y compris avant une reconstruction.',
		'mot_cle'   => 'permis de démolir obligatoire',
		'seo_titre' => 'Permis de démolir : quand est-il obligatoire ? | Urbizen',
		'seo_desc'  => 'Démolition totale ou partielle : secteurs concernés, pièces du dossier et articulation avec un permis de construire ou d’aménager.',
	),
	array(
		'slug'      => 'transfert-autorisation-urbanisme-permis-declaration-prealable',
		'titre'     => 'Transférer un permis ou une déclaration préalable',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Une autorisation d’urbanisme valide peut changer de titulaire sous conditions, sans réexaminer le projet au regard des nouvelles règles du PLU.',
		'mot_cle'   => 'transfert autorisation urbanisme',
		'seo_titre' => 'Transférer un permis ou une déclaration préalable | Urbizen',
		'seo_desc'  => 'Conditions, formulaire, délai et conséquences du transfert d’un permis de construire, d’aménager ou d’une non-opposition à DP.',
	),
	array(
		'slug'      => 'duree-validite-prolongation-autorisation-urbanisme',
		'titre'     => 'Durée et prolongation d’une autorisation d’urbanisme',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'La durée habituelle est de trois ans, mais date de départ, interruption du chantier, régimes temporaires et prolongations doivent être calculés précisément.',
		'mot_cle'   => 'durée validité autorisation urbanisme',
		'seo_titre' => 'Durée et prolongation d’une autorisation d’urbanisme | Urbizen',
		'seo_desc'  => 'Validité de 3 ans, péremption, interruption du chantier et demandes de prolongation : les dates à surveiller pour conserver son autorisation.',
	),
	array(
		'slug'      => 'isolation-thermique-exterieur-declaration-prealable',
		'titre'     => 'Isolation extérieure : déclaration préalable obligatoire ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Une isolation thermique par l’extérieur modifie l’aspect du bâtiment et nécessite une déclaration préalable, avec des vérifications locales supplémentaires.',
		'mot_cle'   => 'isolation extérieure déclaration préalable',
		'seo_titre' => 'Isolation extérieure : déclaration préalable obligatoire ? | Urbizen',
		'seo_desc'  => 'Une ITE modifie la façade : formalité, règles du PLU, limites de propriété et pièces utiles pour une déclaration préalable lisible.',
	),
	array(
		'slug'      => 'changer-couleur-facade-volets-autorisation',
		'titre'     => 'Changer la couleur d’une façade ou de volets : faut-il une DP ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Une remise en peinture à l’identique relève souvent de l’entretien ; une nouvelle teinte ou un autre matériau modifie l’aspect extérieur.',
		'mot_cle'   => 'changer couleur façade autorisation',
		'seo_titre' => 'Couleur de façade ou volets : faut-il une DP ? | Urbizen',
		'seo_desc'  => 'Peinture à l’identique ou nouvelle teinte : distinguez entretien et modification d’aspect avant de ravaler une façade ou changer les volets.',
	),
	array(
		'slug'      => 'renovation-toiture-declaration-prealable',
		'titre'     => 'Rénovation de toiture : quand déposer une DP ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Réparer à l’identique est différent de changer les tuiles, les gouttières ou la pente : l’aspect projeté détermine la formalité.',
		'mot_cle'   => 'rénovation toiture déclaration préalable',
		'seo_titre' => 'Rénovation de toiture : quand déposer une DP ? | Urbizen',
		'seo_desc'  => 'Tuiles, gouttières, pente ou réparation à l’identique : identifiez les travaux de toiture soumis à déclaration préalable.',
	),
	array(
		'slug'      => 'abattage-arbre-declaration-prealable-espace-boise-classe',
		'titre'     => 'Abattage d’arbre : quand faut-il une déclaration préalable ?',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Un arbre peut être protégé par le PLU, un espace boisé classé, un alignement, un secteur patrimonial ou le droit de l’environnement.',
		'mot_cle'   => 'abattage arbre déclaration préalable',
		'seo_titre' => 'Abattage d’arbre : quand faut-il une déclaration préalable ? | Urbizen',
		'seo_desc'  => 'Espace boisé classé, arbre protégé, alignement ou secteur patrimonial : les vérifications à faire avant une coupe ou un abattage.',
	),
	array(
		'slug'      => 'terrasse-declaration-prealable-permis-construire',
		'titre'     => 'Terrasse : déclaration préalable ou permis de construire ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Une terrasse de plain-pied est souvent dispensée, tandis qu’une terrasse surélevée ou couverte dépend de son emprise et de sa localisation.',
		'mot_cle'   => 'terrasse déclaration préalable',
		'seo_titre' => 'Terrasse : déclaration préalable ou permis de construire ? | Urbizen',
		'seo_desc'  => 'Terrasse de plain-pied, surélevée ou couverte : formalité selon l’emprise, la zone du PLU et la protection du terrain.',
	),
	array(
		'slug'      => 'mur-soutenement-declaration-prealable',
		'titre'     => 'Mur de soutènement : faut-il une déclaration préalable ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'La fonction réelle de l’ouvrage compte : retenir des terres n’est pas clore une propriété, et les règles diffèrent selon le secteur.',
		'mot_cle'   => 'mur de soutènement déclaration préalable',
		'seo_titre' => 'Mur de soutènement : faut-il une déclaration préalable ? | Urbizen',
		'seo_desc'  => 'Un mur de soutènement est souvent dispensé de formalité, mais sa fonction, son implantation et un secteur protégé peuvent changer l’analyse.',
	),
	array(
		'slug'      => 'serre-declaration-prealable-permis-construire',
		'titre'     => 'Serre : déclaration préalable ou permis de construire ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Durée d’installation, hauteur, surface au sol et protection du site déterminent la formalité d’une serre de jardin ou agricole.',
		'mot_cle'   => 'serre déclaration préalable',
		'seo_titre' => 'Serre : déclaration préalable ou permis de construire ? | Urbizen',
		'seo_desc'  => 'Serre temporaire ou permanente : seuils de hauteur et de surface, secteurs protégés et contrôles du PLU avant installation.',
	),
	array(
		'slug'      => 'panneaux-solaires-sol-ombriere-autorisation',
		'titre'     => 'Panneaux solaires au sol : quelle autorisation ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Puissance, hauteur maximale et secteur protégé déterminent la formalité des panneaux photovoltaïques au sol et des ombrières.',
		'mot_cle'   => 'panneaux solaires au sol autorisation',
		'seo_titre' => 'Panneaux solaires au sol : quelle autorisation ? | Urbizen',
		'seo_desc'  => 'Puissance, hauteur et secteur protégé déterminent la formalité des panneaux photovoltaïques au sol et des ombrières.',
	),
	array(
		'slug'      => 'eolienne-domestique-autorisation-urbanisme',
		'titre'     => 'Éolienne domestique : quelle autorisation d’urbanisme ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Le seuil de 12 mètres structure la formalité d’urbanisme, sans écarter le PLU, les secteurs protégés, le voisinage et les règles environnementales.',
		'mot_cle'   => 'éolienne domestique autorisation',
		'seo_titre' => 'Éolienne domestique : quelle autorisation d’urbanisme ? | Urbizen',
		'seo_desc'  => 'Moins ou plus de 12 mètres, secteur protégé et contraintes hors urbanisme : les contrôles à faire avant une éolienne domestique.',
	),
	array(
		'slug'      => 'construire-zone-agricole-plu',
		'titre'     => 'Construire en zone agricole : quelles exceptions ?',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Une zone A est en principe inconstructible : seules des catégories de projets strictement encadrées peuvent être admises par les textes et le PLU.',
		'mot_cle'   => 'construire en zone agricole',
		'seo_titre' => 'Construire en zone agricole : quelles exceptions ? | Urbizen',
		'seo_desc'  => 'Une zone A est en principe inconstructible. Découvrez comment lire le PLU et identifier les exceptions strictement encadrées.',
	),
	array(
		'slug'      => 'amenagement-combles-declaration-prealable-permis',
		'titre'     => 'Aménager des combles : faut-il une autorisation ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'La formalité dépend de l’existence préalable de la surface de plancher et des modifications de toiture, façade ou structure prévues.',
		'mot_cle'   => 'aménagement combles autorisation',
		'seo_titre' => 'Aménager des combles : faut-il une autorisation ? | Urbizen',
		'seo_desc'  => 'Surface déjà existante, plancher à créer ou fenêtre de toit : déterminez la formalité avant d’aménager vos combles.',
	),
	array(
		'slug'      => 'balcon-declaration-prealable-permis-construire',
		'titre'     => 'Balcon : déclaration préalable ou permis de construire ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Créer un balcon modifie la façade et crée une emprise : sa surface, la zone du PLU, le patrimoine et les vues doivent être vérifiés.',
		'mot_cle'   => 'balcon déclaration préalable',
		'seo_titre' => 'Balcon : déclaration préalable ou permis de construire ? | Urbizen',
		'seo_desc'  => 'Surface, zone urbaine du PLU, secteur protégé et vues sur le voisinage : les règles à vérifier pour construire un balcon.',
	),
	array(
		'slug'      => 'declaration-ouverture-chantier-doc',
		'titre'     => 'Déclaration d’ouverture de chantier : mode d’emploi',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'La DOC signale le commencement des travaux autorisés par permis de construire ou d’aménager ; elle ne concerne ni la DP ni le permis de démolir.',
		'mot_cle'   => 'déclaration ouverture chantier',
		'seo_titre' => 'Déclaration d’ouverture de chantier : mode d’emploi | Urbizen',
		'seo_desc'  => 'La DOC concerne les permis de construire et d’aménager : moment du dépôt, preuve à conserver et différence avec la DAACT.',
	),
	array(
		'slug'      => 'recours-tiers-autorisation-urbanisme',
		'titre'     => 'Recours des tiers en urbanisme : délais et démarches',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Un tiers doit démontrer son intérêt à agir et respecter des délais ainsi que des notifications précises pour contester une autorisation.',
		'mot_cle'   => 'recours des tiers urbanisme',
		'seo_titre' => 'Recours des tiers en urbanisme : délais et démarches | Urbizen',
		'seo_desc'  => 'Intérêt à agir, recours administratif ou contentieux, délais d’un ou deux mois et notification : les règles applicables en 2026.',
	),
	array(
		'slug'      => 'taxe-amenagement-calcul-declaration-paiement',
		'titre'     => 'Taxe d’aménagement 2026 : calcul et déclaration',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'La taxe combine surface taxable, valeur annuelle et taux locaux ; sa déclaration intervient selon la date de l’autorisation et l’achèvement fiscal.',
		'mot_cle'   => 'taxe aménagement calcul',
		'seo_titre' => 'Taxe d’aménagement 2026 : calcul et déclaration | Urbizen',
		'seo_desc'  => 'Surface taxable, valeur forfaitaire 2026, taux locaux, abattements et déclaration après travaux : comprendre le calcul de la taxe.',
	),
	array(
		'slug'      => 'permis-tacite-certificat-non-opposition',
		'titre'     => 'Permis tacite et certificat de non-opposition',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Le silence de l’administration peut valoir accord à l’issue du délai, mais plusieurs exceptions imposent une décision expresse ou valent rejet.',
		'mot_cle'   => 'permis tacite certificat non opposition',
		'seo_titre' => 'Permis tacite et certificat de non-opposition | Urbizen',
		'seo_desc'  => 'Le silence peut valoir accord, mais pas toujours. Vérifiez le délai, les exceptions et la preuve à demander avant de commencer les travaux.',
	),
);

WP_CLI::log( $simulation ? "\n=== SIMULATION LOT SEO 3 — aucune écriture ===\n" : "\n=== PUBLICATION LOT SEO 3 ===\n" );

$resume = array();

foreach ( $guides as $g ) {
	$slug    = $g['slug'];
	$fichier = "$source/$slug.html";

	if ( ! is_file( $fichier ) ) {
		WP_CLI::error( "Corps introuvable pour $slug : $fichier" );
	}

	$corps = (string) file_get_contents( $fichier );
	if ( '' === trim( $corps ) ) {
		WP_CLI::error( "Corps vide pour $slug — publication interrompue." );
	}

	$terme = get_term_by( 'slug', $g['categorie'], 'category' );
	if ( ! $terme ) {
		WP_CLI::error( "Catégorie absente : {$g['categorie']} (guide $slug)" );
	}

	$page     = get_page_by_path( 'guides/' . $slug, OBJECT, 'page' );
	$article  = get_page_by_path( $slug, OBJECT, 'post' );

	if ( $page && $article && (int) $page->ID !== (int) $article->ID ) {
		WP_CLI::error( "Collision sur $slug : une Page et un Article distincts existent déjà." );
	}

	$existant = $page ?: $article;
	$id       = $existant ? (int) $existant->ID : 0;

	if ( $simulation ) {
		$action   = $article ? "conversion Article → Page (ID $id)" : ( $page ? "mise à jour Page (ID $id)" : 'création Page' );
		$resume[] = sprintf( '%-62s %-22s %s', $slug, $g['categorie'], $action );
		continue;
	}

	$donnees = array(
		'post_title'   => $g['titre'],
		'post_name'    => $slug,
		'post_content' => $corps,
		'post_excerpt' => $g['extrait'],
		'post_status'  => 'publish',
		'post_type'    => 'page',
		'post_parent'  => $id_index,
		'post_author'  => $existant ? $existant->post_author : 1,
	);

	if ( $id ) {
		$donnees['ID'] = $id;
		$resultat      = wp_update_post( $donnees, true );
	} else {
		$resultat = wp_insert_post( $donnees, true );
	}

	if ( is_wp_error( $resultat ) ) {
		WP_CLI::error( "Échec sur $slug : " . $resultat->get_error_message() );
	}

	$id = (int) $resultat;
	update_post_meta( $id, '_wp_page_template', 'page-guide' );
	wp_set_post_categories( $id, array( (int) $terme->term_id ), false );

	$url_attendue = home_url( '/guides/' . $slug . '/' );
	if ( untrailingslashit( get_permalink( $id ) ) !== untrailingslashit( $url_attendue ) ) {
		WP_CLI::error( "URL inattendue après publication de $slug : " . get_permalink( $id ) );
	}

	global $wpdb;
	$table = $wpdb->prefix . 'aioseo_posts';

	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) === $table ) {
		$ligne      = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM `$table` WHERE post_id = %d", $id ) ); // phpcs:ignore WordPress.DB
		$keyphrases = wp_json_encode(
			array(
				'focus'      => array( 'keyphrase' => $g['mot_cle'] ),
				'additional' => array(),
			)
		);

		if ( $ligne ) {
			$wpdb->update( // phpcs:ignore WordPress.DB
				$table,
				array(
					'title'       => $g['seo_titre'],
					'description' => $g['seo_desc'],
					'keyphrases'  => $keyphrases,
					'updated'     => current_time( 'mysql' ),
				),
				array( 'post_id' => $id ),
				array( '%s', '%s', '%s', '%s' ),
				array( '%d' )
			);
		} else {
			$wpdb->insert( // phpcs:ignore WordPress.DB
				$table,
				array(
					'post_id'     => $id,
					'title'       => $g['seo_titre'],
					'description' => $g['seo_desc'],
					'keyphrases'  => $keyphrases,
					'created'     => current_time( 'mysql' ),
					'updated'     => current_time( 'mysql' ),
				),
				array( '%d', '%s', '%s', '%s', '%s', '%s' )
			);
		}
	} else {
		WP_CLI::warning( 'Table AIOSEO absente — métadonnées non posées.' );
	}

	$resume[] = sprintf(
		'%-62s ID %-6s %-22s vignette %s',
		$slug,
		$id,
		$g['categorie'],
		get_post_thumbnail_id( $id ) ?: '—'
	);
	WP_CLI::log( "  ✓ $slug" );
}

WP_CLI::log( "\n" . str_repeat( '─', 122 ) );
foreach ( $resume as $ligne ) {
	WP_CLI::log( $ligne );
}
WP_CLI::log( str_repeat( '─', 122 ) . "\n" );

if ( ! $simulation ) {
	WP_CLI::success( count( $guides ) . ' guide(s) lot 3 publié(s) comme Pages sous /guides/.' );
}
