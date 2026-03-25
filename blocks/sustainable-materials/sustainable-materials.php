<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$numberList = !empty(get_field('image_list')) ? get_field('image_list') : [];
$title = !empty(get_field('title')) ? get_field('title') : "";

?>

<div block-name="sustainable-materials" class="py-5 lg:py-10 2xl:py-20 6xl:py-100">
    <div class="container-base">
        <div class="container-md">
            <div class="flex justify-center items-center mb-[30px] 3xl:mb-[60px]">
                <div class="heading2 font-secondary font-semibold leading-120 "><?= $title?></div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                <?php foreach ($numberList as $index => $item_list):
                    $img = $item_list['image']['url'];
                    $alt = $item_list['image']['alt'];
                    $title = $item_list['title'];
                    $des = $item_list['description'];
                ?>
                    <div class="flex flex-col justify-center items-start">
                        <img src="<?= $img ?>"
                            alt="<?= $alt ?>"
                            class="aspect-[760/340] w-full">
                        <div class="mt-5 heading4 font-semibold leading-120 font-secondary text-logo-green "><?= $title ?></div>
                        <div class="mt-[10px] text-body-md text-black-80 font-primary leading-150 font-normal"><?= $des ?></div>

                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>
</div>
