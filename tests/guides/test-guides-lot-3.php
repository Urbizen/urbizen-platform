<?php
/**
 * Banc statique du lot SEO 3 — 20 guides.
 *
 * Aucun réseau et aucune base WordPress. Ce banc vérifie les sources HTML,
 * le maillage, les garde-fous éditoriaux et le publisher avant toute
 * simulation ou publication distante.
 */

$racine  = dirname( __DIR__, 2 );
$contenu = $racine . '/content/guides';
$publish = $racine . '/scripts/publier-guides-lot-3.php';

$fail = 0;
function lot3_check( $label, $condition, $detail = '' ) {
	global $fail;
	if ( ! $condition ) {
		$fail++;
	}
	printf( "%-88s %s\n", $label, $condition ? 'OK' : 'ECHEC' );
	if ( ! $condition && '' !== $detail ) {
		echo '    ' . $detail . "\n";
	}
}

const GUIDES_LOT_3 = array(
	'installer-tiny-house-caravane-mobil-home-terrain-prive',
	'permis-demolir-quand-obligatoire',
	'transfert-autorisation-urbanisme-permis-declaration-prealable',
	'duree-validite-prolongation-autorisation-urbanisme',
	'isolation-thermique-exterieur-declaration-prealable',
	'changer-couleur-facade-volets-autorisation',
	'renovation-toiture-declaration-prealable',
	'abattage-arbre-declaration-prealable-espace-boise-classe',
	'terrasse-declaration-prealable-permis-construire',
	'mur-soutenement-declaration-prealable',
	'serre-declaration-prealable-permis-construire',
	'panneaux-solaires-sol-ombriere-autorisation',
	'eolienne-domestique-autorisation-urbanisme',
	'construire-zone-agricole-plu',
	'amenagement-combles-declaration-prealable-permis',
	'balcon-declaration-prealable-permis-construire',
	'declaration-ouverture-chantier-doc',
	'recours-tiers-autorisation-urbanisme',
	'taxe-amenagement-calcul-declaration-paiement',
	'permis-tacite-certificat-non-opposition',
);

$html = array();

// -------------------------------------------------------------- fichiers ----
lot3_check( 'Le lot contient exactement 20 slugs attendus', 20 === count( GUIDES_LOT_3 ) );
lot3_check( 'Les 20 slugs du lot sont uniques', 20 === count( array_unique( GUIDES_LOT_3 ) ) );

foreach ( GUIDES_LOT_3 as $slug ) {
	$fichier = "$contenu/$slug.html";
	lot3_check( "$slug : source HTML présente", is_file( $fichier ) );
	$html[ $slug ] = is_file( $fichier ) ? (string) file_get_contents( $fichier ) : '';
	lot3_check( "$slug : source non vide", '' !== trim( $html[ $slug ] ) );

	$texte = html_entity_decode( strip_tags( $html[ $slug ] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	preg_match_all( '/\p{L}[\p{L}\p{N}’\'-]*/u', $texte, $mots );
	lot3_check(
		"$slug : contenu substantiel (500 mots minimum)",
		count( $mots[0] ) >= 500,
		count( $mots[0] ) . ' mot(s)'
	);
}

// ------------------------------------------------------------ Gutenberg ----
foreach ( GUIDES_LOT_3 as $slug ) {
	$src = $html[ $slug ];
	if ( '' === $src ) {
		continue;
	}

	lot3_check( "$slug : aucun H1 dans le corps", ! preg_match( '/<h1[\s>]/i', $src ) );
	$pos_h2 = strpos( $src, '<h2' );
	$pos_h3 = strpos( $src, '<h3' );
	lot3_check(
		"$slug : aucun H3 avant le premier H2",
		false === $pos_h3 || ( false !== $pos_h2 && $pos_h2 < $pos_h3 )
	);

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
	lot3_check( "$slug : JSON Gutenberg valide", 0 === $json_invalides, "$json_invalides bloc(s) invalide(s)" );

	$ouverts = preg_match_all( '/<!--\s+wp:[a-z0-9\/-]+(?:\s+\{.*?\})?\s+-->/s', $src );
	$fermes  = preg_match_all( '#<!--\s+/wp:[a-z0-9\/-]+\s+-->#', $src );
	lot3_check( "$slug : délimiteurs Gutenberg équilibrés", $ouverts === $fermes, "$ouverts ouvert(s), $fermes fermé(s)" );

	preg_match_all( '/<a\b[^>]*target="_blank"[^>]*>/i', $src, $externes );
	$sans_noopener = 0;
	foreach ( $externes[0] as $a ) {
		if ( ! str_contains( $a, 'rel="noopener"' ) ) {
			$sans_noopener++;
		}
	}
	lot3_check( "$slug : target=_blank protégé par noopener", 0 === $sans_noopener, "$sans_noopener lien(s)" );
}

// --------------------------------------------------------------- sources ----
$domaines_officiels = array(
	'legifrance.gouv.fr',
	'service-public.fr',
	'service-public.gouv.fr',
	'entreprendre.service-public.gouv.fr',
	'impots.gouv.fr',
);

foreach ( GUIDES_LOT_3 as $slug ) {
	$src = $html[ $slug ];
	if ( '' === $src ) {
		continue;
	}

	lot3_check( "$slug : encadré de sources présent", str_contains( $src, 'class="guide-sources"' ) );
	lot3_check( "$slug : sources consultées le 25 août 2026", str_contains( $src, 'Sources consultées le 25 août 2026' ) );

	$officiel = false;
	foreach ( $domaines_officiels as $domaine ) {
		if ( str_contains( $src, $domaine ) ) {
			$officiel = true;
			break;
		}
	}
	lot3_check( "$slug : au moins une source officielle liée", $officiel );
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
	'/declaration-prealable-extension-maison/',
	'/declaration-prealable-panneaux-solaires/',
	'/declaration-prealable-fenetre-de-toit/',
	'/declaration-prealable-modification-facade/',
	'/declaration-prealable-cloture-portail/',
);

foreach ( GUIDES_LOT_3 as $slug ) {
	$src = $html[ $slug ];
	if ( '' === $src ) {
		continue;
	}

	preg_match_all( '#href="/guides/([a-z0-9-]+)/"#', $src, $vers_guides );
	$cibles = array_values( array_unique( $vers_guides[1] ) );
	$morts  = array_values( array_diff( $cibles, $slugs_guides_existants ) );
	lot3_check( "$slug : aucun lien vers un guide absent", array() === $morts, implode( ', ', $morts ) );
	lot3_check( "$slug : au moins deux guides complémentaires", count( array_diff( $cibles, array( $slug ) ) ) >= 2, implode( ', ', $cibles ) );
	lot3_check( "$slug : aucun lien vers lui-même", ! in_array( $slug, $cibles, true ) );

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
	lot3_check( "$slug : liens internes hors guides connus", array() === $inconnus, implode( ', ', $inconnus ) );
	lot3_check( "$slug : aucun tarif Urbizen inventé", ! preg_match( '/\b\d{2,4}\s*(?:&nbsp;)?€\s*(?:TTC|HT)/iu', $src ) );
	lot3_check( "$slug : aucun lien commercial vers les tarifs", ! str_contains( $src, 'href="/tarifs/' ) );
}

foreach ( GUIDES_LOT_3 as $cible ) {
	$entrants = 0;
	foreach ( glob( "$contenu/*.html" ) as $fichier ) {
		$src = (string) file_get_contents( $fichier );
		if ( str_contains( $src, 'href="/guides/' . $cible . '/"' ) ) {
			$entrants++;
		}
	}
	lot3_check( "$cible : au moins deux sources de liens entrants", $entrants >= 2, "$entrants source(s)" );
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

foreach ( GUIDES_LOT_3 as $slug ) {
	$trouvees = array();
	foreach ( $promesses as $motif ) {
		if ( preg_match( $motif, $html[ $slug ], $m ) ) {
			$trouvees[] = $m[0];
		}
	}
	lot3_check( "$slug : aucune promesse d'obtention administrative", array() === $trouvees, implode( ' | ', $trouvees ) );
}

// ------------------------------------------------- points datés sensibles ----
lot3_check( 'Recours : distingue le délai administratif d’un mois', str_contains( $html['recours-tiers-autorisation-urbanisme'], "délai d'un mois" ) );
lot3_check( 'Recours : conserve le délai contentieux de deux mois', str_contains( $html['recours-tiers-autorisation-urbanisme'], 'délai de deux mois' ) );
lot3_check( 'Tacite : intègre la modification du 29 juillet 2026', str_contains( $html['permis-tacite-certificat-non-opposition'], '29 juillet 2026' ) );
lot3_check( 'Tacite : cite R.424-2-1 et le risque de rejet implicite', str_contains( $html['permis-tacite-certificat-non-opposition'], 'R.424-2-1' ) && str_contains( $html['permis-tacite-certificat-non-opposition'], 'rejet implicite' ) );
lot3_check( 'Taxe : date les deux valeurs forfaitaires 2026', str_contains( $html['taxe-amenagement-calcul-declaration-paiement'], '892 €' ) && str_contains( $html['taxe-amenagement-calcul-declaration-paiement'], '1 011 €' ) );
lot3_check( 'Validité : signale les régimes temporaires de 4 et 5 ans', str_contains( $html['duree-validite-prolongation-autorisation-urbanisme'], '4 ans' ) && str_contains( $html['duree-validite-prolongation-autorisation-urbanisme'], '5 ans' ) );

// -------------------------------------------------------------- publisher ----
lot3_check( 'Publisher lot 3 présent', is_file( $publish ) );
$publisher = is_file( $publish ) ? (string) file_get_contents( $publish ) : '';

if ( '' !== $publisher ) {
	preg_match_all( "/'slug'\s*=>\s*'([a-z0-9-]+)'/", $publisher, $m );
	$slugs_publisher = array_values( array_unique( $m[1] ) );
	$attendus        = GUIDES_LOT_3;
	sort( $slugs_publisher );
	sort( $attendus );
	lot3_check( 'Publisher : exactement les 20 slugs du lot', $attendus === $slugs_publisher, 'publisher=' . count( $slugs_publisher ) );
	lot3_check( 'Publisher : mode simulation présent', str_contains( $publisher, "in_array( 'simulation'" ) );
	lot3_check( 'Publisher : publication idempotente par slug', str_contains( $publisher, 'get_page_by_path' ) );
	lot3_check( 'Publisher : Page enfant de Guides',
		str_contains( $publisher, "'post_type'    => 'page'" )
		&& str_contains( $publisher, "'post_parent'  => \$id_index" )
		&& str_contains( $publisher, "'_wp_page_template', 'page-guide'" ) );
	lot3_check( 'Publisher : URL /guides/ contrôlée après publication',
		str_contains( $publisher, "home_url( '/guides/' . \$slug . '/' )" )
		&& str_contains( $publisher, 'URL inattendue après publication' ) );
	lot3_check( 'Publisher : collision Page/Article bloquante',
		str_contains( $publisher, 'une Page et un Article distincts existent déjà' ) );
	lot3_check( 'Publisher : métadonnées AIOSEO prévues', str_contains( $publisher, 'aioseo_posts' ) && str_contains( $publisher, 'keyphrases' ) );
	lot3_check( 'Publisher : ne crée et ne remplace aucun média', ! str_contains( $publisher, 'media_handle_sideload' ) && ! str_contains( $publisher, 'set_post_thumbnail(' ) );

	$champs = array(
		'titre'     => 70,
		'mot_cle'   => 100,
		'seo_titre' => 70,
		'seo_desc'  => 170,
	);
	foreach ( $champs as $champ => $max ) {
		preg_match_all( "/'$champ'\s*=>\s*'([^']+)'/u", $publisher, $valeurs );
		lot3_check( "Publisher : 20 valeurs pour $champ", 20 === count( $valeurs[1] ), count( $valeurs[1] ) . ' valeur(s)' );
		lot3_check( "Publisher : valeurs de $champ uniques", 20 === count( array_unique( $valeurs[1] ) ) );
		$trop_longues = array_filter( $valeurs[1], static fn( $v ) => mb_strlen( $v ) > $max );
		lot3_check( "Publisher : $champ respecte la longueur maximale", array() === $trop_longues, implode( ' | ', $trop_longues ) );
	}

	$catalogue_precedent = (string) file_get_contents( $racine . '/scripts/publier-guides.php' )
		. (string) file_get_contents( $racine . '/scripts/publier-guides-lot-2.php' );
	foreach ( array( 'slug', 'mot_cle', 'seo_titre', 'seo_desc' ) as $champ ) {
		preg_match_all( "/'$champ'\s*=>\s*'([^']+)'/u", $publisher, $nouveau );
		preg_match_all( "/'$champ'\s*=>\s*'([^']+)'/u", $catalogue_precedent, $ancien );
		$doublons = array_values( array_intersect( $nouveau[1], $ancien[1] ) );
		lot3_check( "Catalogue : aucun $champ dupliqué avec les publishers précédents", array() === $doublons, implode( ' | ', $doublons ) );
	}
}

printf( "\n" );
if ( 0 === $fail ) {
	echo "\033[32mLot SEO 3 : banc statique vert.\033[0m\n";
	exit( 0 );
}

echo "\033[31mLot SEO 3 : $fail contrôle(s) en échec.\033[0m\n";
exit( 1 );
