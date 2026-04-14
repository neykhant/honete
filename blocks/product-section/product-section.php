<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$image_list = !empty(get_field('image_list')) ? get_field('image_list') : 'Your text here...';

?>
                      
<section block-name="our-product-section" id="our-product" class="py-5 lg:py-10 2xl:py-20 6xl:py-100 scroll-mt-10">
    <div class="container-base">
        <div class="container-md">
            
            <h2 class="heading2 text-center"><?= $title ?></h2>
            <div class="text-body-lg text-black-80 text-center lg:w-2/3 mx-auto"><?= $description ?></div>
            <div class="flex flex-col md:flex-row mt-8 lg:mt-60">
                <!-- gap-5 lg:gap-10 xl:gap-60  -->
                <?php foreach ($image_list as $index => $item_list):
                    $img = $item_list['image']['url'];
                    $alt = $item_list['image']['alt'];
                    $label = $item_list['label'];
                    $link_tag_url = $item_list['link_tag']? $item_list['link_tag']['url']:'';
                    $link_tag_target = $item_list['link_tag'] ? $item_list['link_tag']['target'] : '_self' ;
                ?>
                <a href="<?= $link_tag_url ?>" target="<?= $link_tag_target ?>"
                 class="inline-block group <?= $index === 0 ? 'mb-5 lg:mb-0 md:mr-5 lg:mr-10 xl:mr-60 ' : '' ?> ">
                    <div class="relative overflow-hidden">
                        <img src="<?= $img ?>"
                            alt="<?= $alt ?>" class=" object-cover w-full h-full aspect-[4/5] md:aspect-[750/500] transition-transform duration-700 ease-out hover:scale-110" />
                        <div class="absolute group-hover:-translate-y-5 group-hover:underline group-hover:underline-offset-4 group-hover:decoration-3 group-hover:decoration-logo-orange duration-300 transition-all bottom-8 z-20 heading4 text-white left-1/2 -translate-x-1/2"><?= $label ?></div>
                    </div>
                </a>
                <?php endforeach; ?>

                <!-- <div class="relative overflow-hidden">
                    <img src="./images/our-product/jewelry.jpg" class=" object-cover w-full h-full aspect-[4/5] md:aspect-[750/500] transition-transform duration-700 ease-out hover:scale-110" />
                    <p class="absolute bottom-8 z-10 heading4 text-white left-1/2 -translate-x-1/2">Jewelry</p>
                </div> -->
            </div>
        </div>
    </div>
</section>