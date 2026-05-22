<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$heading = !empty(get_field('heading')) ? get_field('heading') : 'Your heading here...';
$sub_heading = !empty(get_field('sub_heading')) ? get_field('sub_heading') : 'Your sub_heading here...';


?>

<div class="py-[40px] lg:py-[80px] bg-primary-dark-grey">
    <div class="container-base">
        <div class="container-sm">
            <h1 class="text-logo-orange text-center mb-5 text-eyebrow font-semibold leading-100 uppercase font-secondary"><?php echo esc_html($heading); ?></h1>
            <h2 class="text-white heading1 text-center leading-120 font-secondary font-semibold"><?php echo esc_html($sub_heading); ?></h2>
        </div>
    </div>
</div>