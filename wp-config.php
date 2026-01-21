<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'YXVpJ;77qqfb{{Fyq2S{})Mr3xuFL]Lyh<X:KP4&6:#(9fYYR7XD9.=_+aZ]+Vbm' );
define( 'SECURE_AUTH_KEY',   '`X <d>OLd$^IO=2j2]XQt5RUL*$4O[jxs_AGuxGm)l^>?ylPyD;98n9=vitC1{>;' );
define( 'LOGGED_IN_KEY',     'BWM^]gG94Q i+UgKlX@2f8yI/r+Yr+}&AUvO}UkZsdbU#&.@)KGk3,<8!U/xwK4m' );
define( 'NONCE_KEY',         'w}fmKDV03q&vM%TOM[rKYPU JL8`3$6OF:R#*Jr0t =J3Xv#vW^2z~i[Z8TjpuIS' );
define( 'AUTH_SALT',         '*1(pG]{!vN][A!x*7LOXzWV0C#SV_v`L_N%R#rc0rroXj}<?M4,kg<PL=(Jet$n,' );
define( 'SECURE_AUTH_SALT',  'Q]1QN3?tfKrqfNr#7&>dSYzKoMhH7h;Ip6HDc,+%qp:7(ekHe2pVWK9,|?_4<; 8' );
define( 'LOGGED_IN_SALT',    'M<riSP#8!Ca>$OV*$KGH>D,i)[Md1 mv#^2+za<x:4z&do=N3a$}T>:`,-WJya*k' );
define( 'NONCE_SALT',        's&o.]6chWjeOfP?a_DslA}+:`r85i>Tmi$n<VERfP21.dHJR4OHx;B#1V<+1>RAk' );
define( 'WP_CACHE_KEY_SALT', ',&D2DoS?]6)6<I6rrra?O.s[p?6Zannc(V$F@I(J*d7=JsISYJQyuMWIr5 !0a+1' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
