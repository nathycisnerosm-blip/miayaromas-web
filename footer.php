<?php
/** Pie de página */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$ig = mia_opt( 'instagram' );
$ocasiones = get_terms( array( 'taxonomy' => 'ocasion', 'hide_empty' => true, 'orderby' => 'term_id' ) );
?>
</main>

<footer class="site-footer">
	<div class="wrap footer-grid">
		<div class="footer-col footer-col--brand">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-claro.png' ) ); ?>" alt="Mía &amp; Aromas, hecho a mano, Ecuador" width="110" height="102" loading="lazy">
			<p>Velas artesanales de soya, hechas a mano en <?php echo esc_html( mia_opt( 'ciudad' ) ); ?>. Cada vela es única.</p>
		</div>
		<div class="footer-col">
			<h3>Velas</h3>
			<ul>
				<li><a href="<?php echo esc_url( get_post_type_archive_link( 'producto' ) ); ?>">Todas las velas</a></li>
				<?php if ( ! is_wp_error( $ocasiones ) ) : foreach ( $ocasiones as $t ) : ?>
				<li><a href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a></li>
				<?php endforeach; endif; ?>
			</ul>
		</div>
		<div class="footer-col">
			<h3>Más info</h3>
			<ul>
				<?php $p = get_page_by_path( 'nosotros' ); if ( $p ) : ?><li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>">Nosotros</a></li><?php endif; ?>
				<?php $p = get_page_by_path( 'contacto' ); if ( $p ) : ?><li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>">Contacto</a></li><?php endif; ?>
				<li><a href="<?php echo esc_url( mia_whatsapp_url( 'Hola Mía & Aromas, quisiera hacer un pedido.' ) ); ?>" target="_blank" rel="noopener">Cómo pedir</a></li>
			</ul>
		</div>
		<div class="footer-col">
			<h3>Contacto</h3>
			<ul class="footer-contact">
				<li><a href="<?php echo esc_url( mia_whatsapp_url() ); ?>" target="_blank" rel="noopener">WhatsApp <?php echo esc_html( mia_whatsapp_display() ); ?></a></li>
				<li><a href="mailto:<?php echo esc_attr( mia_opt( 'email' ) ); ?>"><?php echo esc_html( mia_opt( 'email' ) ); ?></a></li>
				<li><a href="https://www.instagram.com/<?php echo esc_attr( $ig ); ?>/" target="_blank" rel="noopener">Instagram @<?php echo esc_html( $ig ); ?></a></li>
				<li><?php echo esc_html( mia_opt( 'ciudad' ) ); ?></li>
			</ul>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="wrap">
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Mía &amp; Aromas · Hecho a mano en Ecuador</span>
			<span>Precios en dólares estadounidenses (USD)</span>
		</div>
	</div>
</footer>

<a class="wa-float" href="<?php echo esc_url( mia_whatsapp_url( 'Hola Mía & Aromas, quisiera hacer un pedido.' ) ); ?>" target="_blank" rel="noopener" aria-label="Escribir por WhatsApp">
	<svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.5 3.5A11.8 11.8 0 0 0 12 0C5.4 0 .1 5.3.1 11.9c0 2.1.6 4.2 1.6 6L0 24l6.3-1.7a11.9 11.9 0 0 0 5.7 1.5c6.6 0 11.9-5.3 11.9-11.9 0-3.2-1.2-6.200-3.400-8.400zM12 21.800c-1.800 0-3.600-.5-5.100-1.400l-.4-.2-3.700 1 1-3.600-.2-.4A9.900 9.900 0 0 1 2 11.900C2 6.400 6.500 2 12 2c2.700 0 5.100 1 7 2.900a9.800 9.800 0 0 1 2.900 7c0 5.500-4.400 9.900-9.900 9.900zm5.400-7.400c-.3-.1-1.800-.9-2-1-.3-.1-.5-.1-.7.1l-.9 1.100c-.2.200-.3.200-.6.100-1.800-.9-2.900-1.600-4-3.600-.3-.5.300-.5.900-1.600.1-.2 0-.4 0-.5l-1-2.300c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.100-.8.400-.3.300-1 1-1 2.500s1.100 2.900 1.200 3.100c.1.200 2.100 3.200 5.100 4.500 1.900.8 2.600.9 3.600.7.600-.1 1.800-.7 2-1.400.3-.7.300-1.300.2-1.400-.1-.1-.3-.2-.6-.3z"/></svg>
</a>

<?php wp_footer(); ?>
</body>
</html>
