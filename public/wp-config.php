<?php
//Begin Really Simple Security key
define('RSSSL_KEY', 'uz0nQmFvv8hGFZqahf4ZNin8IuFaLE8h7XQPkr9h5tZeqdR2xVT3YQb8FCUwPqD8');
//END Really Simple Security key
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
define('WP_CACHE', true);
define( 'WPCACHEHOME', '/home/tappti/public_html/public/wp-content/plugins/wp-super-cache/' );
define( 'DB_NAME', 'tappti_wordpress' );

/** Database username */
define( 'DB_USER', 'tappti' );

/** Database password */
define( 'DB_PASSWORD', 'AA2SOuZQ2cpD2VM' );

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
define( 'AUTH_KEY',          '.?3Rj`}3TZ;[VB+Hopz{N[2fBZ`~K5.>~<B?Ds6A|68/~/f6^pSls6HM+u&y(K]O' );
define( 'SECURE_AUTH_KEY',   'URa!QqpmrV@k>`-imU#Bx]MRq@/-j1x7fRsv(re/,8_.gBSRj=Cd9Fy*fYUaay~D' );
define( 'LOGGED_IN_KEY',     'Z6{ !GY1<9qK0PbZH>o,|RX! ~Ua?eEVa9Gn#<}pHb+pbfU+Nxjz(Qo*voXkXI|^' );
define( 'NONCE_KEY',         'I>Jr{,Cb0?ya]ZnuUtY6oz1Qml_.=;c[Yu?Hz>mnP:iE~cp(Oh rfe1(uDzjDS%X' );
define( 'AUTH_SALT',         'Ht(RxKjo7OBW3L?Ie,2D#Zu;0r0->x|M#kAY-o:YY$lb5<SRWQ_P`Lv9>l48l$_I' );
define( 'SECURE_AUTH_SALT',  'Q(5G.&i{%a/zoqICQZgz8[Vy_9WsK;1!rNoW0DuN}YNM*ViPtTl[aKVox~WJ+D_e' );
define( 'LOGGED_IN_SALT',    '|[w5*`hxM<C!/zqzgs;iH0&sqb*b_gt7h5RU^V!WLuJ)S2fEZ#W(](hNn7F#r]5C' );
define( 'NONCE_SALT',        '[x^ix3h@PuMDLe2V;?&k(uv7zfm>i2k]xG,<[xkOW=_.jV9B@h=<Yx@lI2aCBIc5' );
define( 'WP_CACHE_KEY_SALT', '*3fX8Xj[Ph7Saz4E/3.T[?EN]D[d1I2,0y|Ny`;|#hx%S:pAdcY`)Z*AhCc17x!D' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'tap_';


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
