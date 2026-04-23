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
    <div class="container-base lg:!pl-[0]">
        <div class="container-lg lg:!pl-0">
            <!-- <div class="flex flex-col xl:flex-row justify-center items-center gap-[100px] "> -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-[40px] 2xl:gap-[60px] 5xl:gap-[100px]">
                <img class="w-full h-full aspect-[960/700] object-cover" src="<?= esc_url($image['url']) ?>"
                    alt="<?= esc_attr($image['alt'] ?? '') ?>">
                <div class="flex flex-col pb-[30px] xl:py-0  justify-center items-start gap-[10px]">
                    <div class="heading1 text-black font-semibold leading-120 font-secondary"><?= $title ?></div>
                    <div class="text-body-md text-black-80 font-primary leading-150 font-normal line-clamp-[8] xl:line-clamp-none"><?= $description ?></div>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="py-5 w-full bg-light-grey">
        <div class="container-base">
            <div class="container-md">
                <?php my_custom_breadcrumbs(); ?>
            </div>
        </div>
    </div> -->
</div>
