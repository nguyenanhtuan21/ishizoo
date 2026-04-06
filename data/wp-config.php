<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'ishizoo_db' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '123123456' );

/** Database hostname */
define( 'DB_HOST', 'host.docker.internal:3306' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         ':BpQsmrN28SHLezFvs@]9IN,r/6m6/YnxYn<FVS%47 Lp-!=4/t]^gqk=Z~LDJP8' );
define( 'SECURE_AUTH_KEY',  ':YZu} &$)FvaOn=[X2Q)-QK+qO $zW_T(s4H_ovZ9W[.ilXvaaA.EY^n[?,(KP._' );
define( 'LOGGED_IN_KEY',    '+nvJfe4p}$UtGMMbB^^PGo*T;s|GvAf0Xq2b)pK>f#CeXY=e9c&N&eKCy:!mujY2' );
define( 'NONCE_KEY',        'L]nPP90:1KJLeuH? &WK>WpE{iVOT!G.>KfOzfE[e3W@kNo@y ;ps|;QNWjf@_TI' );
define( 'AUTH_SALT',        '~_zw;pF$t0UhI~V.uz&YH2}3@O,O(h9.<B!{F}M![=K|[$=CIZ5T(I$=nJ6^t}|<' );
define( 'SECURE_AUTH_SALT', '*}-8.Ga_n ^^=,%`A,m0!d28=6bw,l#jp NoZcH692Y1: Z <+3,3E.SDL6b<rl)' );
define( 'LOGGED_IN_SALT',   'cX`*drl>%_`:|Z3S1BU{%bO`h}Mn{d_J-0,r{!5,OA$oX)T2(yunn(?L+j}{0c>:' );
define( 'NONCE_SALT',       'wv401XSE}O&{ z=R>*I3+!J.Yo;W/9Gb6H.1oMe@kI*Q2zjjkrS0RKftEuCln]Xk' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */

/**
 * custom setting
 */
define('FS_METHOD', 'direct');

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
