<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$image = !empty(get_field('image')) ? get_field('image') : [];
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';

?>

<div block-name="about-our-story" class="">
    <div class="container-base">
        <div class="container-md 3xl:!pr-0 relative z-10">
            <div class="flex flex-col 3xl:flex-row justify-between gap-10 lg:gap-20 items-center">
                <div class="flex flex-col gap-5">
                    <div class="text-black heading2 font-secondary leading-120 font-semibold"><?= $title ?></div>
                    <div class="text-black-80 text-body-md font-primary leading-150 font-normal"><?= $description ?></div>
                </div>
                <img class=" aspect-[960/500] w-full" src="<?= esc_url($image['url']) ?>"
                    alt="<?= esc_attr($image['alt'] ?? '') ?>">
            </div>
        </div>
    </div>
</div>