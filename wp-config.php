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
define( 'DB_NAME', 'faho' );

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
define( 'AUTH_KEY',         'i(110Yl}VPuDdSR p]zIu GZbR**k*BlHsgf*}IfN1R%/B+%=25Wy<DWZG5qk_F]' );
define( 'SECURE_AUTH_KEY',  '>`6OQ_=fA[U]CjRMpdgCJR>KJ,#CLS`cUVQzy>0U?vxOM|ou:OY<xT,1kMO]R^PN' );
define( 'LOGGED_IN_KEY',    '0p4#]<Iu+c@A1Zo9!y`baMWBFXA&wbQV=7jO;iCee7{ac 2:z]h8H; 2vYkSqWj0' );
define( 'NONCE_KEY',        'e8w,<5TXo&+b^yuQlAu3FN<Xc;HNKAo`A&3)Vi^G+ZDI_8]16<`M-/hV0Q7-@&3A' );
define( 'AUTH_SALT',        '`.N_!rdGXSK{LTq4705QXDR7J<vcMqdQTc,4**-wViaD{*R=}x`KZQn`s(_dtKlT' );
define( 'SECURE_AUTH_SALT', 'fh)CeDgd UE}4Fnz8Fx5Pd}0:6D=+QQl@)?bf#&I8na+G[7=Ko+F%G#tzj)|KL-;' );
define( 'LOGGED_IN_SALT',   'seAbzC<IHqvV!n]/e0dlRj5]tom3L#S0WK&3SJ&mNXejAw,0SL<~q<YuC)8<?%Hf' );
define( 'NONCE_SALT',       'WRTb2sS`r*Kl%QJ4qVb{aR9>r(V~3IC5JB5D8APm=ijMI#I5QQ}oJ/*(Jt0ADVXs' );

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
