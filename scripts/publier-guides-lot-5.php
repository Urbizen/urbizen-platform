<?php
/**
 * Publication du lot SEO 5 — 20 guides informationnels.
 *
 *     wp eval-file scripts/publier-guides-lot-5.php simulation
 *     wp eval-file scripts/publier-guides-lot-5.php
 *
 * Chaque guide est publié comme Page enfant de « Guides », avec le gabarit
 * `page-guide` et une URL `/guides/<slug>/`. Les corps versionnés dans
 * `content/guides/` restent la source de vérité. Le script ne crée, ne
 * remplace et ne supprime aucun média.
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
		'slug'      => 'abri-jardin-declaration-prealable-permis-construire',
		'titre'     => 'Abri de jardin : déclaration préalable ou permis ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Surface, implantation, secteur protégé et rattachement à la maison déterminent la formalité applicable à un abri de jardin.',
		'mot_cle'   => 'abri jardin déclaration préalable',
		'seo_titre' => 'Abri de jardin : déclaration préalable ou permis ? | Urbizen',
		'seo_desc'  => 'Abri indépendant ou accolé : calculez emprise et surface, vérifiez les seuils, le PLU, le secteur et la taxe avant de commander.',
	),
	array(
		'slug'      => 'pergola-bioclimatique-declaration-prealable-permis',
		'titre'     => 'Pergola bioclimatique : déclaration ou permis ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Une pergola crée de l’emprise même avec des lames ouvertes ; son rattachement au bâtiment modifie l’analyse des seuils.',
		'mot_cle'   => 'pergola bioclimatique déclaration préalable',
		'seo_titre' => 'Pergola bioclimatique : déclaration ou permis ? | Urbizen',
		'seo_desc'  => 'Pergola autoportée ou adossée : mesurez son emprise et vérifiez les seuils, le PLU, les limites et le secteur protégé.',
	),
	array(
		'slug'      => 'carport-declaration-prealable-permis-construire',
		'titre'     => 'Carport : déclaration préalable ou permis ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Le carport crée une emprise au sol et doit aussi respecter les règles locales de stationnement, d’accès et d’implantation.',
		'mot_cle'   => 'carport déclaration préalable',
		'seo_titre' => 'Carport : déclaration préalable ou permis ? | Urbizen',
		'seo_desc'  => 'Carport indépendant ou adossé : calculez la couverture, identifiez la formalité et vérifiez stationnement, accès et PLU.',
	),
	array(
		'slug'      => 'cloture-mur-portail-declaration-prealable',
		'titre'     => 'Clôture, mur ou portail : faut-il une DP ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'La déclaration préalable d’une clôture dépend de la commune, du secteur, de la hauteur du mur et des prescriptions locales.',
		'mot_cle'   => 'clôture déclaration préalable',
		'seo_titre' => 'Clôture, mur ou portail : faut-il une DP ? | Urbizen',
		'seo_desc'  => 'Mur, grillage ou portail : vérifiez quand la DP est obligatoire, puis contrôlez hauteur, aspect, bornage, alignement et accès.',
	),
	array(
		'slug'      => 'creer-ouverture-fenetre-porte-facade-autorisation',
		'titre'     => 'Créer une fenêtre ou une porte : quelle autorisation ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Une nouvelle baie modifie la façade et doit aussi respecter les vues, la structure, le PLU et les éventuelles protections.',
		'mot_cle'   => 'création ouverture façade autorisation',
		'seo_titre' => 'Créer une fenêtre ou une porte : quelle autorisation ? | Urbizen',
		'seo_desc'  => 'Fenêtre ou porte nouvelle : identifiez la DP ou le permis, puis vérifiez vues, distances, structure, copropriété et secteur protégé.',
	),
	array(
		'slug'      => 'fenetre-toit-velux-declaration-prealable',
		'titre'     => 'Fenêtre de toit ou Velux : faut-il une DP ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Créer ou modifier une fenêtre de toit change l’aspect extérieur et impose de contrôler vues, combles, PLU et patrimoine.',
		'mot_cle'   => 'Velux déclaration préalable',
		'seo_titre' => 'Fenêtre de toit ou Velux : faut-il une DP ? | Urbizen',
		'seo_desc'  => 'Création ou remplacement d’un Velux : vérifiez la DP, les vues, les combles, le PLU, le secteur protégé et les plans à fournir.',
	),
	array(
		'slug'      => 'panneaux-solaires-toiture-declaration-prealable',
		'titre'     => 'Panneaux solaires sur toiture : faut-il une DP ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Des panneaux photovoltaïques ou thermiques posés sur une toiture existante modifient son aspect et nécessitent une DP.',
		'mot_cle'   => 'panneaux solaires toiture déclaration',
		'seo_titre' => 'Panneaux solaires sur toiture : faut-il une DP ? | Urbizen',
		'seo_desc'  => 'Panneaux sur un toit existant : préparez la DP, l’implantation, les dimensions et l’insertion, puis vérifiez PLU et patrimoine.',
	),
	array(
		'slug'      => 'ravalement-facade-declaration-prealable',
		'titre'     => 'Ravalement de façade : quand déposer une DP ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Un ravalement à l’identique est souvent dispensé, mais une modification d’aspect, un secteur ou une décision locale peut imposer une DP.',
		'mot_cle'   => 'ravalement façade déclaration préalable',
		'seo_titre' => 'Ravalement de façade : quand déposer une DP ? | Urbizen',
		'seo_desc'  => 'Nettoyage, nouvel enduit, peinture ou ITE : distinguez entretien et modification, puis vérifiez secteur, délibération et copropriété.',
	),
	array(
		'slug'      => 'garage-independant-declaration-prealable-permis',
		'titre'     => 'Garage indépendant : déclaration ou permis ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Un garage indépendant est une construction nouvelle dont emprise, surface, implantation et usage doivent être contrôlés.',
		'mot_cle'   => 'garage indépendant autorisation',
		'seo_titre' => 'Garage indépendant : déclaration ou permis ? | Urbizen',
		'seo_desc'  => 'Garage séparé de la maison : calculez emprise et surface, identifiez la formalité et vérifiez accès, stationnement, PLU et réseaux.',
	),
	array(
		'slug'      => 'pool-house-local-technique-piscine-autorisation',
		'titre'     => 'Pool house ou local technique : quelle autorisation ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Local fermé, auvent, terrasse et piscine doivent être décrits et calculés ensemble pour identifier la bonne formalité.',
		'mot_cle'   => 'pool house autorisation urbanisme',
		'seo_titre' => 'Pool house ou local technique : quelle autorisation ? | Urbizen',
		'seo_desc'  => 'Pool house, local technique et auvent : calculez surface et emprise, coordonnez le bassin, les usages, les réseaux et le PLU.',
	),
	array(
		'slug'      => 'construire-zone-urbaine-u-plu',
		'titre'     => 'Construire en zone U du PLU',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Le classement en zone U signale un secteur urbanisé, sans garantir qu’un projet précis respecte implantation, hauteur et servitudes.',
		'mot_cle'   => 'construire zone U PLU',
		'seo_titre' => 'Construire en zone U du PLU | Urbizen',
		'seo_desc'  => 'Zone U du PLU : lisez règlement, plan, prescriptions, hauteur, implantation, stationnement, pleine terre, servitudes et OAP.',
	),
	array(
		'slug'      => 'construire-zone-au-plu',
		'titre'     => 'Construire en zone AU du PLU',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Une zone AU est destinée à l’urbanisation future, mais son ouverture dépend des équipements, du règlement et souvent d’une OAP.',
		'mot_cle'   => 'construire zone AU PLU',
		'seo_titre' => 'Construire en zone AU du PLU | Urbizen',
		'seo_desc'  => 'Zone AU : vérifiez l’ouverture à l’urbanisation, les réseaux, l’opération d’ensemble, le phasage, le règlement et l’OAP.',
	),
	array(
		'slug'      => 'oap-plu-projet-construction-compatibilite',
		'titre'     => 'OAP du PLU : rendre le projet compatible',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Une OAP organise accès, densité, paysage et phasage ; le projet doit être compatible avec ses orientations et conforme au règlement.',
		'mot_cle'   => 'OAP PLU projet construction',
		'seo_titre' => 'OAP du PLU : rendre le projet compatible | Urbizen',
		'seo_desc'  => 'Lisez le texte et le schéma de l’OAP, testez accès, densité, paysage, réseaux et phasage, puis démontrez la compatibilité du projet.',
	),
	array(
		'slug'      => 'emplacement-reserve-plu-terrain-construction',
		'titre'     => 'Emplacement réservé au PLU : peut-on construire ?',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Un emplacement réservé affecte une emprise à une voie, un équipement ou un objectif déterminé et peut limiter le projet privé.',
		'mot_cle'   => 'emplacement réservé PLU terrain',
		'seo_titre' => 'Emplacement réservé au PLU : peut-on construire ? | Urbizen',
		'seo_desc'  => 'Identifiez numéro, emprise, destination et bénéficiaire de la réserve, puis mesurez son effet sur le permis, la vente et le reliquat.',
	),
	array(
		'slug'      => 'droit-preemption-urbain-terrain-vente',
		'titre'     => 'Droit de préemption urbain : vendre un terrain',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'En zone de préemption, la vente passe par une déclaration d’intention d’aliéner et un calendrier suivi par le notaire.',
		'mot_cle'   => 'droit préemption urbain terrain',
		'seo_titre' => 'Droit de préemption urbain : vendre un terrain | Urbizen',
		'seo_desc'  => 'DPU et vente de terrain : vérifiez le périmètre, la DIA, le délai de réponse, le prix et la purge avant de signer.',
	),
	array(
		'slug'      => 'reconstruction-identique-sinistre-permis',
		'titre'     => 'Reconstruire à l’identique après un sinistre',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Le droit à reconstruire suppose notamment un bâtiment régulièrement édifié, un projet identique et le respect des exceptions locales.',
		'mot_cle'   => 'reconstruction identique sinistre',
		'seo_titre' => 'Reconstruire à l’identique après un sinistre | Urbizen',
		'seo_desc'  => 'Après un sinistre, prouvez la légalité et l’état antérieur, vérifiez le délai de dix ans, les risques et la formalité avant travaux.',
	),
	array(
		'slug'      => 'retrait-autorisation-urbanisme-mairie',
		'titre'     => 'Retrait d’une autorisation d’urbanisme par la mairie',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Une autorisation illégale peut être retirée par la mairie sous conditions, après une procédure contradictoire et dans un délai encadré.',
		'mot_cle'   => 'retrait autorisation urbanisme',
		'seo_titre' => 'Retrait d’une autorisation d’urbanisme par la mairie | Urbizen',
		'seo_desc'  => 'Retrait d’un permis ou d’une DP : comprenez le délai de trois mois, l’illégalité, la contradiction, les preuves et les réactions possibles.',
	),
	array(
		'slug'      => 'consulter-permis-construire-voisin-mairie',
		'titre'     => 'Consulter le permis de construire d’un voisin',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Après décision, le dossier d’autorisation devient en principe communicable, sous réserve de l’occultation de données protégées.',
		'mot_cle'   => 'consulter permis construire voisin',
		'seo_titre' => 'Consulter le permis de construire d’un voisin | Urbizen',
		'seo_desc'  => 'Demandez en mairie décision, plans, notice et avis, reconstituez la chronologie et distinguez accès au dossier et délai de recours.',
	),
	array(
		'slug'      => 'bornage-terrain-avant-construction-permis',
		'titre'     => 'Bornage du terrain avant construction',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Le plan cadastral ne garantit pas la limite exacte ; le bornage sécurise implantation, distances et travaux proches du voisin.',
		'mot_cle'   => 'bornage terrain avant construction',
		'seo_titre' => 'Bornage du terrain avant construction | Urbizen',
		'seo_desc'  => 'Cadastre, clôture et bornage sont différents. Vérifiez le procès-verbal, les bornes et les limites avant de coter le permis et le chantier.',
	),
	array(
		'slug'      => 'etude-sol-g1-g2-construction-terrain-argile',
		'titre'     => 'Étude de sol G1 ou G2 avant de construire',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'L’étude préalable et l’étude de conception n’ont pas le même objet ; le projet et l’exposition au retrait-gonflement guident la mission.',
		'mot_cle'   => 'étude sol G1 G2 construction',
		'seo_titre' => 'Étude de sol G1 ou G2 avant de construire | Urbizen',
		'seo_desc'  => 'Terrain argileux : distinguez étude préalable et conception, vérifiez l’obligation, la durée d’usage, le programme d’essais et les fondations.',
	),
);

WP_CLI::log( $simulation ? "\n=== SIMULATION LOT SEO 5 — aucune écriture ===\n" : "\n=== PUBLICATION LOT SEO 5 ===\n" );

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

	$page    = get_page_by_path( 'guides/' . $slug, OBJECT, 'page' );
	$article = get_page_by_path( $slug, OBJECT, 'post' );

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
	WP_CLI::success( count( $guides ) . ' guide(s) lot 5 publié(s) comme Pages sous /guides/.' );
}
