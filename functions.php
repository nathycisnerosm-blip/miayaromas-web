<?php
/**
 * Mía & Aromas — tema de catálogo de velas artesanales (Quito, Ecuador).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'MIA_VERSION', '1.0.0' );

/* ------------------------------------------------------------------ *
 * Ajustes del negocio (editables en Ajustes > Mía & Aromas)
 * ------------------------------------------------------------------ */
function mia_defaults() {
	return array(
		'whatsapp'  => '593982309927',
		'email'     => 'Miayaromas@gmail.com',
		'instagram' => 'miayaromas',
		'ciudad'    => 'Quito, Ecuador',
		'aviso'     => 'Velas de soya hechas a mano · Quito, Ecuador',
	);
}
function mia_opt( $key ) {
	$d = mia_defaults();
	$v = get_option( 'mia_' . $key, '' );
	return ( '' === $v || false === $v ) ? ( isset( $d[ $key ] ) ? $d[ $key ] : '' ) : $v;
}
function mia_whatsapp_url( $text = '' ) {
	$num = preg_replace( '/\D+/', '', mia_opt( 'whatsapp' ) );
	$url = 'https://wa.me/' . $num;
	if ( $text ) { $url .= '?text=' . rawurlencode( $text ); }
	return $url;
}
function mia_whatsapp_display() {
	$num = preg_replace( '/\D+/', '', mia_opt( 'whatsapp' ) );
	if ( strpos( $num, '593' ) === 0 && strlen( $num ) === 12 ) {
		return '+593 ' . substr( $num, 3, 2 ) . ' ' . substr( $num, 5, 3 ) . ' ' . substr( $num, 8 );
	}
	return '+' . $num;
}
function mia_product_whatsapp( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$msg = sprintf( 'Hola Mía & Aromas, me interesa esta vela: %s (%s). ¿Me das más información?', get_the_title( $post_id ), get_permalink( $post_id ) );
	return mia_whatsapp_url( $msg );
}

/* ------------------------------------------------------------------ *
 * Configuración del tema
 * ------------------------------------------------------------------ */
add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'miayaromas', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );
	add_image_size( 'mia-card', 640, 800, true );
	add_image_size( 'mia-large', 1000, 1250, false );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'mia-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'mia-style', get_stylesheet_uri(), array( 'mia-fonts' ), MIA_VERSION );
	wp_enqueue_script( 'mia-main', get_template_directory_uri() . '/assets/js/main.js', array(), MIA_VERSION, true );
} );

add_action( 'wp_head', function () {
	echo '<link rel="icon" href="' . esc_url( get_theme_file_uri( 'assets/img/icono.png' ) ) . '" />' . "\n";
}, 1 );

/* ------------------------------------------------------------------ *
 * Tipo de contenido "Vela" y taxonomías
 * ------------------------------------------------------------------ */
add_action( 'init', function () {
	register_post_type( 'producto', array(
		'labels' => array(
			'name'          => 'Velas',
			'singular_name' => 'Vela',
			'add_new'       => 'Añadir vela',
			'add_new_item'  => 'Añadir nueva vela',
			'edit_item'     => 'Editar vela',
			'all_items'     => 'Todas las velas',
			'menu_name'     => 'Velas',
		),
		'public'        => true,
		'has_archive'   => 'velas',
		'rewrite'       => array( 'slug' => 'velas', 'with_front' => false ),
		'menu_icon'     => 'dashicons-star-filled',
		'menu_position' => 5,
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest'  => true,
	) );
	register_taxonomy( 'ocasion', 'producto', array(
		'labels'       => array( 'name' => 'Ocasiones', 'singular_name' => 'Ocasión', 'add_new_item' => 'Añadir ocasión', 'menu_name' => 'Ocasiones' ),
		'hierarchical' => true,
		'public'       => true,
		'rewrite'      => array( 'slug' => 'ocasion', 'with_front' => false ),
		'show_admin_column' => true,
		'show_in_rest' => true,
	) );
	register_taxonomy( 'envase', 'producto', array(
		'labels'       => array( 'name' => 'Colecciones', 'singular_name' => 'Colección', 'add_new_item' => 'Añadir colección', 'menu_name' => 'Colecciones' ),
		'hierarchical' => true,
		'public'       => true,
		'rewrite'      => array( 'slug' => 'coleccion', 'with_front' => false ),
		'show_admin_column' => true,
		'show_in_rest' => true,
	) );
} );

add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) { return; }
	if ( $q->is_post_type_archive( 'producto' ) || $q->is_tax( array( 'ocasion', 'envase' ) ) ) {
		$q->set( 'posts_per_page', 12 );
	}
} );

/* ------------------------------------------------------------------ *
 * Campos de cada vela: precio (opcional), aroma (opcional), galería
 * ------------------------------------------------------------------ */
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'mia_datos', 'Datos de la vela', 'mia_metabox_datos', 'producto', 'normal', 'high' );
	add_meta_box( 'mia_galeria', 'Fotos adicionales', 'mia_metabox_galeria', 'producto', 'side' );
} );

function mia_metabox_datos( $post ) {
	wp_nonce_field( 'mia_guardar', 'mia_nonce' );
	$precio = get_post_meta( $post->ID, '_mia_precio', true );
	$aroma  = get_post_meta( $post->ID, '_mia_aroma', true );
	$medida = get_post_meta( $post->ID, '_mia_medida', true );
	echo '<p><label><strong>Precio en USD</strong> (déjalo vacío para mostrar «Consulta el precio por WhatsApp»)<br>';
	echo '<input type="text" name="mia_precio" value="' . esc_attr( $precio ) . '" placeholder="Ej.: 12.50" style="width:200px"></label></p>';
	echo '<p><label><strong>Aroma</strong> (opcional)<br><input type="text" name="mia_aroma" value="' . esc_attr( $aroma ) . '" style="width:100%"></label></p>';
	echo '<p><label><strong>Tamaño / peso</strong> (opcional)<br><input type="text" name="mia_medida" value="' . esc_attr( $medida ) . '" style="width:100%"></label></p>';
}

function mia_metabox_galeria( $post ) {
	$ids = get_post_meta( $post->ID, '_mia_galeria', true );
	echo '<input type="hidden" id="mia_galeria_ids" name="mia_galeria" value="' . esc_attr( $ids ) . '">';
	echo '<div id="mia_galeria_prev" style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:8px">';
	foreach ( array_filter( array_map( 'absint', explode( ',', (string) $ids ) ) ) as $id ) {
		echo wp_get_attachment_image( $id, array( 70, 70 ) );
	}
	echo '</div><button type="button" class="button" id="mia_galeria_btn">Elegir fotos</button>';
	?>
	<script>
	jQuery(function($){
		var frame;
		$('#mia_galeria_btn').on('click',function(e){
			e.preventDefault();
			if(frame){frame.open();return;}
			frame=wp.media({title:'Fotos adicionales',multiple:true,library:{type:'image'},button:{text:'Usar estas fotos'}});
			frame.on('select',function(){
				var ids=[],html='';
				frame.state().get('selection').each(function(a){
					a=a.toJSON();ids.push(a.id);
					var u=(a.sizes&&a.sizes.thumbnail)?a.sizes.thumbnail.url:a.url;
					html+='<img src="'+u+'" width="70" height="70" style="object-fit:cover">';
				});
				$('#mia_galeria_ids').val(ids.join(','));$('#mia_galeria_prev').html(html);
			});
			frame.open();
		});
	});
	</script>
	<?php
}

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) { wp_enqueue_media(); }
} );

add_action( 'save_post_producto', function ( $post_id ) {
	if ( ! isset( $_POST['mia_nonce'] ) || ! wp_verify_nonce( $_POST['mia_nonce'], 'mia_guardar' ) ) { return; }
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
	$precio = isset( $_POST['mia_precio'] ) ? preg_replace( '/[^0-9.,]/', '', wp_unslash( $_POST['mia_precio'] ) ) : '';
	update_post_meta( $post_id, '_mia_precio', str_replace( ',', '.', $precio ) );
	update_post_meta( $post_id, '_mia_aroma', isset( $_POST['mia_aroma'] ) ? sanitize_text_field( wp_unslash( $_POST['mia_aroma'] ) ) : '' );
	update_post_meta( $post_id, '_mia_medida', isset( $_POST['mia_medida'] ) ? sanitize_text_field( wp_unslash( $_POST['mia_medida'] ) ) : '' );
	$ids = isset( $_POST['mia_galeria'] ) ? implode( ',', array_filter( array_map( 'absint', explode( ',', wp_unslash( $_POST['mia_galeria'] ) ) ) ) ) : '';
	update_post_meta( $post_id, '_mia_galeria', $ids );
} );

function mia_price_html( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$p = get_post_meta( $post_id, '_mia_precio', true );
	if ( '' !== $p && is_numeric( $p ) ) {
		return '<span class="mia-price">USD $' . esc_html( number_format( (float) $p, 2, '.', '' ) ) . '</span>';
	}
	return '<span class="mia-price mia-price--ask">Consulta el precio por WhatsApp</span>';
}

function mia_gallery_ids( $post_id ) {
	$ids = array();
	$thumb = get_post_thumbnail_id( $post_id );
	if ( $thumb ) { $ids[] = (int) $thumb; }
	$extra = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $post_id, '_mia_galeria', true ) ) ) );
	foreach ( $extra as $id ) { if ( ! in_array( $id, $ids, true ) ) { $ids[] = $id; } }
	return $ids;
}

/* ------------------------------------------------------------------ *
 * Ajustes en el panel
 * ------------------------------------------------------------------ */
add_action( 'admin_menu', function () {
	add_options_page( 'Mía & Aromas', 'Mía & Aromas', 'manage_options', 'mia-ajustes', 'mia_ajustes_page' );
} );
add_action( 'admin_init', function () {
	foreach ( array( 'whatsapp', 'email', 'instagram', 'ciudad', 'aviso' ) as $k ) {
		register_setting( 'mia_ajustes', 'mia_' . $k, array( 'sanitize_callback' => 'sanitize_text_field' ) );
	}
} );
function mia_ajustes_page() {
	$labels = array(
		'whatsapp'  => array( 'WhatsApp (con código de país, solo números)', 'Ej.: 593982309927' ),
		'email'     => array( 'Correo electrónico', '' ),
		'instagram' => array( 'Usuario de Instagram (sin @)', '' ),
		'ciudad'    => array( 'Ciudad y país', '' ),
		'aviso'     => array( 'Mensaje de la franja superior', '' ),
	);
	echo '<div class="wrap"><h1>Mía & Aromas</h1><form method="post" action="options.php">';
	settings_fields( 'mia_ajustes' );
	echo '<table class="form-table">';
	foreach ( $labels as $k => $l ) {
		echo '<tr><th><label for="mia_' . esc_attr( $k ) . '">' . esc_html( $l[0] ) . '</label></th><td><input class="regular-text" id="mia_' . esc_attr( $k ) . '" name="mia_' . esc_attr( $k ) . '" value="' . esc_attr( mia_opt( $k ) ) . '">';
		if ( $l[1] ) { echo '<p class="description">' . esc_html( $l[1] ) . '</p>'; }
		echo '</td></tr>';
	}
	echo '</table>';
	submit_button();
	echo '</form></div>';
}

function mia_term_url( $slug, $tax = 'ocasion' ) {
	$l = get_term_link( $slug, $tax );
	return is_wp_error( $l ) ? get_post_type_archive_link( 'producto' ) : $l;
}

/* ------------------------------------------------------------------ *
 * Imágenes por ocasión (tarjetas de la portada)
 * ------------------------------------------------------------------ */
function mia_tile_image( $slug ) {
	$map = array(
		'navidad'        => 'cubo-rojo-navidad.jpg',
		'novena'         => 'frasco-corcho.jpg',
		'adviento'       => 'cubo-rojo.jpg',
		'ano-nuevo'      => 'copa-rosa-amarilla.jpg',
		'semana-santa'   => 'cubo-amarillo.jpg',
		'regalos'        => 'cubo-blanco-mono.jpg',
		'decoracion'     => 'copa-mesa-noche.jpg',
		'dia-de-las-velitas' => 'cuencos-flores.jpg',
	);
	$f = isset( $map[ $slug ] ) ? $map[ $slug ] : 'frasco-ambar.jpg';
	return get_theme_file_uri( 'assets/img/' . $f );
}

/* ------------------------------------------------------------------ *
 * Contenido inicial (se crea una sola vez al activar el tema)
 * ------------------------------------------------------------------ */
require_once get_template_directory() . '/inc/seed.php';
