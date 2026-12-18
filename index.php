<?php
/** Plantilla de respaldo */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="page-banner"><div class="wrap"><h1><?php echo is_search() ? 'Resultados de búsqueda' : esc_html( get_the_title( get_option( 'page_for_posts' ) ) ?: 'Novedades' ); ?></h1></div></section>
<section class="section"><div class="wrap wrap--narrow prose">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
	<article><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article>
<?php endwhile; the_posts_pagination(); else : ?>
	<p>No hay nada por aquí. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Volver al inicio</a></p>
<?php endif; ?>
</div></section>
<?php get_footer();
