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
define( 'DB_NAME', 'wordpress1' );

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
define( 'AUTH_KEY',         '~q)-s2:Cpd+_9>/vdVU&A$m1$pFBN#jtV4+!UgVUDJY&bORB?m|ri3S0OMVUJ#O`' );
define( 'SECURE_AUTH_KEY',  '8;)T$f&iB=:|0RxHv~i;O`sw!sigCuhK;{~2zP!+)y!cZ4s5p^QiisX%B*A#@e~v' );
define( 'LOGGED_IN_KEY',    'Ghh+yi}}_TSTTg7m&-F~Q&&|<$T)H&2k ^b~[Q2;J)E5#iAt D>s/E}}Y&qlgZ[x' );
define( 'NONCE_KEY',        ' 0}:~7H=5)K,a=$rO!4cI-cQLAZ7P# !uv3;9UJeX*5Wyc=@A=tnx}+[L/X>`tz^' );
define( 'AUTH_SALT',        'kr$LFmYtNi=,I,gjPfU&to^_peE(1512sZhcJ.kRy1!zS9RL]**K{4UUkJ`W^YP2' );
define( 'SECURE_AUTH_SALT', 'qf9AaeE)?:Z^h,2kjCBTan;p]P/$B>aSW$q dSDn}-s~__x`K&j@esC&0mYn$Y6A' );
define( 'LOGGED_IN_SALT',   'gH/DHGCA+zQCm;G=>f4%IC_KSxE;{`.8 L(tDBp.Z=owb]V_:bUPu{G*U} %m8{u' );
define( 'NONCE_SALT',       'P&RSZhD;*pQT1UI;XP9iF%,d7eOD x hH|n&<~O1#A:AKu*Om:+exd;Ei{,v|w/5' );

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
