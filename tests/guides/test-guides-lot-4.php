<?php
/**
 * Banc statique du lot SEO 4 — 20 guides.
 *
 * Aucun réseau et aucune base WordPress. Ce banc contrôle les sources HTML,
 * le maillage, les points réglementaires sensibles et le publisher avant la
 * simulation distante.
 */

$racine  = dirname( __DIR__, 2 );
$contenu = $racine . '/content/guides';
$publish = $racine . '/scripts/publier-guides-lot-4.php';

$fail = 0;
function lot4_check( $label, $condition, $detail = '' ) {
	global $fail;
	if ( ! $condition ) {
		$fail++;
	}
	printf( "%-88s %s\n", $label, $condition ? 'OK' : 'ECHEC' );
	if ( ! $condition && '' !== $detail ) {
		echo '    ' . $detail . "\n";
	}
}

const GUIDES_LOT_4 = array(
	'piscine-hors-sol-declaration-prealable-permis',
	'abri-piscine-couverture-haute-autorisation',
	'jacuzzi-spa-jardin-autorisation-urbanisme',
	'container-terrain-prive-autorisation-urbanisme',
	'poulailler-abri-animaux-declaration-prealable',
	'appentis-auvent-preau-autorisation-urbanisme',
	'affouillement-exhaussement-sol-declaration-prealable',
	'cave-sous-sol-autorisation-urbanisme',
	'mezzanine-surface-plancher-autorisation',
	'division-batiment-plusieurs-logements-autorisation',
	'construire-zone-naturelle-plu',
	'rnu-commune-sans-plu-terrain-constructible',
	'carte-communale-terrain-constructible',
	'terrain-viabilise-constructible-difference',
	'terrain-enclave-acces-permis-construire',
	'assainissement-non-collectif-permis-construire-spanc',
	'servitude-utilite-publique-terrain-construction',
	'hauteur-construction-calcul-regle-plu',
	'stationnement-plu-projet-construction',
	'sursis-a-statuer-autorisation-urbanisme',
);

$html = array();

// -------------------------------------------------------------- fichiers ----
lot4_check( 'Le lot contient exactement 20 slugs attendus', 20 === count( GUIDES_LOT_4 ) );
lot4_check( 'Les 20 slugs du lot sont uniques', 20 === count( array_unique( GUIDES_LOT_4 ) ) );

foreach ( GUIDES_LOT_4 as $slug ) {
	$fichier = "$contenu/$slug.html";
	lot4_check( "$slug : source HTML présente", is_file( $fichier ) );
	$html[ $slug ] = is_file( $fichier ) ? (string) file_get_contents( $fichier ) : '';
	lot4_check( "$slug : source non vide", '' !== trim( $html[ $slug ] ) );

	$texte = html_entity_decode( strip_tags( $html[ $slug ] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	preg_match_all( '/\p{L}[\p{L}\p{N}’\'-]*/u', $texte, $mots );
	lot4_check(
		"$slug : contenu substantiel (500 mots minimum)",
		count( $mots[0] ) >= 500,
		count( $mots[0] ) . ' mot(s)'
	);
}

// ------------------------------------------------------------ Gutenberg ----
foreach ( GUIDES_LOT_4 as $slug ) {
	$src = $html[ $slug ];
	if ( '' === $src ) {
		continue;
	}

	lot4_check( "$slug : aucun H1 dans le corps", ! preg_match( '/<h1[\s>]/i', $src ) );
	$pos_h2 = strpos( $src, '<h2' );
	$pos_h3 = strpos( $src, '<h3' );
	lot4_check( "$slug : au moins un H2", false !== $pos_h2 );
	lot4_check( "$slug : aucun H3 avant le premier H2", false === $pos_h3 || ( false !== $pos_h2 && $pos_h2 < $pos_h3 ) );
	lot4_check( "$slug : encadré de réponse présent", str_contains( $src, 'class="guide-resultat"' ) );

	preg_match_all( '/<!--\s+wp:[a-z0-9\/-]+(?:\s+(\{.*?\}))?\s*(\/)?-->/s', $src, $blocs, PREG_SET_ORDER );
	$json_invalides = 0;
	foreach ( $blocs as $bloc ) {
		$json = $bloc[1] ?? '';
		if ( '' === $json ) {
			continue;
		}
		json_decode( $json, true );
		if ( JSON_ERROR_NONE !== json_last_error() ) {
			$json_invalides++;
		}
	}
	lot4_check( "$slug : JSON Gutenberg valide", 0 === $json_invalides, "$json_invalides bloc(s) invalide(s)" );

	$ouverts = preg_match_all( '/<!--\s+wp:[a-z0-9\/-]+(?:\s+\{.*?\})?\s+-->/s', $src );
	$fermes  = preg_match_all( '#<!--\s+/wp:[a-z0-9\/-]+\s+-->#', $src );
	lot4_check( "$slug : délimiteurs Gutenberg équilibrés", $ouverts === $fermes, "$ouverts ouvert(s), $fermes fermé(s)" );

	preg_match_all( '/<a\b[^>]*target="_blank"[^>]*>/i', $src, $externes );
	$sans_noopener = 0;
	foreach ( $externes[0] as $a ) {
		if ( ! str_contains( $a, 'rel="noopener"' ) ) {
			$sans_noopener++;
		}
	}
	lot4_check( "$slug : target=_blank protégé par noopener", 0 === $sans_noopener, "$sans_noopener lien(s)" );
}

// --------------------------------------------------------------- sources ----
$domaines_officiels = array(
	'legifrance.gouv.fr',
	'service-public.fr',
	'service-public.gouv.fr',
	'formulaires.service-public.gouv.fr',
	'geoportail-urbanisme.gouv.fr',
);

foreach ( GUIDES_LOT_4 as $slug ) {
	$src = $html[ $slug ];
	if ( '' === $src ) {
		continue;
	}

	lot4_check( "$slug : encadré de sources présent", str_contains( $src, 'class="guide-sources"' ) );
	lot4_check( "$slug : sources consultées le 28 août 2026", str_contains( $src, 'Sources consultées le 28 août 2026' ) );

	$officiel = false;
	foreach ( $domaines_officiels as $domaine ) {
		if ( str_contains( $src, $domaine ) ) {
			$officiel = true;
			break;
		}
	}
	lot4_check( "$slug : au moins une source officielle liée", $officiel );
}

// --------------------------------------------------------- maillage interne --
$slugs_guides_existants = array();
foreach ( glob( "$contenu/*.html" ) as $fichier ) {
	$slugs_guides_existants[] = basename( $fichier, '.html' );
}

$pages_connues = array(
	'/#localisation',
	'/declarations-prealables/',
	'/permis-de-construire/',
);

foreach ( GUIDES_LOT_4 as $slug ) {
	$src = $html[ $slug ];
	if ( '' === $src ) {
		continue;
	}

	preg_match_all( '#href="/guides/([a-z0-9-]+)/"#', $src, $vers_guides );
	$cibles = array_values( array_unique( $vers_guides[1] ) );
	$morts  = array_values( array_diff( $cibles, $slugs_guides_existants ) );
	lot4_check( "$slug : aucun lien vers un guide absent", array() === $morts, implode( ', ', $morts ) );
	lot4_check( "$slug : au moins deux guides complémentaires", count( array_diff( $cibles, array( $slug ) ) ) >= 2, implode( ', ', $cibles ) );
	lot4_check( "$slug : aucun lien vers lui-même", ! in_array( $slug, $cibles, true ) );

	preg_match_all( '~href="(/[^"#?]*)"~', $src, $internes );
	$inconnus = array();
	foreach ( array_unique( $internes[1] ) as $url ) {
		if ( str_starts_with( $url, '/guides/' ) ) {
			continue;
		}
		if ( ! in_array( $url, $pages_connues, true ) ) {
			$inconnus[] = $url;
		}
	}
	lot4_check( "$slug : liens internes hors guides connus", array() === $inconnus, implode( ', ', $inconnus ) );
	lot4_check( "$slug : aucun tarif Urbizen inventé", ! preg_match( '/\b\d{2,4}\s*(?:&nbsp;)?€\s*(?:TTC|HT)/iu', $src ) );
	lot4_check( "$slug : aucun lien commercial vers les tarifs", ! str_contains( $src, 'href="/tarifs/' ) );
}

foreach ( GUIDES_LOT_4 as $cible ) {
	$entrants = 0;
	foreach ( glob( "$contenu/*.html" ) as $fichier ) {
		$src = (string) file_get_contents( $fichier );
		if ( str_contains( $src, 'href="/guides/' . $cible . '/"' ) ) {
			$entrants++;
		}
	}
	lot4_check( "$cible : au moins deux sources de liens entrants", $entrants >= 2, "$entrants source(s)" );
}

// ------------------------------------------------------ promesses / qualité --
$promesses = array(
	'/nous obtenons votre (permis|autorisation)/iu',
	'/garanti[e]? d.obtention/iu',
	'/permis garanti/iu',
	'/(?:nous vous )?obtenons l.autorisation/iu',
	'/100\s*% d.accord/iu',
	'/accord assuré/iu',
);

foreach ( GUIDES_LOT_4 as $slug ) {
	$trouvees = array();
	foreach ( $promesses as $motif ) {
		if ( preg_match( $motif, $html[ $slug ], $m ) ) {
			$trouvees[] = $m[0];
		}
	}
	lot4_check( "$slug : aucune promesse d'obtention administrative", array() === $trouvees, implode( ' | ', $trouvees ) );
}

// ------------------------------------------------- points sensibles 2026 ----
lot4_check( 'Piscine hors sol : distingue trois mois et quinze jours', str_contains( $html['piscine-hors-sol-declaration-prealable-permis'], 'trois mois' ) && str_contains( $html['piscine-hors-sol-declaration-prealable-permis'], 'quinze jours' ) );
lot4_check( 'Cave et mezzanine : appliquent le seuil de 1,80 m', str_contains( $html['cave-sous-sol-autorisation-urbanisme'], '1,80 m' ) && str_contains( $html['mezzanine-surface-plancher-autorisation'], '1,80 m' ) );
lot4_check( 'Terrassement : cumule plus de 2 m et au moins 100 m²', str_contains( $html['affouillement-exhaussement-sol-declaration-prealable'], 'excède 2 m' ) && str_contains( $html['affouillement-exhaussement-sol-declaration-prealable'], 'au moins 100 m²' ) );
lot4_check( 'RNU : cite les articles L.111-3 et L.111-4', str_contains( $html['rnu-commune-sans-plu-terrain-constructible'], 'L.111-3' ) && str_contains( $html['rnu-commune-sans-plu-terrain-constructible'], 'L.111-4' ) );
lot4_check( 'Division : avertit sur le permis de diviser', str_contains( $html['division-batiment-plusieurs-logements-autorisation'], 'permis de diviser' ) );
lot4_check( 'Assainissement : prévoit l’attestation SPANC au permis', str_contains( $html['assainissement-non-collectif-permis-construire-spanc'], 'attestation du SPANC' ) );
lot4_check( 'Sursis : garde deux ans et la confirmation sous deux mois', str_contains( $html['sursis-a-statuer-autorisation-urbanisme'], 'deux ans' ) && str_contains( $html['sursis-a-statuer-autorisation-urbanisme'], 'deux mois' ) && str_contains( $html['sursis-a-statuer-autorisation-urbanisme'], 'confirmer' ) );

// -------------------------------------------------------------- publisher ----
lot4_check( 'Publisher lot 4 présent', is_file( $publish ) );
$publisher = is_file( $publish ) ? (string) file_get_contents( $publish ) : '';

if ( '' !== $publisher ) {
	preg_match_all( "/'slug'\s*=>\s*'([a-z0-9-]+)'/", $publisher, $m );
	$slugs_publisher = array_values( array_unique( $m[1] ) );
	$attendus        = GUIDES_LOT_4;
	sort( $slugs_publisher );
	sort( $attendus );
	lot4_check( 'Publisher : exactement les 20 slugs du lot', $attendus === $slugs_publisher, 'publisher=' . count( $slugs_publisher ) );
	lot4_check( 'Publisher : mode simulation présent', str_contains( $publisher, "in_array( 'simulation'" ) );
	lot4_check( 'Publisher : publication idempotente par slug', str_contains( $publisher, 'get_page_by_path' ) );
	lot4_check( 'Publisher : Page enfant de Guides', str_contains( $publisher, "'post_type'    => 'page'" ) && str_contains( $publisher, "'post_parent'  => \$id_index" ) && str_contains( $publisher, "'_wp_page_template', 'page-guide'" ) );
	lot4_check( 'Publisher : URL /guides/ contrôlée après publication', str_contains( $publisher, "home_url( '/guides/' . \$slug . '/' )" ) && str_contains( $publisher, 'URL inattendue après publication' ) );
	lot4_check( 'Publisher : collision Page/Article bloquante', str_contains( $publisher, 'une Page et un Article distincts existent déjà' ) );
	lot4_check( 'Publisher : métadonnées AIOSEO prévues', str_contains( $publisher, 'aioseo_posts' ) && str_contains( $publisher, 'keyphrases' ) );
	lot4_check( 'Publisher : ne crée et ne remplace aucun média', ! str_contains( $publisher, 'media_handle_sideload' ) && ! str_contains( $publisher, 'set_post_thumbnail(' ) );

	$champs = array( 'titre' => 70, 'mot_cle' => 100, 'seo_titre' => 70, 'seo_desc' => 170 );
	foreach ( $champs as $champ => $max ) {
		preg_match_all( "/'$champ'\s*=>\s*'([^']+)'/u", $publisher, $valeurs );
		lot4_check( "Publisher : 20 valeurs pour $champ", 20 === count( $valeurs[1] ), count( $valeurs[1] ) . ' valeur(s)' );
		lot4_check( "Publisher : valeurs de $champ uniques", 20 === count( array_unique( $valeurs[1] ) ) );
		$trop_longues = array_filter( $valeurs[1], static fn( $v ) => mb_strlen( $v ) > $max );
		lot4_check( "Publisher : $champ respecte la longueur maximale", array() === $trop_longues, implode( ' | ', $trop_longues ) );
	}

	$catalogue_precedent = (string) file_get_contents( $racine . '/scripts/publier-guides.php' )
		. (string) file_get_contents( $racine . '/scripts/publier-guides-lot-2.php' )
		. (string) file_get_contents( $racine . '/scripts/publier-guides-lot-3.php' );
	foreach ( array( 'slug', 'mot_cle', 'seo_titre', 'seo_desc' ) as $champ ) {
		preg_match_all( "/'$champ'\s*=>\s*'([^']+)'/u", $publisher, $nouveau );
		preg_match_all( "/'$champ'\s*=>\s*'([^']+)'/u", $catalogue_precedent, $ancien );
		$doublons = array_values( array_intersect( $nouveau[1], $ancien[1] ) );
		lot4_check( "Catalogue : aucun $champ dupliqué avec les publishers précédents", array() === $doublons, implode( ' | ', $doublons ) );
	}
}

printf( "\n" );
if ( 0 === $fail ) {
	echo "\033[32mLot SEO 4 : banc statique vert.\033[0m\n";
	exit( 0 );
}

echo "\033[31mLot SEO 4 : $fail contrôle(s) en échec.\033[0m\n";
exit( 1 );
