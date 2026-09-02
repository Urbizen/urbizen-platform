<?php
/**
 * Contrats statiques du cocon local `/villes/`.
 */

$racine    = dirname( __DIR__, 2 );
$source    = $racine . '/content/villes/lot-1.php';
$publieur  = $racine . '/scripts/publier-villes-lot-1.php';
$fonctions = $racine . '/wordpress/urbizen-child/functions.php';
$theme     = $racine . '/wordpress/urbizen-child/theme.json';
$template  = $racine . '/wordpress/urbizen-child/templates/page-ville.html';
$entete    = $racine . '/wordpress/urbizen-child/patterns/ville-entete.php';
$pied      = $racine . '/wordpress/urbizen-child/patterns/ville-pied.php';
$css       = $racine . '/wordpress/urbizen-child/assets/css/urbizen-projets.css';
$echecs    = array();

function verifier( $condition, $message ) {
	global $echecs;
	if ( ! $condition ) {
		$echecs[] = $message;
	}
}

foreach ( array( $source, $publieur, $fonctions, $theme, $template, $entete, $pied, $css ) as $fichier ) {
	verifier( is_file( $fichier ), "Fichier absent : $fichier" );
}

$villes = require $source;
$attendus = array(
	'paris', 'marseille', 'lyon', 'toulouse', 'nice', 'nantes', 'montpellier', 'strasbourg', 'bordeaux', 'lille',
	'rennes', 'reims', 'toulon', 'grenoble', 'dijon', 'angers', 'nimes', 'clermont-ferrand', 'le-havre', 'saint-etienne',
);

verifier( 20 === count( $villes ), 'Le lot éditorial ne contient pas exactement 20 villes.' );
verifier( $attendus === array_column( $villes, 'slug' ), 'La liste ou l’ordre des 20 slugs a changé.' );
verifier( 20 === count( array_unique( array_column( $villes, 'slug' ) ) ), 'Les slugs ne sont pas uniques.' );
verifier( 20 === count( array_unique( array_column( $villes, 'titre' ) ) ), 'Les titres ne sont pas uniques.' );
verifier( 20 === count( array_unique( array_column( $villes, 'seo_desc' ) ) ), 'Les descriptions SEO ne sont pas uniques.' );

foreach ( $villes as $ville ) {
	$slug = $ville['slug'];
	foreach ( array( 'ville', 'titre', 'extrait', 'mot_cle', 'seo_titre', 'seo_desc', 'document', 'plan_url', 'plan_detail', 'depot_url', 'depot_detail', 'terrain_detail', 'project_detail', 'faq' ) as $cle ) {
		verifier( ! empty( $ville[ $cle ] ), "$slug : champ éditorial vide ($cle)." );
	}
	verifier( 3 === count( $ville['faq'] ), "$slug : trois réponses locales sont requises." );
	verifier( str_starts_with( $ville['plan_url'], 'https://' ), "$slug : la source du document local n’est pas en HTTPS." );
	verifier( str_starts_with( $ville['depot_url'], 'https://' ), "$slug : la source du dépôt n’est pas en HTTPS." );
	verifier( $ville['plan_url'] !== $ville['depot_url'], "$slug : les deux sources locales sont identiques." );
	$texte_local = implode( ' ', array( $ville['plan_detail'], $ville['depot_detail'], $ville['terrain_detail'], $ville['project_detail'], implode( ' ', $ville['faq'] ) ) );
	verifier( str_word_count( $texte_local ) >= 280, "$slug : le contenu réellement local est trop court." );
	verifier( mb_strlen( $ville['seo_titre'] ) <= 65, "$slug : titre SEO trop long." );
	verifier( mb_strlen( $ville['seo_desc'] ) >= 90 && mb_strlen( $ville['seo_desc'] ) <= 160, "$slug : description SEO hors de la plage 90–160 caractères." );
	verifier( false !== mb_stripos( $ville['titre'], $ville['ville'] ), "$slug : le titre ne contient pas le nom de ville." );
}

$code_publieur = file_get_contents( $publieur );
verifier( false !== strpos( $code_publieur, "20 !== count( \$villes )" ), 'Le publieur ne verrouille pas le lot à 20 villes.' );
verifier( false !== strpos( $code_publieur, "'post_parent'  => \$id_hub" ), 'Les villes ne sont pas forcées comme enfants du hub.' );
verifier( false !== strpos( $code_publieur, "'/villes/' . \$ville['slug'] . '/'" ), 'Le contrat d’URL `/villes/<slug>/` manque.' );
verifier( false !== strpos( $code_publieur, "'_wp_page_template', 'page-ville'" ), 'Le gabarit `page-ville` n’est pas affecté.' );
verifier( false !== strpos( $code_publieur, "'post_type'    => 'page'" ), 'Le publieur ne crée pas des Pages WordPress.' );
verifier( false !== strpos( $code_publieur, 'Aucune écriture' ) || false !== strpos( $code_publieur, 'aucune écriture' ), 'Le mode simulation n’est pas annoncé.' );
verifier( false === strpos( $code_publieur, 'wp_insert_attachment' ), 'Le lot local ne doit créer aucun média.' );
verifier( substr_count( $code_publieur, '/guides/' ) >= 4, 'Le maillage vers les guides est insuffisant.' );
verifier( false !== strpos( $code_publieur, 'Urbizen n’a pas besoin d’une agence' ), 'La transparence sur l’absence d’agence locale manque.' );
verifier( 0 === preg_match( '/<h1\b/i', $code_publieur ), 'Un H1 a été placé dans le corps éditorial.' );

$json = json_decode( file_get_contents( $theme ), true );
$modeles = array_column( $json['customTemplates'] ?? array(), 'name' );
verifier( in_array( 'page-ville', $modeles, true ), '`page-ville` manque dans theme.json.' );
verifier( false !== strpos( file_get_contents( $fonctions ), "const URBIZEN_CHILD_TEMPLATE_VILLE = 'page-ville';" ), 'La constante du gabarit local manque.' );
verifier( false !== strpos( file_get_contents( $fonctions ), 'urbizen_child_est_page_ville()' ), 'Le chargement conditionnel du CSS local manque.' );

$markup = file_get_contents( $template );
verifier( 1 === substr_count( $markup, '<!-- wp:post-content' ), 'Le gabarit doit rendre le contenu une seule fois.' );
verifier( false !== strpos( $markup, 'urbizen-villes' ), 'La portée CSS `.urbizen-villes` manque au gabarit.' );
verifier( false !== strpos( $markup, 'urbizen-child/ville-entete' ) && false !== strpos( $markup, 'urbizen-child/ville-pied' ), 'Les deux motifs locaux ne sont pas appelés.' );

$styles = file_get_contents( $css );
verifier( false !== strpos( $styles, '.urbizen-projets.urbizen-villes .villes-grille' ), 'La grille des villes n’est pas strictement scopée.' );
verifier( false !== strpos( $styles, '@media (max-width: 640px)' ), 'Le repli mobile manque.' );

if ( $echecs ) {
	fwrite( STDERR, "ÉCHEC — " . count( $echecs ) . " contrat(s) rompu(s) :\n- " . implode( "\n- ", $echecs ) . "\n" );
	exit( 1 );
}

echo "OK — 20 pages locales uniques, sourcées et rattachées au hub `/villes/`.\n";
