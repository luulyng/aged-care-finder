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
define( 'AUTH_KEY',          '2@7V1?.<[j2H$6/Bs_H}{L->AvRQIphd_81]gMImj!3,D,ceqyV]7gWwrK=Bp(v5' );
define( 'SECURE_AUTH_KEY',   'kK@UeXb:~U1|F.vs|xnS22*B<tVkr80*A[u2.=!2#vRdmNb4r3y*G:.PGOOD644$' );
define( 'LOGGED_IN_KEY',     ']A@xL]_!UVBi4rfUG4DvJ*pUcB$ZuH@E^`w%iq$>tvMURMF48DKEyEJam sv){95' );
define( 'NONCE_KEY',         '#+W&*J#Ks75^qHqg/ffL3_mZ0 Du-ZR? _KPYounRKo[B On]w&dZ(-8zEt6MsxG' );
define( 'AUTH_SALT',         '(=Bte;QfYDvD0,[rIz(laN+?$f26W1*RD93YdWg?b]QiPlJJ?tFbxA{4p78[^eL}' );
define( 'SECURE_AUTH_SALT',  'gbE]($BlG^S .Re-vY{_K935Hn9HYo]9}XZ2hb[Y%[-:v)n*`KVgDc,B`!.4(*4.' );
define( 'LOGGED_IN_SALT',    '>P}M<+n:E$G+[(56`d+WvOPn.^fs16@N^N!}UU.@bG%Qd/i/r}<$gq|urgT{?qZ9' );
define( 'NONCE_SALT',        'Q7;DN6-)v78*zmbpQLrvD03,x,aXRLD;vVta=j~cPrV%^2MVMpIa-a$goC;3R=.)' );
define( 'WP_CACHE_KEY_SALT', 't9v]Lxa]U&yYT)pMahb{`Y3vrn.`zow{jq0VH}{@xY#IEAM<_Bk:gAfbFR=%8(F)' );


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
