<?php
/** Portada */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$archive = get_post_type_archive_link( 'producto' );
$wa_pedido = mia_whatsapp_url( 'Hola Mía & Aromas, quisiera hacer un pedido.' );
$wa_novena = mia_whatsapp_url( 'Hola Mía & Aromas, quisiera pedir velas para la novena.' );
$img = function ( $f ) { return esc_url( get_theme_file_uri( 'assets/img/' . $f ) ); };
$ocasiones = get_terms( array( 'taxonomy' => 'ocasion', 'hide_empty' => true, 'orderby' => 'term_id' ) );
$destacados = new WP_Query( array( 'post_type' => 'producto', 'posts_per_page' => 8, 'ignore_sticky_posts' => true ) );
?>

<section class="hero" aria-roledescription="carrusel" aria-label="Destacados">
	<div class="hero__slides">
		<div class="hero__slide is-active">
			<div class="wrap hero__in">
				<div class="hero__txt">
					<p class="eyebrow">Hecho a mano en Quito</p>
					<h1>Luz y aroma para tu hogar</h1>
					<p class="lead">Velas artesanales de soya con flores de cera moldeadas a mano. Cada una es única.</p>
					<div class="hero__cta">
						<a class="btn btn--dark" href="<?php echo esc_url( $archive ); ?>">Ver las velas</a>
						<a class="btn btn--ghost" href="<?php echo esc_url( $wa_pedido ); ?>" target="_blank" rel="noopener">Pedir por WhatsApp</a>
					</div>
				</div>
				<div class="hero__img"><img src="<?php echo $img( 'frasco-ambar.jpg' ); ?>" alt="Vela de soya en frasco ámbar con la etiqueta de Mía &amp; Aromas" width="726" height="1300"></div>
			</div>
		</div>
		<div class="hero__slide hero__slide--verde">
			<div class="wrap hero__in">
				<div class="hero__txt">
					<p class="eyebrow">Novena de Navidad · 16 al 24 de diciembre</p>
					<h2>Prepara tu novena con tiempo</h2>
					<p class="lead">Escríbenos y pide tus velas de soya para las nueve noches.</p>
					<div class="hero__cta">
						<a class="btn btn--gold" href="<?php echo esc_url( $wa_novena ); ?>" target="_blank" rel="noopener">Pedir para la novena</a>
						<a class="btn btn--ghost-light" href="<?php echo esc_url( mia_term_url( 'novena' ) ); ?>">Ver velas de novena</a>
					</div>
				</div>
				<div class="hero__img"><img src="<?php echo $img( 'cubo-rojo-navidad.jpg' ); ?>" alt="Vela roja de soya en cubo de vidrio con ramas de pino y piñas" width="825" height="1100" loading="lazy"></div>
			</div>
		</div>
		<div class="hero__slide hero__slide--rosa">
			<div class="wrap hero__in">
				<div class="hero__txt">
					<p class="eyebrow">Hecho a mano</p>
					<h2>Flor por flor, vela por vela</h2>
					<p class="lead">Rosas, hojas y detalles de cera moldeados a mano sobre cada vela de soya.</p>
					<div class="hero__cta">
						<a class="btn btn--dark" href="<?php echo esc_url( $archive ); ?>">Descubrir la colección</a>
					</div>
				</div>
				<div class="hero__img"><img src="<?php echo $img( 'cuencos-flores.jpg' ); ?>" alt="Velas de soya en cuencos de cristal con flores de cera" width="726" height="1300" loading="lazy"></div>
			</div>
		</div>
	</div>
	<div class="hero__dots" role="tablist" aria-label="Elegir diapositiva">
		<button class="is-active" role="tab" aria-label="Diapositiva 1"></button>
		<button role="tab" aria-label="Diapositiva 2"></button>
		<button role="tab" aria-label="Diapositiva 3"></button>
	</div>
</section>

<?php if ( ! is_wp_error( $ocasiones ) && $ocasiones ) : ?>
<section class="section">
	<div class="wrap">
		<header class="section__head">
			<p class="eyebrow">Encuentra tu vela</p>
			<h2>Compra por ocasión</h2>
		</header>
		<div class="tiles">
			<?php foreach ( $ocasiones as $t ) : ?>
			<a class="tile" href="<?php echo esc_url( get_term_link( $t ) ); ?>">
				<img src="<?php echo esc_url( mia_tile_image( $t->slug ) ); ?>" alt="" loading="lazy" width="825" height="1100">
				<span class="tile__name"><?php echo esc_html( $t->name ); ?></span>
			</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="section section--alt">
	<div class="wrap">
		<header class="section__head">
			<p class="eyebrow">Hechas a mano</p>
			<h2>Destacados</h2>
		</header>
		<?php if ( $destacados->have_posts() ) : ?>
		<div class="grid">
			<?php while ( $destacados->have_posts() ) : $destacados->the_post(); get_template_part( 'template-parts/card' ); endwhile; wp_reset_postdata(); ?>
		</div>
		<p class="center"><a class="btn btn--dark" href="<?php echo esc_url( $archive ); ?>">Ver todas las velas</a></p>
		<?php else : ?>
		<p class="center">Pronto verás aquí nuestras velas.</p>
		<?php endif; ?>
	</div>
</section>

<section class="section">
	<div class="wrap split">
		<div class="split__img"><img src="<?php echo $img( 'flores-cera.jpg' ); ?>" alt="Flores de cera de soya moldeadas a mano" width="850" height="900" loading="lazy"></div>
		<div class="split__txt">
			<p class="eyebrow">Nuestro oficio</p>
			<h2>Cada vela es única</h2>
			<p>Vertemos y decoramos cada vela a mano, en Quito. Las flores y hojas de cera se moldean una por una, por eso no existen dos velas iguales.</p>
			<ul class="checks">
				<li>Cera de soya</li>
				<li>Flores y hojas de cera moldeadas a mano</li>
				<li>Frascos, cubos y copas de vidrio con tapa</li>
				<li>Colores y diseños a tu gusto, consúltanos</li>
			</ul>
			<a class="btn btn--dark" href="<?php echo esc_url( $wa_pedido ); ?>" target="_blank" rel="noopener">Cuéntanos qué buscas</a>
		</div>
	</div>
</section>

<section class="section section--alt">
	<div class="wrap">
		<header class="section__head">
			<p class="eyebrow">Es muy fácil</p>
			<h2>Cómo pedir</h2>
		</header>
		<ol class="steps">
			<li><span class="steps__n">1</span><h3>Elige tu vela</h3><p>Mira el catálogo y escoge la que más te guste.</p></li>
			<li><span class="steps__n">2</span><h3>Escríbenos por WhatsApp</h3><p>Pulsa «Pedir» y se abre el chat con la vela que elegiste.</p></li>
			<li><span class="steps__n">3</span><h3>Coordinamos contigo</h3><p>Acordamos el precio, el pago y la entrega.</p></li>
		</ol>
	</div>
</section>

<section class="banner">
	<div class="banner__bg" style="background-image:url('<?php echo $img( 'cubo-blanco-mono.jpg' ); ?>')"></div>
	<div class="wrap banner__in">
		<p class="eyebrow">Regalos</p>
		<h2>Regala luz, regala aroma</h2>
		<p>Un detalle artesanal que se queda en el corazón.</p>
		<a class="btn btn--gold" href="<?php echo esc_url( mia_term_url( 'regalos' ) ); ?>">Ver ideas para regalar</a>
	</div>
</section>

<?php get_footer(); ?>
