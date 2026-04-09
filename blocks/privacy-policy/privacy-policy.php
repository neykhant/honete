<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$date = !empty(get_field('date')) ? get_field('date') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$numberList = !empty(get_field('text_list')) ? get_field('text_list') : [];

?>

<div block-name="privacy-policy" class="py-10 lg:py-15 2xl:py-20 6xl:py-100">
    <div class="container-base">
        <div class="container-xs flex justify-center items-center">
            <div class="max-w-[1000px] flex flex-col gap-10 w-full ">
                <div class="flex flex-col gap-10 justify-center items-center text-center">
                    <div class="text-black heading1 font-secondary  leading-120 font-semibold"><?= $title ?></div>
                    <div class="text-black-60 text-body-md font-primary  leading-150 font-normal"><?= $date ?></div>
                    <div class="text-black-60 text-body-md font-primary  leading-150 font-normal text-start"><?= $description ?></div>
                </div>
                <div>
                    <?php foreach ($numberList as $index => $item_list):
                        $title = $item_list['title'];
                        $des = $item_list['description'];
                    ?>
                        <div class="flex flex-col gap-5 justify-center items-start">
                            <div class="text-primary-orange heading4 font-secondary  leading-120 font-semibold"><?= $title ?></div>
                            <div class="text-black-60 text-body-md font-primary  leading-150 font-normal"><?= $des ?></div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>
    </div>
</div>