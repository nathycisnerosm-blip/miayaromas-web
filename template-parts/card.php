<?php
/** Tarjeta de vela */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$ocs = get_the_terms( get_the_ID(), 'ocasion' );
$tag = ( $ocs && ! is_wp_error( $ocs ) ) ? $ocs[0]->name : '';
?>
<article <?php post_class( 'card' ); ?>>
	<a class="card__img" href="<?php the_permalink(); ?>">
		<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'mia-card', array( 'loading' => 'lazy', 'alt' => get_the_title() ) ); } ?>
		<?php if ( $tag ) : ?><span class="badge"><?php echo esc_html( $tag ); ?></span><?php endif; ?>
	</a>
	<div class="card__body">
		<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php echo mia_price_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<div class="card__actions">
			<a class="btn btn--dark btn--sm" href="<?php the_permalink(); ?>">Ver detalle</a>
			<a class="btn btn--wa btn--sm" href="<?php echo esc_url( mia_product_whatsapp() ); ?>" target="_blank" rel="noopener">Pedir</a>
		</div>
	</div>
</article>
