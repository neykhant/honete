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

?>

<div block-name="connect-us-home" class="bg-black text-white">
    <section slice-name="connect-bottom-section" id="connect" class="py-20 lg:py-100 scroll-mt-20 aspect-[1920/2000] md:aspect-[1920/700] lg:aspect-[1920/400] relative bg-cover bg-center">
        <div class="container-base absolute inset-0 h-full z-20">
            <div class="container-md h-full">
                <div class="flex h-full ">
                    <div class="flex-1 hidden md:block"></div>
                    <div class="flex-1 text-white flex flex-col justify-center">
                        <h2 class="heading2 "><?= $title ?></h2>
                        <div class="text-body-lg pt-3"><?= $description ?></div>
                        <?php if ($button):
                            $link_url = $button['url'];
                            $link_title = $button['title'];
                            $link_target = $button['target'] ? $button['target'] : '_self'; ?>
                            <a href="<?= $link_url ?>" target="<?= $link_target ?>"
                                class="text-button inline-block max-w-max w-auto underline underline-offset-4 mt-5 disabled-nows"><?= $link_title ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <button type="button" id="scrollTopBtn"
                class="absolute right-5 lg:right-16 bottom-0 bg-primary-dark-grey flex rounded-t-lg
                        p-3.5 justify-center  items-center flex-shrink-0 transition-colors duration-300 hover:bg-primary-orange">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    class="transition-transform duration-300 ease-out hover:-translate-y-2">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12.75 3.24951L12.75 20.7493L11.25 20.7493L11.25 3.24951L12.75 3.24951Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.2501 3.99962C11.2501 7.52717 14.3522 10.4097 17.6602 10.4097L18.4102 10.4097L18.4102 8.90967L17.6602 8.90967C15.1486 8.90967 12.7501 6.66701 12.7501 3.99962L12.7501 3.24951L11.2501 3.24951L11.2501 3.99962Z" fill="white" />
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12.75 3.99962C12.75 7.52717 9.6479 10.4097 6.34 10.4097L5.59 10.4097L5.59 8.90967L6.34 8.90967C8.8515 8.90967 11.25 6.66701 11.25 3.99962L11.25 3.24951L12.75 3.24951L12.75 3.99962Z" fill="white" />
                </svg>
            </button>
        </div>
        <div class="absolute inset-0 bg-logo-green/50 md:bg-transparent md:bg-green-fade z-10"></div>
        <img src="<?= esc_url($image['url']) ?>"
            alt="<?= esc_attr($image['alt'] ?? '') ?>" class="absolute inset-0 object-cover w-full h-full hidden md:flex" />
        <img src="<?= get_template_directory_uri() ?>/public/images/overlay-cont.png" class="absolute inset-0 object-cover object-center w-full h-full flex md:hidden" />
    </section>
</div>