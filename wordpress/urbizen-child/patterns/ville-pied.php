<?php
/**
 * Title: Pied d'une page locale Urbizen
 * Slug: urbizen-child/ville-pied
 * Categories: cta
 * Inserter: no
 *
 * @package Urbizen\Child
 */

defined( 'ABSPATH' ) || exit;

$page_hub = get_page_by_path( 'villes' );
$est_hub  = $page_hub && (int) $page_hub->ID === (int) get_the_ID();
$url_hub  = $page_hub ? get_permalink( $page_hub ) : '';
?>
<!-- wp:html -->
<aside class="projet-cta" aria-labelledby="ville-cta-titre">
  <h2 id="ville-cta-titre">Faites préparer votre dossier à distance</h2>
  <p>Urbizen vérifie les règles applicables à votre terrain, prépare les plans et les pièces graphiques, puis vous remet un dossier prêt à déposer auprès de la commune compétente.</p>
  <div class="projet-cta-actions">
    <a class="btn btn-primary" href="/#localisation">Étudier mon projet</a>
    <a class="btn btn-ghost" href="/tarifs/">Voir tous les tarifs</a>
  </div>
  <p class="projet-cta-note">Le dépôt et l’instruction restent de la compétence de la mairie. Urbizen prépare le dossier et répond avec vous aux demandes de pièces, sans promettre la délivrance de l’autorisation.</p>
</aside>

<section class="projet-reassurance" aria-label="L'accompagnement Urbizen">
  <div class="projet-reassurance-grille">
    <div><h3>Analyse de la parcelle</h3><p>Zonage, règlement écrit, servitudes et contraintes locales sont contrôlés avant de finaliser les plans.</p></div>
    <div><h3>Plans et pièces graphiques</h3><p>Le dossier montre l’existant et le projet de façon cohérente, lisible et adaptée à la formalité retenue.</p></div>
    <div><h3>Accompagnement à distance</h3><p>Les échanges se font en ligne et par téléphone, partout en France métropolitaine, sans agence locale fictive.</p></div>
    <div><h3>Suivi des compléments</h3><p>Si le service instructeur demande une précision, Urbizen vous aide à préparer la réponse et les pièces concernées.</p></div>
  </div>
</section>
<?php if ( ! $est_hub && '' !== $url_hub ) : ?>
<p><a class="projet-retour" href="<?php echo esc_url( $url_hub ); ?>">‹ Voir toutes les villes couvertes</a></p>
<?php endif; ?>
<!-- /wp:html -->
