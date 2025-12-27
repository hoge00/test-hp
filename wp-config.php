<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          ' 0!L$C1!4<%Ix^9kv dVfq.fE;6658-HMe(h7Pnq5F|GQ5Q,9w=-94Sw&_r@M&ZT' );
define( 'SECURE_AUTH_KEY',   '^87n|ikuMJ8HsjJcJomSp@KGVY.Y7,900U?h6iX=tW#WZdBDkcUJ}I)RVx0T;1])' );
define( 'LOGGED_IN_KEY',     'G4kqqIHjz]G rvF|v/0L5LRcqa0}, N=Nhn])Vvi/TJxfuC|6g+oQ#zJ]yq<Naz^' );
define( 'NONCE_KEY',         '&~9A_Ah|`=IMr#>QaQ`6^U]p{7;lC*fx8ByS@xx<W:}l11u~-4v20mGD^CB`H#`J' );
define( 'AUTH_SALT',         'c^!-!q%<aVdYXH=xvF+F/adte8a{O:YGb,KZ^}!]G2k9w?M8Y/ 0C0JU_cYH5{r ' );
define( 'SECURE_AUTH_SALT',  '%iMzPp-_qtif8UY8.mWiYs~@e!SE<leV+Q,6ec>0g)! E{~P0:i<n&`.&eL1N)_$' );
define( 'LOGGED_IN_SALT',    '=,{P92B&8c8QyT&VW&j+f{?V8^=-m`r/pqF^{EEU:%%Mf^!-d%S%$;cW9O{/H0cX' );
define( 'NONCE_SALT',        'EMsCKIU-qU49[ 1_*t:yy|ws`gVd+yC741IW_}GSBBe?]^o|in-h,A+eS/_5iP_W' );
define( 'WP_CACHE_KEY_SALT', '7GF{Pm|sGZ7ypO8R(]O&o]d`0/(T<=M@t>JoI9vm?3_[7R9bdZ#B)E5.pf`]/2M[' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
