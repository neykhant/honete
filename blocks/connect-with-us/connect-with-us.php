<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */
$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$button = !empty(get_field('button_connect')) ? get_field('button_connect') : null;
$image = !empty(get_field('image')) ? get_field('image') : [];
$mobile_image = !empty(get_field('mobile_image')) ? get_field('mobile_image') : [];

?>

<div block-name="connect-us-home" class="bg-black text-white">
    <section slice-name="connect-bottom-section" id="connect"
        class="py-20 lg:py-100 scroll-mt-20 aspect-[1920/2000] md:aspect-[1920/700] lg:aspect-[1920/400] relative bg-cover bg-center">
        <div class="container-base absolute inset-0 h-full z-20">
            <div class="container-md h-full">
                <div class="flex h-full ">
                    <div class="flex-1 hidden lg:block"></div>
                    <div class="flex-1 text-white flex flex-col justify-center">
                        <h2 class="heading2 "><?= $title ?></h2>
                        <div class="text-body-lg pt-1 3xl:pt-3 line-clamp-2"><?= $description ?></div>
                        <?php if ($button):
                            $link_url = $button['url'];
                            $link_title = $button['title'];
                            $link_target = $button['target'] ? $button['target'] : '_self'; ?>
                            <a href="<?= $link_url ?>" target="<?= $link_target ?>"
                                class="text-button inline-block max-w-max w-auto underline underline-offset-4 mt-3 3xl:mt-5 "><?= $link_title ?>
                                <!-- disabled-nows -->
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
        <div class="absolute inset-0 bg-logo-green/50 md:bg-transparent md:bg-green-fade z-10"></div>
        <!-- for desktop -->
        <img src="<?= esc_url($image['url']) ?>"
            alt="<?= esc_attr($image['alt'] ?? '') ?>" class="absolute inset-0 object-cover w-full h-full hidden md:flex" />
        <!-- for mobile -->
        <img src="<?= esc_url($mobile_image['url']) ?>"
            alt="<?= esc_attr($mobile_image['alt'] ?? '') ?>" class="absolute flex md:hidden inset-0 object-cover w-full h-full" />
        <!-- hidden md: -->
        <img src="<?= get_template_directory_uri() ?>/public/images/overlay-cont.png" 
        class="absolute hidden md:flex inset-0 object-cover object-center w-full h-full " />
        <!-- flex md:hidden -->
    </section>
</div>