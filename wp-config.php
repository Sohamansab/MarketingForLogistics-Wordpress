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
define( 'DB_NAME', 'wordpress-7' );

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
define( 'AUTH_KEY',         '_>{>pp:*U%vieeP@Igw-$NR$k(s,H~+.:`Kv-#mB^K^|!,hP?I,jM/(YYGIYo+{t' );
define( 'SECURE_AUTH_KEY',  '.<50Q|0>D>3%wT +,=&gW`(YIs2+JwWg9dK2c2Q4;UA9@{IfKMe*/oR=Y;l]`3tu' );
define( 'LOGGED_IN_KEY',    '.jkFoG(j_-]nosn5[A]g$55,/1B1-b3|N*&;o8UZId3MR*,Tx3A*f(^(@A;5k[2*' );
define( 'NONCE_KEY',        'Ck*eOgE4$c$c{l.4cUuND{O.Y[G+F]f_1)6f?kQVC/rcw=:WaF_@4?.mIX@ljkd]' );
define( 'AUTH_SALT',        'su+CJ8Z$`Y^;d1pvG<@$WrV-X+.~e]8R+RS(JR6|:aCAy`HhXj-`CKol7s1QKEn!' );
define( 'SECURE_AUTH_SALT', '][+|$^-g%H+@{<f.my50^eL%(peLJGM4nFwUI,+FNz.r}6yX()+Ed. }O8)qJj0[' );
define( 'LOGGED_IN_SALT',   ')Selx8I^GHin}ZP#u.r-,1sUfWPbzjxkw3,[_$8Iu0f0bUCuE]P%2o@+s_lLw#(p' );
define( 'NONCE_SALT',       'gI,lQ&*ED#vM7<a2! @%i*RQpw-UjkT`#k<4k[y859`?^ZO-BMkiU>{NoY @gPze' );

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


define('WP_MEMORY_LIMIT', '1024M');
define('WP_MAX_MEMORY_LIMIT', '512M');
 
 
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
