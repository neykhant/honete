<?php
/**
 * We use WordPress's init hook to make sure
 * our blocks are registered early in the loading
 * process.
 *
 * @link https://developer.wordpress.org/reference/hooks/init/
 */

function register_acf_blocks() {
    /**
     * We register our block's with WordPress's handy
     * register_block_type();
     *
     * @link https://developer.wordpress.org/reference/functions/register_block_type/
     */
    register_block_type( dirname(__FILE__) . '/base' );
    register_block_type( dirname(__FILE__) . '/about-section' );
    register_block_type( dirname(__FILE__) . '/product-section' );
    register_block_type( dirname(__FILE__) . '/our-factory-section' );
    register_block_type( dirname(__FILE__) . '/sustainability' );
    register_block_type( dirname(__FILE__) . '/connect-with-us' );
    register_block_type( dirname(__FILE__) . '/home-banner' );
    register_block_type( dirname(__FILE__) . '/about-page-banner' );
    register_block_type( dirname(__FILE__) . '/about-our-story' );
    register_block_type( dirname(__FILE__) . '/about-card-list' );
    register_block_type( dirname(__FILE__) . '/privacy-policy' );
    register_block_type( dirname(__FILE__) . '/search-result' );
    register_block_type( dirname(__FILE__) . '/not-found-result' );
    register_block_type( dirname(__FILE__) . '/sustainability-banner' );
    register_block_type( dirname(__FILE__) . '/sustainable-materials' );
    register_block_type( dirname(__FILE__) . '/our-commitment' );
    register_block_type( dirname(__FILE__) . '/contact-us-form' );
    register_block_type( dirname(__FILE__) . '/our-factory-page-banner' );
    register_block_type( dirname(__FILE__) . '/our-factory-image-text' );
    register_block_type( dirname(__FILE__) . '/our-factory-image-right' );
    register_block_type( dirname(__FILE__) . '/qualification' );
    register_block_type( dirname(__FILE__) . '/watch-list' );
    register_block_type( dirname(__FILE__) . '/jewelry-list' );
    register_block_type( dirname(__FILE__) . '/product-detail' );
    register_block_type( dirname(__FILE__) . '/product-list-banner' );
    register_block_type( dirname(__FILE__) . '/about-us-section-counter' );
    register_block_type( dirname(__FILE__) . '/breadcrumb' );
}
// Here we call our register_acf_block() function on init.
add_action( 'init', 'register_acf_blocks' );

function allowed_blocks_type($allowed_block_types, $editor_context ) {
    // In case, you need to find out all existing block, turn on DEBUG Mode and set memory limit to 2024mb and enable this code, it will show in the error log
    // $registered_blocks = WP_Block_Type_Registry::get_instance()->get_all_registered();
    // $all_registered_blocks_key = array_keys($registered_blocks);
    // error_log(print_r($all_registered_blocks_key, true));

    return array(
        'vo-custom-blocks/base',        
        'vo-custom-blocks/about-section',        
        'vo-custom-blocks/product-section',        
        'vo-custom-blocks/our-factory-section',        
        'vo-custom-blocks/sustainability',
        'vo-custom-blocks/connect-with-us',
        'vo-custom-blocks/home-banner',
        'vo-custom-blocks/about-page-banner',
        'vo-custom-blocks/about-our-story',
        'vo-custom-blocks/about-card-list',
        'vo-custom-blocks/privacy-policy',
        'vo-custom-blocks/search-result',
        'vo-custom-blocks/not-found-result',
        'vo-custom-blocks/sustainability-banner',
        'vo-custom-blocks/sustainable-materials',
        'vo-custom-blocks/our-commitment',
        'vo-custom-blocks/contact-us-form',
        'vo-custom-blocks/our-factory-page-banner',
        'vo-custom-blocks/our-factory-image-text',
        'vo-custom-blocks/our-factory-image-right',
        'vo-custom-blocks/qualification',
        'vo-custom-blocks/watch-list',
        'vo-custom-blocks/jewelry-list',
        'vo-custom-blocks/product-detail',
        'vo-custom-blocks/product-list-banner',
        'vo-custom-blocks/about-us-section-counter',
        'vo-custom-blocks/breadcrumb'
    );
}

add_filter('allowed_block_types_all', 'allowed_blocks_type', 10, 2);