<?php
/**
 * Thumbnail Slideshow Widget for Elementor
 * 
 * A custom slideshow widget with thumbnail navigation, lightbox support,
 * and extensive customization options.
 *
 * @package ElementorThumbnailSlideshow
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

class Elementor_Thumbnail_Slideshow_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     */
    public function get_name() {
        return 'thumbnail-slideshow';
    }

    /**
     * Get widget title.
     */
    public function get_title() {
        return esc_html__( 'Thumbnail Slideshow', 'elementor-thumbnail-slideshow' );
    }

    /**
     * Get widget icon.
     */
    public function get_icon() {
        return 'eicon-slider-push';
    }

    /**
     * Get widget categories.
     */
    public function get_categories() {
        return [ 'general' ];
    }

    /**
     * Get widget keywords.
     */
    public function get_keywords() {
        return [ 'slideshow', 'gallery', 'slider', 'thumbnail', 'carousel', 'lightbox' ];
    }

    /**
     * Get script dependencies.
     */
    public function get_script_depends() {
        return [ 'thumbnail-slideshow-script' ];
    }

    /**
     * Get style dependencies.
     */
    public function get_style_depends() {
        return [ 'thumbnail-slideshow-style' ];
    }

    /**
     * Register widget controls.
     */
    protected function register_controls() {
        
        // ========== CONTENT TAB ==========
        
        // Gallery Section
        $this->start_controls_section(
            'section_gallery',
            [
                'label' => esc_html__( 'Gallery', 'elementor-thumbnail-slideshow' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'gallery',
            [
                'label' => esc_html__( 'Add Images', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::GALLERY,
                'default' => [],
                'show_label' => false,
                'dynamic' => [
                    'active' => true,
                ],
            ]
        );

        $this->end_controls_section();

        // Slideshow Settings Section
        $this->start_controls_section(
            'section_slideshow_settings',
            [
                'label' => esc_html__( 'Slideshow Settings', 'elementor-thumbnail-slideshow' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_responsive_control(
            'aspect_ratio',
            [
                'label' => esc_html__( 'Aspect Ratio', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '16:9',
                'options' => [
                    '1:1' => '1:1',
                    '3:2' => '3:2',
                    '4:3' => '4:3',
                    '16:9' => '16:9',
                    '21:9' => '21:9',
                    'custom' => esc_html__( 'Custom', 'elementor-thumbnail-slideshow' ),
                ],
            ]
        );

        $this->add_responsive_control(
            'custom_aspect_ratio_width',
            [
                'label' => esc_html__( 'Aspect Ratio Width', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 16,
                'min' => 1,
                'condition' => [
                    'aspect_ratio' => 'custom',
                ],
            ]
        );

        $this->add_responsive_control(
            'custom_aspect_ratio_height',
            [
                'label' => esc_html__( 'Aspect Ratio Height', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 9,
                'min' => 1,
                'condition' => [
                    'aspect_ratio' => 'custom',
                ],
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => esc_html__( 'Autoplay', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'elementor-thumbnail-slideshow' ),
                'label_off' => esc_html__( 'No', 'elementor-thumbnail-slideshow' ),
                'return_value' => 'yes',
                'default' => '',
            ]
        );

        $this->add_control(
            'autoplay_speed',
            [
                'label' => esc_html__( 'Autoplay Speed (ms)', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 5000,
                'min' => 1000,
                'step' => 100,
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'transition_speed',
            [
                'label' => esc_html__( 'Transition Speed (ms)', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 500,
                'min' => 100,
                'step' => 50,
            ]
        );

        $this->add_control(
            'infinite_loop',
            [
                'label' => esc_html__( 'Infinite Loop', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'elementor-thumbnail-slideshow' ),
                'label_off' => esc_html__( 'No', 'elementor-thumbnail-slideshow' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Thumbnail Settings Section
        $this->start_controls_section(
            'section_thumbnail_settings',
            [
                'label' => esc_html__( 'Thumbnail Settings', 'elementor-thumbnail-slideshow' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_responsive_control(
            'thumbnails_count',
            [
                'label' => esc_html__( 'Number of Thumbnails', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 4,
                'tablet_default' => 3,
                'mobile_default' => 2,
                'min' => 1,
                'max' => 10,
            ]
        );

        $this->add_responsive_control(
            'thumbnail_spacing',
            [
                'label' => esc_html__( 'Thumbnail Spacing', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-thumbnails' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'thumbnail_main_spacing',
            [
                'label' => esc_html__( 'Space Between Main & Thumbnails', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-thumbnails' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Lightbox Settings Section
        $this->start_controls_section(
            'section_lightbox_settings',
            [
                'label' => esc_html__( 'Lightbox Settings', 'elementor-thumbnail-slideshow' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'enable_lightbox',
            [
                'label' => esc_html__( 'Enable Lightbox', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'elementor-thumbnail-slideshow' ),
                'label_off' => esc_html__( 'No', 'elementor-thumbnail-slideshow' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'lightbox_download',
            [
                'label' => esc_html__( 'Show Download Button', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'elementor-thumbnail-slideshow' ),
                'label_off' => esc_html__( 'No', 'elementor-thumbnail-slideshow' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'enable_lightbox' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'lightbox_share',
            [
                'label' => esc_html__( 'Show Share Button', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'elementor-thumbnail-slideshow' ),
                'label_off' => esc_html__( 'No', 'elementor-thumbnail-slideshow' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'enable_lightbox' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'lightbox_zoom',
            [
                'label' => esc_html__( 'Show Zoom Button', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'elementor-thumbnail-slideshow' ),
                'label_off' => esc_html__( 'No', 'elementor-thumbnail-slideshow' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'enable_lightbox' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'lightbox_fullscreen',
            [
                'label' => esc_html__( 'Show Fullscreen Button', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'elementor-thumbnail-slideshow' ),
                'label_off' => esc_html__( 'No', 'elementor-thumbnail-slideshow' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'enable_lightbox' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'lightbox_slideshow',
            [
                'label' => esc_html__( 'Show Slideshow Button', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'elementor-thumbnail-slideshow' ),
                'label_off' => esc_html__( 'No', 'elementor-thumbnail-slideshow' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'enable_lightbox' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        // Navigation Settings Section
        $this->start_controls_section(
            'section_navigation_settings',
            [
                'label' => esc_html__( 'Navigation Settings', 'elementor-thumbnail-slideshow' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_arrows',
            [
                'label' => esc_html__( 'Show Arrows', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'elementor-thumbnail-slideshow' ),
                'label_off' => esc_html__( 'No', 'elementor-thumbnail-slideshow' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'arrow_prev_icon',
            [
                'label' => esc_html__( 'Previous Arrow Icon', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'show_arrows' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'arrow_next_icon',
            [
                'label' => esc_html__( 'Next Arrow Icon', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-chevron-right',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'show_arrows' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'show_pagination',
            [
                'label' => esc_html__( 'Show Pagination Bullets', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'elementor-thumbnail-slideshow' ),
                'label_off' => esc_html__( 'No', 'elementor-thumbnail-slideshow' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_responsive_control(
            'max_pagination_bullets',
            [
                'label' => esc_html__( 'Max Visible Bullets', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 7,
                'tablet_default' => 5,
                'mobile_default' => 5,
                'min' => 3,
                'max' => 15,
                'condition' => [
                    'show_pagination' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        // ========== STYLE TAB ==========
        
        // Main Slide Style
        $this->start_controls_section(
            'section_main_slide_style',
            [
                'label' => esc_html__( 'Main Slide', 'elementor-thumbnail-slideshow' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'main_slide_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-main' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .thumbnail-slideshow-main img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'main_slide_box_shadow',
                'selector' => '{{WRAPPER}} .thumbnail-slideshow-main',
            ]
        );

        $this->end_controls_section();

        // Thumbnail Style
        $this->start_controls_section(
            'section_thumbnail_style',
            [
                'label' => esc_html__( 'Thumbnails', 'elementor-thumbnail-slideshow' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'thumbnail_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-thumbnail' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .thumbnail-slideshow-thumbnail img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'thumbnail_style_tabs' );

        $this->start_controls_tab(
            'thumbnail_style_normal',
            [
                'label' => esc_html__( 'Normal', 'elementor-thumbnail-slideshow' ),
            ]
        );

        $this->add_control(
            'thumbnail_opacity',
            [
                'label' => esc_html__( 'Opacity', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 0.6,
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-thumbnail' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'thumbnail_border',
                'selector' => '{{WRAPPER}} .thumbnail-slideshow-thumbnail',
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'thumbnail_style_hover',
            [
                'label' => esc_html__( 'Hover', 'elementor-thumbnail-slideshow' ),
            ]
        );

        $this->add_control(
            'thumbnail_hover_opacity',
            [
                'label' => esc_html__( 'Opacity', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 0.8,
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-thumbnail:hover' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_control(
            'thumbnail_hover_border_color',
            [
                'label' => esc_html__( 'Border Color', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-thumbnail:hover' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'thumbnail_style_active',
            [
                'label' => esc_html__( 'Active', 'elementor-thumbnail-slideshow' ),
            ]
        );

        $this->add_control(
            'thumbnail_active_opacity',
            [
                'label' => esc_html__( 'Opacity', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'size' => 1,
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-thumbnail.active' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_control(
            'thumbnail_active_border_color',
            [
                'label' => esc_html__( 'Border Color', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#0073e6',
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-thumbnail.active' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'thumbnail_box_shadow',
                'selector' => '{{WRAPPER}} .thumbnail-slideshow-thumbnail',
                'separator' => 'before',
            ]
        );

        $this->end_controls_section();

        // Arrow Style
        $this->start_controls_section(
            'section_arrow_style',
            [
                'label' => esc_html__( 'Navigation Arrows', 'elementor-thumbnail-slideshow' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_arrows' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_size',
            [
                'label' => esc_html__( 'Size', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-arrow' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .thumbnail-slideshow-arrow svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'arrow_position',
            [
                'label' => esc_html__( 'Position', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => -50,
                        'max' => 50,
                    ],
                    '%' => [
                        'min' => -10,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-arrow-prev' => 'left: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .thumbnail-slideshow-arrow-next' => 'right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'arrow_style_tabs' );

        $this->start_controls_tab(
            'arrow_style_normal',
            [
                'label' => esc_html__( 'Normal', 'elementor-thumbnail-slideshow' ),
            ]
        );

        $this->add_control(
            'arrow_color',
            [
                'label' => esc_html__( 'Color', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-arrow' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .thumbnail-slideshow-arrow svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_background_color',
            [
                'label' => esc_html__( 'Background Color', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(0, 0, 0, 0.5)',
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-arrow' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'arrow_style_hover',
            [
                'label' => esc_html__( 'Hover', 'elementor-thumbnail-slideshow' ),
            ]
        );

        $this->add_control(
            'arrow_hover_color',
            [
                'label' => esc_html__( 'Color', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-arrow:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .thumbnail-slideshow-arrow:hover svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_hover_background_color',
            [
                'label' => esc_html__( 'Background Color', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(0, 0, 0, 0.8)',
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-arrow:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'arrow_padding',
            [
                'label' => esc_html__( 'Padding', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'default' => [
                    'top' => 10,
                    'right' => 10,
                    'bottom' => 10,
                    'left' => 10,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-arrow' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator' => 'before',
            ]
        );

        $this->add_responsive_control(
            'arrow_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'default' => [
                    'top' => 3,
                    'right' => 3,
                    'bottom' => 3,
                    'left' => 3,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-arrow' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Pagination Style
        $this->start_controls_section(
            'section_pagination_style',
            [
                'label' => esc_html__( 'Pagination Bullets', 'elementor-thumbnail-slideshow' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_pagination' => 'yes',
                ],
            ]
        );

        $this->add_responsive_control(
            'pagination_position_bottom',
            [
                'label' => esc_html__( 'Bottom Position', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-pagination' => 'bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bullet_width',
            [
                'label' => esc_html__( 'Bullet Width', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-bullet' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bullet_height',
            [
                'label' => esc_html__( 'Bullet Height', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-bullet' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bullet_spacing',
            [
                'label' => esc_html__( 'Spacing Between Bullets', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 2,
                        'max' => 20,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 5,
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-pagination' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bullet_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'default' => [
                    'top' => 50,
                    'right' => 50,
                    'bottom' => 50,
                    'left' => 50,
                    'unit' => '%',
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-bullet' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs( 'bullet_style_tabs' );

        $this->start_controls_tab(
            'bullet_style_normal',
            [
                'label' => esc_html__( 'Normal', 'elementor-thumbnail-slideshow' ),
            ]
        );

        $this->add_control(
            'bullet_color',
            [
                'label' => esc_html__( 'Color', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(255, 255, 255, 0.5)',
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-bullet' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'bullet_style_hover',
            [
                'label' => esc_html__( 'Hover', 'elementor-thumbnail-slideshow' ),
            ]
        );

        $this->add_control(
            'bullet_hover_color',
            [
                'label' => esc_html__( 'Color', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(255, 255, 255, 0.8)',
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-bullet:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->start_controls_tab(
            'bullet_style_active',
            [
                'label' => esc_html__( 'Active', 'elementor-thumbnail-slideshow' ),
            ]
        );

        $this->add_control(
            'bullet_active_color',
            [
                'label' => esc_html__( 'Color', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-bullet.active' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'bullet_active_width',
            [
                'label' => esc_html__( 'Width', 'elementor-thumbnail-slideshow' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .thumbnail-slideshow-bullet.active' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();
    }

    /**
     * Get aspect ratio as decimal.
     */
    protected function get_aspect_ratio( $ratio_string, $custom_width = null, $custom_height = null ) {
        if ( $ratio_string === 'custom' && $custom_width && $custom_height ) {
            return $custom_width / $custom_height;
        }

        $ratios = [
            '1:1' => 1,
            '3:2' => 1.5,
            '4:3' => 1.333333,
            '16:9' => 1.777778,
            '21:9' => 2.333333,
        ];

        return isset( $ratios[ $ratio_string ] ) ? $ratios[ $ratio_string ] : 1.777778;
    }

    /**
     * Render widget output on the frontend.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();
        $gallery = $settings['gallery'];

        if ( empty( $gallery ) ) {
            echo '<div class="elementor-alert elementor-alert-warning">' . 
                 esc_html__( 'Please add images to the gallery.', 'elementor-thumbnail-slideshow' ) . 
                 '</div>';
            return;
        }

        // Generate unique ID for this instance (important for loops)
        $unique_id = $this->get_id() . '-' . wp_rand( 1000, 9999 );

        $this->add_render_attribute( 'wrapper', 'class', 'thumbnail-slideshow-wrapper' );

        // Get responsive settings
        $aspect_ratio = $this->get_settings_for_display( 'aspect_ratio' );
        $custom_width = $this->get_settings_for_display( 'custom_aspect_ratio_width' );
        $custom_height = $this->get_settings_for_display( 'custom_aspect_ratio_height' );
        $ratio_decimal = $this->get_aspect_ratio( $aspect_ratio, $custom_width, $custom_height );

        // Build settings array for JavaScript
        $slideshow_settings = [
            'autoplay' => $settings['autoplay'] === 'yes',
            'autoplaySpeed' => absint( $settings['autoplay_speed'] ),
            'transitionSpeed' => absint( $settings['transition_speed'] ),
            'infiniteLoop' => $settings['infinite_loop'] === 'yes',
            'thumbnailsCount' => absint( $settings['thumbnails_count'] ),
            'maxPaginationBullets' => absint( $settings['max_pagination_bullets'] ),
            'enableLightbox' => $settings['enable_lightbox'] === 'yes',
            'lightboxOptions' => [
                'download' => $settings['lightbox_download'] === 'yes',
                'share' => $settings['lightbox_share'] === 'yes',
                'zoom' => $settings['lightbox_zoom'] === 'yes',
                'fullscreen' => $settings['lightbox_fullscreen'] === 'yes',
                'slideshow' => $settings['lightbox_slideshow'] === 'yes',
            ],
        ];

        $this->add_render_attribute( 'wrapper', 'data-settings', wp_json_encode( $slideshow_settings ) );

        // Add unique class for lightbox customization
        $this->add_render_attribute( 'wrapper', 'data-lightbox-id', 'slideshow-' . $unique_id );

        ?>
        <div <?php echo $this->get_render_attribute_string( 'wrapper' ); ?>>
            
            <!-- Main Slideshow Container -->
            <div class="thumbnail-slideshow-main-container">
                <div class="thumbnail-slideshow-main" style="padding-bottom: <?php echo ( 1 / $ratio_decimal ) * 100; ?>%;">
                    <div class="thumbnail-slideshow-slides">
                        <?php foreach ( $gallery as $index => $item ) : ?>
                            <div class="thumbnail-slideshow-slide <?php echo $index === 0 ? 'active' : ''; ?>" 
                                 data-slide-index="<?php echo esc_attr( $index ); ?>">
                                <?php
                                $image_id = $item['id'];
                                // Get the full-size image URL from the attachment ID
                                $image_url = wp_get_attachment_image_url( $image_id, 'full' );

                                if ( $settings['enable_lightbox'] === 'yes' ) {
                                    ?>
                                    <a href="<?php echo esc_url( $image_url ); ?>"
                                       class="elementor-clickable"
                                       data-elementor-open-lightbox="yes"
                                       data-elementor-lightbox-slideshow="slideshow-<?php echo esc_attr( $unique_id ); ?>"
                                       data-elementor-lightbox-index="<?php echo esc_attr( $index ); ?>"
                                       data-elementor-lightbox-title="<?php echo esc_attr( wp_get_attachment_caption( $image_id ) ); ?>">
                                        <?php echo wp_get_attachment_image( $image_id, 'full' ); ?>
                                    </a>
                                    <?php
                                } else {
                                    echo wp_get_attachment_image( $image_id, 'full' );
                                }
                                ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Navigation Arrows -->
                    <?php if ( $settings['show_arrows'] === 'yes' ) : ?>
                        <button class="thumbnail-slideshow-arrow thumbnail-slideshow-arrow-prev" aria-label="<?php esc_attr_e( 'Previous Slide', 'elementor-thumbnail-slideshow' ); ?>">
                            <?php \Elementor\Icons_Manager::render_icon( $settings['arrow_prev_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                        </button>
                        <button class="thumbnail-slideshow-arrow thumbnail-slideshow-arrow-next" aria-label="<?php esc_attr_e( 'Next Slide', 'elementor-thumbnail-slideshow' ); ?>">
                            <?php \Elementor\Icons_Manager::render_icon( $settings['arrow_next_icon'], [ 'aria-hidden' => 'true' ] ); ?>
                        </button>
                    <?php endif; ?>

                    <!-- Pagination Bullets -->
                    <?php if ( $settings['show_pagination'] === 'yes' ) : ?>
                        <div class="thumbnail-slideshow-pagination" role="tablist" aria-label="<?php esc_attr_e( 'Slideshow Pagination', 'elementor-thumbnail-slideshow' ); ?>">
                            <?php foreach ( $gallery as $index => $item ) : ?>
                                <button class="thumbnail-slideshow-bullet <?php echo $index === 0 ? 'active' : ''; ?>" 
                                        data-bullet-index="<?php echo esc_attr( $index ); ?>"
                                        role="tab"
                                        aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                                        aria-label="<?php echo esc_attr( sprintf( __( 'Go to slide %d', 'elementor-thumbnail-slideshow' ), $index + 1 ) ); ?>">
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Thumbnails -->
            <div class="thumbnail-slideshow-thumbnails">
                <?php foreach ( $gallery as $index => $item ) : ?>
                    <div class="thumbnail-slideshow-thumbnail <?php echo $index === 0 ? 'active' : ''; ?>" 
                         data-thumbnail-index="<?php echo esc_attr( $index ); ?>">
                        <?php
                        $image_id = $item['id'];
                        echo wp_get_attachment_image( $image_id, 'medium' );
                        ?>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
        <?php
    }

    /**
     * Render widget output in the editor.
     */
    protected function content_template() {
        ?>
        <#
        if ( settings.gallery.length === 0 ) {
            #>
            <div class="elementor-alert elementor-alert-warning">
                <?php echo esc_html__( 'Please add images to the gallery.', 'elementor-thumbnail-slideshow' ); ?>
            </div>
            <#
            return;
        }

        // Calculate aspect ratio
        var aspectRatio = settings.aspect_ratio;
        var ratioDecimal = 1.777778; // Default 16:9
        
        if ( aspectRatio === 'custom' && settings.custom_aspect_ratio_width && settings.custom_aspect_ratio_height ) {
            ratioDecimal = settings.custom_aspect_ratio_width / settings.custom_aspect_ratio_height;
        } else {
            var ratios = {
                '1:1': 1,
                '3:2': 1.5,
                '4:3': 1.333333,
                '16:9': 1.777778,
                '21:9': 2.333333
            };
            ratioDecimal = ratios[aspectRatio] || 1.777778;
        }

        var paddingBottom = ( 1 / ratioDecimal ) * 100;
        #>

        <div class="thumbnail-slideshow-wrapper">
            
            <!-- Main Slideshow Container -->
            <div class="thumbnail-slideshow-main-container">
                <div class="thumbnail-slideshow-main" style="padding-bottom: {{ paddingBottom }}%;">
                    <div class="thumbnail-slideshow-slides">
                        <# _.each( settings.gallery, function( item, index ) { #>
                            <div class="thumbnail-slideshow-slide {{ index === 0 ? 'active' : '' }}" data-slide-index="{{ index }}">
                                <# if ( settings.enable_lightbox === 'yes' ) { #>
                                    <a href="{{ item.url }}">
                                        <img src="{{ item.url }}" alt="">
                                    </a>
                                <# } else { #>
                                    <img src="{{ item.url }}" alt="">
                                <# } #>
                            </div>
                        <# }); #>
                    </div>

                    <!-- Navigation Arrows -->
                    <# if ( settings.show_arrows === 'yes' ) { #>
                        <button class="thumbnail-slideshow-arrow thumbnail-slideshow-arrow-prev">
                            <# if ( settings.arrow_prev_icon.value ) { #>
                                <i class="{{ settings.arrow_prev_icon.value }}"></i>
                            <# } #>
                        </button>
                        <button class="thumbnail-slideshow-arrow thumbnail-slideshow-arrow-next">
                            <# if ( settings.arrow_next_icon.value ) { #>
                                <i class="{{ settings.arrow_next_icon.value }}"></i>
                            <# } #>
                        </button>
                    <# } #>

                    <!-- Pagination Bullets -->
                    <# if ( settings.show_pagination === 'yes' ) { #>
                        <div class="thumbnail-slideshow-pagination">
                            <# _.each( settings.gallery, function( item, index ) { #>
                                <button class="thumbnail-slideshow-bullet {{ index === 0 ? 'active' : '' }}" 
                                        data-bullet-index="{{ index }}">
                                </button>
                            <# }); #>
                        </div>
                    <# } #>
                </div>
            </div>

            <!-- Thumbnails -->
            <div class="thumbnail-slideshow-thumbnails">
                <# _.each( settings.gallery, function( item, index ) { #>
                    <div class="thumbnail-slideshow-thumbnail {{ index === 0 ? 'active' : '' }}" 
                         data-thumbnail-index="{{ index }}">
                        <img src="{{ item.url }}" alt="">
                    </div>
                <# }); #>
            </div>

        </div>
        <?php
    }
}
