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
define( 'DB_NAME', 'wpnauta' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define('FS_METHOD','direct');

define( 'WP_CACHE', true ); // Added by WP Rocket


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
define( 'AUTH_KEY',         '=hM^D2=9IdTmKa/0mRtJ)hAC|a`2mj-?OxU`HzuM]$*zE2;Oj|fejnEfSLl-T&L6' );
define( 'SECURE_AUTH_KEY',  'Y!B*u0,*QRD;aO}xB+4[ozZ&WCe>&wdg6|cUIumYF,X8T.CZ 2^G`4E$iPm_V.DG' );
define( 'LOGGED_IN_KEY',    'fmKX7pw1UA/$_iY1*g:F@]=o8j25]pZyk3q-5 vpz2w?7*(DEVsG+7zGcmibA`1`' );
define( 'NONCE_KEY',        'y**(aY,t06>p;70s&.)8_g_h^8;VAF*NI#Xg0f`<<|8o=Wllpjz_3DpOB,}k{?+I' );
define( 'AUTH_SALT',        'n*.j%-J-@QX{sA=?4.S^2Av*Cpdx#:)aq*7;`Na~{@2|3)-7]h}c<$lLVv/Ru5yN' );
define( 'SECURE_AUTH_SALT', '=<V3v]0eW!d]eIlciA,4qxd;*O$}17HW9-[CBnJK~4:<M0p:Vviqo8#yt4fn?Ky)' );
define( 'LOGGED_IN_SALT',   '1W..5uh}}tnc%Z-dd)8Px-l4[fV3){[trAYbYQs2L8g89oP`NVVnhe;v*<Z^0P?9' );
define( 'NONCE_SALT',       'Lg:Co(612G|NiM=Q;QV2ww?uy.h+5!8z .#$8sun}6MaBVK?P,*SB(Ad#<ads^&+' );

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
$table_prefix = 'wpn_';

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

