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
define( 'DB_NAME', 'ticket_management' );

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
define( 'AUTH_KEY',         'JbEd1B4vaRa++eS^(c9Cso,0 0T Bgc(EH6tQJ6t$v`z&K%DqDmqjF!6hqD|-bkY' );
define( 'SECURE_AUTH_KEY',  'y<XwBu3d&q1j=X!Bdwr!,mn(-wUP!,Jp3ilIt_=cH5 bXLKh##I#$vSrX2D Z~XF' );
define( 'LOGGED_IN_KEY',    '6S;i:#6Y0?R:PC^WI1>Jo*Ex$Ca^OQ?8<V?C:l%1=<=dX#APp(/Hwtx7_@mR}UGh' );
define( 'NONCE_KEY',        '8fNuGkEfw,zEwM W^WpE6~H+bU1jb#s4<*<E_sC#9PsOvXGVze8DI~c>R_mMw~v&' );
define( 'AUTH_SALT',        'MfKFd%$0YU1Tn_mcQCV<z&>I8j$.&G|7G%FC%Xzv4=^^FABv+6<K@p 6J5]G8Gr|' );
define( 'SECURE_AUTH_SALT', 'W|/wEyOzjWb[K)K/RBr$;I~u WO}9+(4 HL|3t,/Cx8M)If,X9rhQ0`*Q~t`gQo2' );
define( 'LOGGED_IN_SALT',   'u><?.<CpVy[&3_n?$:vj,p0]+s9u1rH!xgvqdV=PVkp<w@G@~ymzt_d3ubsxT5Np' );
define( 'NONCE_SALT',       'q _tDqYtr?~/t{5>]8Bt;;P4C|S0v5 Y6;A{ha*)1%V#MD44{_D?:|AnSs60KWRu' );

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
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_DISPLAY', true );
define( 'WP_DEBUG_LOG', true );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
