<?php

namespace wordpress_add_widgets;

final class Plugin
{
    const VERSION = '1.0.0';
    const MINIMUM_ELEMENTOR_VERSION = '3.7.0';
    const MINIMUM_PHP_VERSION = '7.0';

    private static $_instance = null;

    public static function instance()
    {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }
    public function __construct()
    {
        if ($this->is_compatible()) {
            add_action('elementor/elements/categories_registered', [$this, 'categories_registered']);
            add_action('elementor/init', [$this, 'init']);
        }
    }

    public function is_compatible()
    {
        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', [$this, 'admin_notice_missing_main_plugin']);
            return false;
        }

        if (!version_compare(ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=')) {
            add_action('admin_notices', [$this, 'admin_notice_minimum_elementor_version']);
            return false;
        }

        if (version_compare(PHP_VERSION, self::MINIMUM_PHP_VERSION, '<')) {
            add_action('admin_notices', [$this, 'admin_notice_minimum_php_version']);
            return false;
        }

        return true;
    }

    public function admin_notice_missing_main_plugin()
    {
        if (isset($_GET['activate'])) unset($_GET['activate']);

        $message = sprintf(
            esc_html__('"%1$s" requires "%2$s" to be installed and activated.', 'elementor'),
            '<strong>' . esc_html__('wordpress add widgets', 'elementor') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'elementor') . '</strong>'
        );
        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    public function admin_notice_minimum_elementor_version()
    {
        if (isset($_GET['activate'])) unset($_GET['activate']);

        $message = sprintf(
            esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', 'elementor'),
            '<strong>' . esc_html__('wordpress add widgets', 'elementor') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'elementor') . '</strong>',
            self::MINIMUM_ELEMENTOR_VERSION
        );
        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    public function admin_notice_minimum_php_version()
    {
        if (isset($_GET['activate'])) unset($_GET['activate']);

        $message = sprintf(
            esc_html__('"%1$s" requires "%2$s" version %3$s or greater.', 'elementor'),
            '<strong>' . esc_html__('wordpress add widgets', 'elementor') . '</strong>',
            '<strong>' . esc_html__('Elementor', 'elementor') . '</strong>',
            self::MINIMUM_PHP_VERSION
        );
        printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message);
    }

    public function init()
    {
        add_action('elementor/widgets/register', [$this, 'register_widgets']);
        add_action('elementor/frontend/after_enqueue_styles', [$this, 'frontend_styles']);
        add_action('elementor/frontend/after_register_scripts', [$this, 'frontend_scripts']);
    }

    public function categories_registered($elementor_manager)
    {
        $elementor_manager->add_category(
            'my-custom-widgets', 
            [
                'title' => esc_html__('Custom widgets', 'my-custom-widgets'),
                'icon' => 'fa fa-star',
            ]
        );
    }

    public function register_widgets($widgets_manager)
    {
        require_once(__DIR__ . '/widgets/widget_cate_ourselves.php');
        $widgets_manager->register(new \widget_gallery());
 
    }

    public function frontend_styles()
    {
        wp_register_style('my-styles', plugins_url('assets/css/my_widget-1.css', ELEMENTOR_ADDON_MAIN_FILE), array(), '1.0.0', false);
        wp_enqueue_style('my-styles');

    }


    public function frontend_scripts()
    {
        wp_register_script('my_widget-1.js', plugins_url('assets/js/my_widget-1.js', ELEMENTOR_ADDON_MAIN_FILE), array(), false, true);
        wp_enqueue_script('my_widget-1.js');
    }
}
