<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<section class="section"><div class="wrap center">
	<p class="eyebrow">Error 404</p><h1>Esta página no existe</h1>
	<p>Quizás la vela que buscas está en el catálogo.</p>
	<p><a class="btn btn--dark" href="<?php echo esc_url( get_post_type_archive_link( 'producto' ) ); ?>">Ver las velas</a></p>
</div></section>
<?php get_footer();
