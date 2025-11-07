<?php
/**
 * Advanced Customization Guide
 * 
 * This file documents all available hooks, filters, and advanced customization
 * options for the Thumbnail Slideshow Widget
 */

// ============================================================================
// AVAILABLE HOOKS AND FILTERS
// ============================================================================

/**
 * FILTER: elementor_thumbnail_slideshow_images
 * 
 * Modify the gallery images before rendering
 * 
 * @param array $images Array of image data
 * @param array $settings Widget settings
 * @param string $widget_id Widget ID
 * @return array Modified images array
 */
add_filter( 'elementor_thumbnail_slideshow_images', function( $images, $settings, $widget_id ) {
    // Your custom logic here
    return $images;
}, 10, 3 );

/**
 * FILTER: elementor_thumbnail_slideshow_lightbox_settings
 * 
 * Modify lightbox settings
 * 
 * @param array $lightbox_settings Lightbox configuration
 * @param array $widget_settings Widget settings
 * @return array Modified lightbox settings
 */
add_filter( 'elementor_thumbnail_slideshow_lightbox_settings', function( $lightbox_settings, $widget_settings ) {
    // Your custom logic here
    return $lightbox_settings;
}, 10, 2 );

/**
 * FILTER: elementor_thumbnail_slideshow_classes
 * 
 * Add custom CSS classes to the wrapper
 * 
 * @param array $classes CSS classes
 * @param int $image_count Number of images
 * @return array Modified classes
 */
add_filter( 'elementor_thumbnail_slideshow_classes', function( $classes, $image_count ) {
    // Your custom logic here
    return $classes;
}, 10, 2 );

/**
 * FILTER: elementor_thumbnail_slideshow_attributes
 * 
 * Add custom data attributes to the wrapper
 * 
 * @param array $attributes HTML attributes
 * @param array $settings Widget settings
 * @return array Modified attributes
 */
add_filter( 'elementor_thumbnail_slideshow_attributes', function( $attributes, $settings ) {
    // Your custom logic here
    return $attributes;
}, 10, 2 );

/**
 * ACTION: elementor_thumbnail_slideshow_before_render
 * 
 * Fires before the slideshow is rendered
 * 
 * @param array $settings Widget settings
 * @param string $widget_id Widget ID
 */
add_action( 'elementor_thumbnail_slideshow_before_render', function( $settings, $widget_id ) {
    // Your custom logic here
}, 10, 2 );

/**
 * ACTION: elementor_thumbnail_slideshow_after_render
 * 
 * Fires after the slideshow is rendered
 * 
 * @param array $settings Widget settings
 * @param string $widget_id Widget ID
 */
add_action( 'elementor_thumbnail_slideshow_after_render', function( $settings, $widget_id ) {
    // Your custom logic here
}, 10, 2 );

// ============================================================================
// CUSTOM CSS EXAMPLES
// ============================================================================

/**
 * Add Custom CSS via Theme
 * 
 * Add this to your theme's style.css or custom CSS
 */
function add_custom_slideshow_styles() {
    ?>
    <style>
        /* Example 1: Custom thumbnail hover effect */
        .thumbnail-slideshow-thumbnail:hover {
            transform: scale(1.1);
            z-index: 10;
        }
        
        /* Example 2: Vertical thumbnail layout */
        .vertical-thumbnails .thumbnail-slideshow-thumbnails {
            flex-direction: column;
            max-width: 150px;
        }
        
        /* Example 3: Animated bullets */
        .thumbnail-slideshow-bullet {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .thumbnail-slideshow-bullet:hover {
            transform: scale(1.2);
        }
        
        .thumbnail-slideshow-bullet.active {
            transform: scale(1.3);
        }
        
        /* Example 4: Custom arrow styles */
        .custom-arrows .thumbnail-slideshow-arrow {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            width: 50px;
            height: 50px;
        }
        
        /* Example 5: Glassmorphism effect */
        .glass-effect .thumbnail-slideshow-arrow {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Example 6: Progress bar pagination */
        .progress-bullets .thumbnail-slideshow-pagination {
            width: 80%;
            max-width: 300px;
        }
        
        .progress-bullets .thumbnail-slideshow-bullet {
            flex: 1;
            height: 3px;
            border-radius: 0;
        }
        
        .progress-bullets .thumbnail-slideshow-bullet.active {
            background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%);
        }
        
        /* Example 7: Ken Burns effect on main slide */
        .ken-burns .thumbnail-slideshow-slide.active img {
            animation: kenBurns 10s ease-out infinite alternate;
        }
        
        @keyframes kenBurns {
            0% {
                transform: scale(1);
            }
            100% {
                transform: scale(1.1);
            }
        }
        
        /* Example 8: 3D flip transition */
        .flip-transition .thumbnail-slideshow-main {
            perspective: 1000px;
        }
        
        .flip-transition .thumbnail-slideshow-slide {
            transform-style: preserve-3d;
            transition: transform 0.6s;
        }
        
        .flip-transition .thumbnail-slideshow-slide.next {
            transform: rotateY(180deg);
        }
        
        /* Example 9: Thumbnail grid layout */
        .grid-thumbnails .thumbnail-slideshow-thumbnails {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
        }
        
        /* Example 10: Mobile-specific styles */
        @media (max-width: 768px) {
            .mobile-stack .thumbnail-slideshow-wrapper {
                display: flex;
                flex-direction: column;
            }
            
            .mobile-stack .thumbnail-slideshow-thumbnails {
                order: -1;
                margin-bottom: 20px;
            }
        }
    </style>
    <?php
}
add_action( 'wp_head', 'add_custom_slideshow_styles', 100 );

// ============================================================================
// JAVASCRIPT CUSTOMIZATION EXAMPLES
// ============================================================================

/**
 * Add Custom JavaScript
 * 
 * Extend the slideshow with custom JavaScript
 */
function add_custom_slideshow_scripts() {
    ?>
    <script>
    jQuery(document).ready(function($) {
        
        // Example 1: Add custom event when slide changes
        $(document).on('thumbnail-slideshow:slide-change', function(e, slideIndex, slideElement) {
            console.log('Slide changed to:', slideIndex);
            
            // Send analytics event
            if (typeof gtag !== 'undefined') {
                gtag('event', 'slideshow_interaction', {
                    'event_category': 'slideshow',
                    'event_label': 'slide_' + slideIndex,
                    'value': slideIndex
                });
            }
        });
        
        // Example 2: Add custom animation to thumbnails
        $('.thumbnail-slideshow-thumbnail').each(function(index) {
            $(this).css({
                'animation-delay': (index * 0.1) + 's',
                'animation': 'fadeInUp 0.5s ease-out forwards'
            });
        });
        
        // Example 3: Add keyboard shortcuts
        $(document).on('keydown', function(e) {
            // Spacebar to toggle autoplay
            if (e.keyCode === 32 && e.target === document.body) {
                e.preventDefault();
                $('.thumbnail-slideshow-wrapper').trigger('toggle-autoplay');
            }
        });
        
        // Example 4: Add double-click to fullscreen
        $('.thumbnail-slideshow-main').on('dblclick', function() {
            $(this).find('.thumbnail-slideshow-slide.active a').trigger('click');
        });
        
        // Example 5: Add custom loading indicator
        $('.thumbnail-slideshow-wrapper').prepend('<div class="custom-loader"></div>');
        
        $(window).on('load', function() {
            $('.custom-loader').fadeOut();
        });
        
        // Example 6: Sync multiple slideshows
        $('.thumbnail-slideshow-wrapper[data-sync-group]').each(function() {
            var syncGroup = $(this).data('sync-group');
            
            $(this).on('slide-change', function(e, index) {
                $('.thumbnail-slideshow-wrapper[data-sync-group="' + syncGroup + '"]')
                    .not(this)
                    .trigger('goto-slide', [index]);
            });
        });
        
        // Example 7: Add image preloading
        function preloadImages(slideshow) {
            var $slides = slideshow.find('.thumbnail-slideshow-slide img');
            var currentIndex = slideshow.find('.thumbnail-slideshow-slide.active').index();
            
            // Preload next 2 images
            for (var i = 1; i <= 2; i++) {
                var nextIndex = (currentIndex + i) % $slides.length;
                var img = new Image();
                img.src = $slides.eq(nextIndex).attr('src');
            }
        }
        
        // Example 8: Add zoom on hover
        $('.thumbnail-slideshow-main').on('mousemove', function(e) {
            var $img = $(this).find('.thumbnail-slideshow-slide.active img');
            var offset = $(this).offset();
            var x = (e.pageX - offset.left) / $(this).width();
            var y = (e.pageY - offset.top) / $(this).height();
            
            $img.css({
                'transform-origin': (x * 100) + '% ' + (y * 100) + '%'
            });
        });
        
        // Example 9: Add custom progress indicator
        function updateProgressBar(slideshow) {
            var currentSlide = slideshow.find('.thumbnail-slideshow-slide.active').index();
            var totalSlides = slideshow.find('.thumbnail-slideshow-slide').length;
            var progress = ((currentSlide + 1) / totalSlides) * 100;
            
            slideshow.find('.custom-progress-bar').css('width', progress + '%');
        }
        
        // Example 10: Add lazy loading for thumbnails
        function lazyLoadThumbnails() {
            $('.thumbnail-slideshow-thumbnail img').each(function() {
                var $img = $(this);
                
                if ($img.data('src') && !$img.attr('src')) {
                    var observer = new IntersectionObserver(function(entries) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                $img.attr('src', $img.data('src'));
                                observer.unobserve(entry.target);
                            }
                        });
                    });
                    
                    observer.observe($img[0]);
                }
            });
        }
        
    });
    </script>
    <?php
}
add_action( 'wp_footer', 'add_custom_slideshow_scripts' );

// ============================================================================
// PERFORMANCE OPTIMIZATION EXAMPLES
// ============================================================================

/**
 * Example 1: Defer Script Loading
 */
function defer_slideshow_scripts( $tag, $handle ) {
    if ( 'thumbnail-slideshow-script' === $handle ) {
        return str_replace( ' src', ' defer src', $tag );
    }
    return $tag;
}
add_filter( 'script_loader_tag', 'defer_slideshow_scripts', 10, 2 );

/**
 * Example 2: Preload Critical Assets
 */
function preload_slideshow_assets() {
    if ( is_singular() && has_shortcode( get_post()->post_content, 'elementor-template' ) ) {
        echo '<link rel="preload" href="' . plugins_url( 'thumbnail-slideshow-style.css', __FILE__ ) . '" as="style">';
        echo '<link rel="preload" href="' . plugins_url( 'thumbnail-slideshow-script.js', __FILE__ ) . '" as="script">';
    }
}
add_action( 'wp_head', 'preload_slideshow_assets', 1 );

/**
 * Example 3: Conditional Loading
 */
function conditional_slideshow_assets() {
    // Only load on pages that use the widget
    if ( ! is_singular() ) {
        return;
    }
    
    $content = get_post()->post_content;
    
    if ( strpos( $content, 'thumbnail-slideshow' ) === false ) {
        wp_dequeue_style( 'thumbnail-slideshow-style' );
        wp_dequeue_script( 'thumbnail-slideshow-script' );
    }
}
add_action( 'wp_enqueue_scripts', 'conditional_slideshow_assets', 999 );

// ============================================================================
// INTEGRATION WITH THIRD-PARTY PLUGINS
// ============================================================================

/**
 * Example 1: WooCommerce Product Gallery Integration
 */
function integrate_woocommerce_gallery( $images, $settings, $widget_id ) {
    if ( is_product() && empty( $images ) ) {
        global $product;
        
        $gallery_ids = array_merge( 
            array( $product->get_image_id() ), 
            $product->get_gallery_image_ids() 
        );
        
        foreach ( $gallery_ids as $gallery_id ) {
            $images[] = array(
                'id' => $gallery_id,
                'url' => wp_get_attachment_url( $gallery_id ),
            );
        }
    }
    
    return $images;
}
// add_filter( 'elementor_thumbnail_slideshow_images', 'integrate_woocommerce_gallery', 10, 3 );

/**
 * Example 2: Yoast SEO Schema Integration
 */
function add_slideshow_to_schema( $data, $context ) {
    if ( isset( $data['@graph'] ) ) {
        $slideshow_data = array(
            '@type' => 'ImageGallery',
            'name' => get_the_title(),
            'image' => array(),
        );
        
        // Get gallery images
        $images = get_field( 'product_gallery' );
        
        if ( $images ) {
            foreach ( $images as $image ) {
                $slideshow_data['image'][] = array(
                    '@type' => 'ImageObject',
                    'url' => $image['url'],
                    'width' => $image['width'],
                    'height' => $image['height'],
                );
            }
            
            $data['@graph'][] = $slideshow_data;
        }
    }
    
    return $data;
}
// add_filter( 'wpseo_schema_graph', 'add_slideshow_to_schema', 10, 2 );

/**
 * Example 3: WPML Translation Integration
 */
function translate_slideshow_settings( $settings ) {
    if ( function_exists( 'icl_t' ) ) {
        // Translate custom strings
        if ( isset( $settings['custom_text'] ) ) {
            $settings['custom_text'] = icl_t( 
                'elementor-thumbnail-slideshow', 
                'custom_text', 
                $settings['custom_text'] 
            );
        }
    }
    
    return $settings;
}
// add_filter( 'elementor_thumbnail_slideshow_settings', 'translate_slideshow_settings' );

// ============================================================================
// DEBUGGING AND TROUBLESHOOTING
// ============================================================================

/**
 * Enable Debug Mode
 */
define( 'THUMBNAIL_SLIDESHOW_DEBUG', true );

function slideshow_debug_log( $message, $data = null ) {
    if ( defined( 'THUMBNAIL_SLIDESHOW_DEBUG' ) && THUMBNAIL_SLIDESHOW_DEBUG ) {
        error_log( '[Thumbnail Slideshow] ' . $message );
        
        if ( $data !== null ) {
            error_log( print_r( $data, true ) );
        }
    }
}

/**
 * Add Debug Information to Footer
 */
function add_slideshow_debug_info() {
    if ( ! defined( 'THUMBNAIL_SLIDESHOW_DEBUG' ) || ! THUMBNAIL_SLIDESHOW_DEBUG ) {
        return;
    }
    
    ?>
    <script>
    console.log('Thumbnail Slideshow Debug Info:');
    jQuery('.thumbnail-slideshow-wrapper').each(function(index) {
        console.log('Slideshow #' + index, {
            'settings': jQuery(this).data('settings'),
            'slideCount': jQuery(this).find('.thumbnail-slideshow-slide').length,
            'thumbnailCount': jQuery(this).find('.thumbnail-slideshow-thumbnail').length
        });
    });
    </script>
    <?php
}
add_action( 'wp_footer', 'add_slideshow_debug_info' );
