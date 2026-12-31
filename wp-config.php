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
define( 'DB_NAME', 'bit-wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',         ')w8cmwCbrmB,0K>zemOh:q?1EzH*J 0b^)fr{&;ABk?Ic=^cjPY0!Qh{|k[`>sJ,' );
define( 'SECURE_AUTH_KEY',  '_:H;Tt!t]#1-8)^PF NbG)x^X[{VOM+H&j%%TiW3bn!0H]AhH|GC_v0EC)D!:^;B' );
define( 'LOGGED_IN_KEY',    'q.n;5@^i{wxK&g?0q >4p3fl90v f+0%.PEx4gc|o97KpkOq-:L6Hcn%5$bc1bKB' );
define( 'NONCE_KEY',        'o&$QF SLHr8BO62}e9T&u/Q^<I]jUpMW >xCxJV?Ft?ISP@:!&^owzemc7<vt4>9' );
define( 'AUTH_SALT',        'n+ilZ&v|HioBLZ){-o+]E^Uu+PI,J=H~gjOEh6Cn]zv ;LqV?RzQ$%+KKN`b_b&Y' );
define( 'SECURE_AUTH_SALT', 'k|$v[?b]V*{Szk|SZZa7jZ f1GcIRR^#UijR?6Si3(vlj4wl5Z64gf{y^#=azSCP' );
define( 'LOGGED_IN_SALT',   '#B+g1CcXV{olfS+a4}*C71Q6h{rN Vv}.szW@bP)Z]j_WVFUp{}Q2cK{vUH%ETtG' );
define( 'NONCE_SALT',       ';RzqDBR`HoEUn08FMgo3Y3NZjtc+k|w:Zg!]~gHYF93,Eh^JNvGE[dlQY%kg/ZIv' );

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
$table_prefix = 'bw_';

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



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
