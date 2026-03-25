<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$numberList = !empty(get_field('card_list')) ? get_field('card_list') : [];

?>

<div block-name="about-card-list" class="bg-[#FFF7F2] py-5 lg:py-10 2xl:py-20 6xl:py-100 overflow-hidden">
    <div class="container-base">
        <div class="container-md relative">
            <img src="<?= get_template_directory_uri() ?>/public/images/icons/right-img.svg" alt="about-us-bg" class="absolute -right-[110px] lg:-right-[80px] -top-[250px] lg:-top-[290px] aspect-[539/539] z-10" />
            <img src="<?= get_template_directory_uri() ?>/public/images/icons/left-img.svg" alt="left-bg" class="absolute -left-[62px] -bottom-[250px] lg:-bottom-[360px] z-10 opacity-100 aspect-[539/539]" />

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 3xl:gap-10">
                <?php foreach ($numberList as $index => $item_list):
                    $img = $item_list['image']['url'];
                    $alt = $item_list['image']['alt'];
                    $title = $item_list['title'];
                    $des = $item_list['description'];
                ?>
                    <div class="bg-[#fff] relative z-[99] px-5 3xl:px-10 py-5 xl:py-10 5xl:py-20 flex flex-col gap-5 lg:gap-6">
                        <div><img src="<?= $img ?>"
                                alt="<?= $alt ?>"
                                class="aspect-[55/60]"></div>
                        <div class="text-black font-secondary  heading3 leading-120 font-semibold"><?= $title ?></div>
                        <div class="text-black-80 font-primary text-body-md font-normal leading-150"><?= $des ?></div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>
</div>