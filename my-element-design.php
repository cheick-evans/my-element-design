<?php
/**
 * Plugin Name: My Element Design
 * Plugin URI: https://github.com/cheick-evans/my-element-design
 * Description: A lightweight drag-and-drop page builder for WordPress.
 * Version: 1.0.0
 * Author: Cheick Evans
 * License: GPL-2.0+
 * Text Domain: my-element-design
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'MED_VERSION', '1.0.0' );
define( 'MED_FILE', __FILE__ );
define( 'MED_PATH', plugin_dir_path( __FILE__ ) );
define( 'MED_URL', plugin_dir_url( __FILE__ ) );

require_once MED_PATH . 'includes/class-plugin.php';

function med_init() {
    return \MyElementDesign\Plugin::instance();
}
add_action( 'plugins_loaded', 'med_init' );
