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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'wordpress' );

/** Database password */
define( 'DB_PASSWORD', 'wordpress' );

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
define( 'AUTH_KEY',         'o[72K#8u=yDfU#8Bh69Cr1}D~62H[z<EKJvTlBaV;3l{i?Q3{LVp}p%k[-OLtnOk' );
define( 'SECURE_AUTH_KEY',  '{Elk mT y%e?NjXMedWV2f#[=x6-o37[:B-pJ|2h;}b*bcp52COoYLWG7OOOPl`=' );
define( 'LOGGED_IN_KEY',    ',Deh_@$}ESNLH(J0;7)#;();TZx~4ZC-iu8+PpL>j#?{$5<+RW{*t9>!qi<4<soU' );
define( 'NONCE_KEY',        'tRB92;6RQMN<m`/fHC%m55,&4om8bJ?OaNvhE<Q)Mt2G42CxNUAQ)LIRor}l2-+p' );
define( 'AUTH_SALT',        '%nrdy{uF>Np>bh6a}Rh>B60hK $AX[9*lwHyF|:4/uaYzSlrD4B<ISK?! x!h^2Z' );
define( 'SECURE_AUTH_SALT', '/qWVt!2j9;ZFCQ`x6O}h<T>J:=W]#bcF!_b%UiBCn3cAGH#d+d.s4kbxf gs-fa`' );
define( 'LOGGED_IN_SALT',   'L@Mn&;|!/qW[(RH.5]}I2a8mkUpLc,}SR|=N?Bu&<C#6ai#{3|sQ&J95yK}ZfO8w' );
define( 'NONCE_SALT',       'YB/}yeP,yt`-c,%N!&jqEZ(9B5$pL^?L-P,OI9{0ktfwVWR[Wu,!:DjV~6sQ~~pK' );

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
