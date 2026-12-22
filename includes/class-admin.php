<?php
defined( 'ABSPATH' ) || exit;

/**
 * WooCommerce → Vizbl. The page frames the same admin as the other platforms; inside the frame it
 * talks to /wp-json/vizbl-button/internal with a REST nonce. A frame, because the admin's styles and
 * WordPress's own would otherwise restyle each other.
 */
class Vizbl_Button_Admin {
	const PAGE  = 'vizbl-button';
	const FRAME = 'vizbl-button-frame';

	/** @var string the hook of the WooCommerce → Vizbl screen: its style and script load there only. */
	private static $hook = '';

	public static function menu() {
		self::$hook = (string) add_submenu_page( 'woocommerce', VIZBL_BUTTON_BRAND, VIZBL_BUTTON_BRAND, 'manage_woocommerce', self::PAGE, array( __CLASS__, 'page' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		// No parent: the framed document has an address but no menu entry. WordPress checks the capability.
		$frame = add_submenu_page( '', VIZBL_BUTTON_BRAND, VIZBL_BUTTON_BRAND, 'manage_woocommerce', self::FRAME, '__return_null' );
		add_action( 'load-' . $frame, array( __CLASS__, 'frame' ) );
	}

	/** VZ-2622: the frame fills the window below WordPress's toolbar, so the admin scrolls in one place, inside the frame. */
	public static function enqueue( $hook ) {
		if ( '' === self::$hook || $hook !== self::$hook ) {
			return;
		}
		wp_enqueue_style( 'vizbl-button-page', plugins_url( 'assets/wp-admin/page.css', VIZBL_BUTTON_FILE ), array(), VIZBL_BUTTON_VERSION );
		wp_enqueue_script( 'vizbl-button-page', plugins_url( 'assets/wp-admin/page.js', VIZBL_BUTTON_FILE ), array(), VIZBL_BUTTON_VERSION, array( 'in_footer' => true ) );
	}

	public static function page() {
		$src = add_query_arg( 'page', self::FRAME, admin_url( 'admin.php' ) );
		printf(
			'<div class="wrap vizbl-button-wrap"><iframe id="%s" src="%s" title="%s"></iframe></div>',
			esc_attr( self::FRAME ),
			esc_url( $src ),
			esc_attr( VIZBL_BUTTON_BRAND )
		);
	}

	/** The framed document: the admin bundle alone, told where the REST API is and how to sign requests. */
	public static function frame() {
		$manifest = VIZBL_BUTTON_DIR . 'assets/admin/manifest.json';
		if ( ! file_exists( $manifest ) ) {
			wp_die( esc_html__( 'The admin interface is not built. Run the plugin build.', 'vizbl' ) );
		}
		$m     = json_decode( (string) file_get_contents( $manifest ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$entry = isset( $m['index.html'] ) ? $m['index.html'] : null;
		if ( ! $entry ) {
			wp_die( esc_html__( 'The admin interface is not built. Run the plugin build.', 'vizbl' ) );
		}
		$base   = plugins_url( 'assets/admin/', VIZBL_BUTTON_FILE );
		$styles = array();
		foreach ( isset( $entry['css'] ) ? $entry['css'] : array() as $i => $css ) {
			$styles[] = 'vizbl-button-admin-' . $i;
			wp_enqueue_style( 'vizbl-button-admin-' . $i, $base . $css, array(), VIZBL_BUTTON_VERSION );
		}
		// No version in the address (the file names carry a content hash): the bundle's other files import
		// the entry by its bare name, and with "?ver=" the browser would load it as a second module and
		// start the admin twice.
		wp_enqueue_script( 'vizbl-button-admin', $base . $entry['file'], array(), null, true ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- The file name carries a content hash; see above.
		add_filter(
			'script_loader_tag',
			function ( $tag, $handle ) {
				return 'vizbl-button-admin' === $handle ? str_replace( '<script ', '<script type="module" ', $tag ) : $tag;
			},
			10,
			2
		);
		nocache_headers();
		echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
		printf( '<title>%s</title>', esc_html( VIZBL_BUTTON_BRAND ) );
		printf( '<meta name="merchant-rest-base" content="%s">', esc_url( rest_url( 'vizbl-button/internal' ) ) );
		printf( '<meta name="merchant-rest-nonce" content="%s">', esc_attr( wp_create_nonce( 'wp_rest' ) ) );
		wp_print_styles( $styles );
		echo '</head><body><div id="root"></div>';
		wp_print_scripts( array( 'vizbl-button-admin' ) );
		echo '</body></html>';
		exit;
	}
}
