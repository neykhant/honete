<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */
$connect_with_us_title = !empty(get_field('connect_with_us_title', 'option')) ? get_field('connect_with_us_title', 'option') : 'Your text here.eee..';

$connect_with_us_description = !empty(get_field('connect_with_us_description', 'option')) ? get_field('connect_with_us_description', 'option') : 'Your text here...';
$connect_with_us_button = !empty(get_field('connect_with_us_button', 'option')) ? get_field('connect_with_us_button', 'option') : null;
$connect_with_us_image = !empty(get_field('connect_with_us_image', 'option')) ? get_field('connect_with_us_image', 'option') : [];
$connect_with_us_mobile_image = !empty(get_field('connect_with_us_mobile_image', 'option')) ? get_field('connect_with_us_mobile_image', 'option') : [];

?>

<div block-name="connect-us-home" class="bg-black text-white">
    <section slice-name="connect-bottom-section" id="connect"
        class="py-20 lg:py-100 scroll-mt-20 aspect-[1920/2000] md:aspect-[1920/700] lg:aspect-[1920/400] relative bg-cover bg-center">
        <div class="container-base absolute inset-0 h-full z-20">
            <div class="container-md h-full">
                <div class="flex h-full ">
                    <div class="flex-1 hidden lg:block"></div>
                    <div class="flex-1 text-white flex flex-col justify-center">
                        <h2 class="heading2 "><?= $connect_with_us_title ?></h2>
                        <div class="text-body-lg pt-1 3xl:pt-3 line-clamp-2"><?= $connect_with_us_description ?></div>
                        <?php if ($connect_with_us_button):
                            $link_url = $connect_with_us_button['url'];
                            $link_title = $connect_with_us_button['title'];
                            $link_target = $connect_with_us_button['target'] ? $connect_with_us_button['target'] : '_self'; ?>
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
        <img src="<?php echo  $connect_with_us_image['url'] ?? ''; ?>"
            alt="" class="absolute inset-0 object-cover w-full h-full hidden md:flex" />
        <!-- for mobile -->
        <img src="<?php echo $connect_with_us_mobile_image['url'] ?? ''; ?>"
            alt="" class="absolute flex md:hidden inset-0 object-cover w-full h-full" />
        <!-- hidden md: -->
        <!-- <img src="<?= get_template_directory_uri() ?>/public/images/overlay-cont.png" 
        class="absolute hidden md:flex inset-0 object-cover object-center w-full h-full " /> -->
        <!-- flex md:hidden -->
    </section>
</div>