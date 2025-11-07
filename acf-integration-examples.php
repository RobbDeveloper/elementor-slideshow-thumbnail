<?php
/**
 * ACF Gallery Integration Examples
 * 
 * This file provides examples and helper functions for integrating
 * ACF Gallery fields with the Thumbnail Slideshow Widget
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Example 1: Register ACF Gallery Field
 * 
 * Add this to your theme's functions.php or a custom plugin
 */
function register_thumbnail_slideshow_acf_fields() {
    if ( function_exists( 'acf_add_local_field_group' ) ) {
        acf_add_local_field_group( array(
            'key' => 'group_thumbnail_slideshow',
            'title' => 'Product Gallery',
            'fields' => array(
                array(
                    'key' => 'field_product_gallery',
                    'label' => 'Product Images',
                    'name' => 'product_gallery',
                    'type' => 'gallery',
                    'instructions' => 'Upload product images for the slideshow',
                    'required' => 0,
                    'min' => 1,
                    'max' => 20,
                    'insert' => 'append',
                    'library' => 'all',
                    'min_width' => 800,
                    'min_height' => 600,
                    'return_format' => 'array', // or 'id' or 'url'
                    'preview_size' => 'medium',
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'product', // Change to your post type
                    ),
                ),
            ),
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
        ));
    }
}
add_action( 'acf/init', 'register_thumbnail_slideshow_acf_fields' );

/**
 * Example 2: Programmatically Set Gallery Images
 * 
 * Use this to populate the slideshow programmatically
 */
function get_dynamic_gallery_images( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }

    // Get ACF gallery field
    $gallery = get_field( 'product_gallery', $post_id );
    
    if ( ! $gallery ) {
        return array();
    }

    $images = array();
    
    foreach ( $gallery as $image ) {
        $images[] = array(
            'id' => $image['id'],
            'url' => $image['url'],
            'alt' => $image['alt'],
            'title' => $image['title'],
        );
    }
    
    return $images;
}

/**
 * Example 3: Filter Gallery Images Before Display
 * 
 * Add custom logic to modify gallery images
 */
function filter_thumbnail_slideshow_images( $images, $settings, $widget_id ) {
    // Example: Limit to 10 images
    if ( count( $images ) > 10 ) {
        $images = array_slice( $images, 0, 10 );
    }
    
    // Example: Add watermark to images (pseudocode)
    // foreach ( $images as &$image ) {
    //     $image['url'] = add_watermark_to_image( $image['url'] );
    // }
    
    // Example: Filter by image orientation
    // $images = array_filter( $images, function( $image ) {
    //     $meta = wp_get_attachment_metadata( $image['id'] );
    //     return $meta['width'] > $meta['height']; // Only landscape
    // });
    
    return $images;
}
// Uncomment to activate the filter
// add_filter( 'elementor_thumbnail_slideshow_images', 'filter_thumbnail_slideshow_images', 10, 3 );

/**
 * Example 4: Custom Image Sizes for Slideshow
 * 
 * Register custom image sizes for better performance
 */
function register_thumbnail_slideshow_image_sizes() {
    // Main slide size
    add_image_size( 'slideshow-main', 1920, 1080, true );
    
    // Thumbnail size
    add_image_size( 'slideshow-thumb', 400, 300, true );
    
    // Lightbox size
    add_image_size( 'slideshow-lightbox', 2560, 1440, false );
}
add_action( 'after_setup_theme', 'register_thumbnail_slideshow_image_sizes' );

/**
 * Example 5: Add Custom Image Sizes to Media Library
 */
function add_slideshow_image_sizes_to_media( $sizes ) {
    return array_merge( $sizes, array(
        'slideshow-main' => __( 'Slideshow Main', 'elementor-thumbnail-slideshow' ),
        'slideshow-thumb' => __( 'Slideshow Thumbnail', 'elementor-thumbnail-slideshow' ),
        'slideshow-lightbox' => __( 'Slideshow Lightbox', 'elementor-thumbnail-slideshow' ),
    ));
}
add_filter( 'image_size_names_choose', 'add_slideshow_image_sizes_to_media' );

/**
 * Example 6: Populate Gallery from Custom Source
 * 
 * Get images from external API or custom database
 */
function get_custom_gallery_source( $source_id ) {
    // Example: Get images from a custom database table
    global $wpdb;
    
    $results = $wpdb->get_results( $wpdb->prepare(
        "SELECT image_url, image_title FROM {$wpdb->prefix}custom_gallery WHERE gallery_id = %d",
        $source_id
    ));
    
    $images = array();
    
    foreach ( $results as $result ) {
        // Upload external images to media library if needed
        $attachment_id = upload_image_from_url( $result->image_url, $result->image_title );
        
        if ( $attachment_id ) {
            $images[] = array(
                'id' => $attachment_id,
                'url' => wp_get_attachment_url( $attachment_id ),
                'alt' => $result->image_title,
                'title' => $result->image_title,
            );
        }
    }
    
    return $images;
}

/**
 * Helper Function: Upload Image from URL
 */
function upload_image_from_url( $image_url, $title = '' ) {
    require_once( ABSPATH . 'wp-admin/includes/file.php' );
    require_once( ABSPATH . 'wp-admin/includes/media.php' );
    require_once( ABSPATH . 'wp-admin/includes/image.php' );
    
    // Download file to temp location
    $tmp = download_url( $image_url );
    
    if ( is_wp_error( $tmp ) ) {
        return false;
    }
    
    // Get file name
    $file_name = basename( $image_url );
    
    // Prepare file array
    $file_array = array(
        'name' => $file_name,
        'tmp_name' => $tmp,
    );
    
    // Upload file
    $attachment_id = media_handle_sideload( $file_array, 0, $title );
    
    // Clean up temp file
    if ( ! is_wp_error( $attachment_id ) ) {
        @unlink( $tmp );
    }
    
    return $attachment_id;
}

/**
 * Example 7: Populate from WooCommerce Product Gallery
 */
function get_woocommerce_product_gallery( $product_id = null ) {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return array();
    }
    
    if ( ! $product_id ) {
        $product_id = get_the_ID();
    }
    
    $product = wc_get_product( $product_id );
    
    if ( ! $product ) {
        return array();
    }
    
    $images = array();
    
    // Add featured image
    if ( $product->get_image_id() ) {
        $images[] = array(
            'id' => $product->get_image_id(),
            'url' => wp_get_attachment_url( $product->get_image_id() ),
        );
    }
    
    // Add gallery images
    $gallery_ids = $product->get_gallery_image_ids();
    
    foreach ( $gallery_ids as $gallery_id ) {
        $images[] = array(
            'id' => $gallery_id,
            'url' => wp_get_attachment_url( $gallery_id ),
        );
    }
    
    return $images;
}

/**
 * Example 8: Add Custom CSS Classes Based on Image Count
 */
function add_custom_slideshow_classes( $classes, $image_count ) {
    if ( $image_count <= 3 ) {
        $classes[] = 'slideshow-few-images';
    } elseif ( $image_count >= 10 ) {
        $classes[] = 'slideshow-many-images';
    }
    
    return $classes;
}
// Uncomment to activate the filter
// add_filter( 'elementor_thumbnail_slideshow_classes', 'add_custom_slideshow_classes', 10, 2 );

/**
 * Example 9: Modify Lightbox Settings Programmatically
 */
function modify_slideshow_lightbox_settings( $lightbox_settings, $widget_settings ) {
    // Force disable download on specific pages
    if ( is_page( 'private-gallery' ) ) {
        $lightbox_settings['download'] = false;
    }
    
    // Add custom title to lightbox
    $lightbox_settings['title'] = get_the_title();
    
    return $lightbox_settings;
}
// Uncomment to activate the filter
// add_filter( 'elementor_thumbnail_slideshow_lightbox_settings', 'modify_slideshow_lightbox_settings', 10, 2 );

/**
 * Example 10: Add Custom Data Attributes
 */
function add_custom_slideshow_attributes( $attributes, $settings ) {
    // Add custom tracking attributes
    $attributes['data-track-gallery'] = get_the_ID();
    $attributes['data-gallery-type'] = 'product';
    
    return $attributes;
}
// Uncomment to activate the filter
// add_filter( 'elementor_thumbnail_slideshow_attributes', 'add_custom_slideshow_attributes', 10, 2 );

/**
 * Example 11: Lazy Load Images
 * 
 * Implement custom lazy loading for better performance
 */
function enable_slideshow_lazy_loading( $image_html, $image_data ) {
    // Add loading="lazy" attribute
    $image_html = str_replace( '<img ', '<img loading="lazy" ', $image_html );
    
    return $image_html;
}
// Uncomment to activate the filter
// add_filter( 'elementor_thumbnail_slideshow_image_html', 'enable_slideshow_lazy_loading', 10, 2 );

/**
 * Example 12: Integration with Polylang/WPML
 * 
 * Get gallery from translated post
 */
function get_translated_gallery( $gallery_field = 'product_gallery' ) {
    // Polylang
    if ( function_exists( 'pll_current_language' ) ) {
        $current_lang = pll_current_language();
        $post_id = pll_get_post( get_the_ID(), $current_lang );
    }
    // WPML
    elseif ( function_exists( 'icl_object_id' ) ) {
        $post_id = icl_object_id( get_the_ID(), get_post_type(), true );
    }
    else {
        $post_id = get_the_ID();
    }
    
    return get_field( $gallery_field, $post_id );
}

/**
 * Example 13: Cache Gallery Images for Performance
 */
function get_cached_gallery_images( $post_id, $gallery_field = 'product_gallery' ) {
    $cache_key = 'slideshow_gallery_' . $post_id;
    $images = wp_cache_get( $cache_key );
    
    if ( false === $images ) {
        $images = get_field( $gallery_field, $post_id );
        wp_cache_set( $cache_key, $images, '', 3600 ); // Cache for 1 hour
    }
    
    return $images;
}

/**
 * Example 14: Clear Cache When Gallery Updates
 */
function clear_gallery_cache_on_update( $post_id ) {
    $cache_key = 'slideshow_gallery_' . $post_id;
    wp_cache_delete( $cache_key );
}
add_action( 'acf/save_post', 'clear_gallery_cache_on_update', 20 );
