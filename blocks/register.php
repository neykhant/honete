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
    );
}

add_filter('allowed_block_types_all', 'allowed_blocks_type', 10, 2);