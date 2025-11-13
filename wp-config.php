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
define( 'AUTH_KEY',          ':y[WmEtu8zlWUFg:pUu(5$ Y-:K+KNslvw}+p*Agw0IjHHE(5%<[ajS:de{my^P:' );
define( 'SECURE_AUTH_KEY',   'cAoK?H7W~Q`>gyN]i~Tn4dN7FoJBJ+`%O_Kn!82O}@O}k8YK%CT`Qt@v_<mAMRsj' );
define( 'LOGGED_IN_KEY',     'xe1_RAWp?Of0mc?XfIDp}WZ!snoYyS6k9,*v0VfP,O>e!B#FC&>fcsuRwzNE+Ui~' );
define( 'NONCE_KEY',         '@I=gV:>^ehoY$&5|6QOIHbj[%iy|bK7SEc&9W2l-<qR)1D2K`cy}*5$llOIaEJTm' );
define( 'AUTH_SALT',         'Q^q4<r]MH.FGT$zvB,]0IyhF?w]*k.Ngi)G$*Ak<Rbo4Fx(2~B49yqm*0&e6rzNw' );
define( 'SECURE_AUTH_SALT',  'A2INZBeAovy[3tr,ED:Yl~=*01DB.w;Ib4v)g1>PObhof.{^#(n9Ehj1[AY--XG;' );
define( 'LOGGED_IN_SALT',    '&E8p_<1op<+;WI#cZlHg)(KEG0~+=lf5vr<o/:7:gLb`T+8p@N1a0rAZqOfqJ7ak' );
define( 'NONCE_SALT',        '^)O<G!5i#%X$IU[mu1X&gz@yAH89<Vb7TrX<zV4gLnY>nc:x2oa9XuTrk=1`91M`' );
define( 'WP_CACHE_KEY_SALT', 'v3nm7@@[(~p~sV{`({CxCI:<G,H09]z]DyRESjs1L)3I^f[cY=|g^soTPZ *G)z0' );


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
