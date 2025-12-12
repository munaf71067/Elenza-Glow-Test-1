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
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
}
// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'elenzaglow' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'vrmJkgfoGiLQ8ztNi4BS0xZ23rLTFV6B' );

/** Database hostname */
define( 'DB_HOST', '49btz4.stackhero-network.com:8079' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

define( 'MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL );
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
define( 'AUTH_KEY',         'S0#G5 D!D^m]z5_x=<X&}gxQ)@jb<RrqLQ^;xUuRI=|,{S}=-k`avP[#=6nf>N;9' );
define( 'SECURE_AUTH_KEY',  '{/}NB=nIy46SM`UeUMBk~t-^2^NAaMx,|p[wdk0c7d5~.iF4R9mH)`XqNu%tKmGu' );
define( 'LOGGED_IN_KEY',    'A>xTJyF@}Ud$+`xXue5xSav;nsPCq1 Rx5gRpCn3?bP92M&:v1N{4Dgd&cvT4GN[' );
define( 'NONCE_KEY',        'Oi4yGbQ*6He61aX})V(>P`[,F`]4Pg`2)O:8x??H!!6yi_;<D7DYKd[Sq).rGG97' );
define( 'AUTH_SALT',        '1a =9:w{V7aYz25OpkD;zhU}_>veHx6[3(R#$pfLyf^~T8X7d1*vB)gak6<,dva;' );
define( 'SECURE_AUTH_SALT', 'B-)Ov-<#e5RfY-{+Iv0Cbg+@RJIuT)!&adq[V%K>>.k>vvJwMtk(H6s;(_L_(*Dq' );
define( 'LOGGED_IN_SALT',   'C(iPe]6m51T`.LT?r(^<RYrP`{0}8BHRnbIlcr;///,wqh.f}T(EHtAD6SX.9R6J' );
define( 'NONCE_SALT',       '5l;sd?poYdf[]%{;lCnZk<Z/-Llj }PnD~)S5t$?wp3jYF1iem:KJ3/L<rZUYxgU' );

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
