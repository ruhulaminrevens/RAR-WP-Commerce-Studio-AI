<?php
/**
 * Inbox AI module: loading, and hand-over from the former separate plugin
 * "RAR Inbox AI Assist".
 *
 * While the separate plugin is active it keeps running and the module stays off,
 * so the two never load together.
 *
 * @package RarStudio
 */

namespace RarStudio;

defined( 'ABSPATH' ) || exit;

/**
 * Inbox AI module.
 */
final class Inbox {

	const OLD_PLUGIN = 'rar-inbox-ai-assist/rar-inbox-ai-assist.php';

	/**
	 * Load the module's classes unless the separate plugin already did.
	 *
	 * @return bool True when the built-in module is the one loaded.
	 */
	public static function load() {
		if ( ! defined( 'RAR_IAA_VERSION' ) ) {
			require_once RAR_STUDIO_DIR . 'inbox/module.php';
		}
		return ! self::old_plugin_active();
	}

	/**
	 * Start the module (on plugins_loaded).
	 *
	 * @return void
	 */
	public static function boot() {
		if ( ! self::load() ) {
			add_action( 'admin_notices', array( __CLASS__, 'notice' ) );
			return;
		}
		\RarIaa\Plugin::boot();
		add_action( 'admin_init', array( __CLASS__, 'ensure_setup' ) );
	}

	/**
	 * True when the separate plugin was loaded in this request.
	 *
	 * @return bool
	 */
	public static function old_plugin_active() {
		return defined( 'RAR_IAA_FILE' ) && RAR_STUDIO_DIR . 'inbox/module.php' !== RAR_IAA_FILE;
	}

	/**
	 * Tables, role permissions and the daily clean-up. Deactivating the separate
	 * plugin removes its schedule, so a missing schedule means: set up now.
	 *
	 * @return void
	 */
	public static function ensure_setup() {
		if ( ! wp_next_scheduled( 'rar_iaa_daily_maintenance' ) ) {
			\RarIaa\Installer::activate();
		}
	}

	/**
	 * Plugin activation.
	 *
	 * @return void
	 */
	public static function activate() {
		if ( self::load() ) {
			\RarIaa\Installer::activate();
		}
	}

	/**
	 * Plugin deactivation. The separate plugin, when active, keeps its own schedule.
	 *
	 * @return void
	 */
	public static function deactivate() {
		if ( self::load() ) {
			\RarIaa\Installer::deactivate();
		}
	}

	/**
	 * Can the current user open Inbox AI?
	 *
	 * @return bool
	 */
	public static function can_use() {
		return current_user_can( 'rar_iaa_use' );
	}

	/**
	 * Ask an administrator to switch the separate plugin off.
	 *
	 * @return void
	 */
	public static function notice() {
		if ( ! current_user_can( 'deactivate_plugins' ) ) {
			return;
		}
		$plugin = plugin_basename( RAR_IAA_FILE );
		$url    = wp_nonce_url( admin_url( 'plugins.php?action=deactivate&plugin=' . rawurlencode( $plugin ) ), 'deactivate-plugin_' . $plugin );
		echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'RAR Commerce AI', 'rar-wp-commerce-studio-ai' ) . '</strong> '
			. esc_html__( 'now includes Inbox AI. Deactivate the old separate plugin; your answers, prices, tokens and the Chrome extension stay as they are.', 'rar-wp-commerce-studio-ai' )
			. '</p><p><a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Deactivate old plugin', 'rar-wp-commerce-studio-ai' ) . '</a></p></div>';
	}
}
