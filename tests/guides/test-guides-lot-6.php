<?php
/**
 * Banc statique du lot SEO 6 — 20 guides.
 *
 * Contrôle sans réseau ni WordPress : sources, structure Gutenberg, maillage,
 * points réglementaires sensibles et contrat du publisher.
 */

$racine  = dirname( __DIR__, 2 );
$contenu = $racine . '/content/guides';
$publish = $racine . '/scripts/publier-guides-lot-6.php';

$fail = 0;
function lot6_check( $label, $condition, $detail = '' ) {
	global $fail;
	if ( ! $condition ) {
		$fail++;
	}
	printf( "%-88s %s\n", $label, $condition ? 'OK' : 'ECHEC' );
	if ( ! $condition && '' !== $detail ) {
		echo '    ' . $detail . "\n";
	}
}

const GUIDES_LOT_6 = array(
	'devanture-commerciale-declaration-prealable',
	'enseigne-commerciale-autorisation-prealable',
	'store-banne-declaration-prealable-facade',
	'transformer-logement-local-professionnel-autorisation',
	'erp-autorisation-travaux-accessibilite-securite',
	'escalier-exterieur-declaration-prealable-permis',
	'cheminee-conduit-fumee-declaration-prealable',
	'cuisine-ete-autorisation-urbanisme',
	'puits-forage-domestique-declaration-mairie',
	'cuve-recuperation-eau-pluie-regles-declaration',
	'unite-fonciere-regles-plu-permis-construire',
	'coefficient-emprise-sol-ces-plu-calcul',
	'pleine-terre-coefficient-biotope-plu',
	'recul-construction-voie-publique-alignement-plu',
	'eaux-pluviales-permis-construire-plu',
	'permis-construire-valant-division-pcvd',
	'construire-terrain-loi-littoral',
	'construire-terrain-loi-montagne',
	'site-classe-site-inscrit-autorisation-travaux',
	'construire-deux-maisons-meme-terrain',
);

$html = array();
lot6_check( 'Le lot contient exactement 20 slugs attendus', 20 === count( GUIDES_LOT_6 ) );
lot6_check( 'Les 20 slugs du lot sont uniques', 20 === count( array_unique( GUIDES_LOT_6 ) ) );

foreach ( GUIDES_LOT_6 as $slug ) {
	$fichier = "$contenu/$slug.html";
	lot6_check( "$slug : source HTML présente", is_file( $fichier ) );
	$html[ $slug ] = is_file( $fichier ) ? (string) file_get_contents( $fichier ) : '';
	$src = $html[ $slug ];
	lot6_check( "$slug : source non vide", '' !== trim( $src ) );

	$texte = html_entity_decode( strip_tags( $src ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	preg_match_all( '/\p{L}[\p{L}\p{N}’\'-]*/u', $texte, $mots );
	lot6_check( "$slug : contenu substantiel (500 mots minimum)", count( $mots[0] ) >= 500, count( $mots[0] ) . ' mot(s)' );
	lot6_check( "$slug : aucun H1 dans le corps", ! preg_match( '/<h1[\s>]/i', $src ) );
	$pos_h2 = strpos( $src, '<h2' );
	$pos_h3 = strpos( $src, '<h3' );
	lot6_check( "$slug : au moins un H2", false !== $pos_h2 );
	lot6_check( "$slug : aucun H3 avant le premier H2", false === $pos_h3 || ( false !== $pos_h2 && $pos_h2 < $pos_h3 ) );
	lot6_check( "$slug : encadré de réponse présent", str_contains( $src, 'class="guide-resultat"' ) );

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
	lot6_check( "$slug : JSON Gutenberg valide", 0 === $json_invalides, "$json_invalides bloc(s) invalide(s)" );

	$ouverts = preg_match_all( '/<!--\s+wp:[a-z0-9\/-]+(?:\s+\{.*?\})?\s+-->/s', $src );
	$fermes  = preg_match_all( '#<!--\s+/wp:[a-z0-9\/-]+\s+-->#', $src );
	lot6_check( "$slug : délimiteurs Gutenberg équilibrés", $ouverts === $fermes, "$ouverts ouvert(s), $fermes fermé(s)" );

	preg_match_all( '/<a\b[^>]*target="_blank"[^>]*>/i', $src, $externes );
	$sans_noopener = array_filter( $externes[0], static fn( $a ) => ! str_contains( $a, 'rel="noopener"' ) );
	lot6_check( "$slug : target=_blank protégé par noopener", array() === $sans_noopener );
	lot6_check( "$slug : encadré de sources présent", str_contains( $src, 'class="guide-sources"' ) );
	lot6_check( "$slug : sources consultées le 1er septembre 2026", str_contains( $src, 'Sources consultées le 1er septembre 2026' ) );
	lot6_check( "$slug : au moins une source officielle liée", (bool) preg_match( '#(?:legifrance\.gouv\.fr|service-public\.gouv\.fr)#', $src ) );
}

$slugs_existants = array_map( static fn( $f ) => basename( $f, '.html' ), glob( "$contenu/*.html" ) );
foreach ( GUIDES_LOT_6 as $slug ) {
	$src = $html[ $slug ];
	preg_match_all( '#href="/guides/([a-z0-9-]+)/"#', $src, $vers_guides );
	$cibles = array_values( array_unique( $vers_guides[1] ) );
	$morts  = array_values( array_diff( $cibles, $slugs_existants ) );
	lot6_check( "$slug : aucun lien vers un guide absent", array() === $morts, implode( ', ', $morts ) );
	lot6_check( "$slug : au moins deux guides complémentaires", count( array_diff( $cibles, array( $slug ) ) ) >= 2, implode( ', ', $cibles ) );
	lot6_check( "$slug : aucun lien vers lui-même", ! in_array( $slug, $cibles, true ) );
	lot6_check( "$slug : aucun tarif Urbizen inventé", ! preg_match( '/\b\d{2,4}\s*(?:&nbsp;)?€\s*(?:TTC|HT)/iu', $src ) );
	lot6_check( "$slug : aucun lien commercial vers les tarifs", ! str_contains( $src, 'href="/tarifs/' ) );
}

foreach ( GUIDES_LOT_6 as $cible ) {
	$entrants = 0;
	foreach ( glob( "$contenu/*.html" ) as $fichier ) {
		$entrants += str_contains( (string) file_get_contents( $fichier ), 'href="/guides/' . $cible . '/"' ) ? 1 : 0;
	}
	lot6_check( "$cible : au moins deux sources de liens entrants", $entrants >= 2, "$entrants source(s)" );
}

$promesses = array(
	'/nous obtenons votre (permis|autorisation)/iu',
	'/garanti[e]? d.obtention/iu',
	'/permis garanti/iu',
	'/(?:nous vous )?obtenons l.autorisation/iu',
	'/100\s*% d.accord/iu',
	'/accord assuré/iu',
);
foreach ( GUIDES_LOT_6 as $slug ) {
	$trouvees = array_filter( $promesses, static fn( $motif ) => preg_match( $motif, $html[ $slug ] ) );
	lot6_check( "$slug : aucune promesse d'obtention administrative", array() === $trouvees );
}

// Points sensibles datés et seuils conservés dans les sources.
lot6_check( 'Enseigne : distingue la DP et cite le Cerfa 16308', str_contains( $html['enseigne-commerciale-autorisation-prealable'], 'jamais soumise à la déclaration préalable' ) && str_contains( $html['enseigne-commerciale-autorisation-prealable'], '16308' ) );
lot6_check( 'Transformation : distingue déclaration et permis', str_contains( $html['transformer-logement-local-professionnel-autorisation'], 'déclaration préalable' ) && str_contains( $html['transformer-logement-local-professionnel-autorisation'], 'permis de construire' ) );
lot6_check( 'Cuisine : conserve les seuils de 5 m² et 20 m²', str_contains( $html['cuisine-ete-autorisation-urbanisme'], '5 m²' ) && str_contains( $html['cuisine-ete-autorisation-urbanisme'], '20 m²' ) );
lot6_check( 'Forage : conserve 1 000 m³, un mois et 10 mètres', str_contains( $html['puits-forage-domestique-declaration-mairie'], '1 000 m³' ) && str_contains( $html['puits-forage-domestique-declaration-mairie'], 'un mois' ) && str_contains( $html['puits-forage-domestique-declaration-mairie'], '10 mètres' ) );
lot6_check( 'Pleine terre : cite L.151-22 et R.151-43', str_contains( $html['pleine-terre-coefficient-biotope-plu'], 'L.151-22' ) && str_contains( $html['pleine-terre-coefficient-biotope-plu'], 'R.151-43' ) );
lot6_check( 'PCVD : cite R.431-24 et la division avant achèvement', str_contains( $html['permis-construire-valant-division-pcvd'], 'R.431-24' ) && str_contains( $html['permis-construire-valant-division-pcvd'], 'avant l’achèvement' ) );
lot6_check( 'Littoral : cite L.121-8 et la continuité', str_contains( $html['construire-terrain-loi-littoral'], 'L.121-8' ) && str_contains( $html['construire-terrain-loi-littoral'], 'continuité' ) );
lot6_check( 'Montagne : cite L.122-5-1 et la date du 20 août 2026', str_contains( $html['construire-terrain-loi-montagne'], 'L.122-5-1' ) && str_contains( $html['construire-terrain-loi-montagne'], '20 août 2026' ) );
lot6_check( 'Sites : cite R.341-10 et le 1er juillet 2026', str_contains( $html['site-classe-site-inscrit-autorisation-travaux'], 'R.341-10' ) && str_contains( $html['site-classe-site-inscrit-autorisation-travaux'], '1er juillet 2026' ) );
lot6_check( 'Deux maisons : contrôle le projet global et la division', str_contains( $html['construire-deux-maisons-meme-terrain'], 'projet global' ) && str_contains( $html['construire-deux-maisons-meme-terrain'], 'division' ) );

lot6_check( 'Publisher lot 6 présent', is_file( $publish ) );
$publisher = is_file( $publish ) ? (string) file_get_contents( $publish ) : '';
if ( '' !== $publisher ) {
	preg_match_all( "/'slug'\s*=>\s*'([a-z0-9-]+)'/", $publisher, $m );
	$slugs_publisher = array_values( array_unique( $m[1] ) );
	$attendus        = GUIDES_LOT_6;
	sort( $slugs_publisher );
	sort( $attendus );
	lot6_check( 'Publisher : exactement les 20 slugs du lot', $attendus === $slugs_publisher, 'publisher=' . count( $slugs_publisher ) );
	lot6_check( 'Publisher : mode simulation présent', str_contains( $publisher, "in_array( 'simulation'" ) );
	lot6_check( 'Publisher : publication idempotente par slug', str_contains( $publisher, 'get_page_by_path' ) );
	lot6_check( 'Publisher : Page enfant de Guides', str_contains( $publisher, "'post_type'    => 'page'" ) && str_contains( $publisher, "'post_parent'  => \$id_index" ) && str_contains( $publisher, "'_wp_page_template', 'page-guide'" ) );
	lot6_check( 'Publisher : URL /guides/ contrôlée après publication', str_contains( $publisher, "home_url( '/guides/' . \$slug . '/' )" ) );
	lot6_check( 'Publisher : collision Page/Article bloquante', str_contains( $publisher, 'une Page et un Article distincts existent déjà' ) );
	lot6_check( 'Publisher : métadonnées AIOSEO prévues', str_contains( $publisher, 'aioseo_posts' ) && str_contains( $publisher, 'keyphrases' ) );
	lot6_check( 'Publisher : ne crée et ne remplace aucun média', ! str_contains( $publisher, 'media_handle_sideload' ) && ! str_contains( $publisher, 'set_post_thumbnail(' ) );

	$champs = array( 'titre' => 70, 'mot_cle' => 100, 'seo_titre' => 70, 'seo_desc' => 170 );
	foreach ( $champs as $champ => $max ) {
		preg_match_all( "/'$champ'\s*=>\s*'([^']+)'/u", $publisher, $valeurs );
		lot6_check( "Publisher : 20 valeurs pour $champ", 20 === count( $valeurs[1] ), count( $valeurs[1] ) . ' valeur(s)' );
		lot6_check( "Publisher : valeurs de $champ uniques", 20 === count( array_unique( $valeurs[1] ) ) );
		$trop_longues = array_filter( $valeurs[1], static fn( $v ) => mb_strlen( $v ) > $max );
		lot6_check( "Publisher : $champ respecte la longueur maximale", array() === $trop_longues, implode( ' | ', $trop_longues ) );
	}

	$catalogue_precedent = '';
	foreach ( array( 'publier-guides.php', 'publier-guides-lot-2.php', 'publier-guides-lot-3.php', 'publier-guides-lot-4.php', 'publier-guides-lot-5.php' ) as $ancien ) {
		$catalogue_precedent .= (string) file_get_contents( $racine . '/scripts/' . $ancien );
	}
	foreach ( array( 'slug', 'mot_cle', 'seo_titre', 'seo_desc' ) as $champ ) {
		preg_match_all( "/'$champ'\s*=>\s*'([^']+)'/u", $publisher, $nouveau );
		preg_match_all( "/'$champ'\s*=>\s*'([^']+)'/u", $catalogue_precedent, $ancien );
		$doublons = array_values( array_intersect( $nouveau[1], $ancien[1] ) );
		lot6_check( "Catalogue : aucun $champ dupliqué avec les publishers précédents", array() === $doublons, implode( ' | ', $doublons ) );
	}
}

echo "\n";
if ( 0 === $fail ) {
	echo "\033[32mLot SEO 6 : banc statique vert.\033[0m\n";
	exit( 0 );
}

echo "\033[31mLot SEO 6 : $fail contrôle(s) en échec.\033[0m\n";
exit( 1 );
