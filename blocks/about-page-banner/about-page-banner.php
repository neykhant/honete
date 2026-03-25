<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$image = !empty(get_field('image')) ? get_field('image') : [];
$image_description = !empty(get_field('image_description')) ? get_field('image_description') : 'Your text here...';

?>

<section block-name="about-page-banner" class="py-5 lg:py-10 2xl:py-20 6xl:py-100">
    <div class="container-base">
        <div class="container-md ">
            <div class="flex flex-col gap-5 2xl:gap-10 5xl:gap-[60px]">
                <div class="flex  flex-col gap-5">
                    <div class="text-black text-center heading1 font-secondary font-semibold leading-120"><?= $title ?></div>
                    <div class="text-black-80 text-body-lg font-primary font-normal leading-150"><?= $description ?></div>
                </div>
                <div class="flex flex-col lg:flex-row justify-between items-center gap-4 lg:gap-8 3xl:gap-20">
                    <!-- Image -->
                    <img
                        class="w-full lg:w-2/5  aspect-[680/450] object-cover"
                        src="<?= esc_url($image['url']) ?>"
                        alt="<?= esc_attr($image['alt'] ?? '') ?>">

                    <!-- Text -->
                    <div class="w-full  lg:w-3/5 text-black-80 font-primary text-body-lg leading-150 font-normal">
                        <?= $image_description ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

</section>