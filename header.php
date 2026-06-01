<?php
/**
 * Alma Buena — functions.php
 *
 * Inicialización del tema WordPress para el catálogo
 * scroll-snap de Alma Buena Indumentaria.
 *
 * @package    AlmaBuena
 * @version    1.0.0
 */

defined( 'ABSPATH' ) || exit;

/* ============================================================
   1. CONSTANTES DEL TEMA
============================================================ */
define( 'ALMA_VERSION',   '1.0.0' );
define( 'ALMA_DIR',       get_template_directory() );
define( 'ALMA_URI',       get_template_directory_uri() );

/* ============================================================
   2. SOPORTE DEL TEMA (after_setup_theme)
============================================================ */
add_action( 'after_setup_theme', 'alma_setup' );
function alma_setup() {

	/* Traducciones */
	load_theme_textdomain( 'alma-buena', ALMA_DIR . '/languages' );

	/* Etiqueta <title> gestionada por WP */
	add_theme_support( 'title-tag' );

	/* Miniaturas de entradas */
	add_theme_support( 'post-thumbnails' );

	/* HTML5 */
	add_theme_support( 'html5', array(
		'search-form', 'comment-form', 'comment-list',
		'gallery', 'caption', 'style', 'script',
	) );

	/* Color del tema (meta tag para móviles) */
	add_theme_support( 'custom-background', array(
		'default-color' => '000000',
	) );

	/* Logo personalizable desde Personalizar */
	add_theme_support( 'custom-logo', array(
		'width'       => 440,
		'height'      => 100,
		'flex-width'  => true,
		'flex-height' => true,
	) );

	/* Widgets en áreas de sidebar (opcionales) */
	register_nav_menus( array(
		'primary' => __( 'Menú Principal', 'alma-buena' ),
	) );
}

/* ============================================================
   3. ENCOLAR ESTILOS Y SCRIPTS (wp_enqueue_scripts)
============================================================ */
add_action( 'wp_enqueue_scripts', 'alma_enqueue_assets' );
function alma_enqueue_assets() {

	/* Hoja de estilos principal */
	wp_enqueue_style(
		'alma-buena-style',
		get_stylesheet_uri(),   // carga style.css del tema
		array(),
		ALMA_VERSION
	);

	/* Motor de navegación scroll-snap */
	wp_enqueue_script(
		'alma-buena-script',
		ALMA_URI . '/script.js',
		array(),                // sin dependencias
		ALMA_VERSION,
		true                    // en el footer
	);
}

/* ============================================================
   4. TIPO DE CONTENIDO PERSONALIZADO: PRODUCTO
   (Pantallas del catálogo manejadas como CPT)
============================================================ */
add_action( 'init', 'alma_register_producto_cpt' );
function alma_register_producto_cpt() {

	$labels = array(
		'name'                  => __( 'Productos',           'alma-buena' ),
		'singular_name'         => __( 'Producto',            'alma-buena' ),
		'add_new'               => __( 'Agregar nuevo',       'alma-buena' ),
		'add_new_item'          => __( 'Agregar producto',    'alma-buena' ),
		'edit_item'             => __( 'Editar producto',     'alma-buena' ),
		'new_item'              => __( 'Nuevo producto',      'alma-buena' ),
		'view_item'             => __( 'Ver producto',        'alma-buena' ),
		'search_items'          => __( 'Buscar productos',    'alma-buena' ),
		'not_found'             => __( 'Sin resultados',      'alma-buena' ),
		'not_found_in_trash'    => __( 'Sin resultados en papelera', 'alma-buena' ),
		'menu_name'             => __( 'Productos',           'alma-buena' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'productos' ),
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-tag',
		'supports'           => array( 'title', 'thumbnail', 'custom-fields' ),
		'show_in_rest'       => true,   // compatible con bloque editor
	);

	register_post_type( 'alma_producto', $args );
}

/* ============================================================
   5. TAXONOMÍA: CATEGORÍA DE PRODUCTO
   (Buzos, Sweaters, Pantalones, Conjuntos, Accesorios)
============================================================ */
add_action( 'init', 'alma_register_categoria_tax' );
function alma_register_categoria_tax() {

	$labels = array(
		'name'              => __( 'Categorías',          'alma-buena' ),
		'singular_name'     => __( 'Categoría',           'alma-buena' ),
		'search_items'      => __( 'Buscar categorías',   'alma-buena' ),
		'all_items'         => __( 'Todas las categorías','alma-buena' ),
		'parent_item'       => __( 'Categoría padre',     'alma-buena' ),
		'parent_item_colon' => __( 'Categoría padre:',    'alma-buena' ),
		'edit_item'         => __( 'Editar categoría',    'alma-buena' ),
		'update_item'       => __( 'Actualizar categoría','alma-buena' ),
		'add_new_item'      => __( 'Agregar categoría',   'alma-buena' ),
		'new_item_name'     => __( 'Nueva categoría',     'alma-buena' ),
		'menu_name'         => __( 'Categorías',          'alma-buena' ),
	);

	$args = array(
		'hierarchical'      => true,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'rewrite'           => array( 'slug' => 'categoria-producto' ),
		'show_in_rest'      => true,
	);

	register_taxonomy( 'alma_categoria', array( 'alma_producto' ), $args );
}

/* ============================================================
   6. META BOXES: PRECIO Y SECCIÓN DE PANTALLA
============================================================ */
add_action( 'add_meta_boxes', 'alma_add_meta_boxes' );
function alma_add_meta_boxes() {
	add_meta_box(
		'alma_producto_datos',
		__( 'Datos del Producto', 'alma-buena' ),
		'alma_producto_datos_cb',
		'alma_producto',
		'side',
		'high'
	);
}

function alma_producto_datos_cb( $post ) {
	wp_nonce_field( 'alma_save_producto', 'alma_producto_nonce' );

	$precio  = get_post_meta( $post->ID, '_alma_precio',  true );
	$seccion = get_post_meta( $post->ID, '_alma_seccion', true );

	$secciones = array(
		'buzo1', 'buzo2', 'sweater1', 'sweater2',
		'pantalon1', 'pantalon2', 'pantalon3', 'pantalon4',
		'conjuntos1', 'conjuntos2', 'conjuntos3', 'conjuntos4',
		'accesorios1', 'accesorios2', 'accesorios3',
	);
	?>
	<p>
		<label for="alma_precio"><strong><?php esc_html_e( 'Precio (ARS)', 'alma-buena' ); ?></strong></label><br>
		<input
			type="number"
			id="alma_precio"
			name="alma_precio"
			value="<?php echo esc_attr( $precio ); ?>"
			step="100"
			min="0"
			style="width:100%"
		/>
	</p>
	<p>
		<label for="alma_seccion"><strong><?php esc_html_e( 'Sección de pantalla', 'alma-buena' ); ?></strong></label><br>
		<select id="alma_seccion" name="alma_seccion" style="width:100%">
			<option value=""><?php esc_html_e( '— Seleccioná —', 'alma-buena' ); ?></option>
			<?php foreach ( $secciones as $s ) : ?>
				<option value="<?php echo esc_attr( $s ); ?>" <?php selected( $seccion, $s ); ?>>
					<?php echo esc_html( $s ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}

add_action( 'save_post_alma_producto', 'alma_save_producto_meta' );
function alma_save_producto_meta( $post_id ) {

	if ( ! isset( $_POST['alma_producto_nonce'] ) ) return;
	if ( ! wp_verify_nonce( $_POST['alma_producto_nonce'], 'alma_save_producto' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;

	if ( isset( $_POST['alma_precio'] ) ) {
		update_post_meta( $post_id, '_alma_precio', absint( $_POST['alma_precio'] ) );
	}

	if ( isset( $_POST['alma_seccion'] ) ) {
		$allowed = array(
			'buzo1', 'buzo2', 'sweater1', 'sweater2',
			'pantalon1', 'pantalon2', 'pantalon3', 'pantalon4',
			'conjuntos1', 'conjuntos2', 'conjuntos3', 'conjuntos4',
			'accesorios1', 'accesorios2', 'accesorios3',
		);
		$val = sanitize_key( $_POST['alma_seccion'] );
		if ( in_array( $val, $allowed, true ) ) {
			update_post_meta( $post_id, '_alma_seccion', $val );
		}
	}
}

/* ============================================================
   7. REST API — ENDPOINT PRODUCTOS
   GET /wp-json/alma/v1/productos
============================================================ */
add_action( 'rest_api_init', 'alma_register_rest_routes' );
function alma_register_rest_routes() {

	register_rest_route( 'alma/v1', '/productos', array(
		'methods'             => 'GET',
		'callback'            => 'alma_rest_get_productos',
		'permission_callback' => '__return_true',
	) );
}

function alma_rest_get_productos( WP_REST_Request $request ) {

	$query = new WP_Query( array(
		'post_type'      => 'alma_producto',
		'post_status'    => 'publish',
		'posts_per_page' => 50,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	) );

	$items = array();

	foreach ( $query->posts as $post ) {
		$thumb_id  = get_post_thumbnail_id( $post->ID );
		$thumb_url = $thumb_id
			? wp_get_attachment_image_url( $thumb_id, 'full' )
			: null;

		$items[] = array(
			'id'      => $post->ID,
			'title'   => get_the_title( $post ),
			'precio'  => (int) get_post_meta( $post->ID, '_alma_precio',  true ),
			'seccion' => get_post_meta( $post->ID, '_alma_seccion', true ),
			'imagen'  => $thumb_url,
		);
	}

	return rest_ensure_response( $items );
}

/* ============================================================
   8. ELIMINAR WIDGETS Y BLOQUES INNECESARIOS EN EL ADMIN
============================================================ */
add_action( 'wp_dashboard_setup', 'alma_remove_dashboard_widgets' );
function alma_remove_dashboard_widgets() {
	remove_meta_box( 'dashboard_quick_press',  'dashboard', 'side' );
	remove_meta_box( 'dashboard_recent_drafts','dashboard', 'side' );
	remove_meta_box( 'dashboard_primary',      'dashboard', 'side' );
}

/* ============================================================
   9. SEGURIDAD: OCULTAR VERSIÓN DE WP
============================================================ */
remove_action( 'wp_head', 'wp_generator' );

add_filter( 'the_generator', '__return_empty_string' );

/* ============================================================
   10. IMÁGENES: TAMAÑOS ADICIONALES
============================================================ */
add_action( 'after_setup_theme', 'alma_add_image_sizes' );
function alma_add_image_sizes() {
	// Tamaño exacto del canvas del prototipo
	add_image_size( 'alma-producto', 440, 956, true );
	// Miniatura para listados en admin
	add_image_size( 'alma-thumb',    220, 478, true );
}

/* ============================================================
   11. FLUSH DE REWRITE RULES AL ACTIVAR EL TEMA
============================================================ */
add_action( 'after_switch_theme', 'alma_flush_rewrite_rules' );
function alma_flush_rewrite_rules() {
	alma_register_producto_cpt();
	alma_register_categoria_tax();
	flush_rewrite_rules();
}
