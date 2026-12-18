<?php
/** Ficha de una vela */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	$id = get_the_ID();
	$gal = mia_gallery_ids( $id );
	$ocs = get_the_terms( $id, 'ocasion' );
	$cols = get_the_terms( $id, 'envase' );
	$aroma = get_post_meta( $id, '_mia_aroma', true );
	$medida = get_post_meta( $id, '_mia_medida', true );
	$base = get_post_type_archive_link( 'producto' );
?>
<section class="page-banner page-banner--slim">
	<div class="wrap">
		<nav class="crumbs" aria-label="Migas de pan">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a> <span>›</span>
			<a href="<?php echo esc_url( $base ); ?>">Velas</a> <span>›</span> <?php the_title(); ?>
		</nav>
	</div>
</section>

<section class="section">
	<div class="wrap product">
		<div class="product__gallery">
			<div class="product__main">
				<?php if ( $gal ) { echo wp_get_attachment_image( $gal[0], 'mia-large', false, array( 'id' => 'mia-main-img', 'alt' => get_the_title() ) ); } ?>
			</div>
			<?php if ( count( $gal ) > 1 ) : ?>
			<div class="product__thumbs">
				<?php foreach ( $gal as $i => $att ) :
					$large = wp_get_attachment_image_src( $att, 'mia-large' ); ?>
				<button type="button" class="<?php echo 0 === $i ? 'is-active' : ''; ?>" data-full="<?php echo esc_url( $large[0] ); ?>" aria-label="Ver foto <?php echo (int) ( $i + 1 ); ?>">
					<?php echo wp_get_attachment_image( $att, 'thumbnail', false, array( 'alt' => '' ) ); ?>
				</button>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>

		<div class="product__info">
			<?php if ( $ocs && ! is_wp_error( $ocs ) ) : ?>
			<p class="eyebrow"><?php echo esc_html( implode( ' · ', wp_list_pluck( $ocs, 'name' ) ) ); ?></p>
			<?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<div class="product__price"><?php echo mia_price_html( $id ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<div class="product__desc"><?php the_content(); ?></div>

			<ul class="product__facts">
				<li><span>Cera</span> Soya</li>
				<li><span>Hecha</span> A mano, en Quito, Ecuador</li>
				<?php if ( $cols && ! is_wp_error( $cols ) ) : ?><li><span>Colección</span> <?php echo esc_html( implode( ', ', wp_list_pluck( $cols, 'name' ) ) ); ?></li><?php endif; ?>
				<?php if ( $aroma ) : ?><li><span>Aroma</span> <?php echo esc_html( $aroma ); ?></li><?php endif; ?>
				<?php if ( $medida ) : ?><li><span>Tamaño</span> <?php echo esc_html( $medida ); ?></li><?php endif; ?>
			</ul>

			<div class="product__cta">
				<a class="btn btn--wa btn--lg" href="<?php echo esc_url( mia_product_whatsapp( $id ) ); ?>" target="_blank" rel="noopener">
					Pedir por WhatsApp
				</a>
				<p class="small">Se abre el chat con esta vela ya indicada. Coordinamos el precio, el pago y la entrega contigo.</p>
			</div>
		</div>
	</div>
</section>

<?php
$rel = new WP_Query( array(
	'post_type' => 'producto', 'posts_per_page' => 4, 'post__not_in' => array( $id ),
	'orderby' => 'rand', 'ignore_sticky_posts' => true,
) );
if ( $rel->have_posts() ) : ?>
<section class="section section--alt">
	<div class="wrap">
		<header class="section__head"><h2>También te puede gustar</h2></header>
		<div class="grid">
			<?php while ( $rel->have_posts() ) : $rel->the_post(); get_template_part( 'template-parts/card' ); endwhile; wp_reset_postdata(); ?>
		</div>
	</div>
</section>
<?php endif;
endwhile;
get_footer();
