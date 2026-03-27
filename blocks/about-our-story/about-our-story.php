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

<div block-name="about-our-story" class="bg-light-grey py-[50px] lg:py-[0px]">
    <div class="container-base lg:!pr-0">
        <div class="container-md lg:!pr-0 relative z-10">
            <div class="flex flex-col lg:flex-row justify-between gap-5 3xl:gap-10 5xl:gap-20 items-center">
                <div class="flex w-full   lg:w-[50%] 3xl:w-2/5 flex-col gap-3 3xl:gap-5">
                    <div class="text-black heading2 font-secondary leading-120 font-semibold"><?= $title ?></div>
                    <div class="text-black-80 text-body-md font-primary leading-150 font-normal line-clamp-6 2xl:line-clamp-none"><?= $description ?></div>
                </div>
                <img class="object-cover lg:w-[50%] 3xl:w-[60%] aspect-[960/500] w-full" src="<?= esc_url($image['url']) ?>"
                    alt="<?= esc_attr($image['alt'] ?? '') ?>">
            </div>
        </div>
    </div>
</div>