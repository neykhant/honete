<?php

/** 
 * Footer Template
 */

$footer_image = !empty(get_field('footer_logo', 'option')) ? get_field('footer_logo', 'option') : null;
$socialList = !empty(get_field('footer_social_list', 'option')) ? get_field('footer_social_list', 'option') : [];
$footer_term_of_use = !empty(get_field('footer_term_of_use', 'option')) ? get_field('footer_term_of_use', 'option') : '';
$footer_privacy_policy = !empty(get_field('footer_privacy_policy', 'option')) ? get_field('footer_privacy_policy', 'option') : '';
$footer_copy_right = !empty(get_field('footer_copy_right', 'option')) ? get_field('footer_copy_right', 'option') : [];

?>

<footer class="z-20">
    <div class="container-base bg-primary-dark-grey">
        <div class="container-md ">
            <div class="pt-[60px] pb-5 ">
                <div class="flex flex-col gap-10 md:gap-0 sm:flex-row justify-between items-start">
                    <div class="flex  flex-col gap-5 justify-center items-start">
                        <a href="<?php echo home_url(); ?>" class="inline-block aspect-[230/54]">
                            <img src="<?= esc_url($footer_image['url']) ?>"
                                alt="<?= esc_attr($footer_image['alt'] ?? '') ?>"
                                class="  aspect-[230/54] ">
                        </a>
                        <div class="flex flex-col justify-center items-start gap-2">
                            <?php foreach ($socialList as $index => $item_list):
                                $img = $item_list['icon']['url'];
                                $alt = $item_list['icon']['alt'];
                                $des = $item_list['description'];
                            ?>
                                <div class="flex justify-start items-start w-full gap-[8px] 4xl:gap-[10px]">
                                    <img src="<?= esc_url($img) ?>"
                                        alt="<?= esc_attr($alt) ?>"
                                        class="inline-block  aspect-[20/16] w-full h-full max-h-[16px] max-w-[20px] ">
                                    <div class="text-body-md text-white font-primary font-normal leading-150 max-w-[265px]"><?= $des ?></div>
                                </div>
                            <?php endforeach; ?>

                        </div>
                    </div>
                    <div class="flex flex-col w-full sm:w-auto items-start">
                        <?php
                        wp_nav_menu([
                            "theme_location" => "footer",
                            "container_class" => "footer-navigation-menu footer quick-links block",
                            "menu_class" => "footer-menu block"
                        ]);
                        ?>

                    </div>
                </div>
                <div class="flex flex-col md:flex-row justify-between items-center mt-[60px] gap-5 pt-5 border-t border-t-white opacity-[0.5]">
                    <div class="text-white text-body-sm font-primary font-normal leading-160 copy-right-footers text-center "><?= $footer_copy_right ?></div>
                    <div class="flex justify-between items-center gap-2">
                        <div class="text-white text-center text-body-sm font-primary font-normal leading-160"><?= $footer_privacy_policy ?></div>
                        <div class="text-white text-center text-body-sm font-primary font-normal leading-160 opacity-[0.3]"> | </div>
                        <div class="text-white text-center text-body-sm font-primary font-normal leading-160"><?= $footer_term_of_use ?></div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</footer>