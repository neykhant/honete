<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

// $text = !empty(get_field('text')) ? get_field('text') : 'Your text here...';
// $description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
// $title = !empty(get_field('title')) ? get_field('title') : "";
// $numberList = !empty(get_field('accordion_list')) ? get_field('accordion_list') : [];
// $slice_list = !empty(get_field('image_list')) ? get_field('image_list') : [];
$image_accordion_list = !empty(get_field('image_accordion_list')) ? get_field('image_accordion_list') : [];
// echo '<script>';
// echo 'console.log("mmm434m66", ' . json_encode($image_accordion_list) . ');';
// echo '</script>';

?>

<div block-name="our-factory-image-text" class="">
    <div class="container-base">
        <div class="container-md">
            <div class="grid grid-cols-1
            our-factory-image-wrapper">
                <?php foreach ($image_accordion_list as $indexs => $item_lists):
                ?>
                    <?php if ($item_lists['is_image_left'] == true): ?>
                        <div class="grid  py-5 lg:py-10 2xl:py-20 6xl:py-100 w-full grid-cols-1 xl:grid-cols-2 gap-4 lg:gap-5 3xl:gap-10 4xl:gap-20">
                            <div class="mySwipers swiper w-full   aspect-[740/640] ">
                                <div class="swiper-wrapper">
                                    <?php foreach ($item_lists['image_list'] as $index_im => $item_list):
                                        $img = $item_list['image']['url'];
                                        $alt = $item_list['image']['alt'];
                                    ?>
                                        <div class="swiper-slide">
                                            <img src="<?= $img ?>"
                                                alt="<?= $alt ?>" class="object-cover aspect-[740/640] w-full h-full bg-center" />
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="swiper-pagination "></div>
                            </div>

                            <div class="w-full ">
                                <div class="flex flex-col items-start justify-center gap-5 ">
                                    <div class="text-black heading2 font-secondary leading-120 font-semibold"><?= $item_lists['heading'] ?></div>
                                    <div class="text-black-80 text-body-md font-normal leading-150 font-primary"><?= $item_lists['sub_heading'] ?></div>
                                </div>
                                <div class="flex justify-center items-center gap-1 my-10">
                                    <div class="w-1 h-1 bg-logo-orange rounded-[4px]"></div>
                                    <div class="w-full bg-black-20 h-[1px]"></div>
                                </div>
                                <div class="grid grid-cols-1 gap-2">
                                    <?php foreach ($item_lists['accordion_list'] as $index_acc => $item_list):
                                        $title = $item_list['title'];
                                        $des = $item_list['description'];
                                    ?>

                                        <div class="accordion-item  flex flex-col items-start justify-center ">
                                            <div class="title-1 transition-all duration-500 flex justify-between
                                                bg-light-grey items-center  cursor-pointer p-2 lg:p-5 w-full
                                                text-black heading5 font-secondary font-semibold leading-120">
                                                <span><?= $title ?></span>
                                                <img src="<?= get_template_directory_uri() ?>/public/images/icons/mminus.svg"
                                                    alt="hha-f" class="block  icon-minus aspect-[24/24] ">
                                                <img src="<?= get_template_directory_uri() ?>/public/images/icons/pplus.svg"
                                                    alt="hha-f" class="hidden icon-plus  aspect-[24/24] ">
                                            </div>

                                            <div class="content px-5 pb-5 overflow-hidden max-h-0 transition-all duration-500 text-black-80
                                                        text-body-md font-normal leading-150 font-primary" style="max-height:200px;">
                                                <?= $des ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="grid py-5 lg:py-10 2xl:py-20 6xl:py-100 w-full grid-cols-1 xl:grid-cols-2 gap-4 lg:gap-5 3xl:gap-10 4xl:gap-20">
                            <div class="w-full order-2 xl:order-1">
                                <div class="flex flex-col items-start justify-center gap-5 ">
                                    <div class="text-black heading2 font-secondary leading-120 font-semibold"><?= $item_lists['heading'] ?></div>
                                    <div class="text-black-80 text-body-md font-normal leading-150 font-primary"><?= $item_lists['sub_heading'] ?></div>
                                </div>
                                <div class="flex justify-center items-center gap-1 my-10">
                                    <div class="w-1 h-1 bg-logo-orange rounded-[4px]"></div>
                                    <div class="w-full bg-black-20 h-[1px]"></div>
                                </div>
                                <div class="grid grid-cols-1 gap-2">
                                    <?php foreach ($item_lists['accordion_list'] as $index_acc => $item_list):
                                        $title = $item_list['title'];
                                        $des = $item_list['description'];
                                    ?>
                                        <div class="accordion-item-right  flex flex-col items-start justify-center ">
                                            <div class="title-1-right transition-all duration-500 flex justify-between
                                                bg-light-grey items-center  cursor-pointer p-2 lg:p-5 w-full
                                                text-black heading5 font-secondary font-semibold leading-120">
                                                <span><?= $title ?></span>
                                                <img src="<?= get_template_directory_uri() ?>/public/images/icons/mminus.svg"
                                                    alt="hha-f" class="block  icon-minus aspect-[24/24] ">
                                                <img src="<?= get_template_directory_uri() ?>/public/images/icons/pplus.svg"
                                                    alt="hha-f" class="hidden icon-plus  aspect-[24/24] ">
                                            </div>

                                            <div class="content-right px-5  overflow-hidden max-h-0 transition-all duration-500 text-black-80
                                                        text-body-md font-normal leading-150 font-primary" style="max-height:200px;">
                                                <?= $des ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="mySwipers order-1 xl:order-2 swiper w-full   aspect-[740/640] ">
                                <div class="swiper-wrapper">
                                    <?php foreach ($item_lists['image_list'] as $index_im => $item_list):
                                        $img = $item_list['image']['url'];
                                        $alt = $item_list['image']['alt'];
                                    ?>
                                        <div class="swiper-slide">
                                            <img src="<?= $img ?>"
                                                alt="<?= $alt ?>" class="object-cover aspect-[740/640] w-full h-full bg-center" />
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="swiper-pagination "></div>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php endforeach; ?>

            </div>
        </div>
    </div>
</div>