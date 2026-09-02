<?php
/**
 * Rendu partagé par le publieur du deuxième lot de pages locales.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Retourne la formulation française du lieu.
 *
 * @param string $ville Nom de la ville.
 * @return string
 */
function urbizen_villes_lot2_lieu( $ville ) {
	$exceptions = array(
		'Le Havre' => 'au Havre',
	);

	return isset( $exceptions[ $ville ] ) ? $exceptions[ $ville ] : 'à ' . esc_html( $ville );
}

/**
 * Construit une page locale avec des blocs Gutenberg valides.
 *
 * @param array<string,mixed> $ville Données éditoriales.
 * @return string
 */
function urbizen_villes_lot2_corps( $ville ) {
	$nom       = esc_html( $ville['ville'] );
	$lieu      = urbizen_villes_lot2_lieu( $ville['ville'] );
	$document  = esc_html( $ville['document'] );
	$plan_url  = esc_url( $ville['plan_url'] );
	$depot_url = esc_url( $ville['depot_url'] );
	$faq       = '';

	foreach ( $ville['faq'] as $question => $reponse ) {
		$faq .= '<details><summary>' . esc_html( $question ) . '</summary><p>' . esc_html( $reponse ) . '</p></details>';
	}

	return '<!-- wp:paragraph --><p>Vous préparez une extension, une piscine, des panneaux solaires, une clôture ou une modification de façade ' . $lieu . '&nbsp;? La formalité dépend du projet, mais la qualité du dossier dépend toujours d’une lecture précise de la parcelle. Cette page rassemble les repères locaux utiles, sans remplacer l’avis du service instructeur.</p><!-- /wp:paragraph -->' .
		'<!-- wp:html --><aside class="projet-reponse"><strong>La réponse en bref</strong><p>Avant une déclaration préalable ' . $lieu . ', identifiez le terrain, consultez ' . $document . ', contrôlez les servitudes et protections, puis préparez des plans cohérents avec le formulaire. Urbizen réalise cet accompagnement à distance&nbsp;: il ne s’agit ni d’une mairie ni d’une agence locale.</p></aside><!-- /wp:html -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Quel document d’urbanisme consulter ' . $lieu . '&nbsp;?</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>' . esc_html( $ville['plan_detail'] ) . '</p><!-- /wp:paragraph -->' .
		'<!-- wp:paragraph --><p>Commencez par la <a href="' . $plan_url . '" target="_blank" rel="noopener">source officielle du document local</a>, puis confrontez-la au <a href="https://www.geoportail-urbanisme.gouv.fr/" target="_blank" rel="noopener">Géoportail de l’urbanisme</a>. La couleur de la zone ne suffit pas&nbsp;: le règlement écrit, les prescriptions graphiques, les orientations et les annexes peuvent tous modifier la réponse.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Comment lire la parcelle avant de dessiner le projet&nbsp;?</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>' . esc_html( $ville['terrain_detail'] ) . '</p><!-- /wp:paragraph -->' .
		'<!-- wp:paragraph --><p>Le point de départ est la référence cadastrale, pas une estimation faite depuis une annonce immobilière. Le plan cadastral localise les limites mais ne prouve ni leur bornage ni les niveaux. Notre guide explique <a href="/guides/lire-le-plu-de-son-terrain/">comment lire le PLU de son terrain</a> et celui sur <a href="/guides/unite-fonciere-regles-plu-permis-construire/">l’unité foncière</a> aide à déterminer la bonne surface de référence.</p><!-- /wp:paragraph -->' .
		'<!-- wp:html --><div class="ville-reperes"><div><strong>1. Localiser</strong><span>Adresse, cadastre, zone et prescriptions.</span></div><div><strong>2. Mesurer</strong><span>Existant, emprise, hauteur, recul et espaces libres.</span></div><div><strong>3. Montrer</strong><span>Plans, façades, coupe, photos et insertion cohérentes.</span></div></div><!-- /wp:html -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Quelles pièces préparer pour une déclaration préalable&nbsp;?</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>' . esc_html( $ville['project_detail'] ) . '</p><!-- /wp:paragraph -->' .
		'<!-- wp:paragraph --><p>La liste exacte dépend de la nature et de la localisation des travaux. Elle comprend généralement un plan de situation, un plan de masse si le volume ou l’emprise change, des façades et toitures, une représentation de l’aspect extérieur et des photographies. Lisez aussi <a href="/guides/dp-ou-permis-de-construire/">DP ou permis de construire</a> et <a href="/guides/dossier-declaration-prealable-pieces-dp1-dp8/">les pièces DP1 à DP8</a> avant de figer le dossier.</p><!-- /wp:paragraph -->' .
		'<!-- wp:html --><aside class="projet-note"><strong>Point de vigilance</strong><p>Une autorisation d’urbanisme contrôle les règles publiques. Elle ne remplace ni le droit des tiers, ni l’accord de copropriété, ni un bornage, ni les validations techniques nécessaires aux travaux.</p></aside><!-- /wp:html -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Où déposer le dossier ' . $lieu . '&nbsp;?</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>' . esc_html( $ville['depot_detail'] ) . '</p><!-- /wp:paragraph -->' .
		'<!-- wp:paragraph --><p>Consultez toujours la <a href="' . $depot_url . '" target="_blank" rel="noopener">procédure officielle de dépôt</a> juste avant l’envoi&nbsp;: adresses, portail et formats acceptés peuvent évoluer. La date de dépôt recevable et les accusés déterminent le calendrier administratif. Les délais généraux sont présentés par <a href="https://www.service-public.fr/particuliers/vosdroits/N319" target="_blank" rel="noopener">Service-Public.fr</a>, mais une consultation ou une demande de pièce peut influer sur le dossier concret.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Comment Urbizen accompagne votre projet ' . $lieu . '&nbsp;?</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>Urbizen intervient à distance dans toute la France métropolitaine. Vous transmettez adresse, photographies, croquis, mesures et documents disponibles. Nous vérifions les règles utiles, signalons les points à arbitrer et réalisons les plans et pièces graphiques correspondant à votre projet. Vous relisez et validez le dossier avant de le déposer auprès de la mairie.</p><!-- /wp:paragraph -->' .
		'<!-- wp:paragraph --><p>Cette organisation évite toute ambiguïté&nbsp;: Urbizen n’a pas besoin d’une agence ' . $lieu . ' pour préparer les documents et ne se présente jamais comme le service urbanisme local. Une visite ou un relevé par un professionnel sur place peut être recommandé lorsque les dimensions, limites, niveaux ou désordres ne peuvent pas être établis de façon fiable à distance.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Questions fréquentes ' . $lieu . '</h2><!-- /wp:heading -->' .
		'<!-- wp:html --><div class="projet-faq">' . $faq . '</div><!-- /wp:html -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Sources officielles</h2><!-- /wp:heading -->' .
		'<!-- wp:html --><div class="projet-sources"><p><strong>Sources consultées le 2 septembre 2026.</strong> Les documents évoluent&nbsp;: vérifiez leur version au jour du dépôt.</p><ul><li><a href="' . $plan_url . '" target="_blank" rel="noopener">Document et règles d’urbanisme — source locale officielle</a></li><li><a href="' . $depot_url . '" target="_blank" rel="noopener">Dépôt des autorisations — source locale officielle</a></li><li><a href="https://www.geoportail-urbanisme.gouv.fr/" target="_blank" rel="noopener">Géoportail de l’urbanisme</a></li><li><a href="https://www.service-public.fr/particuliers/vosdroits/N319" target="_blank" rel="noopener">Autorisations d’urbanisme — Service-Public.fr</a></li></ul></div><!-- /wp:html -->';
}

/**
 * Construit le hub des 70 villes.
 *
 * @param array<int,array<string,mixed>> $villes Toutes les villes.
 * @return string
 */
function urbizen_villes_lot2_hub( $villes ) {
	$grille = '';
	foreach ( $villes as $ville ) {
		$grille .= '<a href="/villes/' . esc_attr( $ville['slug'] ) . '/">' . esc_html( $ville['ville'] ) . '<span>Règles locales, document d’urbanisme et dépôt</span></a>';
	}

	return '<!-- wp:paragraph --><p>Un dossier d’urbanisme suit le Code national, mais il est aussi contrôlé avec les règles qui s’appliquent à sa parcelle. PLU ou PLUi, protections patrimoniales, risques, pleine terre, aspect des façades et portail de dépôt changent d’une ville à l’autre. Ce répertoire donne un point de départ local pour soixante-dix villes françaises.</p><!-- /wp:paragraph -->' .
		'<!-- wp:html --><aside class="projet-reponse"><strong>Un service national, une analyse locale</strong><p>Urbizen prépare les déclarations préalables et permis à distance dans toute la France métropolitaine. Les pages ci-dessous ne désignent pas des agences locales&nbsp;: elles réunissent les règles et démarches officielles à contrôler pour chaque commune.</p></aside><!-- /wp:html -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Choisir la ville du projet</h2><!-- /wp:heading -->' .
		'<!-- wp:html --><nav class="villes-grille" aria-label="Pages locales par ville">' . $grille . '</nav><!-- /wp:html -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Pourquoi la ville change-t-elle l’analyse&nbsp;?</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>Deux extensions de même surface peuvent relever de contraintes très différentes. Le document local fixe l’implantation, la hauteur, la part de sol libre ou l’aspect. Une servitude, un plan de prévention des risques ou un secteur patrimonial peut ajouter une consultation et des prescriptions. Il faut donc partir de l’adresse et de la référence cadastrale, puis lire les pièces en vigueur.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Ce que vous trouverez dans chaque page</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>Chaque fiche indique le document d’urbanisme à consulter, les particularités utiles du territoire, la procédure officielle de dépôt et les pièces à soigner. Les liens pointent vers la ville, la métropole ou l’État. Ils ont été vérifiés avant publication, mais une règle peut évoluer&nbsp;: la source officielle du jour du dépôt reste prioritaire.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Préparer le dossier avec les guides Urbizen</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>Pour cadrer la formalité, commencez par <a href="/guides/dp-ou-permis-de-construire/">choisir entre déclaration préalable et permis</a>. Poursuivez avec la méthode pour <a href="/guides/lire-le-plu-de-son-terrain/">lire le PLU de votre terrain</a>, puis contrôlez <a href="/guides/dossier-declaration-prealable-pieces-dp1-dp8/">les pièces DP1 à DP8</a>. Ces contenus expliquent la méthode générale&nbsp;; la page de la ville apporte le contexte local.</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading --><h2 class="wp-block-heading">Une couverture appelée à s’élargir</h2><!-- /wp:heading -->' .
		'<!-- wp:paragraph --><p>Votre commune n’apparaît pas encore&nbsp;? Urbizen peut tout de même étudier le projet à distance. Le répertoire est élargi progressivement en privilégiant des pages sourcées et réellement utiles, plutôt qu’une série de textes où seul le nom de la ville changerait.</p><!-- /wp:paragraph -->';
}

/**
 * Pose les métadonnées AIOSEO si sa table existe.
 *
 * @param int    $id ID de page.
 * @param string $titre Titre SEO.
 * @param string $desc Description SEO.
 * @param string $mot_cle Expression cible.
 * @return void
 */
function urbizen_villes_lot2_aioseo( $id, $titre, $desc, $mot_cle ) {
	global $wpdb;

	$table = $wpdb->prefix . 'aioseo_posts';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
		WP_CLI::warning( 'Table AIOSEO absente — métadonnées non posées.' );
		return;
	}

	$ligne      = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM `$table` WHERE post_id = %d", $id ) ); // phpcs:ignore WordPress.DB
	$keyphrases = wp_json_encode( array( 'focus' => array( 'keyphrase' => $mot_cle ), 'additional' => array() ) );
	$donnees    = array( 'title' => $titre, 'description' => $desc, 'keyphrases' => $keyphrases, 'updated' => current_time( 'mysql' ) );

	if ( $ligne ) {
		$wpdb->update( $table, $donnees, array( 'post_id' => $id ), array( '%s', '%s', '%s', '%s' ), array( '%d' ) ); // phpcs:ignore WordPress.DB
	} else {
		$donnees['post_id'] = $id;
		$donnees['created'] = current_time( 'mysql' );
		$wpdb->insert( $table, $donnees, array( '%s', '%s', '%s', '%s', '%d', '%s' ) ); // phpcs:ignore WordPress.DB
	}
}
