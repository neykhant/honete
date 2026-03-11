<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';

?>

<div block-name="sustainability-banner" class="">
    <div class="container-base xl:!pl-[0]">
        <div class="container-xss">
            <div class="flex flex-col xl:flex-row justify-center items-center ">
                <img class=" aspect-[960/700]" src="<?= esc_url($image['url']) ?>"
                    alt="<?= esc_attr($image['alt'] ?? '') ?>">
                <div class="flex flex-col py-[30px] xl:py-0 px-[50px] 4xl:px-[100px] justify-center items-center gap-[10px]">
                    <div class="heading1 text-black font-semibold leading-120 font-secondary"><?= $title ?></div>
                    <div class="text-body-md text-black-80 font-primary leading-150 font-normal"><?= $description ?></div>
                </div>
            </div>
        </div>
    </div>

</div>