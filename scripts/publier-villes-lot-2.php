<?php
/**
 * Publication du lot local 2 — mise à jour du hub et 50 nouvelles Pages.
 *
 *     wp eval-file scripts/publier-villes-lot-2.php simulation
 *     wp eval-file scripts/publier-villes-lot-2.php
 *
 * @package Urbizen
 */

defined( 'ABSPATH' ) || exit;

$simulation  = in_array( 'simulation', (array) ( $args ?? array() ), true );
$source_lot1 = getenv( 'URBIZEN_CONTENU_LOT1' ) ?: dirname( __DIR__ ) . '/content/villes/lot-1.php';
$source_lot2 = getenv( 'URBIZEN_CONTENU_LOT2' ) ?: dirname( __DIR__ ) . '/content/villes/lot-2.php';
$rendu       = getenv( 'URBIZEN_RENDU_VILLES' ) ?: __DIR__ . '/villes-lot-2-rendu.php';

foreach ( array( $source_lot1, $source_lot2, $rendu ) as $fichier ) {
	if ( ! is_file( $fichier ) ) {
		WP_CLI::error( "Fichier introuvable : $fichier" );
	}
}

$lot1 = require $source_lot1;
$lot2 = require $source_lot2;
require_once $rendu;

if ( ! is_array( $lot1 ) || 20 !== count( $lot1 ) ) {
	WP_CLI::error( 'Le premier lot doit contenir exactement 20 villes.' );
}
if ( ! is_array( $lot2 ) || 50 !== count( $lot2 ) ) {
	WP_CLI::error( 'Le deuxième lot doit contenir exactement 50 villes.' );
}

$toutes = array_merge( $lot1, $lot2 );
$slugs  = array_column( $toutes, 'slug' );
if ( 70 !== count( array_unique( $slugs ) ) ) {
	WP_CLI::error( 'Les 70 slugs ne sont pas uniques.' );
}

$hub = get_page_by_path( 'villes', OBJECT, 'page' );
if ( ! $hub || 'publish' !== $hub->post_status ) {
	WP_CLI::error( 'La Page publiée /villes/ du premier lot est introuvable.' );
}
if ( 'page-ville' !== get_post_meta( $hub->ID, '_wp_page_template', true ) ) {
	WP_CLI::error( 'La Page /villes/ n’utilise pas le modèle page-ville.' );
}

WP_CLI::log( $simulation ? "\n=== SIMULATION VILLES LOT 2 — aucune écriture ===\n" : "\n=== PUBLICATION VILLES LOT 2 ===\n" );
WP_CLI::log( sprintf( '%-24s mise à jour Page (ID %d, grille de 70 villes)', 'villes', $hub->ID ) );

if ( ! $simulation ) {
	$resultat_hub = wp_update_post(
		array(
			'ID'           => $hub->ID,
			'post_title'   => 'Autorisations d’urbanisme par ville',
			'post_content' => urbizen_villes_lot2_hub( $toutes ),
			'post_excerpt' => 'Retrouvez les règles locales, documents d’urbanisme et démarches de dépôt dans soixante-dix villes françaises.',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_parent'  => 0,
		),
		true
	);
	if ( is_wp_error( $resultat_hub ) ) {
		WP_CLI::error( 'Échec de la mise à jour du hub : ' . $resultat_hub->get_error_message() );
	}
	update_post_meta( $hub->ID, '_wp_page_template', 'page-ville' );
	urbizen_villes_lot2_aioseo( $hub->ID, 'Autorisations d’urbanisme par ville | Urbizen', 'PLU, règles locales et dépôt : les repères officiels pour préparer un dossier d’urbanisme dans 70 villes françaises.', 'autorisation urbanisme par ville' );
}

foreach ( $lot2 as $ville ) {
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
		if ( (int) $candidate->post_parent === (int) $hub->ID ) {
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
		'post_content' => urbizen_villes_lot2_corps( $ville ),
		'post_excerpt' => $ville['extrait'],
		'post_status'  => 'publish',
		'post_type'    => 'page',
		'post_parent'  => $hub->ID,
		'post_author'  => $existante ? $existante->post_author : $hub->post_author,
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
	urbizen_villes_lot2_aioseo( $id, $ville['seo_titre'], $ville['seo_desc'], $ville['mot_cle'] );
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
	WP_CLI::success( 'Le hub de 70 villes et les 50 nouvelles Pages sont publiés sous /villes/.' );
}
