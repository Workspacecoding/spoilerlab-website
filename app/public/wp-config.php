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
define( 'AUTH_KEY',          'Cd#ga-~U!IK@Dhqc>ksVgSLbGl*qz+{jffv`8 L2A}Bh$Z`n7 o762^0H-esGGw]' );
define( 'SECURE_AUTH_KEY',   'f/RG18GXyrpM_$j^yv5rV=~nk}Y9sUX*m^V_Tg,=`Ce+]FD- aj$o%N*poSMd{n~' );
define( 'LOGGED_IN_KEY',     'cp&,+%sm8{dkH_{a?2z9]1|JS ]ds{(ncGilMXGV}(g)?4c*%|C(eLD%:9`,U^7_' );
define( 'NONCE_KEY',         'l3&^UTai^n)OP,+3xZxBQrB_i^[W?GkobQwrQO!kj e[supneXu&H vnwr?Ql)9e' );
define( 'AUTH_SALT',         '4D8R &0RTd:8=FU-`OrPBy/$Fcg 4S%UA2>U9?5J|Q^l^nnWBrGCCGl2?]oaB4C]' );
define( 'SECURE_AUTH_SALT',  's*&wM+d_}%s6i5b!S5|wI?w-kG*Dj6?BZSCzm:J:*DJoTh?dnoztSi@d7q]qz9u{' );
define( 'LOGGED_IN_SALT',    'N4Bb7+[o)?SI[V1F7ZgXuo@8$6?#m]Z/z}c!#/#XIw@eprV;vW7QFC}<!N5g=Z=-' );
define( 'NONCE_SALT',        '}a)@0y,vIPcHYMC]VS2?_Afaujk S<=lsuOo_-?n>vO>Usmoe)WvTE;4OTs$ap i' );
define( 'WP_CACHE_KEY_SALT', '<,}HKf<4XQ9k`]oz;tD .8QW4NlSLO/MQebGvex=%s[DUPI)A@s6qCa,y]GMY#!i' );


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
