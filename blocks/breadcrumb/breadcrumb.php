<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$text = !empty(get_field('text')) ? get_field('text') : 'Your text here...';

?>

<div block-name="breadcrumb-section" class="">
    <div class="py-5 w-full bg-light-grey">
        <div class="container-base">
            <div class="container-md">
                <?php my_custom_breadcrumbs(); ?>
            </div>
        </div>
    </div>

</div>