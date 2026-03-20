<?php

/** 
 * Footer Template
 */

$footer_image = !empty(get_field('footer_logo', 'option')) ? get_field('footer_logo', 'option') : null;
$socialList = !empty(get_field('footer_social_list', 'option')) ? get_field('footer_social_list', 'option') : [];
$footer_term_of_use = !empty(get_field('footer_term_of_use', 'option')) ? get_field('footer_term_of_use', 'option') : '';
$footer_privacy_policy = !empty(get_field('footer_privacy_policy', 'option')) ? get_field('footer_privacy_policy', 'option') : '';
$footer_copy_right = !empty(get_field('footer_copy_right', 'option')) ? get_field('footer_copy_right', 'option') : [];


// $cookies_popup = get_field('cookies_popup_settings', 'options') ?? null;
$cookies_popup_btn = get_field('footer_cookie_button', 'options') ?? 'Accept';
$popup_description = get_field('footer_cookie_description', 'options') ?? null;


// echo '<script>';
// echo 'console.log("mmm434m66", ' . json_encode($cookies_popup_btn) . ');';
// echo '</script>';


?>

<footer class="">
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

<div
    class="fixed md:right-10 backdrop-blur-[2px] bg-white shadow-[0_0_11px_0_rgba(0,0,0,0.15)]
     right-5 md:bottom-10 bottom-5 w-full sm:max-w-[400px] max-w-[85%] p-6 lg:p-8 rounded z-[99] cookie-popup ">
    <div class="w-full ">
        <div
            class="text-black-80 font-normal text-body-md font-primary leading-150
             [&_a]:underline [&_a]:[text-decoration-skip-ink:none]
              [&_a]:[text-underline-position:from-font]">
            <?= $popup_description; ?>
        </div>
        <div class="mt-5">
            <?php if ($cookies_popup_btn):
                $link_url = $cookies_popup_btn['url'];
                $link_title = $cookies_popup_btn['title'];
                $link_target = $cookies_popup_btn['target'] ? $cookies_popup_btn['target'] : '_self'; ?>
                <button
                    class="cookie-accept-btn w-full bg-primary-dark-grey
                 hover:bg-logo-orange hover:text-black leading-100 transition-all duration-300 
                  text-center text-white px-[28px] py-4 text-button font-semibold"><?= $link_title; ?></button>
            <?php endif; ?>

        </div>
    </div>
</div>

