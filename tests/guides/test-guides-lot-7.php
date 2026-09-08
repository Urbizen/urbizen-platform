<?php
/**
 * Banc statique du lot SEO 7 — 50 guides et appels à l’action Urbizen.
 */

$racine    = dirname( __DIR__, 2 );
$contenu   = $racine . '/content/guides';
$catalogue = $contenu . '/lot-7-catalogue.json';
$publish   = $racine . '/scripts/publier-guides-lot-7.php';
$generer   = $racine . '/scripts/generer-guides-lot-7.php';

$fail = 0;
function lot7_check( string $label, bool $condition, string $detail = '' ): void {
	global $fail;
	if ( ! $condition ) {
		$fail++;
	}
	printf( "%-92s %s\n", $label, $condition ? 'OK' : 'ECHEC' );
	if ( ! $condition && '' !== $detail ) {
		echo '    ' . $detail . "\n";
	}
}

lot7_check( 'Catalogue JSON présent', is_file( $catalogue ) );
try {
	$guides = is_file( $catalogue )
		? json_decode( (string) file_get_contents( $catalogue ), true, 512, JSON_THROW_ON_ERROR )
		: array();
} catch ( JsonException $e ) {
	$guides = array();
	lot7_check( 'Catalogue JSON valide', false, $e->getMessage() );
}

lot7_check( 'Le lot contient exactement 50 guides', 50 === count( $guides ), count( $guides ) . ' guide(s)' );

$slugs = array_column( $guides, 'slug' );
lot7_check( 'Les 50 slugs sont uniques', 50 === count( array_unique( $slugs ) ) );

foreach ( array( 'titre' => 70, 'mot_cle' => 100, 'seo_titre' => 70, 'seo_desc' => 170, 'extrait' => 220 ) as $champ => $max ) {
	$valeurs = array_column( $guides, $champ );
	lot7_check( "Métadonnées : 50 valeurs pour $champ", 50 === count( $valeurs ) );
	lot7_check( "Métadonnées : valeurs de $champ uniques", 50 === count( array_unique( $valeurs ) ) );
	$trop_longues = array_filter( $valeurs, static fn( $v ) => mb_strlen( $v ) > $max );
	lot7_check( "Métadonnées : $champ respecte $max caractères", array() === $trop_longues, implode( ' | ', $trop_longues ) );
}

$anciens_slugs = array();
foreach ( array( 'publier-guides.php', 'publier-guides-lot-2.php', 'publier-guides-lot-3.php', 'publier-guides-lot-4.php', 'publier-guides-lot-5.php', 'publier-guides-lot-6.php' ) as $ancien ) {
	$src = (string) file_get_contents( $racine . '/scripts/' . $ancien );
	preg_match_all( "/'slug'\s*=>\s*'([a-z0-9-]+)'/", $src, $m );
	$anciens_slugs = array_merge( $anciens_slugs, $m[1] );
}
$chevauchement = array_values( array_intersect( $slugs, $anciens_slugs ) );
lot7_check( 'Catalogue : aucun slug dupliqué avec les lots précédents', array() === $chevauchement, implode( ', ', $chevauchement ) );

$html = array();
foreach ( $guides as $guide ) {
	$slug    = $guide['slug'];
	$fichier = "$contenu/$slug.html";
	lot7_check( "$slug : source HTML présente", is_file( $fichier ) );
	$src           = is_file( $fichier ) ? (string) file_get_contents( $fichier ) : '';
	$html[ $slug ] = $src;

	$texte = html_entity_decode( strip_tags( $src ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	preg_match_all( '/\p{L}[\p{L}\p{N}’\'-]*/u', $texte, $mots );
	lot7_check( "$slug : contenu substantiel (900 mots minimum)", count( $mots[0] ) >= 900, count( $mots[0] ) . ' mot(s)' );
	lot7_check( "$slug : aucun H1 dans le corps", ! preg_match( '/<h1[\s>]/i', $src ) );
	$pos_h2 = strpos( $src, '<h2' );
	$pos_h3 = strpos( $src, '<h3' );
	lot7_check( "$slug : H2 présent avant tout H3", false !== $pos_h2 && ( false === $pos_h3 || $pos_h2 < $pos_h3 ) );
	lot7_check( "$slug : encadré de réponse présent", str_contains( $src, 'class="guide-resultat"' ) );

	preg_match_all( '/<!--\s+wp:[a-z0-9\/-]+(?:\s+(\{.*?\}))?\s*(\/)?-->/s', $src, $blocs, PREG_SET_ORDER );
	$json_invalides = 0;
	foreach ( $blocs as $bloc ) {
		$json = $bloc[1] ?? '';
		if ( '' === $json ) {
			continue;
		}
		json_decode( $json, true );
		$json_invalides += JSON_ERROR_NONE === json_last_error() ? 0 : 1;
	}
	lot7_check( "$slug : JSON Gutenberg valide", 0 === $json_invalides, "$json_invalides bloc(s) invalide(s)" );
	$ouverts = preg_match_all( '/<!--\s+wp:[a-z0-9\/-]+(?:\s+\{.*?\})?\s+-->/s', $src );
	$fermes  = preg_match_all( '#<!--\s+/wp:[a-z0-9\/-]+\s+-->#', $src );
	lot7_check( "$slug : délimiteurs Gutenberg équilibrés", $ouverts === $fermes, "$ouverts ouvert(s), $fermes fermé(s)" );

	lot7_check( "$slug : un CTA intermédiaire, sans doublon avant les sources", 1 === substr_count( $src, 'class="wp-block-group guide-cta guide-cta--inline"' ) && ! str_contains( $src, 'Confiez votre dossier à Urbizen' ) );
	lot7_check( "$slug : Urbizen dit explicitement préparer le dossier", str_contains( $src, 'Urbizen prépare votre dossier complet' ) && str_contains( $src, 'formulaire, les plans et les pièces graphiques' ) );
	lot7_check( "$slug : un vrai bouton vers l’étape adresse de l’accueil", 1 === preg_match_all( '#class="wp-block-button__link wp-element-button btn btn-primary" href="/\#localisation">Étudier mon projet</a>#u', $src ) );
	lot7_check( "$slug : aucun CTA direct vers un formulaire DP ou permis", ! preg_match( '#guide-cta.*href="/formulaire-(?:declaration-prealable|permis-de-construire)/"#s', $src ) );
	lot7_check( "$slug : étude initiale et devis gratuits annoncés", str_contains( $src, 'L’étude initiale et le devis sont gratuits' ) );

	preg_match_all( '/<a\b[^>]*target="_blank"[^>]*>/i', $src, $externes );
	$sans_noopener = array_filter( $externes[0], static fn( $a ) => ! str_contains( $a, 'rel="noopener"' ) );
	lot7_check( "$slug : liens externes protégés par noopener", array() === $sans_noopener );
	lot7_check( "$slug : sources officielles datées", str_contains( $src, 'Sources officielles consultées le 8 septembre 2026' ) );
	lot7_check( "$slug : au moins deux sources officielles", preg_match_all( '#(?:service-public\.gouv\.fr|legifrance\.gouv\.fr|geoportail-urbanisme\.gouv\.fr)#', $src ) >= 2 );

	preg_match_all( '#href="/guides/([a-z0-9-]+)/"#', $src, $vers_guides );
	$cibles = array_values( array_unique( $vers_guides[1] ) );
	$morts  = array_values( array_filter( $cibles, static fn( $cible ) => ! is_file( "$contenu/$cible.html" ) ) );
	lot7_check( "$slug : aucun lien vers un guide absent", array() === $morts, implode( ', ', $morts ) );
	lot7_check( "$slug : au moins deux guides complémentaires", count( array_diff( $cibles, array( $slug ) ) ) >= 2 );
	lot7_check( "$slug : aucun lien vers lui-même", ! in_array( $slug, $cibles, true ) );

	$promesses = array( '/garanti[e]? d.obtention/iu', '/permis garanti/iu', '/100\s*% d.accord/iu', '/accord assuré/iu' );
	$trouvees  = array_filter( $promesses, static fn( $motif ) => preg_match( $motif, $src ) );
	lot7_check( "$slug : aucune promesse d’accord administratif", array() === $trouvees );
}

foreach ( $slugs as $cible ) {
	$entrants = 0;
	foreach ( $html as $src ) {
		$entrants += str_contains( $src, 'href="/guides/' . $cible . '/"' ) ? 1 : 0;
	}
	lot7_check( "$cible : au moins deux liens entrants du lot", $entrants >= 2, "$entrants lien(s) entrant(s)" );
}

lot7_check( 'Piscine enterrée : conserve les seuils de 10 et 100 m²', str_contains( $html['piscine-enterree-declaration-prealable-permis'], '10 m²' ) && str_contains( $html['piscine-enterree-declaration-prealable-permis'], '100 m²' ) );
lot7_check( 'Transformations : distingue destination, façade et structure', str_contains( $html['transformer-grange-logement-autorisation'], 'changement de destination' ) && str_contains( $html['transformer-grange-logement-autorisation'], 'structure porteuse' ) );
lot7_check( 'Permis maison : délai de deux mois présenté comme général', str_contains( $html['delai-instruction-permis-construire-maison'], 'généralement de deux mois' ) );
lot7_check( 'PCMI : catalogue les pièces PCMI1 à PCMI8', str_contains( $html['dossier-permis-construire-maison-pieces'], 'PCMI1 à PCMI8' ) );
lot7_check( 'Voisinage : rappelle la réserve des droits des tiers', str_contains( $html['servitude-passage-permis-construire'], 'sous réserve des droits des tiers' ) );

lot7_check( 'Générateur du lot 7 présent', is_file( $generer ) );
lot7_check( 'Publisher du lot 7 présent', is_file( $publish ) );
$publisher = is_file( $publish ) ? (string) file_get_contents( $publish ) : '';
lot7_check( 'Publisher : catalogue JSON et garde-fou de 50 guides', str_contains( $publisher, 'lot-7-catalogue.json' ) && str_contains( $publisher, '50 !== count( $guides )' ) );
lot7_check( 'Publisher : mode simulation présent', str_contains( $publisher, "in_array( 'simulation'" ) );
lot7_check( 'Publisher : publication idempotente par slug', str_contains( $publisher, 'get_page_by_path' ) );
lot7_check( 'Publisher : Page enfant de Guides', str_contains( $publisher, "'post_type'    => 'page'" ) && str_contains( $publisher, "'post_parent'  => \$id_index" ) && str_contains( $publisher, "'_wp_page_template', 'page-guide'" ) );
lot7_check( 'Publisher : métadonnées AIOSEO prévues', str_contains( $publisher, 'aioseo_posts' ) && str_contains( $publisher, 'keyphrases' ) );
lot7_check( 'Publisher : ne touche à aucun média', ! str_contains( $publisher, 'media_handle_sideload' ) && ! str_contains( $publisher, 'set_post_thumbnail(' ) );

echo "\n";
if ( 0 === $fail ) {
	echo "\033[32mLot SEO 7 : 50 guides et appels à l’action validés.\033[0m\n";
	exit( 0 );
}

echo "\033[31mLot SEO 7 : $fail contrôle(s) en échec.\033[0m\n";
exit( 1 );
