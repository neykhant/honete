<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$iframe_src = !empty(get_field('iframe_src')) ? get_field('iframe_src') : '';
$numberList = !empty(get_field('contact_list')) ? get_field('contact_list') : [];
$description = !empty(get_field('form_description')) ? get_field('form_description') : 'Your text here...';
$title_form = !empty(get_field('form_title')) ? get_field('form_title') : "";
$form_id = !empty(get_field('form_id')) ? get_field('form_id') : '';

?>
<div block-name="contact-us-form" class="py-[40px] lg:py-[100px]">
    <div class="container-base">
        <div class="container-md">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-[60px]">
                <div class="order-2 lg:order-1 flex flex-col gap-10 items-start justify-center lg:pr-[60px] lg:border-r lg:border-r-black-20">
                    <div class="relative w-full  h-[474px] max-h-[474px] overflow-hidden">
                        <iframe
                            class="w-full h-full"
                            src='<?= $iframe_src ?>'
                            frameborder='0'
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="flex flex-col justify-center items-start gap-5">
                        <?php foreach ($numberList as $index => $item_list):
                            $img = $item_list['icon']['url'];
                            $alt = $item_list['icon']['alt'];
                            $title = $item_list['title'];
                            $des = $item_list['text'];
                        ?>
                            <div class="flex flex-row justify-center items-center gap-5">
                                <div class="bg-logo-orange flex justify-center items-center min-w-[74px] w-[74px] h-[74px] rounded-[8px]">
                                    <img src="<?= $img ?>"
                                        alt="<?= $alt ?>"
                                        class="inline-block aspect-[32/30] ">
                                </div>
                                <div class="flex flex-col justify-center gap-1 items-start ">
                                    <div class="text-black heading6 font-semibold leading-120 font-secondary"><?= $title ?></div>
                                    <div class="text-black-60 text-body-md  font-normal leading-150 font-primary w-full max-w-[526px]"><?= $des ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </div>
                <div class="order-1 lg:order-2 flex flex-col items-start gap-8 w-full max-w-[720px]">
                    <div class="flex flex-col items-start gap-4">
                        <div class="text-black heading1 font-secondary font-semibold leading-120"><?= $title_form ?></div>
                        <div class="text-black-80 text-body-md font-primary font-normal leading-150 mb-[32px]"><?= $description ?></div>
                        <?php
                        if (true) {
                            gravity_form(
                                1,        // Form ID
                                false,           // Display title
                                false,           // Display description
                                false,           // Display inactive
                                '',              // Field values (array/string)
                                true,            // AJAX enabled
                                1                // Tab index start
                            );
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>