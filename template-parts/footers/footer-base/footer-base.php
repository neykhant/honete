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
$cookies_popup_btn_title = get_field('footer_cookie_button', 'options') ?? 'Accept';
$popup_description = get_field('footer_cookie_description', 'options') ?? null;

?>

<footer class="bg-primary-dark-grey relative">
    <div class="container-bases px-[4%] lg:px-[5%] 4xl:px-[8.51%] ">
        <div class="container-mds ">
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
                                $title = $item_list['checked_title'];
                            ?>
                                <div class="flex justify-start items-start w-full gap-[8px] 4xl:gap-[10px]">
                                    <img src="<?= esc_url($img) ?>"
                                        alt="<?= esc_attr($alt) ?>"
                                        class="inline-block  aspect-[20/16] w-full h-full max-h-[16px] max-w-[20px] ">
                                    <?php
                                    $key = strtolower(trim($title));
                                    switch ($key):
                                        case "email":
                                    ?>
                                            <div class="flex flex-col justify-center gap-1 items-start ">
                                                <a class="text-body-md text-white font-primary font-normal leading-150 max-w-[265px]" href="mailto:<?= $des ?>"><?= $des ?></a>
                                            </div>
                                        <?php
                                            break;
                                        case "phone":
                                        ?>
                                            <div class="flex flex-col justify-center gap-1 items-start ">
                                                <a class="text-body-md text-white font-primary font-normal leading-150  max-w-[265px]" href="tel:<?= $des ?>"><?= $des ?></a>
                                            </div>
                                        <?php
                                            break;
                                        case "location":
                                        ?>
                                            <div class="flex flex-col justify-center gap-1 items-start ">
                                                <div class="text-body-md text-white font-primary font-normal leading-150 md:max-w-[265px]"><?= $des ?></div>
                                            </div>
                                    <?php
                                            break;
                                    endswitch;
                                    ?>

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
                        <?php if ($footer_privacy_policy):
                            $link_url = $footer_privacy_policy['url'];
                            $link_title = $footer_privacy_policy['title'];
                            $link_target = $footer_privacy_policy['target'] ? $footer_privacy_policy['target'] : '_self'; ?>

                            <a href="<?= $link_url ?>" target="<?= $link_target ?>"
                                class="text-white text-center text-body-sm font-primary font-normal leading-160">
                                <?= $link_title ?>
                            </a>
                        <?php endif; ?>

                        <div class="text-white text-center text-body-sm font-primary font-normal leading-160 opacity-[0.3]"> | </div>

                        <?php if ($footer_term_of_use):
                            $link_url = $footer_term_of_use['url'];
                            $link_title = $footer_term_of_use['title'];
                            $link_target = $footer_term_of_use['target'] ? $footer_term_of_use['target'] : '_self'; ?>

                            <a href="<?= $link_url ?>" target="<?= $link_target ?>"
                                class="text-white text-center text-body-sm font-primary font-normal leading-160">
                                <?= $link_title ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button type="button" id="scrollTopBtn"
        class="absolute right-5 lg:right-16 top-[-40px] md:top-[-52px] z-50 bg-primary-dark-grey flex rounded-t-lg
                       p-2 md:p-3.5 justify-center   md:min-w-[104px] items-center flex-shrink-0 transition-colors duration-300 hover:bg-primary-orange">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            class="transition-transform duration-300 ease-out hover:-translate-y-2">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.75 3.24951L12.75 20.7493L11.25 20.7493L11.25 3.24951L12.75 3.24951Z" fill="white" />
            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.2501 3.99962C11.2501 7.52717 14.3522 10.4097 17.6602 10.4097L18.4102 10.4097L18.4102 8.90967L17.6602 8.90967C15.1486 8.90967 12.7501 6.66701 12.7501 3.99962L12.7501 3.24951L11.2501 3.24951L11.2501 3.99962Z" fill="white" />
            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.75 3.99962C12.75 7.52717 9.6479 10.4097 6.34 10.4097L5.59 10.4097L5.59 8.90967L6.34 8.90967C8.8515 8.90967 11.25 6.66701 11.25 3.99962L11.25 3.24951L12.75 3.24951L12.75 3.99962Z" fill="white" />
        </svg>
    </button>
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

            <button
                class="cookie-accept-btn w-full bg-primary-dark-grey
                 hover:bg-logo-orange hover:text-black leading-100 transition-all duration-300 
                  text-center text-white px-[28px] py-4 text-button font-semibold"><?= $cookies_popup_btn_title; ?></button>
        </div>
    </div>
</div>