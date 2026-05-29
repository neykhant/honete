<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$button = !empty(get_field('button')) ? get_field('button') : null;

$numberList = !empty(get_field('image_list')) ? get_field('image_list') : [];


?>

<section block-name="sustainability-section" id="sustainability" class="py-5 lg:py-10 2xl:py-20 6xl:py-100 scroll-mt-10 bg-light-green overflow-hidden">
    <div class="container-base lg:!pr-0">
        <div class="container-md lg:!pr-0">
            <div class="flex flex-col lg:flex-row gap-10 lg:gap-20">
                <div class="w-full lg:w-full lg:max-w-[700px]">
                    <h2 class="heading2 text-logo-green"><?= $title ?></h2>
                    <div class="text-body-lg text-black-80 mt-5"><?= $description ?></div>
                    <?php if ($button):
                        $link_url = $button['url'];
                        $link_title = $button['title'];
                        $link_target = $button['target'] ? $button['target'] : '_self'; ?>
                        <a href="<?= $link_url ?>" target="<?= $link_target ?>"
                            class="inline-block btn-primary mt-10"><?= $link_title ?>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="relative w-full lg:w-full">
                    <div class="relative">
                        <div id="image-row" class="flex overflow-x-auto hide-scrollbar scroll-smooth gap-5">
                            <?php foreach ($numberList as $index => $item_list):
                                $img = $item_list['image']['url'];
                                $alt = $item_list['image']['alt'];
                            ?>
                                <img src="<?= $img ?>"
                                    alt="<?= $alt ?>"
                                    class="class="max-w-[300px] max-h-[300px] aspect-square"">
                            <?php endforeach; ?>
                        </div>

                        <button type="button" id="prev-btn"
                            class="group absolute top-1/2 left-0 -translate-y-1/2 z-20
                                bg-light-orange rounded-full p-2 sm:p-2.5 md:p-3 lg:p-3.5 shadow-md cursor-pointer
                                transition-colors duration-300 disabled:opacity-50 disabled:cursor-auto">
                            <svg class="text-primary-orange transition-colors duration-300
                                    w-5 sm:w-6 md:w-8 lg:w-10 h-5 sm:h-6 md:h-8 lg:h-10"
                                fill="currentColor" viewBox="0 0 39 39" width="39" height="39">
                                <path d="M27.2 28.8L17.6 19.2L27.2 9.6L24 6.4L11.2 19.2L24 32L27.2 28.8Z" />
                            </svg>
                        </button>



                        <button type="button" id="next-btn" class="group absolute top-1/2 right-0 -translate-y-1/2 z-20
                                    bg-light-orange rounded-full p-2 sm:p-2.5 md:p-3 lg:p-3.5
                                    shadow-md cursor-pointer transition-all duration-300">
                            <svg class="text-primary-orange transition-transform duration-300
                                        w-5 sm:w-6 md:w-8 lg:w-10 h-5 sm:h-6 md:h-8 lg:h-10"
                                fill="currentColor" viewBox="0 0 39 39">
                                <path d="M11.2 9.6L20.8 19.2L11.2 28.8L14.4 32L27.2 19.2L14.4 6.4L11.2 9.6Z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>