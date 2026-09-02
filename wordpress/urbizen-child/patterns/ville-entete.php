<?php
/**
 * Title: En-tête d'une page locale Urbizen
 * Slug: urbizen-child/ville-entete
 * Categories: header
 * Inserter: no
 *
 * @package Urbizen\Child
 */

defined( 'ABSPATH' ) || exit;

$id_page  = get_the_ID();
$page_hub = get_page_by_path( 'villes' );
$est_hub  = $page_hub && (int) $page_hub->ID === (int) $id_page;
$url_hub  = $page_hub ? get_permalink( $page_hub ) : '';
?>
<!-- wp:html -->
<section class="page-hero projet-hero ville-hero">
  <div class="wrap">
    <nav class="fil-ariane" aria-label="Fil d'ariane">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a>
      <span class="sep">›</span>
	  <?php if ( ! $est_hub && '' !== $url_hub ) : ?>
      <a href="<?php echo esc_url( $url_hub ); ?>">Villes</a>
      <span class="sep">›</span>
	  <?php endif; ?>
      <?php echo esc_html( $est_hub ? 'Villes' : wp_trim_words( get_the_title( $id_page ), 8, '…' ) ); ?>
    </nav>
    <span class="eyebrow eyebrow-highlight"><span class="eyebrow-highlight-text"><?php echo esc_html( $est_hub ? 'Partout en France métropolitaine' : 'Dossier d’urbanisme à distance' ); ?></span></span>
    <h1><?php echo esc_html( get_the_title( $id_page ) ); ?></h1>
	<?php if ( '' !== get_the_excerpt() ) : ?>
    <p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
	<?php endif; ?>
    <div class="hero-cta">
      <a class="btn btn-primary" href="/#localisation">Étudier mon projet</a>
      <a class="btn btn-ghost" href="/tarifs/">Voir les tarifs</a>
    </div>
  </div>
</section>
<!-- /wp:html -->
