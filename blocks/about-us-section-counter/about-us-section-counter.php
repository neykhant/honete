<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

//list counters
$numberList = !empty(get_field('counter_list')) ? get_field('counter_list') : [];

?>


<section block-name="about-us-section-counter" id="about-us-counter" class="bg-primary-dark-grey">
    <div class="container-base">
        <div class="container-md">
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 py-4 lg:py-8 5xl:py-16 gap-10 xl:gap-0">

                <?php foreach ($numberList as $index => $item_list):
                    $img = $item_list['counter_image']['url'];
                    $alt = $item_list['counter_image']['alt'];
                    $title = $item_list['counter_title'];
                    $num = $item_list['counter_number'];
                    $sign = $item_list['counter_sign'];
                    $unit = $item_list['counter_unit'];
                ?>
                    <div class="xl:px-5 4xl:px-10 first:pl-0 last:pr-0 last:border-0 xl:border-r 
                    border-grey-200 lg:my-5 4xl:my-10 border-b lg:border-b-0 pb-5 lg:pb-0">
                        <div class="flex items-start gap-x-5">
                            <div>
                                <img src="<?= $img ?>"
                                    alt="<?= $alt ?>"
                                    class="aspect-[80/80]">

                            </div>
                            <div class="flex flex-col">
                                <div class="text-eyebrow text-logo-orange font-semibold leading-100 uppercase"><?= $title ?></div>
                                <div class="display1 text-white py-2">
                                    <span data-target="<?= $num ?>" class="count-number"><?= $num ?></span>
                                    <span><?= $sign ?></span>
                                </div>
                                <div class="text-body-lg text-white"><?= $unit ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
</section>