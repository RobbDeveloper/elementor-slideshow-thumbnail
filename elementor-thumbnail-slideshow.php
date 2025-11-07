<?php
/**
 * Plugin Name: Elementor Thumbnail Slideshow Widget
 * Description: A custom slideshow widget for Elementor with thumbnail navigation, lightbox support, and extensive customization options.
 * Version: 1.0.0
 * Author: Robb Developer
 * Author URI: https://robbdev.com
 * Text Domain: elementor-thumbnail-slideshow
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Elementor tested up to: 3.18
 * Elementor Pro tested up to: 3.18
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Main Plugin Class
 */
final class Elementor_Thumbnail_Slideshow {

    /**
     * Plugin Version
     */
    const VERSION = '1.0.0';

    /**
     * Minimum Elementor Version
     */
    const MINIMUM_ELEMENTOR_VERSION = '3.0.0';

    /**
     * Minimum PHP Version
     */
    const MINIMUM_PHP_VERSION = '7.4';

    /**
     * Instance
     */
    private static $_instance = null;

    /**
     * Instance
     */
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'init', [ $this, 'i18n' ] );
        add_action( 'plugins_loaded', [ $this, 'init' ] );
    }

    /**
     * Load Textdomain
     */
    public function i18n() {
        load_plugin_textdomain( 'elementor-thumbnail-slideshow', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
    }

    /**
     * Initialize the plugin
     */
    public function init() {
        // Check if Elementor is installed and activated
        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
            return;
        }

        // Check for required Elementor version
        if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
            add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
            return;
        }

        // Check for required PHP version
        if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
            add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
            return;
        }

        // Register widget
        add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
        
        // Register widget scripts
        add_action( 'elementor/frontend/after_register_scripts', [ $this, 'register_frontend_scripts' ] );
        
        // Register widget styles
        add_action( 'elementor/frontend/after_register_styles', [ $this, 'register_frontend_styles' ] );
        
        // Register widget categories
        add_action( 'elementor/elements/categories_registered', [ $this, 'register_widget_categories' ] );
    }

    /**
     * Admin notice - Missing main plugin
     */
    public function admin_notice_missing_main_plugin() {
        if ( isset( $_GET['activate'] ) ) {
            unset( $_GET['activate'] );
        }

        $message = sprintf(
            /* translators: 1: Plugin name 2: Elementor */
            esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'elementor-thumbnail-slideshow' ),
            '<strong>' . esc_html__( 'Elementor Thumbnail Slideshow', 'elementor-thumbnail-slideshow' ) . '</strong>',
            '<strong>' . esc_html__( 'Elementor', 'elementor-thumbnail-slideshow' ) . '</strong>'
        );

        printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
    }

    /**
     * Admin notice - Minimum Elementor version
     */
    public function admin_notice_minimum_elementor_version() {
        if ( isset( $_GET['activate'] ) ) {
            unset( $_GET['activate'] );
        }

        $message = sprintf(
            /* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */
            esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'elementor-thumbnail-slideshow' ),
            '<strong>' . esc_html__( 'Elementor Thumbnail Slideshow', 'elementor-thumbnail-slideshow' ) . '</strong>',
            '<strong>' . esc_html__( 'Elementor', 'elementor-thumbnail-slideshow' ) . '</strong>',
            self::MINIMUM_ELEMENTOR_VERSION
        );

        printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
    }

    /**
     * Admin notice - Minimum PHP version
     */
    public function admin_notice_minimum_php_version() {
        if ( isset( $_GET['activate'] ) ) {
            unset( $_GET['activate'] );
        }

        $message = sprintf(
            /* translators: 1: Plugin name 2: PHP 3: Required PHP version */
            esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'elementor-thumbnail-slideshow' ),
            '<strong>' . esc_html__( 'Elementor Thumbnail Slideshow', 'elementor-thumbnail-slideshow' ) . '</strong>',
            '<strong>' . esc_html__( 'PHP', 'elementor-thumbnail-slideshow' ) . '</strong>',
            self::MINIMUM_PHP_VERSION
        );

        printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
    }

    /**
     * Register Widgets
     */
    public function register_widgets( $widgets_manager ) {
        require_once( __DIR__ . '/widgets/thumbnail-slideshow-widget.php' );
        $widgets_manager->register( new \Elementor_Thumbnail_Slideshow_Widget() );
    }

    /**
     * Register Frontend Scripts
     */
    public function register_frontend_scripts() {
        wp_register_script(
            'thumbnail-slideshow-script',
            plugins_url( 'assets/js/thumbnail-slideshow-script.js', __FILE__ ),
            [ 'jquery', 'elementor-frontend' ],
            self::VERSION,
            true
        );
    }

    /**
     * Register Frontend Styles
     */
    public function register_frontend_styles() {
        wp_register_style(
            'thumbnail-slideshow-style',
            plugins_url( 'assets/css/thumbnail-slideshow-style.css', __FILE__ ),
            [],
            self::VERSION
        );
    }

    /**
     * Register Widget Categories
     */
    public function register_widget_categories( $elements_manager ) {
        $elements_manager->add_category(
            'thumbnail-slideshow-category',
            [
                'title' => esc_html__( 'Thumbnail Slideshow', 'elementor-thumbnail-slideshow' ),
                'icon' => 'fa fa-plug',
            ]
        );
    }
}

/**
 * Initialize the plugin
 */
Elementor_Thumbnail_Slideshow::instance();
