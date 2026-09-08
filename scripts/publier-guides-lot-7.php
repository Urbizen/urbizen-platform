<?php
/**
 * Publication du lot SEO 7 — 50 guides avec appels à l’action Urbizen.
 *
 *     wp eval-file scripts/publier-guides-lot-7.php simulation
 *     wp eval-file scripts/publier-guides-lot-7.php
 *
 * Chaque guide devient une Page enfant de « Guides », avec le gabarit
 * `page-guide` et une URL `/guides/<slug>/`. Aucun média n’est modifié.
 *
 * @package Urbizen
 */

defined( 'ABSPATH' ) || exit;

$simulation = in_array( 'simulation', (array) ( $args ?? array() ), true );
$source     = getenv( 'URBIZEN_CONTENU' ) ?: dirname( __DIR__ ) . '/content/guides';
$catalogue  = $source . '/lot-7-catalogue.json';

if ( ! is_dir( $source ) ) {
	WP_CLI::error( "Répertoire de contenu introuvable : $source" );
}

if ( ! is_file( $catalogue ) ) {
	WP_CLI::error( "Catalogue du lot 7 introuvable : $catalogue" );
}

try {
	$guides = json_decode( (string) file_get_contents( $catalogue ), true, 512, JSON_THROW_ON_ERROR );
} catch ( JsonException $e ) {
	WP_CLI::error( 'Catalogue du lot 7 invalide : ' . $e->getMessage() );
}

if ( 50 !== count( $guides ) ) {
	WP_CLI::error( 'Le catalogue du lot 7 doit contenir exactement 50 guides.' );
}

$id_index = (int) get_option( 'page_for_posts' );
$index    = $id_index ? get_post( $id_index ) : null;

if ( ! $index || 'page' !== $index->post_type || 'publish' !== $index->post_status || 'guides' !== $index->post_name ) {
	WP_CLI::error( 'La page publiée « Guides » doit être affectée à page_for_posts avant toute publication.' );
}

if ( untrailingslashit( get_permalink( $id_index ) ) !== untrailingslashit( home_url( '/guides/' ) ) ) {
	WP_CLI::error( 'La page d’index ne répond pas sur /guides/ — publication interrompue pour préserver les URL.' );
}

WP_CLI::log( $simulation ? "\n=== SIMULATION LOT SEO 7 — aucune écriture ===\n" : "\n=== PUBLICATION LOT SEO 7 ===\n" );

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
	update_post_meta( $id, '_urbizen_guide_formulaire', sanitize_key( $g['formulaire'] ) );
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

	$resume[] = sprintf( '%-62s ID %-6s %-22s CTA oui', $slug, $id, $g['categorie'] );
	WP_CLI::log( "  ✓ $slug" );
}

WP_CLI::log( "\n" . str_repeat( '─', 120 ) );
foreach ( $resume as $ligne ) {
	WP_CLI::log( $ligne );
}
WP_CLI::log( str_repeat( '─', 120 ) . "\n" );

if ( $simulation ) {
	WP_CLI::log( '=== SIMULATION TERMINÉE — AUCUNE PUBLICATION EFFECTUÉE ===' );
} else {
	WP_CLI::success( count( $guides ) . ' guides lot 7 publiés comme Pages sous /guides/, avec appels à l’action.' );
}
