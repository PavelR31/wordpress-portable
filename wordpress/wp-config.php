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
define( 'DB_NAME', 'wordpress' );
define('WP_ALLOW_REPAIR', true);

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '12345' );

/** Database hostname */
//define( 'DB_HOST', 'localhost' );

define( 'DB_HOST', 'db:3306' );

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
define( 'AUTH_KEY',         '*,w7<-6eK5o[qPZ<ul`~),[rk$~_,(7:j1e[K)ib#2=H;={A+({^~{K.6<WC^h~X' );
define( 'SECURE_AUTH_KEY',  'n!L@mwAq(viH{YRA,aiJ[ZY|Fwx)eX(L[b3=Ih0G>:bg6 :c3eb mVyPg:R;L<*W' );
define( 'LOGGED_IN_KEY',    'pU2x0FXjG%<v|79~@+hM@8%o=F{|{m(Nkr6lKWGA.(y$|H8{t@>P`>%{ZYv=w|4j' );
define( 'NONCE_KEY',        '0+H#O4>*moAyU e8lFd9RT6{Q$p~!DD3c=f3A{_68f|QK>h]G&;osTR:5RXNS7!H' );
define( 'AUTH_SALT',        'CYM%H,%v&sTyC^D**&H{e|?U(;@$ver=CxewA19&Pn;eQwFPLE0e%+;9;4YfTAjm' );
define( 'SECURE_AUTH_SALT', 'H8[bH^si#e)^o,o0WK,jilpld0hEZQKM1l0|)0S9e8gW+%86!yB{S o>@s`3?iCs' );
define( 'LOGGED_IN_SALT',   'VAi!r8Jlqq4 ZoFOf2T9.*-3*my~F>N7LSk<t9Z^LNjYIPt6&/moBxoOeFRd6?$V' );
define( 'NONCE_SALT',       '%.YH)ghVwss=[I;,jLnnCZX<JNOI%Y[X8:?<2ttgsnN5n9hM.pyCc=d>HhxdX/`2' );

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
