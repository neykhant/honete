<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$text = !empty(get_field('text')) ? get_field('text') : 'Your text here...';

?>

<div class="py-[40px] lg:py-[80px] bg-primary-dark-grey">
    <div class="container-base">
        <div class="container-sm">
            <h1 class="text-logo-orange text-center mb-5 text-eyebrow font-semibold leading-100 uppercase font-secondary">Our Product</h1>
            <h2 class="text-white heading1 text-center leading-120 font-secondary font-semibold">Watch</h2>
        </div>
    </div>
</div>