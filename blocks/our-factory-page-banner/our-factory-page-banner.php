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

<div block-name="our-factory-page-banner" class="">
    <div class="container-base lg:!pl-0">
        <div class="container-md lg:!pl-0">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-[30px] xl:gap-[50px] 4xl:gap-[80px]">
                <img class=" aspect-[960/700] w-full" src="<?= esc_url($image['url']) ?>"
                    alt="<?= esc_attr($image['alt'] ?? '') ?>">
                <div class="flex bg-white flex-col items-start pb-[20px] xl:pb-0 justify-center gap-[10px]  ">
                    <div class="text-black heading1 leading-120 font-semibold font-secondary"><?= $title ?></div>
                    <div class="text-black-80 text-body-md leading-150 font-normal font-primary line-clamp-[8] xl:line-clamp-none"><?= $description ?></div>
                </div>
            </div>
        </div>
    </div>
</div>