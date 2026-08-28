<?php
/**
 * Publication du lot SEO 4 — 20 guides informationnels.
 *
 *     wp eval-file scripts/publier-guides-lot-4.php simulation
 *     wp eval-file scripts/publier-guides-lot-4.php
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
		'slug'      => 'piscine-hors-sol-declaration-prealable-permis',
		'titre'     => 'Piscine hors sol : déclaration préalable ou permis ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Durée d’installation, surface du bassin, hauteur de la couverture et secteur protégé déterminent la formalité d’une piscine hors sol.',
		'mot_cle'   => 'piscine hors sol autorisation',
		'seo_titre' => 'Piscine hors sol : déclaration préalable ou permis ? | Urbizen',
		'seo_desc'  => 'Piscine hors sol temporaire ou permanente : vérifiez la surface, la couverture, le secteur et la formalité avant de préparer le terrain.',
	),
	array(
		'slug'      => 'abri-piscine-couverture-haute-autorisation',
		'titre'     => 'Abri de piscine : quelle autorisation selon la hauteur ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Un abri ajouté sur un bassin existant et une piscine créée avec sa couverture ne suivent pas exactement la même formalité.',
		'mot_cle'   => 'abri piscine autorisation',
		'seo_titre' => 'Abri de piscine : quelle autorisation selon la hauteur ? | Urbizen',
		'seo_desc'  => 'Abri bas ou haut, bassin existant ou créé avec sa couverture : identifiez la déclaration préalable ou le permis nécessaire.',
	),
	array(
		'slug'      => 'jacuzzi-spa-jardin-autorisation-urbanisme',
		'titre'     => 'Jacuzzi ou spa dans le jardin : quelle autorisation ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Un spa temporaire, encastré ou couvert ne relève pas toujours du même régime : durée, surface et localisation doivent être vérifiées.',
		'mot_cle'   => 'jacuzzi jardin autorisation',
		'seo_titre' => 'Jacuzzi ou spa dans le jardin : quelle autorisation ? | Urbizen',
		'seo_desc'  => 'Spa gonflable, jacuzzi encastré ou bassin couvert : vérifiez la durée, la surface, la hauteur et les règles locales avant installation.',
	),
	array(
		'slug'      => 'container-terrain-prive-autorisation-urbanisme',
		'titre'     => 'Container sur terrain privé : quelle autorisation ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Un container installé durablement est examiné comme une construction selon son emprise, sa hauteur, son usage et le règlement local.',
		'mot_cle'   => 'container terrain privé autorisation',
		'seo_titre' => 'Container sur terrain privé : quelle autorisation ? | Urbizen',
		'seo_desc'  => 'Container de stockage, atelier ou habitation : mesurez emprise et surface, puis vérifiez la formalité, la destination et le PLU.',
	),
	array(
		'slug'      => 'poulailler-abri-animaux-declaration-prealable',
		'titre'     => 'Poulailler : faut-il une déclaration préalable ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Surface, hauteur, secteur protégé et règles locales déterminent la formalité du poulailler, sans écarter santé et voisinage.',
		'mot_cle'   => 'poulailler déclaration préalable',
		'seo_titre' => 'Poulailler : faut-il une déclaration préalable ? | Urbizen',
		'seo_desc'  => 'Petit ou grand poulailler : identifiez la formalité selon l’emprise et le secteur, puis vérifiez le PLU et les règles sanitaires locales.',
	),
	array(
		'slug'      => 'appentis-auvent-preau-autorisation-urbanisme',
		'titre'     => 'Appentis, auvent ou préau : quelle autorisation ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Ces couvertures ouvertes créent de l’emprise au sol : dimensions, zone du PLU et secteur protégé fixent la formalité de principe.',
		'mot_cle'   => 'appentis autorisation urbanisme',
		'seo_titre' => 'Appentis, auvent ou préau : quelle autorisation ? | Urbizen',
		'seo_desc'  => 'Appentis adossé, auvent ou préau : calculez l’emprise, vérifiez les seuils et lisez les règles locales avant les travaux.',
	),
	array(
		'slug'      => 'affouillement-exhaussement-sol-declaration-prealable',
		'titre'     => 'Affouillement et exhaussement : quand déposer une DP ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Décaissement et remblai autonomes peuvent relever d’une déclaration préalable ou d’un permis d’aménager selon hauteur et surface.',
		'mot_cle'   => 'affouillement exhaussement déclaration',
		'seo_titre' => 'Affouillement et exhaussement : quand déposer une DP ? | Urbizen',
		'seo_desc'  => 'Décaissement, remblai ou plateforme : contrôlez hauteur, profondeur, surface, lien avec un permis et contraintes du terrain.',
	),
	array(
		'slug'      => 'cave-sous-sol-autorisation-urbanisme',
		'titre'     => 'Cave ou sous-sol : déclaration préalable ou permis ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Une cave ou un sous-sol peut créer de la surface de plancher et modifier le terrain ou les façades, ce qui détermine la formalité.',
		'mot_cle'   => 'cave sous-sol autorisation',
		'seo_titre' => 'Cave ou sous-sol : déclaration préalable ou permis ? | Urbizen',
		'seo_desc'  => 'Cave indépendante ou sous-sol d’une maison : calculez la surface créée et vérifiez terrassement, façades, risques et formalité.',
	),
	array(
		'slug'      => 'mezzanine-surface-plancher-autorisation',
		'titre'     => 'Mezzanine : calcul de surface et autorisation',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Une mezzanine peut créer de la surface de plancher sans changer l’emprise : hauteur, trémie et surface totale doivent être calculées.',
		'mot_cle'   => 'mezzanine autorisation urbanisme',
		'seo_titre' => 'Mezzanine : calcul de surface et autorisation | Urbizen',
		'seo_desc'  => 'Calculez la surface de plancher d’une mezzanine, déduisez la trémie et identifiez la déclaration préalable ou le permis nécessaire.',
	),
	array(
		'slug'      => 'division-batiment-plusieurs-logements-autorisation',
		'titre'     => 'Diviser un bâtiment en plusieurs logements',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Une division sans modification extérieure peut rester encadrée par les travaux associés, le stationnement, les réseaux et le permis de diviser.',
		'mot_cle'   => 'division maison plusieurs logements autorisation',
		'seo_titre' => 'Diviser un bâtiment en plusieurs logements | Urbizen',
		'seo_desc'  => 'Travaux, changement de destination, stationnement, réseaux et permis de diviser : les contrôles avant de créer plusieurs logements.',
	),
	array(
		'slug'      => 'construire-zone-naturelle-plu',
		'titre'     => 'Construire en zone naturelle du PLU',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Une zone N protège les espaces naturels et reste en principe très restrictive, avec seulement certaines exceptions encadrées.',
		'mot_cle'   => 'construire zone naturelle',
		'seo_titre' => 'Construire en zone naturelle du PLU | Urbizen',
		'seo_desc'  => 'Zone N du PLU : identifiez les constructions admises, les extensions et annexes encadrées, les servitudes et les pièces à vérifier.',
	),
	array(
		'slug'      => 'rnu-commune-sans-plu-terrain-constructible',
		'titre'     => 'Commune sans PLU : construire sous le RNU',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Sans PLU ni carte communale, le RNU limite en principe les constructions aux parties déjà urbanisées de la commune.',
		'mot_cle'   => 'commune sans PLU terrain constructible',
		'seo_titre' => 'Commune sans PLU : construire sous le RNU | Urbizen',
		'seo_desc'  => 'Terrain dans une commune sans PLU : comprenez la partie urbanisée, les exceptions, l’accès, les réseaux et le certificat à demander.',
	),
	array(
		'slug'      => 'carte-communale-terrain-constructible',
		'titre'     => 'Carte communale : savoir si un terrain est constructible',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'La carte communale délimite les secteurs constructibles, puis le RNU, les risques et les servitudes encadrent le projet précis.',
		'mot_cle'   => 'carte communale terrain constructible',
		'seo_titre' => 'Carte communale : terrain constructible ou non ? | Urbizen',
		'seo_desc'  => 'Lisez le plan de la carte communale, distinguez les secteurs constructibles et appliquez ensuite le RNU, les risques et les servitudes.',
	),
	array(
		'slug'      => 'terrain-viabilise-constructible-difference',
		'titre'     => 'Terrain viabilisé ou constructible : quelle différence ?',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'La viabilisation décrit les réseaux tandis que la constructibilité dépend des règles, risques, servitudes, accès et du projet.',
		'mot_cle'   => 'terrain viabilisé constructible différence',
		'seo_titre' => 'Terrain viabilisé ou constructible : la différence | Urbizen',
		'seo_desc'  => 'Réseaux présents ne signifie pas terrain constructible. Vérifiez document d’urbanisme, accès, capacités, coûts et certificat opérationnel.',
	),
	array(
		'slug'      => 'terrain-enclave-acces-permis-construire',
		'titre'     => 'Terrain enclavé : accès et permis de construire',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Un droit de passage civil ne garantit pas que l’accès soit suffisant pour le permis, les secours, les réseaux et l’usage futur.',
		'mot_cle'   => 'terrain enclavé permis construire',
		'seo_titre' => 'Terrain enclavé : accès et permis de construire | Urbizen',
		'seo_desc'  => 'Droit de passage, largeur, pente, visibilité, secours et réseaux : contrôlez que l’accès du terrain enclavé convient au projet.',
	),
	array(
		'slug'      => 'assainissement-non-collectif-permis-construire-spanc',
		'titre'     => 'Assainissement non collectif : SPANC et permis',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Hors réseau collectif, le projet d’assainissement doit être validé par le SPANC et coordonné avec le plan du permis de construire.',
		'mot_cle'   => 'assainissement non collectif permis construire',
		'seo_titre' => 'Assainissement non collectif : SPANC et permis | Urbizen',
		'seo_desc'  => 'Étude de filière, avis du SPANC, attestation et plan de masse : coordonnez l’assainissement non collectif avec le permis de construire.',
	),
	array(
		'slug'      => 'servitude-utilite-publique-terrain-construction',
		'titre'     => 'Servitude d’utilité publique : construire sur le terrain',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Une servitude d’utilité publique s’ajoute au zonage et peut limiter l’implantation, la hauteur, les travaux ou imposer une consultation.',
		'mot_cle'   => 'servitude utilité publique terrain',
		'seo_titre' => 'Servitude d’utilité publique et construction | Urbizen',
		'seo_desc'  => 'Repérez les servitudes publiques du terrain, retrouvez leur acte et leur plan, puis adaptez implantation, hauteur et dossier.',
	),
	array(
		'slug'      => 'hauteur-construction-calcul-regle-plu',
		'titre'     => 'Hauteur d’une construction : comment lire le PLU ?',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Le PLU définit le point bas, le point haut et le terrain de référence : une seule mesure nationale ne suffit pas.',
		'mot_cle'   => 'hauteur construction PLU',
		'seo_titre' => 'Hauteur d’une construction : comment lire le PLU ? | Urbizen',
		'seo_desc'  => 'Terrain naturel, égout, faîtage ou acrotère : appliquez la définition locale de la hauteur et cotez des plans cohérents.',
	),
	array(
		'slug'      => 'stationnement-plu-projet-construction',
		'titre'     => 'Stationnement au PLU : calculer les places du projet',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Le nombre, les dimensions et la localisation des places dépendent de la destination, de la zone et du règlement local.',
		'mot_cle'   => 'stationnement PLU construction',
		'seo_titre' => 'Stationnement au PLU : calculer les places | Urbizen',
		'seo_desc'  => 'Calculez les places selon le PLU, la destination et le projet, puis vérifiez dimensions, manœuvres, vélos et solutions hors terrain.',
	),
	array(
		'slug'      => 'sursis-a-statuer-autorisation-urbanisme',
		'titre'     => 'Sursis à statuer : que devient l’autorisation ?',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Le sursis reporte la décision sur une demande d’urbanisme pour une durée limitée et impose de confirmer la demande à son terme.',
		'mot_cle'   => 'sursis à statuer urbanisme',
		'seo_titre' => 'Sursis à statuer en urbanisme : que faire ? | Urbizen',
		'seo_desc'  => 'Motif, durée maximale de deux ans, confirmation dans les deux mois et nouvelle décision : suivez le calendrier du sursis à statuer.',
	),
);

WP_CLI::log( $simulation ? "\n=== SIMULATION LOT SEO 4 — aucune écriture ===\n" : "\n=== PUBLICATION LOT SEO 4 ===\n" );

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
	WP_CLI::success( count( $guides ) . ' guide(s) lot 4 publié(s) comme Pages sous /guides/.' );
}
