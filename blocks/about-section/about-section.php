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


//list counters
$numberList = !empty(get_field('counter_list')) ? get_field('counter_list') : [];


?>

<div class="">
    <section block-name="about-us-section" id="about-us" class="relative py-20 lg:py-100 scroll-mt-10  overflow-hidden">
        <div class="container-base">
            <div class="container-md">
                <div class="flex flex-col xl:flex-row gap-10 xl:gap-20 items-stretch">
                    <div class="flex-1">
                        <h2 class="heading2"><?php echo $title; ?></h2>
                        <div class="text-body-lg my-10 lg:mt-10 lg:mb-20 text-black-80">
                            <?php echo $description; ?>
                        </div>
                        <?php if ($button):
                            $link_url = $button['url'];
                            $link_title = $button['title'];
                            $link_target = $button['target'] ? $button['target'] : '_self'; ?>
                            <a href="<?= $link_url ?>" target="<?= $link_target ?>"
                                class="btn-primary"><?= $link_title ?>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 relative xl:static">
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

    <section block-name="about-us-section-counter" id="about-us-counter" class="bg-primary-dark-grey">
        <div class="container-base">
            <div class="container-md">
                <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 py-16 gap-10 xl:gap-0">

                    <?php foreach ($numberList as $index => $item_list):
                        $img = $item_list['counter_image']['url'];
                        $alt = $item_list['counter_image']['alt'];
                        $title = $item_list['counter_title'];
                        $num = $item_list['counter_number'];
                        $sign = $item_list['counter_sign'];
                        $unit = $item_list['counter_unit'];
                    ?>
                        <div class="xl:px-5 2xl:px-10 first:pl-0 last:pr-0 last:border-0 xl:border-r border-grey-200 lg:my-10 border-b lg:border-b-0 pb-5 lg:pb-0">
                            <div class="flex items-start gap-x-5">
                                <div>
                                    <img src="<?= $img ?>"
                                        alt="<?= $alt ?>"
                                        class="aspect-[80/80]">

                                </div>
                                <div class="flex flex-col">
                                    <div class="text-eyebrow text-logo-orange uppercase"><?= $title ?></div>
                                    <div class="display1 text-white py-2">
                                        <span data-target="<?= $num ?>" class="count-number" ><?= $num ?></span>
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
</div>