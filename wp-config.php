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
define('WP_CACHE', true);
define( 'WPCACHEHOME', 'C:\xampp\htdocs\advokat\wp-content\plugins\wp-super-cache/' );
define( 'DB_NAME', 'advokat' );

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
define( 'AUTH_KEY',         'Z2|@7#xBa8zw.P!.HxD44f_.Y]clVw=QD80>oj*Pm( L{Y(L$<V,0=tA-c2v0F+W' );
define( 'SECURE_AUTH_KEY',  '6`%yxL@s1Qw]QLkCQ@Dztj8FlJ,<7L^W;d#g}+tO9,Rz`HL~q(/KttW+)JfZ`^<o' );
define( 'LOGGED_IN_KEY',    ':4p}T/HoH.+1{aAwT!AF-:q[ADb]rGZLKBz-Bl&xw<PB5,vzp!&G[sN17u%?j_iS' );
define( 'NONCE_KEY',        'c}}E=i{k:/;)!_6D~J|B@+p.,xP_,)$}H%as[jr$C6iBBe1=SO<Yw#1(7z`L*3+^' );
define( 'AUTH_SALT',        '_ycK!Hc>)kmpZg&<^QP@<c0~| =&RX/ti_Gv!s9X91A}tT&ZE`}Gezk?r|wd[T,j' );
define( 'SECURE_AUTH_SALT', '}V7GOZhY&]SzCY6XrVc7^I.lni04(C-dPteGcuI=51B.E@%GU,)7)EW,BU[G#z]0' );
define( 'LOGGED_IN_SALT',   '[sC,|P2oMydYXLHn-n!k@b_/F^UD^*u_2}]chdh:M5oZ|H:x;@d)l?F,[sA3z3]f' );
define( 'NONCE_SALT',       'SL-3De]udoiSw#XUCAHz(UW(Z6HOa*?yF9zY~<T NuB/3hn-=ZiJne<V)~BH?m@r' );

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
