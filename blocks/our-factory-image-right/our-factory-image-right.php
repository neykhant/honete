<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$text = !empty(get_field('text')) ? get_field('text') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : "";
$numberList = !empty(get_field('accordion_list')) ? get_field('accordion_list') : [];
$slice_list = !empty(get_field('image_list')) ? get_field('image_list') : [];
// echo '<script>';
// echo 'console.log("mmm434m66", ' . json_encode(get_field('image_list')) . ');';
// echo '</script>';

?>

<div block-name="our-factory-image-right" class="py-[50px] lg:py-[100px]">
    <div class="container-base">
        <div class="container-md">
            <div class="flex flex-col xl:flex-row justify-between items-center gap-5 lg:gap-10 3xl:gap-20 our-factory-image-wrapper">

                <div class="w-full xl:w-1/2">
                    <div class="flex flex-col items-start justify-center gap-5 ">
                        <div class="text-black heading2 font-secondary leading-120 font-semibold"><?= $title ?></div>
                        <div class="text-black-80 text-body-md font-normal leading-150 font-primary"><?= $description ?></div>
                    </div>
                    <div class="flex justify-center items-center gap-1 my-10">
                        <div class="w-1 h-1 bg-logo-orange rounded-[4px]"></div>
                        <div class="w-full bg-black-20 h-[1px]"></div>
                    </div>
                    <div class="grid grid-cols-1 gap-2">
                        <?php foreach ($numberList as $index => $item_list):
                            $title = $item_list['heading'];
                            $des = $item_list['content'];
                        ?>
                            <div class="accordion-item-right  flex flex-col items-start justify-center ">
                                <div class="title-1-right transition-all duration-500 flex justify-between
                                 bg-light-grey items-center  cursor-pointer p-2 lg:p-5 w-full
                                  heading5 font-secondary font-semibold leading-120">
                                    <span><?= $title ?></span>
                                    <img src="<?= get_template_directory_uri() ?>/public/images/icons/mminus.svg"
                                        alt="hha-f" class="block  icon-minus max-w-6 max-h-6 aspect-[24/24] ">
                                    <img src="<?= get_template_directory_uri() ?>/public/images/icons/pplus.svg"
                                        alt="hha-f" class="hidden icon-plus max-w-6 max-h-6  aspect-[24/24] ">
                                </div>

                                <div class="content-right px-5  overflow-hidden max-h-0 transition-all duration-500 text-black-80
                                            text-body-md font-normal leading-150 font-primary" style="max-height:200px;">
                                    <?= $des ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <!-- <div class="mySwipers swiper w-full xl:!w-1/2  !aspect-[740/640] xl:!h-full">
                    <div class="swiper-wrapper h-full">
                        <?php foreach ($slice_list as $index => $item_list):
                            $img = $item_list['image']['url'];
                            $alt = $item_list['image']['alt'];
                        ?>
                            <div class="swiper-slide">
                                <img src="<?= $img ?>"
                                    alt="<?= $alt ?>" class="object-cover  aspect-[740/640] w-full h-full bg-center" />
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination "></div>
                </div> -->
            </div>
        </div>
    </div>
</div>