<?php
/**
 * Contrats statiques du deuxième lot local `/villes/`.
 */

$racine   = dirname( __DIR__, 2 );
$source   = $racine . '/content/villes/lot-2.php';
$lot1     = $racine . '/content/villes/lot-1.php';
$publieur = $racine . '/scripts/publier-villes-lot-2.php';
$rendu    = $racine . '/scripts/villes-lot-2-rendu.php';
$echecs   = array();

function verifier_lot2( $condition, $message ) {
	global $echecs;
	if ( ! $condition ) {
		$echecs[] = $message;
	}
}

foreach ( array( $source, $lot1, $publieur, $rendu ) as $fichier ) {
	verifier_lot2( is_file( $fichier ), "Fichier absent : $fichier" );
}

$villes = require $source;
$attendus = array(
	'villeurbanne', 'aix-en-provence', 'brest', 'tours', 'amiens', 'limoges', 'annecy', 'perpignan', 'boulogne-billancourt', 'metz',
	'besancon', 'orleans', 'rouen', 'mulhouse', 'caen', 'nancy', 'argenteuil', 'montreuil', 'roubaix', 'tourcoing',
	'nanterre', 'avignon', 'vitry-sur-seine', 'creteil', 'poitiers', 'dunkerque', 'aubervilliers', 'versailles', 'aulnay-sous-bois', 'colombes',
	'asnieres-sur-seine', 'saint-denis', 'la-rochelle', 'rueil-malmaison', 'antibes', 'calais', 'cannes', 'beziers', 'colmar', 'valence',
	'quimper', 'troyes', 'pau', 'merignac', 'ajaccio', 'lorient', 'saint-nazaire', 'chambery', 'niort', 'la-roche-sur-yon',
);

verifier_lot2( 50 === count( $villes ), 'Le lot éditorial ne contient pas exactement 50 villes.' );
verifier_lot2( $attendus === array_column( $villes, 'slug' ), 'La liste ou l’ordre des 50 slugs a changé.' );
verifier_lot2( 50 === count( array_unique( array_column( $villes, 'slug' ) ) ), 'Les slugs du lot 2 ne sont pas uniques.' );
verifier_lot2( 50 === count( array_unique( array_column( $villes, 'titre' ) ) ), 'Les titres du lot 2 ne sont pas uniques.' );
verifier_lot2( 50 === count( array_unique( array_column( $villes, 'seo_desc' ) ) ), 'Les descriptions SEO du lot 2 ne sont pas uniques.' );

$anciens = require $lot1;
verifier_lot2( 70 === count( array_unique( array_merge( array_column( $anciens, 'slug' ), array_column( $villes, 'slug' ) ) ) ), 'Un slug du lot 2 existe déjà dans le lot 1.' );

foreach ( $villes as $ville ) {
	$slug = $ville['slug'];
	foreach ( array( 'ville', 'titre', 'extrait', 'mot_cle', 'seo_titre', 'seo_desc', 'document', 'plan_url', 'plan_detail', 'depot_url', 'depot_detail', 'terrain_detail', 'project_detail', 'faq' ) as $cle ) {
		verifier_lot2( ! empty( $ville[ $cle ] ), "$slug : champ éditorial vide ($cle)." );
	}
	verifier_lot2( 3 === count( $ville['faq'] ), "$slug : trois réponses locales sont requises." );
	verifier_lot2( str_starts_with( $ville['plan_url'], 'https://' ), "$slug : la source du document local n’est pas en HTTPS." );
	verifier_lot2( str_starts_with( $ville['depot_url'], 'https://' ), "$slug : la source du dépôt n’est pas en HTTPS." );
	verifier_lot2( $ville['plan_url'] !== $ville['depot_url'], "$slug : les deux sources locales sont identiques." );
	$texte_local = implode( ' ', array( $ville['plan_detail'], $ville['depot_detail'], $ville['terrain_detail'], $ville['project_detail'], implode( ' ', $ville['faq'] ) ) );
	verifier_lot2( str_word_count( $texte_local ) >= 280, "$slug : le contenu réellement local est trop court." );
	verifier_lot2( mb_strlen( $ville['seo_titre'] ) <= 65, "$slug : titre SEO trop long." );
	verifier_lot2( mb_strlen( $ville['seo_desc'] ) >= 90 && mb_strlen( $ville['seo_desc'] ) <= 160, "$slug : description SEO hors de la plage 90–160 caractères." );
	verifier_lot2( false !== mb_stripos( $ville['titre'], $ville['ville'] ), "$slug : le titre ne contient pas le nom de ville." );
}

$code_publieur = file_get_contents( $publieur );
$code_rendu    = file_get_contents( $rendu );
verifier_lot2( false !== strpos( $code_publieur, "50 !== count( \$lot2 )" ), 'Le publieur ne verrouille pas le lot à 50 villes.' );
verifier_lot2( false !== strpos( $code_publieur, "70 !== count( array_unique( \$slugs ) )" ), 'Le publieur ne verrouille pas le hub à 70 slugs.' );
verifier_lot2( false !== strpos( $code_publieur, "'post_parent'  => \$hub->ID" ), 'Les nouvelles villes ne sont pas forcées comme enfants du hub.' );
verifier_lot2( false !== strpos( $code_publieur, "'/villes/' . \$ville['slug'] . '/'" ), 'Le contrat d’URL `/villes/<slug>/` manque.' );
verifier_lot2( false !== strpos( $code_publieur, "'_wp_page_template', 'page-ville'" ), 'Le gabarit `page-ville` n’est pas affecté.' );
verifier_lot2( false !== strpos( $code_publieur, "'post_type'    => 'page'" ), 'Le publieur ne crée pas des Pages WordPress.' );
verifier_lot2( false !== strpos( $code_publieur, 'aucune écriture' ), 'Le mode simulation n’est pas annoncé.' );
verifier_lot2( false === strpos( $code_publieur, 'wp_insert_attachment' ), 'Le lot local ne doit créer aucun média.' );
verifier_lot2( substr_count( $code_rendu, '/guides/' ) >= 4, 'Le maillage vers les guides est insuffisant.' );
verifier_lot2( false !== strpos( $code_rendu, 'Urbizen n’a pas besoin d’une agence' ), 'La transparence sur l’absence d’agence locale manque.' );
verifier_lot2( false !== strpos( $code_rendu, 'Sources consultées le 2 septembre 2026.' ), 'La date de vérification des sources manque.' );
verifier_lot2( 0 === preg_match( '/<h1\b/i', $code_rendu ), 'Un H1 a été placé dans le corps éditorial.' );

if ( $echecs ) {
	fwrite( STDERR, "ÉCHEC — " . count( $echecs ) . " contrat(s) rompu(s) :\n- " . implode( "\n- ", $echecs ) . "\n" );
	exit( 1 );
}

echo "OK — 50 nouvelles pages locales uniques, sourcées et prêtes pour le hub de 70 villes.\n";
