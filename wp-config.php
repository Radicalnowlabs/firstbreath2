<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'firstbreath');

/** MySQL database username */
define('DB_USER', 'root');

/** MySQL database password */
define('DB_PASSWORD', 'Klingon#987654');

/** MySQL hostname */
define('DB_HOST', 'localhost');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         '0uPkV:,s`=/f.T^YvngDA*dV/_7x+yGpQLTYM,v.!0Rpq-Ax;4RiaU_$UR3B@5Kp');
define('SECURE_AUTH_KEY',  'n-WNZ&$A@llmL:[DMZ-jJ<%>2d_-AonzrEv!BH<.ps+6HRzHbOA=w&Q]i8c o1y|');
define('LOGGED_IN_KEY',    '<Zx_l38RwnVstQG4V?Q8jbif5lX~($t2vhT6)t<k[;2<K{-4IfGUT5|0kd ^f0%B');
define('NONCE_KEY',        '_B~-{W_-_L8%ss(w#B~w>B.f,u=[M/#*_Hs).D(vK-7-EV]Jk($dac2#VS*uUFO=');
define('AUTH_SALT',        'cuo!<u[n?w(<$i|_%Qn|{%0zDn83v_3W}g<@<odEv8s/G=&$LV*~^}?~&N9`;[-`');
define('SECURE_AUTH_SALT', 'sC0DL(Edw-K^esBu;DR7k/.;%RO>NeS.mY)Wytm5b]+Obdk;L+ED(+5s;>l.rX]Q');
define('LOGGED_IN_SALT',   '=n5gb}wrYt{&/vd;Tpq>&TKQVoEU+-NJ%Dl;Q>fj6!~Kiq$X*08X3ajWGsim&0P:');
define('NONCE_SALT',       'b098Kx!$hw?Jkm99h)x7c qYBn3&rJqt@nyX{}HjGeez/=-u=[6Fm!HXh]uS;,]o');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define('WP_DEBUG', false);
define('FS_METHOD', 'direct');
/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');

