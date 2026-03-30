<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$slice_list = !empty(get_field('image_list')) ? get_field('image_list') : [];

?>


<div block-name="qualification" class="py-5 lg:py-10 2xl:py-20 6xl:py-100 bg-light-grey">
    <div class="container-base">
        <div class="container-md">
            <div class="flex flex-col justify-center items-center gap-5 mb-[30px] lg:mb-[60px]">
                <div class="text-black heading2 font-secondary leading-120 font-semibold"><?= $title ?></div>
                <div class="text-black-80 text-body-md font-primary leading-150 font-normal"><?= $description ?></div>
            </div>
            <div class="qualification relatives">
                <div class="swiper mySwipers-qualification w-full  ">
                    <div class="swiper-wrapper h-full">
                        <?php foreach ($slice_list as $index => $item_list):
                            $img = $item_list['image']['url'];
                            $alt = $item_list['image']['alt'];
                        ?>
                            <div class="swiper-slide ">
                                <img src="<?= $img ?>"
                                    alt="<?= $alt ?>" class="object-cover aspect-[300/400] w-full " />
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </div>
</div>