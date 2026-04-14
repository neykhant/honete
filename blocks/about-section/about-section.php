<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */


$title = !empty(get_field('title')) ? get_field('title') : 'Your text here...';
$description = !empty(get_field('description')) ? get_field('description') : 'Your text here...';
$image = !empty(get_field('image')) ? get_field('image') : null;
$button = !empty(get_field('button_text')) ? get_field('button_text') : null;




?>

<div class="">
    <section block-name="about-us-section" id="about-us" class="relative py-5 lg:py-10 2xl:py-20 6xl:py-100 scroll-mt-10  overflow-hidden">
        <div class="container-base">
            <div class="container-md">
                <div class="flex flex-col xl:flex-row gap-5 lg:gap-6 5xl:gap-20 items-stretch">
                    <div class="flex-1">
                        <h2 class="heading2"><?php echo $title; ?></h2>
                        <div class="text-body-lg my-4 text-black-80 font-normal leading-150 lg:my-4  4xl:my-5 4xl:pb-5
                        ">
                        <!-- my-10 lg:mt-5 4xl:mt-10 lg:pb-5 3xl:pb-10 4xl:pb-20 -->
                            <?php echo $description; ?>
                        </div>
                        <?php if ($button):
                            $link_url = $button['url'];
                            $link_title = $button['title'];
                            $link_target = $button['target'] ? $button['target'] : '_self'; ?>
                            <a href="<?= $link_url ?>" target="<?= $link_target ?>"
                                class="btn-primary z-20 relative"><?= $link_title ?>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 relative xl:static mt-4 xl:mt-0">
                        <?php if (!empty($image)) : ?>
                            <img class=" aspect-[740/468] relative object-cover w-full h-full z-20"
                                src="<?= esc_url($image['url']) ?>"
                                alt="<?= esc_attr($image['alt'] ?? '') ?>" />
                        <?php endif; ?>
                        <img src="<?= get_template_directory_uri() ?>/public/images/aboutusbg.png" alt="about-us-bg" class="absolute -right-[100.355px] 2xl:right-0 -top-[155px] aspect-[556/556] z-10 opacity-100" />
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>