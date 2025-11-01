<?php
/**
 * Plugin Name: Energy Label Calculator (PHP)
 * Description: Simple PHP-only energy label calculator with admin dashboard and submissions list.
 * Version: 0.1.0
 * Author: JPWebCreation - Joris Paardekooper
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'ELC_PHP_VERSION', '0.1.0' );
define( 'ELC_PHP_DIR', plugin_dir_path( __FILE__ ) );
define( 'ELC_PHP_URL', plugin_dir_url( __FILE__ ) );

// Includes
require_once ELC_PHP_DIR . 'includes/class-elc-activator.php';
require_once ELC_PHP_DIR . 'includes/class-elc-db.php';
require_once ELC_PHP_DIR . 'includes/class-elc-scoring.php';
require_once ELC_PHP_DIR . 'includes/class-elc-frontend.php';
require_once ELC_PHP_DIR . 'includes/class-elc-admin.php';

register_activation_hook( __FILE__, [ 'ELC_Activator', 'activate' ] );

add_action( 'plugins_loaded', function () {
    // Assets
    add_action( 'wp_enqueue_scripts', function(){
        wp_enqueue_style( 'elc-php-style', ELC_PHP_URL . 'assets/css/style.css', [], ELC_PHP_VERSION );
    } );

    // Frontend
    ( new ELC_Frontend() )->init();

    // Admin UI
    if ( is_admin() ) {
        ( new ELC_Admin() )->init();
    }
} );

<?php
/*
Plugin Name: Energy Label Calculator (PHP)
Description: Simple PHP-only energy label calculator with admin dashboard and submissions, no React.
Version: 0.1.0
Author: JPWebCreation - Joris Paardekooper
*/

if (!defined('ABSPATH')) { exit; }

define('ELC_PHP_PLUGIN_FILE', __FILE__);
define('ELC_PHP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ELC_PHP_PLUGIN_URL', plugin_dir_url(__FILE__));

// Autoload includes
require_once ELC_PHP_PLUGIN_DIR . 'includes/helpers.php';
require_once ELC_PHP_PLUGIN_DIR . 'includes/class-elc-activator.php';
require_once ELC_PHP_PLUGIN_DIR . 'includes/class-elc-db.php';
require_once ELC_PHP_PLUGIN_DIR . 'includes/class-elc-scoring.php';
require_once ELC_PHP_PLUGIN_DIR . 'includes/class-elc-frontend.php';
require_once ELC_PHP_PLUGIN_DIR . 'includes/class-elc-admin.php';

register_activation_hook(__FILE__, ['ELC_Activator', 'activate']);

add_action('plugins_loaded', function() {
  // Enqueue minimal styles (frontend + admin)
  add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('elc-php-style', ELC_PHP_PLUGIN_URL . 'assets/css/style.css', [], '0.1.0');
  });
  add_action('admin_enqueue_scripts', function () {
    wp_enqueue_style('elc-php-style-admin', ELC_PHP_PLUGIN_URL . 'assets/css/style.css', [], '0.1.0');
    wp_enqueue_script('elc-php-admin', ELC_PHP_PLUGIN_URL . 'assets/js/admin.js', [], '0.1.0', true);
  });

  // Bootstrap subsystems
  (new ELC_Frontend())->register();
  (new ELC_Admin())->register();
});


