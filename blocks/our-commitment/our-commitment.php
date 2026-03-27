<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$title = !empty(get_field('title')) ? get_field('title') : "";
$numberList = !empty(get_field('cart_commit_list')) ? get_field('cart_commit_list') : [];
$bgColor = !empty(get_field('bg_color')) ? get_field('bg_color') : 'bg-light-green';
$borderColor = !empty(get_field('border_color')) ? get_field('border_color') : 'bg-light-orange';

echo '<script>';
echo 'console.log("mmm434m66", ' . json_encode($bgColor) . ');';
echo 'console.log("werrerer", ' . json_encode($borderColor) . ');';
echo '</script>';

?>
<!-- bg-light-green -->
<div block-name="our-commitment" class="py-5 lg:py-10 2xl:py-20 6xl:py-100 <?php echo $bgColor == 'light-orange-green' ? 'bg-light-green' : 'bg-light-orange'; ?> ">
    <div class="container-base">
        <div class="container-md flex flex-col justify-center items-center">
            <div class="flex flex-col justify-center items-center gap-5 mb-[30px] lg:mb-[60px] w-full max-w-[1000px]">
                <div class="text-black text-center heading2 font-secondary leading-120 font-semibold"><?= $title ?></div>
                <div class="text-black-80 text-center text-body-md font-primary leading-150 font-normal"><?= $description ?></div>
            </div>

            <div class="grid sm:grid-cols-2 3xl:grid-cols-4 gap-5 lg:gap-10">
                <?php foreach ($numberList as $index => $item_list):
                    $img = $item_list['icon']['url'];
                    $alt = $item_list['icon']['alt'];
                    $title = $item_list['title'];
                    $des = $item_list['description'];
                ?>
                    <div class="flex flex-col justify-center items-start p-5 xl:p-9 border  <?php echo $borderColor=='grey-red' ? 'border-primary-orange' : ' border-logo-green'; ?> ">
                        <img src="<?= $img ?>"
                            alt="<?= $alt ?>"
                            class="aspect-[40/40] ">
                        <div class="text-black heading5 font-semibold mt-4 leading-120 font-secondary"><?= $title ?></div>
                        <div class="text-black-80 font-normal mt-[10px] leading-150 font-primary"><?= $des ?></div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>
</div>