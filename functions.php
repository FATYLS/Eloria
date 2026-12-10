<?php
/**
 * Eloria — fonctions du thème.
 *
 * @package Eloria
 */

defined( 'ABSPATH' ) || exit;

define( 'ELORIA_VERSION', '1.0.0' );

/**
 * Supports et styles de l'éditeur.
 */
function eloria_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/eloria.css' );
}
add_action( 'after_setup_theme', 'eloria_setup' );

/**
 * Feuille de style et script du site.
 */
function eloria_enqueue_assets() {
	wp_enqueue_style( 'eloria', get_theme_file_uri( 'assets/css/eloria.css' ), array(), ELORIA_VERSION );

	wp_enqueue_script(
		'eloria',
		get_theme_file_uri( 'assets/js/eloria.js' ),
		array(),
		ELORIA_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'eloria',
		'ELORIA',
		array(
			'shopEmail'    => eloria_shop_email(),
			'freeShipping' => (int) apply_filters( 'eloria_free_shipping_threshold', 150 ),
			'subscribeUrl' => esc_url_raw( rest_url( 'eloria/v1/subscribe' ) ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'eloria_enqueue_assets' );

/**
 * Adresse qui reçoit les demandes de commande (filtrable).
 *
 * @return string
 */
function eloria_shop_email() {
	return sanitize_email( apply_filters( 'eloria_shop_email', get_option( 'admin_email' ) ) );
}

/**
 * URL d'une image du thème.
 *
 * @param string $name Nom du fichier dans assets/images.
 * @return string
 */
function eloria_img( $name ) {
	return esc_url( get_theme_file_uri( 'assets/images/' . $name ) );
}

/**
 * Catégorie de compositions dans l'inserteur.
 */
function eloria_pattern_category() {
	register_block_pattern_category( 'eloria', array( 'label' => __( 'Eloria', 'eloria' ) ) );
}
add_action( 'init', 'eloria_pattern_category' );

/**
 * Tiroir du panier et annonces pour lecteurs d'écran, hors des zones de la page
 * pour pouvoir rendre la page inerte quand le tiroir est ouvert.
 */
function eloria_bag_drawer() {
	$email = eloria_shop_email();
	?>
	<div id="drawer-backdrop" class="drawer-backdrop"></div>
	<aside id="bag-drawer" class="bag-drawer" role="dialog" aria-modal="true" aria-labelledby="bag-title" inert>
		<div class="drawer-top">
			<h2 id="bag-title"><?php esc_html_e( 'Your bag', 'eloria' ); ?></h2>
			<button id="close-bag" class="icon-btn" type="button" aria-label="<?php esc_attr_e( 'Close shopping bag', 'eloria' ); ?>">
				<svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
			</button>
		</div>
		<div id="drawer-items" class="drawer-items"></div>
		<div class="drawer-footer" id="drawer-footer">
			<div class="drawer-total"><strong><?php esc_html_e( 'Subtotal', 'eloria' ); ?></strong><strong id="bag-total">$0</strong></div>
			<p class="drawer-shipping" id="bag-shipping"></p>
			<a id="checkout" class="eloria-btn" href="mailto:<?php echo esc_attr( $email ); ?>"><?php esc_html_e( 'Request this order', 'eloria' ); ?></a>
			<p class="drawer-note">
				<?php
				/* translators: %s: shop email address */
				printf( esc_html__( 'Your order request opens in your email app, addressed to %s. We reply within one business day to confirm sizing, wrapping and payment.', 'eloria' ), esc_html( $email ) );
				?>
			</p>
		</div>
	</aside>
	<p id="bag-status" class="screen-reader-text" role="status" aria-live="polite"></p>
	<?php
}
add_action( 'wp_footer', 'eloria_bag_drawer', 5 );

/**
 * Newsletter : inscription enregistrée dans WordPress.
 */
function eloria_register_routes() {
	register_rest_route(
		'eloria/v1',
		'/subscribe',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'args'                => array(
				'email' => array(
					'required'          => true,
					'type'              => 'string',
					'sanitize_callback' => 'sanitize_email',
					'validate_callback' => static function ( $value ) {
						return is_email( $value ) !== false;
					},
				),
			),
			'callback'            => 'eloria_subscribe',
		)
	);
}
add_action( 'rest_api_init', 'eloria_register_routes' );

/**
 * Ajoute une adresse à la liste des abonnés.
 *
 * @param WP_REST_Request $request Requête.
 * @return WP_REST_Response
 */
function eloria_subscribe( WP_REST_Request $request ) {
	$email       = strtolower( $request->get_param( 'email' ) );
	$subscribers = get_option( 'eloria_subscribers', array() );

	if ( ! isset( $subscribers[ $email ] ) ) {
		$subscribers[ $email ] = current_time( 'mysql' );
		update_option( 'eloria_subscribers', $subscribers, false );
		do_action( 'eloria_new_subscriber', $email );
	}

	return new WP_REST_Response( array( 'ok' => true ), 200 );
}

/**
 * Page d'administration : liste et export des abonnés.
 */
function eloria_admin_menu() {
	add_management_page(
		__( 'Eloria newsletter', 'eloria' ),
		__( 'Eloria newsletter', 'eloria' ),
		'manage_options',
		'eloria-newsletter',
		'eloria_render_subscribers_page'
	);
}
add_action( 'admin_menu', 'eloria_admin_menu' );

/**
 * Export CSV des abonnés.
 */
function eloria_export_subscribers() {
	if ( ! isset( $_GET['page'], $_GET['eloria_export'] ) || 'eloria-newsletter' !== $_GET['page'] ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	check_admin_referer( 'eloria_export' );

	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=eloria-subscribers.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'email', 'subscribed_at' ) );
	foreach ( get_option( 'eloria_subscribers', array() ) as $email => $date ) {
		fputcsv( $out, array( $email, $date ) );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	exit;
}
add_action( 'admin_init', 'eloria_export_subscribers' );

/**
 * Affichage de la page des abonnés.
 */
function eloria_render_subscribers_page() {
	$subscribers = get_option( 'eloria_subscribers', array() );
	$export_url  = wp_nonce_url( admin_url( 'tools.php?page=eloria-newsletter&eloria_export=1' ), 'eloria_export' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Eloria newsletter', 'eloria' ); ?></h1>
		<p>
			<?php
			/* translators: %d: number of subscribers */
			printf( esc_html( _n( '%d subscriber', '%d subscribers', count( $subscribers ), 'eloria' ) ), (int) count( $subscribers ) );
			?>
			<?php if ( $subscribers ) : ?>
				&nbsp;<a class="button" href="<?php echo esc_url( $export_url ); ?>"><?php esc_html_e( 'Export CSV', 'eloria' ); ?></a>
			<?php endif; ?>
		</p>
		<?php if ( $subscribers ) : ?>
			<table class="widefat striped" style="max-width:640px">
				<thead><tr><th><?php esc_html_e( 'Email', 'eloria' ); ?></th><th><?php esc_html_e( 'Subscribed', 'eloria' ); ?></th></tr></thead>
				<tbody>
				<?php foreach ( array_reverse( $subscribers, true ) as $email => $date ) : ?>
					<tr><td><?php echo esc_html( $email ); ?></td><td><?php echo esc_html( $date ); ?></td></tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>
	<?php
}
