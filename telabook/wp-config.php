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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '12345' );

/** Database hostname */
define( 'DB_HOST', 'db:3306' );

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
define( 'AUTH_KEY',          'tyIc?jS?=}xN-r=>Ws<L&v<=+Kut4v^T_R7mmeAM[Dx_iXzZRSN6%!NfzzLH]!(U' );
define( 'SECURE_AUTH_KEY',   '%+Co4M{TWxJ&hUc#N:>@Nk e@R7r.Ca~+a>%UIC`KI?28)Ui a)xYog}Q]e(IGC#' );
define( 'LOGGED_IN_KEY',     'T6H17bP4J$]1N3ky+(h&}YHJ<9H|M3?`a2BHmXonGD6vWN@o9u#TSsKv]^t!pdp%' );
define( 'NONCE_KEY',         '2QQtq@V38Dg^7R(1Lw$vd~f/JN ^[Ya6L@GRU^a6C>azv(j+6Job{v@&<t*fLtGT' );
define( 'AUTH_SALT',         '$gS`CjN0H#L0;g?N<pCug0;3AZnqFx`I>0Y,m:e`[Qpj<nHi04S0C$7smM2yB3En' );
define( 'SECURE_AUTH_SALT',  '.(P+X@|)Ap2M|H=1>(g7bJvP*Jlof/OFX ^^xfvRyf5nWEdSn9+XvFy:50i9Vqv.' );
define( 'LOGGED_IN_SALT',    '`Vtg%phA_iS=ir;*6ztWElwNj72?W<bn*$v(OR]s }~|XFE7I`]J#[|=uja/DVBO' );
define( 'NONCE_SALT',        'kgjTPq]D3L6%E Inb4>cA%#V`d^7b{YTU?2J*F68Q,V#[)N *R0cEAg&V){0]^IF' );
define( 'WP_CACHE_KEY_SALT', 'AT#~68/gO{8P_.u,ip~pGzX?xFj=EE*9)myry8g4-*Sa;nNH.tAlo`5dr)IJ7{f9' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
