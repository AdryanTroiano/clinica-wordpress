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
define( 'DB_NAME', 'clinicacarlao' );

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
define( 'AUTH_KEY',         '9eudW[hPG4ubty)7s?RR|$%FT.;%MJ0}NO+|8{X[BZ-<8u0>E-Zm=`IlUv.$-H2Q' );
define( 'SECURE_AUTH_KEY',  'Id{PL;91u7sOqtz_DtU~C0y]Za+I=|D@=,9-bIlV@.HK5[iCfVW@-P6<PObo{=MK' );
define( 'LOGGED_IN_KEY',    'eJf1iryf&ngH.o!+:Nf7_mI^ZH>[|zS;)BWEZuY/P9M>!YzUA&StEL}a%p9@|JqV' );
define( 'NONCE_KEY',        'r[JA:)De{v7a8YYA/#XF49NRh}GQ,cdcSZJ)I*XDk+A&o.1vxHSH%Fawt:+:kvwO' );
define( 'AUTH_SALT',        '0,`4B@O@^f*uZXVKr`8i?A2O=4>S*EBi+2r_hcV>#vBPL6BN!e6Am?ota1@=,,L0' );
define( 'SECURE_AUTH_SALT', 'F:[Z{sa_?+N>:G5u<n2cnXFmXvzj!r<JfLWRyHJ6i_vJCQ{Gw7m_4q/IQ%[@,H@W' );
define( 'LOGGED_IN_SALT',   'Z%-.:PYA~lB/RJT:%TxE|Y%Dv`x7Q)he1_v/l&?X~hgBzZM5-1|3#Gv!|HK:~H.b' );
define( 'NONCE_SALT',       'I^[nSI+QX:oHO^EEQ$Q]ebgQ%~<R.=?;V_]&TuKBw4xR1=wX^C1E,C`7c 8Q+m}f' );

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
