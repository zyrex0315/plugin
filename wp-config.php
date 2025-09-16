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
define( 'DB_NAME', 'template' );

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
define( 'AUTH_KEY',         '2B$<Azw&,e80;]7i:Nimj`*Z<M*q6q 9_E1X8&H8JZ`2QqdQJ=#h}^88m$R63@r|' );
define( 'SECURE_AUTH_KEY',  '`rK|tYg+}/}-^2Z Qi-k5,Yfok?!+F{MWIM+/+$YTo3ZA;7<U{<-.!,X{RQ;y. 3' );
define( 'LOGGED_IN_KEY',    'fGIni6ID#9h:Gqmde.r9vRN^[HY%}iAzO--Gp8vl@L0fjfC.9,GFzn*uZjabfNi2' );
define( 'NONCE_KEY',        '=G6m|y{d@Zb .9=w`6rH^yEc (<PH%Hel>->~+D*61_dxIE2#hd=A{g`eB*3E}Bb' );
define( 'AUTH_SALT',        'rw&$x$e`QMr>Sr@ f:>69r}e;9<l{KbdvM<2#!`s}^<%*XR;u 3WnbWiPVPX*[Dz' );
define( 'SECURE_AUTH_SALT', 'jvi;]?PZci#Nq~mkzqTsiR:g}y/=T_H}4#s^(4Vkq&$&Wc#N|#n8=EOta9Dvw}/.' );
define( 'LOGGED_IN_SALT',   'Y91Xs@R*1Dj_+a`,aY2mUDDZ(Yb:Y0}HYz8$E+c0!cVhZ>`aVlVRPBp4${h9sN!F' );
define( 'NONCE_SALT',       '96 nZot+(}DEq>6Awg3sFuO+KhSzXvX&Ra)G{% y(^TL7~%% lL,AFz(L[#OR>7D' );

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
