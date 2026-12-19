<?php

/**
 * Plugin Name:     Mai Notices
 * Plugin URI:      https://bizbudding.com/products/mai-notices/
 * Description:     Custom block for callout notices in your content.
 * Version:         1.3.5
 * Requires PHP:    8.1
 * Tested up to:    7.2
 *
 * Author:          BizBudding
 * Author URI:      https://bizbudding.com
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) exit;

// Must be at the top of the file.
use YahnisElsts\PluginUpdateChecker\v6\PucFactory;

if (
	is_readable( __DIR__ . '/php-guard.php' )
	&& ! ( require __DIR__ . '/php-guard.php' )(
		'8.1',
		'Mai Notices'
	)
) {
	return;
}

/**
 * Main Mai_Notices_Plugin Class.
 *
 * @since 0.1.0
 */
final class Mai_Notices_Plugin {

	/**
	 * @var   Mai_Notices_Plugin The one true Mai_Notices_Plugin
	 * @since 0.1.0
	 */
	private static $instance;

	/**
	 * Main Mai_Notices_Plugin Instance.
	 *
	 * Insures that only one instance of Mai_Notices_Plugin exists in memory at any one
	 * time. Also prevents needing to define globals all over the place.
	 *
	 * @since   0.1.0
	 * @static  var array $instance
	 * @uses    Mai_Notices_Plugin::setup_constants() Setup the constants needed.
	 * @uses    Mai_Notices_Plugin::includes() Include the required files.
	 * @uses    Mai_Notices_Plugin::hooks() Activate, deactivate, etc.
	 * @see     Mai_Notices_Plugin()
	 * @return  object | Mai_Notices_Plugin The one true Mai_Notices_Plugin
	 */
	public static function instance() {
		if ( ! isset( self::$instance ) ) {
			// Setup the setup.
			self::$instance = new Mai_Notices_Plugin;
			// Methods.
			self::$instance->setup_constants();
			self::$instance->includes();
			self::$instance->hooks();
		}
		return self::$instance;
	}

	/**
	 * Throw error on object clone.
	 *
	 * The whole idea of the singleton design pattern is that there is a single
	 * object therefore, we don't want the object to be cloned.
	 *
	 * @since   0.1.0
	 * @access  protected
	 * @return  void
	 */
	public function __clone() {
		// Cloning instances of the class is forbidden.
		_doing_it_wrong( __FUNCTION__, __( 'Cheatin&#8217; huh?', 'mai-notices' ), '1.0' );
	}

	/**
	 * Disable unserializing of the class.
	 *
	 * @since   0.1.0
	 * @access  protected
	 * @return  void
	 */
	public function __wakeup() {
		// Unserializing instances of the class is forbidden.
		_doing_it_wrong( __FUNCTION__, __( 'Cheatin&#8217; huh?', 'mai-notices' ), '1.0' );
	}

	/**
	 * Setup plugin constants.
	 *
	 * @access  private
	 * @since   0.1.0
	 * @return  void
	 */
	private function setup_constants() {
		// Plugin version.
		if ( ! defined( 'MAI_NOTICES_VERSION' ) ) {
			define( 'MAI_NOTICES_VERSION', '1.3.5' );
		}

		// Plugin Folder Path.
		if ( ! defined( 'MAI_NOTICES_PLUGIN_DIR' ) ) {
			define( 'MAI_NOTICES_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
		}

		// Plugin Folder URL.
		if ( ! defined( 'MAI_NOTICES_PLUGIN_URL' ) ) {
			define( 'MAI_NOTICES_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
		}

		// Plugin Root File.
		if ( ! defined( 'MAI_NOTICES_PLUGIN_FILE' ) ) {
			define( 'MAI_NOTICES_PLUGIN_FILE', __FILE__ );
		}

		// Plugin Base Name
		if ( ! defined( 'MAI_NOTICES_BASENAME' ) ) {
			define( 'MAI_NOTICES_BASENAME', dirname( plugin_basename( __FILE__ ) ) );
		}
	}

	/**
	 * Include required files.
	 *
	 * @access  private
	 * @since   0.1.0
	 * @return  void
	 */
	private function includes() {
		// Include vendor libraries.
		require_once __DIR__ . '/vendor/autoload.php';
		// Includes.
		foreach ( glob( MAI_NOTICES_PLUGIN_DIR . 'includes/*.php' ) as $file ) { include $file; }
		// Classes.
		foreach ( glob( MAI_NOTICES_PLUGIN_DIR . 'classes/*.php' ) as $file ) { include $file; }
	}

	/**
	 * Run the hooks.
	 *
	 * @since 0.1.0
	 * @return void
	 */
	public function hooks() {
		add_action( 'plugins_loaded', [ $this, 'updater' ], 12 );
		add_action( 'plugins_loaded', [ $this, 'blocks' ] );
	}

	/**
	 * Setup the updater.
	 *
	 * composer require yahnis-elsts/plugin-update-checker
	 *
	 * @since 0.1.0
	 *
	 * @uses https://github.com/YahnisElsts/plugin-update-checker/
	 *
	 * @return void
	 */
	public function updater() {
		// Bail if plugin updater is not loaded.
		if ( ! class_exists( 'YahnisElsts\PluginUpdateChecker\v6\PucFactory' ) ) {
			return;
		}

		// Setup the updater.
		$updater = PucFactory::buildUpdateChecker( 'https://github.com/maithemewp/mai-notices/', __FILE__, 'mai-notices' );

		// Maybe set github api token.
		if ( defined( 'MAI_GITHUB_API_TOKEN' ) ) {
			$updater->setAuthentication( MAI_GITHUB_API_TOKEN );
		}

		// Add icons for Dashboard > Updates screen.
		if ( function_exists( 'mai_get_updater_icons' ) && $icons = mai_get_updater_icons() ) {
			$updater->addResultFilter(
				function ( $info ) use ( $icons ) {
					$info->icons = $icons;
					return $info;
				}
			);
		}
	}

	/**
	 * Load blocks.
	 *
	 * @since TBD
	 *
	 * @return void
	 */
	function blocks() {
		if ( ! class_exists( 'Mai_Engine' ) ) {
			return;
		}

		include MAI_NOTICES_PLUGIN_DIR . 'blocks/mai-notice/block.php';
	}
}

/**
 * The main function for that returns Mai_Notices_Plugin
 *
 * The main function responsible for returning the one true Mai_Notices_Plugin
 * Instance to functions everywhere.
 *
 * Use this function like you would a global variable, except without needing
 * to declare the global.
 *
 * Example: <?php $plugin = Mai_Notices_Plugin(); ?>
 *
 * @since 0.1.0
 *
 * @return object|Mai_Notices_Plugin The one true Mai_Notices_Plugin Instance.
 */
function mai_notices_plugin() {
	return Mai_Notices_Plugin::instance();
}

// Get Mai_Notices_Plugin Running.
mai_notices_plugin();
