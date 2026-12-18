<?php
/** Páginas */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post(); ?>
<section class="page-banner"><div class="wrap">
	<h1><?php the_title(); ?></h1>
	<nav class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a> <span>›</span> <?php the_title(); ?></nav>
</div></section>
<section class="section"><div class="wrap wrap--narrow prose">
	<?php the_content(); ?>
	<?php if ( is_page( 'contacto' ) ) : ?>
	<ul class="contact-list">
		<li><strong>WhatsApp</strong><a href="<?php echo esc_url( mia_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( mia_whatsapp_display() ); ?></a></li>
		<li><strong>Correo</strong><a href="mailto:<?php echo esc_attr( mia_opt( 'email' ) ); ?>"><?php echo esc_html( mia_opt( 'email' ) ); ?></a></li>
		<li><strong>Instagram</strong><a href="https://www.instagram.com/<?php echo esc_attr( mia_opt( 'instagram' ) ); ?>/" target="_blank" rel="noopener">@<?php echo esc_html( mia_opt( 'instagram' ) ); ?></a></li>
		<li><strong>Ubicación</strong><?php echo esc_html( mia_opt( 'ciudad' ) ); ?></li>
	</ul>
	<p><a class="btn btn--wa" href="<?php echo esc_url( mia_whatsapp_url( 'Hola Mía & Aromas, quisiera hacer un pedido.' ) ); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a></p>
	<?php endif; ?>
</div></section>
<?php endwhile; get_footer();
