<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$button = !empty(get_field('button')) ? get_field('button') : null;

$slice_list = !empty(get_field('slice_list')) ? get_field('slice_list') : [];
$numberList = !empty(get_field('card_list')) ? get_field('card_list') : [];

?>

<section block-name="our-factory-section" id="our-factory" class="py-5 lg:py-10 2xl:py-20 6xl:py-100 scroll-mt-10 bg-light-orange overflow-hidden">
    <div class="container-base">
        <div class="container-md">
            <div class="flex flex-col xl:flex-row gap-6 2xl:gap-12 5xl:gap-20">
                <div class="relative our-factory-section-page w-full xl:w-1/2">
                    <div class=" swiper hero-slider aspect-[4/5] md:aspect-[16/10]  xl:h-full xl:aspect-auto">
                        <div class="swiper-wrapper h-full">
                            <?php foreach ($slice_list as $index => $item_list):
                                $img = $item_list['image']['url'];
                                $alt = $item_list['image']['alt'];
                            ?>
                                <div class="swiper-slide">
                                    <img src="<?= $img ?>"
                                    alt="<?= $alt ?>" class="object-cover aspect-[722/575] w-full h-full bg-center" />
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                    <img src="<?= get_template_directory_uri() ?>/public/images/icons/bg-circle.svg" class="absolute 
                        max-w-[400px] aspect-[400/400] lg:aspect-square
                        -left-[169px] -bottom-0 xl:-bottom-[187.141px]
                        rotate-[75deg] opacity-15
                        " />
                </div>

                <div class="flex-1">
                    <h2 class="heading2"><?= $title ?></h2>
                    <div class="text-body-lg text-black-80 pt-2"><?= $description ?></div>
                    <?php if ($button):
                        $link_url = $button['url'];
                        $link_title = $button['title'];
                        $link_target = $button['target'] ? $button['target'] : '_self'; ?>
                        <a href="<?= $link_url ?>" target="<?= $link_target ?>"
                            class="inline-block btn-primary my-4 lg:my-6 3xl:my-10"><?= $link_title ?>
                        </a>
                    <?php endif; ?>

                    <div class="flex flex-col md:flex-row gap-5 lg:gap-10">
                        <?php foreach ($numberList as $index => $item_list):
                            $img = $item_list['image']['url'];
                            $alt = $item_list['image']['alt'];
                            $title = $item_list['title'];
                            $des = $item_list['description'];
                        ?>
                            <div class="bg-white p-5">
                                <img src="<?= $img ?>"
                                    alt="<?= $alt ?>"
                                    class="aspect-[40/40]">
                                <div class="heading6 text-logo-green pt-2"><?= $title ?></div>
                                <div class="text-body-md text-black-80 pt-3"><?= $description ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>