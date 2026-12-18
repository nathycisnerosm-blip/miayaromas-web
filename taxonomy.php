<?php
/** Catálogo (todas las velas, por ocasión o por colección) */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$actual = get_queried_object();
$is_tax = is_tax( array( 'ocasion', 'envase' ) );
$titulo = $is_tax ? single_term_title( '', false ) : 'Velas';
$ocasiones = get_terms( array( 'taxonomy' => 'ocasion', 'hide_empty' => true, 'orderby' => 'term_id' ) );
$colecciones = get_terms( array( 'taxonomy' => 'envase', 'hide_empty' => true, 'orderby' => 'term_id' ) );
$base = get_post_type_archive_link( 'producto' );
?>
<section class="page-banner">
	<div class="wrap">
		<h1><?php echo esc_html( $titulo ); ?></h1>
		<nav class="crumbs" aria-label="Migas de pan">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a> <span>›</span>
			<?php if ( $is_tax ) : ?><a href="<?php echo esc_url( $base ); ?>">Velas</a> <span>›</span> <?php echo esc_html( $titulo ); ?>
			<?php else : ?>Velas<?php endif; ?>
		</nav>
	</div>
</section>

<section class="section">
	<div class="wrap shop">
		<aside class="filters" id="colecciones" aria-label="Filtros">
			<details open>
				<summary>Por ocasión</summary>
				<ul>
					<li><a href="<?php echo esc_url( $base ); ?>"<?php echo ! $is_tax ? ' class="is-active"' : ''; ?>>Todas</a></li>
					<?php if ( ! is_wp_error( $ocasiones ) ) : foreach ( $ocasiones as $t ) : ?>
					<li><a href="<?php echo esc_url( get_term_link( $t ) ); ?>"<?php echo ( $is_tax && $actual->term_id === $t->term_id ) ? ' class="is-active"' : ''; ?>><?php echo esc_html( $t->name ); ?> <small>(<?php echo (int) $t->count; ?>)</small></a></li>
					<?php endforeach; endif; ?>
				</ul>
			</details>
			<?php if ( ! is_wp_error( $colecciones ) && $colecciones ) : ?>
			<details open>
				<summary>Por colección</summary>
				<ul>
					<?php foreach ( $colecciones as $t ) : ?>
					<li><a href="<?php echo esc_url( get_term_link( $t ) ); ?>"<?php echo ( $is_tax && $actual->term_id === $t->term_id ) ? ' class="is-active"' : ''; ?>><?php echo esc_html( $t->name ); ?> <small>(<?php echo (int) $t->count; ?>)</small></a></li>
					<?php endforeach; ?>
				</ul>
			</details>
			<?php endif; ?>
			<div class="filters__help">
				<p><strong>¿No encuentras lo que buscas?</strong></p>
				<p>Hacemos diseños y colores a pedido.</p>
				<a class="btn btn--wa btn--sm" href="<?php echo esc_url( mia_whatsapp_url( 'Hola Mía & Aromas, quisiera consultar por una vela a pedido.' ) ); ?>" target="_blank" rel="noopener">Escríbenos</a>
			</div>
		</aside>

		<div class="shop__main">
			<?php if ( $is_tax && term_description() ) : ?><div class="term-desc"><?php echo wp_kses_post( term_description() ); ?></div><?php endif; ?>
			<p class="shop__count"><?php
				global $wp_query;
				$n = (int) $wp_query->found_posts;
				echo esc_html( $n . ( 1 === $n ? ' vela' : ' velas' ) );
			?></p>
			<?php if ( have_posts() ) : ?>
			<div class="grid grid--shop">
				<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/card' ); endwhile; ?>
			</div>
			<?php
			the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '‹', 'next_text' => '›' ) );
			else : ?>
			<p>No encontramos velas en esta sección todavía. <a href="<?php echo esc_url( $base ); ?>">Ver todas</a></p>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>
