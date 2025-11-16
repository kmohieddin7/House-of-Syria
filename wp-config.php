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
define( 'AUTH_KEY',          'I*-x%Fv<90QR2$i,Vg0v|VZb[#)yXlC{=])hVk7Et|Tz.KVEGe2@+FIO82-#mq`C' );
define( 'SECURE_AUTH_KEY',   ']TgupCD 6B%zfTG~$cOpcIkl3MZ)EBCI^C.}l6)5;U+m7V_?WS*^!hi^*fFFZW|K' );
define( 'LOGGED_IN_KEY',     'OPaOkS;*U#EHFT)}<9Ix)U^NghJlC&^E*l:M]0E3Kxw#esi(rik!juh,k8IFr s)' );
define( 'NONCE_KEY',         ']mqq`,o$1pX+$c+ic$pgMt+15g_&jGyV/N=5k <[NkK# 7{(3cUeOY,fxQUYPyA(' );
define( 'AUTH_SALT',         '#z(jlXnmk|<y4&L8k`^Ikb[`)RCrZs6;s][}r)6QZNAx)5Qr)Y$^,iC,TRx&&hzO' );
define( 'SECURE_AUTH_SALT',  'eTdwEsAzvL|Qb#4U5bp|)-E]U-R~li?!LFnT=r/s=qP=Ck;~xw&tB~G8^V:cTS_(' );
define( 'LOGGED_IN_SALT',    'i%7i_<HLm8<NKM(].rzoJec4mUj{Qpf4D-0j=`iy_mMiSRFGFmB$3+9M^+IGTcc@' );
define( 'NONCE_SALT',        'vTFb9yab8AS4cL}{LF9(RY$R:9k.ZD3%}jv_6E1+UpH+<e(Gk4Rfj!4wk{N*~45H' );
define( 'WP_CACHE_KEY_SALT', 'CEYcv(dLsD*0|-hgO}g|gc*g&xNeq~=~%p]/F:g89!W7{g45Z%Ph7c}%(5-iRL~0' );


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
