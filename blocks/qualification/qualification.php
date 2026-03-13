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
<!-- w-full  !aspect-[300/400] xl:!h-full -->
<!-- aspect-[4/5] md:aspect-[16/10]  xl:h-full xl:aspect-auto -->
<!-- !aspect-[300/400]max-h-[400pxs]
max-h-[400pxs] -->
<div block-name="qualification" class="py-[50px] lg:py-[100px] bg-light-grey">
    <div class="container">
        <div class="container-md">
            <div class="flex flex-col justify-center items-center gap-5 mb-[30px] lg:mb-[60px]">
                <div class="text-black heading2 font-secondary leading-120 font-semibold"><?= $title ?></div>
                <div class="text-black-80 text-body-md font-primary leading-150 font-normal"><?= $description ?></div>
            </div>
            <div class="qualification relative">
                <div class="swiper relative mySwipers-qualification w-full   
                ">
                    <div class="swiper-wrapper ">
                        <?php foreach ($slice_list as $index => $item_list):
                            $img = $item_list['image']['url'];
                            $alt = $item_list['image']['alt'];
                        ?>
                            <div class="swiper-slide">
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