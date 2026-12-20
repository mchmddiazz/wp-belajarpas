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

define('WP_MEMORY_LIMIT', '128M');
define('FS_METHOD', 'direct');

define( 'DB_NAME', 'wp_belajarpas' );

/** Database username */
define( 'DB_USER', 'flowyourcode' );

/** Database password */
define( 'DB_PASSWORD', 'Lombok@36' );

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
define( 'AUTH_KEY',         'FBrrhF:/<l`[,D,#0%s~*,u{_s%FKG~a3/Nq,ocRK=LRCoyH2f0{<fyt]X1K[rtF' );
define( 'SECURE_AUTH_KEY',  'au<F8L^*:N;>A~(4%6)i_cvMI*UJbe^0kl[R@4B~#C(cB6l8nQ-c5^3$)UMaWijf' );
define( 'LOGGED_IN_KEY',    '32^}c3E<n]aQ_(s SAn0X>$0$`A2*;pTykZM^hAD<BW@fgHY|i<>g)c~O?*-uEAQ' );
define( 'NONCE_KEY',        'p29},2Hn#J/WfOQ=Py1*#GvtUxH!8g(m[,l  [<H`H,LTA<^TH%$P-PREI(4:sKD' );
define( 'AUTH_SALT',        '!H`J 0Jwcki[Cid<*X?Z{tgos%)mZo_~^|}-cIXdU(0U0op?F#:%M&>A;:M:GB(J' );
define( 'SECURE_AUTH_SALT', 'i-n^u]G_]t-c2#X<&<zcv9eTgXT1^!nK$@*u88NsIM.Ni=7HlWE,?-o5f@zSYZik' );
define( 'LOGGED_IN_SALT',   '|%ADMpL>WAc0wjx([i_!S6sl4wGy[_lU(b[(]9{3*`P2mV#_{*~U{Ox|E0[h++LT' );
define( 'NONCE_SALT',       'ebVPK&oqqJ;w7vEBEB<$rp5n&p;f<U}{|QpeUjR__oa_*CjT*vdJG;Jk6<&>(202' );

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



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
