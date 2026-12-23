<?php
/**
 * Inbox AI: the former separate plugin "RAR Inbox AI Assist", now a built-in module.
 * Loaded and booted by RarStudio\Inbox. Tables, options, capabilities and the REST
 * namespace rar-iaa/v1 are unchanged, so the Chrome extension keeps working.
 *
 * @package RarIaa
 */

defined( 'ABSPATH' ) || exit;

define( 'RAR_IAA_VERSION', '1.0.0' );
define( 'RAR_IAA_SCHEMA_VERSION', 3 );
define( 'RAR_IAA_FILE', __FILE__ );
define( 'RAR_IAA_DIR', __DIR__ );
define( 'RAR_IAA_MIN_CLIENT', '0.1.0' );

spl_autoload_register(
	static function ( $class ) {
		if ( 0 !== strpos( $class, 'RarIaa\\' ) ) {
			return;
		}
		$parts = explode( '\\', substr( $class, 7 ) );
		$name  = array_pop( $parts );
		$file  = 'class-' . strtolower( preg_replace( '/(?<!^)[A-Z]/', '-$0', $name ) ) . '.php';
		$dir   = $parts ? strtolower( implode( '/', $parts ) ) . '/' : '';
		$path  = RAR_IAA_DIR . '/includes/' . $dir . $file;
		if ( ! is_readable( $path ) ) {
			$path = RAR_IAA_DIR . '/includes/' . $dir . 'interface-' . substr( $file, 6 );
		}
		if ( is_readable( $path ) ) {
			require_once $path;
		}
	}
);
