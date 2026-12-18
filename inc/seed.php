<?php
/**
 * Contenido inicial: ocasiones, colecciones, velas de ejemplo (sin precio) y páginas.
 * Se ejecuta una sola vez. Todo se puede editar o borrar desde el panel.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function mia_import_image( $file, $title = '' ) {
	static $cache = array();
	if ( isset( $cache[ $file ] ) ) { return $cache[ $file ]; }
	$src = get_template_directory() . '/assets/img/' . $file;
	if ( ! file_exists( $src ) ) { return 0; }
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$up = wp_upload_bits( 'mia-' . $file, null, file_get_contents( $src ) );
	if ( ! empty( $up['error'] ) ) { return 0; }
	$id = wp_insert_attachment( array(
		'post_mime_type' => 'image/jpeg',
		'post_title'     => $title ? $title : preg_replace( '/\.[^.]+$/', '', $file ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	), $up['file'] );
	if ( is_wp_error( $id ) || ! $id ) { return 0; }
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	$cache[ $file ] = (int) $id;
	return (int) $id;
}

function mia_seed() {
	if ( get_option( 'mia_seeded' ) ) { return; }
	update_option( 'mia_seeded', 1 ); // evita ejecuciones dobles

	$ocasiones = array(
		'Navidad', 'Novena de Navidad' => 'novena', 'Adviento', 'Día de las Velitas',
		'Año Nuevo', 'Semana Santa', 'Regalos', 'Decoración',
	);
	$ocasion_ids = array();
	foreach ( $ocasiones as $k => $v ) {
		$name = is_string( $k ) ? $k : $v;
		$slug = is_string( $k ) ? $v : sanitize_title( $v );
		$t = wp_insert_term( $name, 'ocasion', array( 'slug' => $slug ) );
		$ocasion_ids[ $slug ] = is_wp_error( $t ) ? ( isset( $t->error_data['term_exists'] ) ? (int) $t->error_data['term_exists'] : 0 ) : (int) $t['term_id'];
	}
	$colecciones = array( 'Frasco con corcho' => 'frasco', 'Cubo con tapa de bambú' => 'cubo', 'Copa de cristal' => 'copa', 'Cuencos de cristal' => 'cuencos' );
	$col_ids = array();
	foreach ( $colecciones as $name => $slug ) {
		$t = wp_insert_term( $name, 'envase', array( 'slug' => $slug ) );
		$col_ids[ $slug ] = is_wp_error( $t ) ? ( isset( $t->error_data['term_exists'] ) ? (int) $t->error_data['term_exists'] : 0 ) : (int) $t['term_id'];
	}

	$productos = array(
		array(
			'titulo' => 'Vela en frasco con corcho · Flor roja',
			'texto'  => "Vela de soya hecha a mano en frasco de vidrio con tapa de corcho, decorada con una flor de cera moldeada a mano.\n\nUn detalle perfecto para rezar la novena, encender en el Día de las Velitas, decorar tu hogar o regalar.",
			'ocasion' => array( 'novena', 'dia-de-las-velitas', 'decoracion' ),
			'col'    => 'frasco',
			'fotos'  => array( 'frasco-corcho.jpg' ),
		),
		array(
			'titulo' => 'Vela cubo con tapa de bambú · Rojo navideño',
			'texto'  => "Vela de soya hecha a mano en cubo de vidrio con tapa de bambú y rosas de cera verdes moldeadas a mano.\n\nSu color rojo intenso acompaña el Adviento, la novena y la mesa de Navidad.",
			'ocasion' => array( 'navidad', 'adviento', 'novena' ),
			'col'    => 'cubo',
			'fotos'  => array( 'cubo-rojo.jpg', 'cubo-rojo-navidad.jpg' ),
		),
		array(
			'titulo' => 'Vela cubo con tapa de bambú · Blanco con moño',
			'texto'  => "Vela de soya blanca hecha a mano en cubo de vidrio con tapa de bambú, con un moño rojo y rosas verdes de cera.\n\nUn detalle artesanal para regalar en Navidad.",
			'ocasion' => array( 'navidad', 'regalos' ),
			'col'    => 'cubo',
			'fotos'  => array( 'cubo-blanco-mono.jpg' ),
		),
		array(
			'titulo' => 'Vela cubo con tapa de bambú · Amarillo con rosas blancas',
			'texto'  => "Vela de soya amarilla hecha a mano en cubo de vidrio con tapa de bambú, con rosas blancas y hojas de cera moldeadas a mano.\n\nUna luz de paz y calma para Semana Santa y para decorar cualquier rincón.",
			'ocasion' => array( 'semana-santa', 'decoracion' ),
			'col'    => 'cubo',
			'fotos'  => array( 'cubo-amarillo.jpg' ),
		),
		array(
			'titulo' => 'Vela en copa de cristal con tapa · Rosa amarilla',
			'texto'  => "Vela de soya hecha a mano en copa de cristal estriado con tapa, decorada con una rosa amarilla y pequeñas rosas verdes de cera.\n\nIdeal para empezar el año con luz nueva, para el Día de las Velitas o como regalo.",
			'ocasion' => array( 'ano-nuevo', 'dia-de-las-velitas', 'regalos', 'decoracion' ),
			'col'    => 'copa',
			'fotos'  => array( 'copa-rosa-amarilla.jpg', 'copa-mesa-noche.jpg' ),
		),
		array(
			'titulo' => 'Velas en cuencos de cristal con flores de cera',
			'texto'  => "Velas de soya hechas a mano en cuencos de cristal estriado, cada una con flores y frutos de cera moldeados a mano.\n\nCada vela es única. Consulta por los colores y diseños disponibles.",
			'ocasion' => array( 'decoracion', 'regalos' ),
			'col'    => 'cuencos',
			'fotos'  => array( 'cuencos-flores.jpg' ),
		),
	);

	$dias = 0;
	foreach ( $productos as $p ) {
		$dias++;
		$post_id = wp_insert_post( array(
			'post_type'    => 'producto',
			'post_status'  => 'publish',
			'post_title'   => $p['titulo'],
			'post_content' => $p['texto'],
			'post_date'    => gmdate( 'Y-m-d H:i:s', time() - $dias * 60 ),
			'post_date_gmt' => gmdate( 'Y-m-d H:i:s', time() - $dias * 60 ),
		) );
		if ( is_wp_error( $post_id ) || ! $post_id ) { continue; }
		$terms = array();
		foreach ( $p['ocasion'] as $s ) { if ( ! empty( $ocasion_ids[ $s ] ) ) { $terms[] = $ocasion_ids[ $s ]; } }
		wp_set_object_terms( $post_id, $terms, 'ocasion' );
		if ( ! empty( $col_ids[ $p['col'] ] ) ) { wp_set_object_terms( $post_id, array( $col_ids[ $p['col'] ] ), 'envase' ); }
		$ids = array();
		foreach ( $p['fotos'] as $f ) {
			$a = mia_import_image( $f, $p['titulo'] );
			if ( $a ) { $ids[] = $a; }
		}
		if ( $ids ) {
			set_post_thumbnail( $post_id, $ids[0] );
			if ( count( $ids ) > 1 ) { update_post_meta( $post_id, '_mia_galeria', implode( ',', array_slice( $ids, 1 ) ) ); }
		}
	}

	// Páginas
	$nosotros = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Nosotros',
		'post_name'    => 'nosotros',
		'post_content' => "<p>En Mía &amp; Aromas hacemos velas artesanales de soya, a mano, en Quito, Ecuador.</p>\n<p>Cada vela se vierte y se decora una por una, con flores y hojas de cera moldeadas a mano, por eso cada pieza es única. Las pensamos para acompañar los momentos que importan: la novena, el Día de las Velitas, la Navidad, el Año Nuevo, la Semana Santa o simplemente para dar calidez a tu hogar.</p>\n<p>¿Quieres un diseño, un color o un detalle especial? Escríbenos por WhatsApp y lo conversamos.</p>",
	) );
	wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Contacto',
		'post_name'    => 'contacto',
		'post_content' => "<p>Hacemos nuestros pedidos por WhatsApp. Cuéntanos qué vela te gusta y coordinamos el pago y la entrega contigo.</p>",
	) );

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'mia_seed' );
add_action( 'admin_init', function () {
	if ( ! get_option( 'mia_seeded' ) && current_user_can( 'manage_options' ) ) { mia_seed(); }
} );
