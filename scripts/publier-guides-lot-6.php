<?php
/**
 * Publication du lot SEO 6 — 20 guides informationnels.
 *
 *     wp eval-file scripts/publier-guides-lot-6.php simulation
 *     wp eval-file scripts/publier-guides-lot-6.php
 *
 * Chaque guide devient une Page enfant de « Guides », avec le gabarit
 * `page-guide` et une URL `/guides/<slug>/`. Les corps versionnés dans
 * `content/guides/` sont la source de vérité. Aucun média n’est modifié.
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
		'slug'      => 'devanture-commerciale-declaration-prealable',
		'titre'     => 'Devanture commerciale : faut-il une déclaration préalable ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Une devanture modifiée peut nécessiter une DP, en plus des démarches propres à l’enseigne, à l’ERP et au domaine public.',
		'mot_cle'   => 'devanture commerciale déclaration préalable',
		'seo_titre' => 'Devanture commerciale : faut-il une DP ? | Urbizen',
		'seo_desc'  => 'Vitrine, porte, teinte ou habillage : vérifiez la déclaration préalable, le PLU, la copropriété, l’ERP, l’enseigne et le domaine public.',
	),
	array(
		'slug'      => 'enseigne-commerciale-autorisation-prealable',
		'titre'     => 'Enseigne commerciale : quand demander une autorisation ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'La pose d’une enseigne relève du Code de l’environnement et peut nécessiter une autorisation préalable selon le lieu.',
		'mot_cle'   => 'enseigne commerciale autorisation préalable',
		'seo_titre' => 'Enseigne commerciale : quelle autorisation ? | Urbizen',
		'seo_desc'  => 'Enseigne en façade ou en toiture : vérifiez le RLP, les secteurs protégés, le Cerfa 16308, la copropriété et les règles de pose.',
	),
	array(
		'slug'      => 'store-banne-declaration-prealable-facade',
		'titre'     => 'Store banne : faut-il une déclaration préalable ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Créer ou remplacer différemment un store modifie la façade et peut aussi surplomber le domaine public.',
		'mot_cle'   => 'store banne déclaration préalable',
		'seo_titre' => 'Store banne : faut-il une déclaration préalable ? | Urbizen',
		'seo_desc'  => 'Store de maison ou commerce : contrôlez la DP, le PLU, la copropriété, le surplomb du trottoir, la structure et la prise au vent.',
	),
	array(
		'slug'      => 'transformer-logement-local-professionnel-autorisation',
		'titre'     => 'Transformer un logement en local professionnel',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Passer du logement au local professionnel peut cumuler changement de destination, changement d’usage, copropriété et ERP.',
		'mot_cle'   => 'transformer logement local professionnel',
		'seo_titre' => 'Transformer un logement en local professionnel | Urbizen',
		'seo_desc'  => 'Destination, usage, façade, copropriété et ERP : identifiez la DP ou le permis et coordonnez toutes les démarches du changement.',
	),
	array(
		'slug'      => 'erp-autorisation-travaux-accessibilite-securite',
		'titre'     => 'ERP : autorisation de travaux, accessibilité et sécurité',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Les travaux dans un ERP doivent coordonner accessibilité, sécurité incendie, urbanisme et autorisation d’ouverture.',
		'mot_cle'   => 'ERP autorisation travaux',
		'seo_titre' => 'ERP : autorisation de travaux et accessibilité | Urbizen',
		'seo_desc'  => 'Aménagement ou création d’un ERP : préparez les plans, notices accessibilité et sécurité, la démarche d’urbanisme et l’ouverture.',
	),
	array(
		'slug'      => 'escalier-exterieur-declaration-prealable-permis',
		'titre'     => 'Escalier extérieur : déclaration préalable ou permis ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Un escalier extérieur modifie la façade, crée parfois une emprise et doit respecter vues, limites et sécurité.',
		'mot_cle'   => 'escalier extérieur autorisation',
		'seo_titre' => 'Escalier extérieur : déclaration ou permis ? | Urbizen',
		'seo_desc'  => 'Escalier et palier extérieurs : vérifiez la DP ou le permis, la surface, la façade, les vues, le PLU, la structure et les eaux.',
	),
	array(
		'slug'      => 'cheminee-conduit-fumee-declaration-prealable',
		'titre'     => 'Cheminée et conduit de fumée : faut-il une DP ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Une nouvelle souche ou un conduit visible modifie la toiture ou la façade et demande une étude réglementaire et technique.',
		'mot_cle'   => 'cheminée déclaration préalable',
		'seo_titre' => 'Cheminée et conduit de fumée : faut-il une DP ? | Urbizen',
		'seo_desc'  => 'Création ou modification d’une cheminée : vérifiez la DP, le PLU, le secteur protégé, la copropriété, la sécurité et les nuisances.',
	),
	array(
		'slug'      => 'cuisine-ete-autorisation-urbanisme',
		'titre'     => 'Cuisine d’été : quelle autorisation d’urbanisme ?',
		'categorie' => 'autorisations-projets',
		'extrait'   => 'Une cuisine extérieure couverte peut créer emprise et surface ; sa formalité dépend aussi de son lien avec la maison.',
		'mot_cle'   => 'cuisine été autorisation urbanisme',
		'seo_titre' => 'Cuisine d’été : quelle autorisation d’urbanisme ? | Urbizen',
		'seo_desc'  => 'Cuisine d’été ouverte ou fermée : calculez emprise et surface, identifiez DP ou permis et vérifiez PLU, fumées et réseaux.',
	),
	array(
		'slug'      => 'puits-forage-domestique-declaration-mairie',
		'titre'     => 'Puits ou forage domestique : quelle déclaration ?',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Un puits ou forage domestique doit être déclaré avant les travaux, puis documenté à son achèvement.',
		'mot_cle'   => 'puits forage déclaration mairie',
		'seo_titre' => 'Puits ou forage domestique : quelle déclaration ? | Urbizen',
		'seo_desc'  => 'Forage domestique : déclaration un mois avant, téléservice DUPLOS, seuil de 10 mètres, achèvement, analyses et réseaux séparés.',
	),
	array(
		'slug'      => 'cuve-recuperation-eau-pluie-regles-declaration',
		'titre'     => 'Cuve de récupération d’eau de pluie : quelles règles ?',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'La récupération d’eau de pluie impose des usages autorisés, des réseaux séparés et parfois des démarches locales.',
		'mot_cle'   => 'cuve récupération eau pluie réglementation',
		'seo_titre' => 'Cuve de récupération d’eau de pluie : règles | Urbizen',
		'seo_desc'  => 'Cuve hors sol ou enterrée : vérifiez usages, réseau séparé, signalétique, déclaration des rejets, PLU, terrassement et entretien.',
	),
	array(
		'slug'      => 'unite-fonciere-regles-plu-permis-construire',
		'titre'     => 'Unité foncière : quelles règles pour le permis ?',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Une unité foncière peut réunir plusieurs parcelles contiguës de même propriété et sert de base aux calculs du PLU.',
		'mot_cle'   => 'unité foncière permis construire',
		'seo_titre' => 'Unité foncière : quelles règles pour le permis ? | Urbizen',
		'seo_desc'  => 'Parcelle et unité foncière sont différentes. Identifiez le bon périmètre pour calculer emprise, pleine terre, reculs et division.',
	),
	array(
		'slug'      => 'coefficient-emprise-sol-ces-plu-calcul',
		'titre'     => 'Coefficient d’emprise au sol du PLU : le calcul',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Le CES compare la projection des constructions à la surface du terrain et doit inclure tout l’existant conservé.',
		'mot_cle'   => 'coefficient emprise au sol PLU',
		'seo_titre' => 'Coefficient d’emprise au sol du PLU : calcul | Urbizen',
		'seo_desc'  => 'Calculez le CES sur l’unité foncière, comptez les volumes existants et projetés, puis contrôlez pleine terre, recul et hauteur.',
	),
	array(
		'slug'      => 'pleine-terre-coefficient-biotope-plu',
		'titre'     => 'Pleine terre et coefficient de biotope au PLU',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Pleine terre, surface perméable et coefficient de biotope ont des définitions et pondérations propres à chaque PLU.',
		'mot_cle'   => 'pleine terre coefficient biotope',
		'seo_titre' => 'Pleine terre et coefficient de biotope au PLU | Urbizen',
		'seo_desc'  => 'Lisez la définition locale, classez chaque surface et appliquez les pondérations pour vérifier pleine terre, biotope et pluie.',
	),
	array(
		'slug'      => 'recul-construction-voie-publique-alignement-plu',
		'titre'     => 'Recul par rapport à la voie : comment lire le PLU ?',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Le recul peut partir de l’alignement, de l’axe ou d’une marge graphique ; la référence doit être identifiée avant les plans.',
		'mot_cle'   => 'recul construction voie publique',
		'seo_titre' => 'Recul par rapport à la voie : lire le PLU | Urbizen',
		'seo_desc'  => 'Alignement, axe ou marge de recul : trouvez le point de départ, les exceptions et les servitudes, puis cotez le plan de masse.',
	),
	array(
		'slug'      => 'eaux-pluviales-permis-construire-plu',
		'titre'     => 'Eaux pluviales et permis de construire',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Le permis doit montrer comment le projet limite et gère les ruissellements selon le PLU et les prescriptions locales.',
		'mot_cle'   => 'eaux pluviales permis construire',
		'seo_titre' => 'Eaux pluviales et permis de construire | Urbizen',
		'seo_desc'  => 'Comparez les surfaces imperméabilisées, vérifiez le zonage pluvial et justifiez infiltration, stockage, débit et trop-plein.',
	),
	array(
		'slug'      => 'permis-construire-valant-division-pcvd',
		'titre'     => 'Permis de construire valant division : mode d’emploi',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Le PCVD organise plusieurs bâtiments et une division prévue avant leur achèvement dans un dossier global.',
		'mot_cle'   => 'permis construire valant division',
		'seo_titre' => 'Permis de construire valant division : mode d’emploi | Urbizen',
		'seo_desc'  => 'Conditions du PCVD, plan de division, règles du PLU, accès, réseaux et espaces communs : structurez le projet avant le dépôt.',
	),
	array(
		'slug'      => 'construire-terrain-loi-littoral',
		'titre'     => 'Construire en commune littorale : les règles clés',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'La loi Littoral encadre la continuité de l’urbanisation et protège le rivage au-delà du seul zonage du PLU.',
		'mot_cle'   => 'construire terrain loi Littoral',
		'seo_titre' => 'Construire en commune littorale : règles clés | Urbizen',
		'seo_desc'  => 'Continuité, espaces proches du rivage, bande des 100 mètres et protections : vérifiez SCoT, PLU et terrain avant de construire.',
	),
	array(
		'slug'      => 'construire-terrain-loi-montagne',
		'titre'     => 'Construire en zone de montagne : les règles clés',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'La loi Montagne privilégie la continuité du bâti existant et impose une lecture concrète des reliefs, voies et réseaux.',
		'mot_cle'   => 'construire terrain loi Montagne',
		'seo_titre' => 'Construire en zone de montagne : règles clés | Urbizen',
		'seo_desc'  => 'Continuité du bourg, village ou hameau, relief, voies, réseaux et risques : analysez le terrain et le PLU avant le permis.',
	),
	array(
		'slug'      => 'site-classe-site-inscrit-autorisation-travaux',
		'titre'     => 'Site classé ou inscrit : quelle autorisation de travaux ?',
		'categorie' => 'regles-urbanisme',
		'extrait'   => 'Les protections de site classé ou inscrit s’ajoutent au PLU et peuvent imposer une autorisation ou information spécifique.',
		'mot_cle'   => 'site classé autorisation travaux',
		'seo_titre' => 'Site classé ou inscrit : autorisation de travaux | Urbizen',
		'seo_desc'  => 'Identifiez le périmètre et le niveau de protection, puis coordonnez autorisation spéciale, information préalable et urbanisme.',
	),
	array(
		'slug'      => 'construire-deux-maisons-meme-terrain',
		'titre'     => 'Construire deux maisons sur le même terrain',
		'categorie' => 'conseils-demarches',
		'extrait'   => 'Deux maisons exigent une étude globale du PLU, des accès, des réseaux et du calendrier de division foncière.',
		'mot_cle'   => 'construire deux maisons même terrain',
		'seo_titre' => 'Construire deux maisons sur le même terrain | Urbizen',
		'seo_desc'  => 'Testez les deux maisons ensemble, puis choisissez terrain unique, PC valant division ou lotissement selon le calendrier foncier.',
	),
);

WP_CLI::log( $simulation ? "\n=== SIMULATION LOT SEO 6 — aucune écriture ===\n" : "\n=== PUBLICATION LOT SEO 6 ===\n" );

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
	WP_CLI::success( count( $guides ) . ' guide(s) lot 6 publié(s) comme Pages sous /guides/.' );
}
