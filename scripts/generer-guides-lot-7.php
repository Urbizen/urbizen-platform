<?php
/**
 * Génère les 50 corps Gutenberg du lot SEO 7 depuis le catalogue versionné.
 *
 * Usage local : php scripts/generer-guides-lot-7.php
 */

$racine    = dirname( __DIR__ );
$catalogue = $racine . '/content/guides/lot-7-catalogue.json';
$guides    = json_decode( (string) file_get_contents( $catalogue ), true, 512, JSON_THROW_ON_ERROR );

$familles = array(
	'exterieur' => array(
		'analyse' => 'Pour les travaux extérieurs, la première comparaison porte sur l’état visible avant et après travaux. Un entretien réellement identique n’est pas analysé comme une transformation de façade. En revanche, une variation de dimensions, de rythme, de matériau, de teinte, de relief ou de position doit être représentée. Il faut ensuite rechercher les prescriptions locales : le règlement du PLU, une palette de couleurs, une orientation d’aménagement, un règlement de lotissement ou une protection patrimoniale peuvent encadrer un projet pourtant modeste.',
		'local'   => 'La façade ne se contrôle jamais uniquement depuis une photographie rapprochée. Le service instructeur doit comprendre la composition complète du bâtiment, sa relation à la rue et la visibilité du changement. En secteur protégé, l’architecte des Bâtiments de France peut formuler des prescriptions sur les profils, les proportions, les matériaux ou les couleurs. En copropriété, l’accord collectif nécessaire reste distinct de la décision d’urbanisme.',
		'erreurs' => array( 'présenter le projet comme un remplacement à l’identique alors que le dessin visible change', 'omettre une façade concernée', 'utiliser une couleur commerciale sans référence stable', 'joindre une insertion qui ne respecte pas les proportions', 'oublier les protections patrimoniales', 'commencer les travaux avant la décision applicable' ),
		'sources' => array(
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F31473', 'Service-Public — travaux extérieurs d’une maison' ),
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F17578', 'Service-Public — déclaration préalable' ),
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F76', 'Service-Public — ouvertures, aménagements et vues' ),
		),
	),
	'annexe' => array(
		'analyse' => 'Pour une annexe ou un aménagement extérieur, le nom commercial de l’ouvrage ne décide pas de la formalité. Il faut mesurer sa projection, identifier les parties soutenues, préciser s’il est accolé à un bâtiment et additionner les composantes du projet déposées ensemble. La hauteur, le caractère permanent, la création de surface de plancher, le secteur protégé et le zonage complètent l’analyse. Les seuils nationaux ne dispensent jamais de lire le PLU.',
		'local'   => 'Le plan local d’urbanisme peut fixer une emprise maximale, une proportion de pleine terre, une distance aux limites, une hauteur, une pente de toiture, des matériaux ou des règles de stationnement. Les eaux pluviales et le relief doivent aussi être intégrés : déplacer l’ouvrage après le dépôt ou ajouter ultérieurement une dalle, un mur, une couverture ou un local technique peut rendre les plans incohérents avec le projet réellement exécuté.',
		'erreurs' => array( 'mesurer seulement la surface utile et oublier les poteaux ou débords', 'découper artificiellement un projet global en plusieurs petits ouvrages', 'placer l’annexe sans cotes aux limites', 'oublier les terrassements et les murs associés', 'ignorer la pleine terre ou le stationnement', 'acheter le modèle définitif avant de vérifier le PLU' ),
		'sources' => array(
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F31471', 'Service-Public — installer une annexe dans son jardin' ),
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F17578', 'Service-Public — déclaration préalable' ),
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F1986', 'Service-Public — permis de construire' ),
		),
	),
	'transformation' => array(
		'analyse' => 'Une transformation de bâtiment commence par l’identification de la situation légalement autorisée, et non par le seul usage constaté le jour de la visite. Il faut retrouver les autorisations disponibles, qualifier la destination et la sous-destination, puis lister les interventions sur la façade et la structure porteuse. Changement de destination et changement d’usage sont deux régimes différents. Ils peuvent se cumuler avec la copropriété, l’accessibilité, la sécurité incendie ou une réglementation propre à l’activité.',
		'local'   => 'Le PLU peut autoriser une destination dans une rue et l’interdire dans une autre, imposer du stationnement, protéger les commerces en rez-de-chaussée ou encadrer la création de logements. Le dossier doit donc exposer l’usage actuel, l’usage projeté et tous les travaux nécessaires à la conversion. Une ouverture, un plancher, un escalier ou un conduit ajouté après coup peut changer la formalité qui avait été retenue au départ.',
		'erreurs' => array( 'se fier au nom courant du local sans vérifier sa destination autorisée', 'confondre changement de destination et changement d’usage', 'omettre une modification de structure porteuse', 'oublier les règles de stationnement ou d’assainissement', 'traiter séparément des travaux qui forment un seul projet', 'présumer que l’autorisation d’urbanisme remplace la copropriété ou l’ERP' ),
		'sources' => array(
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F35336', 'Service-Public — changement de destination ou d’usage' ),
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F17578', 'Service-Public — déclaration préalable' ),
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F1986', 'Service-Public — permis de construire' ),
		),
	),
	'pcmi' => array(
		'analyse' => 'Un permis de construire n’est pas une accumulation de dessins indépendants. Le formulaire, les surfaces, le plan de masse, les coupes, les façades, la notice et l’insertion décrivent une seule opération. Une cote modifiée sur une pièce doit être reportée partout où elle a une conséquence. Le service instructeur doit pouvoir retrouver les limites, les niveaux, l’état existant, le projet, les matériaux et les raccordements sans interpréter des documents contradictoires.',
		'local'   => 'La liste réglementaire est un minimum. Le contexte peut imposer des pièces supplémentaires liées à la réglementation environnementale, au lotissement, aux risques, au patrimoine, à l’assainissement ou à une convention particulière. À l’inverse, multiplier les documents inutiles ne renforce pas le dossier : chaque pièce doit avoir un rôle clair, une échelle lisible, un cartouche, une orientation et des références cohérentes.',
		'erreurs' => array( 'modifier une surface sans corriger le formulaire', 'mélanger état existant et état projeté', 'utiliser plusieurs fonds de plan incompatibles', 'oublier les niveaux du terrain naturel', 'présenter une insertion plus favorable que les plans', 'déposer des fichiers illisibles ou mal nommés' ),
		'sources' => array(
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F1986', 'Service-Public — permis de construire' ),
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/R52221', 'Service-Public — assistance aux autorisations d’urbanisme' ),
			array( 'https://www.legifrance.gouv.fr/codes/section_lc/LEGITEXT000006074075/LEGISCTA000006158842/', 'Code de l’urbanisme — pièces du permis de construire' ),
		),
	),
	'voisinage' => array(
		'analyse' => 'Un dossier d’urbanisme est instruit au regard des règles publiques, mais l’autorisation reste délivrée sous réserve des droits des tiers. Une implantation peut donc respecter le PLU tout en nécessitant un accord privé, une servitude, un bornage ou une précaution particulière. À l’inverse, l’accord d’un voisin ne permet pas de déroger au règlement. Le plan doit distinguer clairement limite foncière, mur, façade, débord, accès et ouvrage projeté.',
		'local'   => 'La fiabilité du fond de plan est décisive. Le cadastre sert à repérer les parcelles, mais il ne remplace pas toujours un bornage pour implanter un ouvrage près d’une limite. Le PLU peut mesurer une distance depuis le nu de façade, le point le plus proche ou un autre élément défini dans son lexique. Servitudes, accès, écoulement des eaux, vues et mitoyenneté doivent être traités en parallèle avec les plans d’urbanisme.',
		'erreurs' => array( 'prendre le trait cadastral pour une limite garantie au centimètre', 'mesurer le recul depuis le mauvais élément', 'présumer que le permis règle un désaccord privé', 'omettre un débord ou une gouttière', 'ne pas montrer l’accès et les manœuvres', 'modifier l’implantation sur le chantier sans dossier adapté' ),
		'sources' => array(
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F76', 'Service-Public — ouvertures, aménagements et vues' ),
			array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F35349', 'Service-Public — personnes habilitées à déposer' ),
			array( 'https://www.geoportail-urbanisme.gouv.fr/', 'Géoportail de l’urbanisme — documents opposables' ),
		),
	),
);

$sources_specifiques = array(
	'baie-vitree-declaration-prealable-facade'        => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36762', 'Service-Public — portes, fenêtres et volets' ),
	'porte-entree-declaration-prealable-facade'       => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36762', 'Service-Public — portes, fenêtres et volets' ),
	'remplacer-fenetres-declaration-prealable'         => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36762', 'Service-Public — portes, fenêtres et volets' ),
	'volets-roulants-declaration-prealable-facade'     => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36762', 'Service-Public — portes, fenêtres et volets' ),
	'bardage-exterieur-declaration-prealable'          => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F37924', 'Service-Public — isolation extérieure et modification de façade' ),
	'gouttieres-declaration-prealable-toiture'         => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36767', 'Service-Public — réparation et modification de toiture' ),
	'toiture-terrasse-declaration-prealable-permis'    => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36767', 'Service-Public — réparation et modification de toiture' ),
	'lucarne-chien-assis-declaration-prealable'        => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36766', 'Service-Public — création d’une ouverture en toiture' ),
	'verriere-toiture-declaration-prealable'           => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36766', 'Service-Public — création d’une ouverture en toiture' ),
	'terrasse-couverte-declaration-prealable-permis'   => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36774', 'Service-Public — autorisation d’une terrasse' ),
	'pergola-adossee-declaration-prealable-permis'     => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36777', 'Service-Public — agrandissement d’une construction' ),
	'garage-accole-declaration-prealable-permis'       => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36777', 'Service-Public — agrandissement d’une construction' ),
	'piscine-enterree-declaration-prealable-permis'    => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F31404', 'Service-Public — piscine privative' ),
	'terrain-tennis-padel-autorisation-urbanisme'      => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F17665', 'Service-Public — permis d’aménager' ),
	'attestation-re2020-permis-construire'             => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/R46960', 'Service-Public — attestations RE2020 et RT2012' ),
	'servitude-passage-permis-construire'              => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F2040', 'Service-Public — servitude de passage' ),
	'mur-mitoyen-travaux-autorisation'                 => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F2415', 'Service-Public — mur mitoyen' ),
	'surelever-mur-mitoyen-autorisation'               => array( 'https://www.service-public.gouv.fr/particuliers/vosdroits/F2415', 'Service-Public — surélévation d’un mur mitoyen' ),
);

function lot7_e( string $texte ): string {
	return htmlspecialchars( $texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}

function lot7_majuscule( string $texte ): string {
	return mb_strtoupper( mb_substr( $texte, 0, 1 ) ) . mb_substr( $texte, 1 );
}

function lot7_liste( array $elements ): string {
	$items = '';
	foreach ( $elements as $element ) {
		$items .= '<li>' . lot7_e( $element ) . '</li>';
	}
	return "<!-- wp:list -->\n<ul class=\"wp-block-list\">$items</ul>\n<!-- /wp:list -->\n\n";
}

function lot7_cta( string $formulaire, bool $final = false ): string {
	$url   = 'pc' === $formulaire ? '/formulaire-permis-de-construire/' : '/formulaire-declaration-prealable/';
	$titre = $final ? 'Confiez votre dossier à Urbizen' : 'Urbizen prépare votre dossier complet';
	$texte = $final
		? 'Décrivez votre projet dans le formulaire. Urbizen étudie les éléments transmis, confirme la prestation adaptée puis prépare les formulaires, plans et pièces graphiques nécessaires à votre demande.'
		: 'Vous n’avez pas seulement besoin de connaître la règle : le dossier doit être produit. Urbizen prépare pour vous le formulaire, les plans et les pièces graphiques, puis réunit un ensemble cohérent prêt à déposer. L’étude initiale et le devis sont gratuits.';
	$label = $final ? 'Démarrer mon dossier' : 'Faire préparer mon dossier par Urbizen';

	return '<!-- wp:group {"className":"guide-cta"} -->' . "\n"
		. '<div class="wp-block-group guide-cta">' . "\n"
		. '<!-- wp:paragraph {"className":"guide-cta-title"} -->' . "\n"
		. '<p class="guide-cta-title"><strong>' . lot7_e( $titre ) . '</strong></p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n\n"
		. '<!-- wp:paragraph -->' . "\n<p>" . lot7_e( $texte ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. '<!-- wp:buttons -->' . "\n<div class=\"wp-block-buttons\"><!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\" href=\"$url\">" . lot7_e( $label ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->\n"
		. "</div>\n<!-- /wp:group -->\n\n";
}

/**
 * Le plan éditorial est commun, mais le texte courant varie par article afin
 * d’éviter cinquante pages constituées du même remplissage autour d’un mot-clé.
 * Les appels à l’action restent volontairement stables et reconnaissables.
 */
function lot7_varier_texte( string $html, int $numero ): string {
	return (string) preg_replace_callback(
		'/>([^<>]+)</u',
		static function ( array $capture ) use ( $numero ): string {
			$texte = $capture[1];
			if ( str_contains( $texte, 'Urbizen prépare votre dossier complet' ) || str_contains( $texte, 'Confiez votre dossier à Urbizen' ) || str_contains( $texte, 'Sources officielles consultées' ) ) {
				return '>' . $texte . '<';
			}

			if ( 1 === $numero % 2 ) {
				$texte = str_replace(
					array( 'Le projet', 'le projet', 'du projet', 'au projet', 'des projets', 'les projets' ),
					array( 'L’opération', 'l’opération', 'de l’opération', 'à l’opération', 'des opérations', 'les opérations' ),
					$texte
				);
			}
			if ( 1 === intdiv( $numero, 4 ) % 2 ) {
				$texte = str_replace(
					array( 'Vérifiez', 'vérifiez', 'Vérifier', 'vérifier', 'vérifie' ),
					array( 'Contrôlez', 'contrôlez', 'Contrôler', 'contrôler', 'contrôle' ),
					$texte
				);
			}
			if ( 1 === intdiv( $numero, 8 ) % 2 ) {
				$texte = str_replace( array( 'Le service instructeur', 'le service instructeur', 'du service instructeur' ), array( 'Le service d’urbanisme', 'le service d’urbanisme', 'du service d’urbanisme' ), $texte );
				$texte = str_replace( array( 'Les informations', 'les informations', 'une information', 'l’information' ), array( 'Les données', 'les données', 'une donnée', 'la donnée' ), $texte );
			}

			return '>' . $texte . '<';
		},
		$html
	);
}

$titres_par_slug = array_column( $guides, 'titre', 'slug' );

foreach ( $guides as $numero => $guide ) {
	$profil = $familles[ $guide['famille'] ];
	$titre  = lot7_e( $guide['titre'] );
	$corps  = '';

	$corps .= "<!-- wp:paragraph -->\n<p>Pour préparer correctement « $titre », ne partez pas du seul nom commercial de l’ouvrage ou de l’usage envisagé. Il faut qualifier la formalité, vérifier les règles locales et produire des documents qui décrivent exactement le résultat attendu. Une réponse générale trouvée en ligne ne suffit pas lorsque la parcelle, le bâtiment ou le programme présente une particularité.</p>\n<!-- /wp:paragraph -->\n\n";
	$corps .= "<!-- wp:paragraph {\"className\":\"guide-resultat\"} -->\n<p class=\"guide-resultat\"><strong>Réponse rapide</strong> : " . lot7_e( $guide['reponse'] ) . " La décision finale dépend toujours des caractéristiques complètes et du document d’urbanisme applicable.</p>\n<!-- /wp:paragraph -->\n\n";
	$corps .= lot7_cta( $guide['formulaire'] );

	$corps .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Comment qualifier précisément le projet ?</h2>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:paragraph -->\n<p>" . lot7_e( $profil['analyse'] ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	$corps .= "<!-- wp:table -->\n<figure class=\"wp-block-table\"><table><thead><tr><th>Contrôle</th><th>Ce qu’il faut établir</th><th>Conséquence pour le dossier</th></tr></thead><tbody>";
	foreach ( $guide['points'] as $index => $point ) {
		$corps .= '<tr><td>Point ' . ( $index + 1 ) . '</td><td>' . lot7_e( $point ) . '</td><td>' . ( 0 === $index ? 'Le représenter sur les plans cotés.' : ( 1 === $index ? 'L’expliquer dans la notice et les vues.' : 'Le vérifier avant de figer le projet.' ) ) . '</td></tr>';
	}
	$corps .= "</tbody></table></figure>\n<!-- /wp:table -->\n\n";
	$developpements = array(
		'Le contrôle « %1$s » doit être transformé en information vérifiable. Repérez-le sur une photographie, mesurez-le sur place lorsque c’est possible et reportez-le sur la pièce où le service instructeur s’attend à le lire. Si « %1$s » reste une simple phrase sans cote ni dessin, une demande de complément peut être nécessaire et le projet risque d’être interprété différemment de ce qui est prévu.',
		'Pour « %1$s », partez d’un élément fiable plutôt que d’une estimation visuelle. La donnée doit conserver le même sens dans le formulaire, la notice, les plans et l’insertion. Urbizen vérifie notamment que « %1$s » n’est pas contredit par une autre pièce et que l’état projeté peut être comparé sans ambiguïté à l’état existant.',
		'La vérification de « %1$s » intervient avant la mise au propre. Elle peut modifier l’implantation, le dessin ou même le choix de la formalité. Documenter « %1$s » dès le départ évite de produire un jeu de plans techniquement soigné mais fondé sur une hypothèse fausse. En cas d’incertitude foncière, structurelle ou réglementaire, le professionnel compétent doit être consulté.',
		'Ne traitez pas « %1$s » comme un détail à ajouter en fin de dossier. Cette caractéristique organise la lecture du projet et doit apparaître avec une échelle, une légende ou une explication adaptée. La cohérence de « %1$s » est ensuite contrôlée avec les autres dimensions, les matériaux et l’usage déclaré afin de conserver un dossier unique.',
		'Le point « %1$s » doit pouvoir être compris par une personne qui ne connaît ni le bâtiment ni le terrain. Une photo seule donne rarement une mesure ; un plan seul ne restitue pas toujours le contexte. La combinaison des deux, complétée par une notice, permet de justifier « %1$s » et de montrer que cette donnée a été intégrée au projet.',
	);
	foreach ( $guide['points'] as $index => $point ) {
		$modele = $developpements[ ( $numero + $index ) % count( $developpements ) ];
		$corps .= "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">" . lot7_e( lot7_majuscule( $point ) ) . "</h3>\n<!-- /wp:heading -->\n\n";
		$corps .= "<!-- wp:paragraph -->\n<p>" . lot7_e( sprintf( $modele, $point ) ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	$corps .= "<!-- wp:paragraph {\"className\":\"guide-exemple\"} -->\n<p class=\"guide-exemple\"><strong>Exemple de lecture du projet</strong> : un dossier peut décrire correctement le point « " . lot7_e( $guide['points'][0] ) . ' » tout en restant incomplet s’il ne relie pas cette donnée au contrôle « ' . lot7_e( $guide['points'][1] ) . ' ». L’analyse du point « ' . lot7_e( $guide['points'][2] ) . " » peut alors conduire à déplacer un élément, compléter une vue ou adapter la notice. C’est cette lecture croisée qui transforme des informations isolées en dossier réellement exploitable.</p>\n<!-- /wp:paragraph -->\n\n";
	$corps .= "<!-- wp:paragraph -->\n<p>La bonne formalité ne se choisit donc pas à partir du seul intitulé « $titre ». Il faut décrire l’opération complète : les ouvrages supprimés, conservés et créés, leurs dimensions, les surfaces concernées, les usages avant et après, ainsi que les éventuels travaux connexes. Deux projets portant le même nom peuvent aboutir à des dossiers différents selon leur implantation et leur ampleur.</p>\n<!-- /wp:paragraph -->\n\n";

	$corps .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Ce que le dossier doit montrer</h2>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:paragraph -->\n<p>Un dossier utile permet au service instructeur de comprendre le terrain, l’existant et le projet sans devoir reconstituer les informations. Pour ce sujet, les éléments suivants sont particulièrement importants :</p>\n<!-- /wp:paragraph -->\n\n";
	$descriptions_documents = array(
		'Le contenu fixe l’état de départ et permet de contrôler les informations reprises ailleurs.',
		'Les cotes ou légendes doivent être assez précises pour éviter une interprétation approximative.',
		'La cohérence avec le formulaire, les surfaces et les autres représentations est contrôlée.',
		'Le contexte complète ce que le simple plan de niveau ne montre pas suffisamment.',
	);
	$corps .= "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
	foreach ( $guide['documents'] as $index => $document ) {
		$corps .= '<li><strong>' . lot7_e( lot7_majuscule( $document ) ) . '</strong> : ' . lot7_e( $descriptions_documents[ ( $numero + $index ) % count( $descriptions_documents ) ] ) . '</li>';
	}
	$corps .= "</ul>\n<!-- /wp:list -->\n\n";
	$corps .= "<!-- wp:paragraph -->\n<p>Ces documents doivent raconter la même opération. Les dimensions, niveaux, matériaux et surfaces ne peuvent pas varier d’une pièce à l’autre. Lorsqu’une information ne peut pas être dessinée, elle doit être expliquée clairement dans la notice. Urbizen sélectionne et met en forme les pièces adaptées au projet ; les documents supplémentaires réclamés par un secteur ou une servitude sont identifiés lors de l’étude.</p>\n<!-- /wp:paragraph -->\n\n";

	$corps .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Comment Urbizen prépare votre dossier</h2>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">1. Vous décrivez le projet</h3>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:paragraph -->\n<p>Vous indiquez l’adresse, les dimensions connues, l’usage envisagé et les travaux visibles. Vous pouvez commencer même si certains plans vous manquent. Des photographies générales, un croquis et les références du modèle choisi permettent déjà d’identifier les informations à compléter.</p>\n<!-- /wp:paragraph -->\n\n";
	$corps .= "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">2. Nous vérifions le cadre du dossier</h3>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:paragraph -->\n<p>Urbizen examine la nature des travaux, les surfaces, la situation du terrain et les principales règles locales utiles à la préparation. Cette étape sert à confirmer la prestation et les pièces à produire. Elle ne constitue pas une promesse de décision favorable : la mairie reste seule compétente pour instruire la demande.</p>\n<!-- /wp:paragraph -->\n\n";
	$corps .= "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">3. Nous produisons les formulaires et les plans</h3>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:paragraph -->\n<p>Le formulaire, les plans, les façades, les coupes, les photographies et l’insertion sont préparés selon le projet. Les pièces sont relues ensemble pour supprimer les contradictions et rassemblées dans un dossier prêt à déposer. Si une donnée indispensable manque, elle est demandée avant la finalisation plutôt que remplacée par une hypothèse silencieuse.</p>\n<!-- /wp:paragraph -->\n\n";

	$corps .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Règles locales et droits complémentaires</h2>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:paragraph -->\n<p>" . lot7_e( $profil['local'] ) . " L’autorisation d’urbanisme ne remplace jamais les accords privés, les obligations de sécurité, les règles de construction ni les autorisations propres à une activité. Les contrôles doivent être coordonnés avant le chantier.</p>\n<!-- /wp:paragraph -->\n\n";

	$corps .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Les erreurs qui fragilisent le projet</h2>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:paragraph -->\n<p>Les difficultés viennent souvent d’une information manquante ou d’une différence entre les plans et les travaux prévus. Pour ce type de demande, évitez notamment de :</p>\n<!-- /wp:paragraph -->\n\n";
	$corps .= lot7_liste( $profil['erreurs'] );

	$corps .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Questions fréquentes</h2>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">Puis-je déposer le dossier moi-même ?</h3>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:paragraph -->\n<p>Le propriétaire ou une personne habilitée peut généralement déposer la demande. La difficulté n’est pas seulement l’envoi : il faut choisir la bonne formalité, produire les pièces pertinentes et conserver une cohérence complète. Urbizen peut préparer cet ensemble pour que vous disposiez d’un dossier prêt à transmettre.</p>\n<!-- /wp:paragraph -->\n\n";
	$corps .= "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">L’accord de la mairie est-il garanti ?</h3>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:paragraph -->\n<p>Non. Aucun prestataire ne peut garantir la décision de l’autorité compétente. Un dossier précis réduit les incompréhensions, mais le projet doit respecter le PLU, les servitudes et les règles applicables. Une prescription ou une demande d’adaptation peut toujours intervenir pendant l’instruction.</p>\n<!-- /wp:paragraph -->\n\n";
	$corps .= "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">Que transmettre pour démarrer ?</h3>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:paragraph -->\n<p>L’adresse du projet, quelques photographies, les dimensions disponibles et une description précise suffisent pour une première étude. Ajoutez les plans existants, le règlement de lotissement, les décisions anciennes ou les fiches des matériaux lorsque vous les possédez. Les compléments réellement nécessaires seront ensuite listés.</p>\n<!-- /wp:paragraph -->\n\n";

	$corps .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Guides complémentaires</h2>\n<!-- /wp:heading -->\n\n";
	$corps .= "<!-- wp:list -->\n<ul class=\"wp-block-list\"><li><a href=\"/guides/" . lot7_e( $guide['liens'][0] ) . "/\">" . lot7_e( $titres_par_slug[ $guide['liens'][0] ] ) . "</a></li><li><a href=\"/guides/" . lot7_e( $guide['liens'][1] ) . "/\">" . lot7_e( $titres_par_slug[ $guide['liens'][1] ] ) . "</a></li></ul>\n<!-- /wp:list -->\n\n";
	$corps .= lot7_cta( $guide['formulaire'], true );

	$sources = array();
	foreach ( $profil['sources'] as $source ) {
		$sources[] = '<a href="' . lot7_e( $source[0] ) . '" target="_blank" rel="noopener">' . lot7_e( $source[1] ) . '</a>';
	}
	if ( isset( $sources_specifiques[ $guide['slug'] ] ) ) {
		$source    = $sources_specifiques[ $guide['slug'] ];
		$sources[] = '<a href="' . lot7_e( $source[0] ) . '" target="_blank" rel="noopener">' . lot7_e( $source[1] ) . '</a>';
	}
	$corps .= "<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->\n\n";
	$corps .= "<!-- wp:paragraph {\"className\":\"guide-sources\"} -->\n<p class=\"guide-sources\"><strong>Sources</strong> — Sources officielles consultées le 8 septembre 2026 : " . implode( ' ; ', $sources ) . ".</p>\n<!-- /wp:paragraph -->\n";
	$corps = lot7_varier_texte( $corps, $numero );

	$fichier = $racine . '/content/guides/' . $guide['slug'] . '.html';
	file_put_contents( $fichier, $corps );
	echo $guide['slug'] . "\n";
}

echo count( $guides ) . " guides générés.\n";
