<?php

/**
 * Plugin Name: Elementor Widget
 * Description: Auto embed any embbedable content from external URLs into Elementor.
 * Plugin URI:  https://elementor.com/
 * Version:     1.0.0
 * Author:      Hunglee Developer
 * Author URI:  https://developers.elementor.com/
 * Text Domain: elementor-widget
 * Requires at least: 4.9
 * Requires PHP: 7.0
 */

function add_widget_plugin()
{
    define('ELEMENTOR_ADDON_MAIN_FILE', __FILE__);
    require_once(__DIR__ . '/includes/plugin.php');
    \wordpress_add_widgets\Plugin::instance();
}
add_action('plugins_loaded', 'add_widget_plugin');
