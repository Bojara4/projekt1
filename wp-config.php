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
define( 'DB_NAME', 'CR' );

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
define( 'AUTH_KEY',         'pDjbaq*</^O)|=4@JzvH/)1vw.rnvn-}o=|4{n!3 Xi&A=0+)^WxML}L)@VJ,R+{' );
define( 'SECURE_AUTH_KEY',  '$QoBU.=xO9,/SsL+;4;mr18<!M7X-g6~7MPIB+X;BL~2=.J,OVYgdodmy2x:w|@7' );
define( 'LOGGED_IN_KEY',    '%#;nFia|oiWzmp^lFb(XnZ1.9fYHfUZV#4?xMl`,]kEFo$xWOWwf)cdJ;}?Sfcli' );
define( 'NONCE_KEY',        't;f9j;Ci3+DsTY%WQJ:LoXu3IVBPzo8 _CahX#wgpKb+UPV*lZ.s08LjE[qpQ<X/' );
define( 'AUTH_SALT',        ')ufYZD3IMkM;b}%@QaBr`Bcvtp$-r~NTVUkOirrK?B{w_A10% &6rC:c0c2l`:uB' );
define( 'SECURE_AUTH_SALT', 'zdN7)k[NKmTg<WmR0h{zw~#O<K|cUA4!Nj!2%STZg`J!h$]m(iGCj&9VI@giXyc3' );
define( 'LOGGED_IN_SALT',   'yMqp02WfCdG g3,(OK@<aDpV$o*R+w0uN2x&?5[lj}Ks<#vQ4Y!DKhB0<rDjI-0E' );
define( 'NONCE_SALT',       'qa#!X:rihChTDO>jK=~JH5=#_dVbN%]9 a3EVM6<c*f-]peNQ@B*6QJtcAB8i+m ' );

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
