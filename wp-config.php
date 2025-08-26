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
define( 'DB_NAME', 'dbFirst' );

/** Database username */
define( 'DB_USER', 'hari' );

/** Database password */
define( 'DB_PASSWORD', 'Pass_123@' );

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
define('AUTH_KEY',         '33?]T6j[ `!U|6fw<ZHZJ~ss!Syu7e)CE9ziB12?3+m(@J`t qQouP P(!Z|?-p?');
define('SECURE_AUTH_KEY',  'oBpOzcE*|5wbi-!(4/nP}d_<k/Xt2-9l,M77D4TI^*|L$-a+A?UAQA69&;-TF?A-');
define('LOGGED_IN_KEY',    '6NhM]z3V3)4uDl*aQ[4jW^e)[ld]),xp*%].5gEmX10I>+BUI&aU?7LImw}CRzsS');
define('NONCE_KEY',        '*r;Ya=q}UUdf?|R@GoR5EJ7b}+ZKnT)yj7}3u*&W[o0=$X/IXt6{vMnaBT5t-,Vz');
define('AUTH_SALT',        '5W-XFn*xt9b^4UXftnVTQ+::+l :$oaX[0_JY+ZP?-{wTI-+otx ovhg0:;*z_VQ');
define('SECURE_AUTH_SALT', 'x)Z}>+SRu,han2Qvrj=^XW8JX;.q-c~dW#kSattkz9LCG(V>nGZy Jh!NePkV&mv');
define('LOGGED_IN_SALT',   '^|pJ7Xx%t>uy0GQU^q8{-3d ~+P:3b_OmKF*NFwD-6HHC`[, =hnNWct*fq9x(}k');
define('NONCE_SALT',       '3Mwa3rA4oco1RX|*A@+Y+)M`3SmP;>[_dA9}[jS(*7u<:o=O_WMj.K+6--0&+Ksk');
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
