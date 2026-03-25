<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$text = !empty(get_field('text')) ? get_field('text') : 'Your text here...';

?>
<div class="py-5 w-full bg-light-grey">
    <div class="container-base">
        <div class="container-md">
            <?php my_custom_breadcrumbs(); ?>
        </div>
    </div>
</div>
<div block-name="product-detail" class="py-5 lg:py-10 2xl:py-20 6xl:py-100">
    <div class="container-base">
        <div class="container-md">
            <button class="text-black-80 hover:text-primary-orange group transition-all duration-300 flex justify-between items-center text-center text-button font-secondary font-semibold leading-100" onclick="history.back()">
                <svg class="group-hover:text-primary-orange transition-all duration-300 text-[#333333]" xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none">
                    <path d="M4.75526 5.13954e-05L-0.000571789 4.75589L4.75526 9.51172L5.93359 8.33339L2.35609 4.75589L5.93359 1.17839L4.75526 5.13954e-05Z"
                     fill="currentColor" />
                </svg>
                <span class="ml-[10px]">Back</span>
            </button>
            <div class="grid grid-cols-1 gap-5 lg:gap-10 3xl:gap-20 lg:grid-cols-2 lg:mt-5 3xl:mt-10 6xl:mt-20">
                <div class="product-detail-swipper h-auto max-h-max relative">
                    <div style="--swiper-navigation-color: #ED7D31; --swiper-pagination-color: #ED7D31" class="swiper mySwiper2">
                        <div class="swiper-wrapper slider1-wrapper">
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-1.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-2.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-3.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-4.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-5.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-6.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-7.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-8.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-9.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-10.jpg" />
                            </div>
                        </div>
                    </div>
                    <div thumbsSlider="" class="swiper mySwiper-detail max-w-[70%]">
                        <div class="swiper-wrapper slider2-wrapper">
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-1.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-2.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-3.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-4.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-5.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-6.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-7.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-8.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-9.jpg" />
                            </div>
                            <div class="swiper-slide">
                                <img src="https://swiperjs.com/demos/images/nature-10.jpg" />
                            </div>
                        </div>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                <div class="grid grid-cols-1 gap-5">
                    <div class="text-black heading1 font-secondary font-semibold leading-120">Classic Chrono 42</div>
                    <div class="text-black-80 text-body-lg font-primary leading-150 font-normal">The Honnete Classic Chrono 42 is a versatile timepiece designed for everyday wear, combining precise engineering with a clean, contemporary aesthetic. Built for reliability and customization, it is suitable for a wide range of OEM brand applications.</div>
                    <div class="text-black-60 text-body-md font-primary leading-150 font-normal">
                        Case Size: 42mm </br>
                        Case Material: Stainless steel </br>
                        Movement: Quartz </br>
                        Glass: Mineral </br>
                        Water Resistance: 5 ATM </br>
                        Dial: Customizable color, markers, and logo </br>
                        Strap: Stainless steel / Leather / Silicone </br>
                        Functions: Time, date, chronograph </br>
                    </div>
                    <div class="accordion-item-product-detail mt-5 flex flex-col items-start justify-center ">
                        <div class="title-1 transition-all duration-500 flex justify-between
                                 bg-light-grey items-center  cursor-pointer p-2 lg:p-5 w-full
                                  text-black heading5 font-secondary font-semibold leading-120">
                            <span>This is a Title</span>
                            <img src="<?= get_template_directory_uri() ?>/public/images/icons/mminus.svg"
                                alt="hha-f" class="block  icon-minus aspect-[24/24] ">
                            <img src="<?= get_template_directory_uri() ?>/public/images/icons/pplus.svg"
                                alt="hha-f" class="hidden icon-plus  aspect-[24/24] ">
                        </div>

                        <div class="content px-5  overflow-hidden max-h-0 transition-all duration-500 text-black-80
                            text-body-md font-normal leading-150 font-primary" style="max-height:200px;">
                            Lorem ipsum dolor sit amet consectetur. Pharetra quis nec vel nunc. Sit rhoncus metus duis vel ultricies sed quis. Sed nunc non sed ultrices. Magna rutrum ac sed consectetur scelerisque morbi nisi. Ultricies nunc suspendisse dolor facilisis nullam non morbi. Imperdiet nam sed convallis dolor. In aliquam nisl quam pellentesque quisque risus consequat sed augue. A ipsum arcu tortor euismod. Nunc eget feugiat tempus arcu mauris fermentum vitae sit urna. Eget purus rutrum pharetra interdum feugiat velit leo.
                            Sit pretium eget enim tempor volutpat enim. Praesent id at leo facilisis. Amet sagittis sagittis sagittis vitae. Mattis imperdiet bibendum erat nulla ut ac donec.
                        </div>
                    </div>
                    <div class="accordion-item-product-detail mt-0 flex flex-col items-start justify-center ">
                        <div class="title-1 transition-all duration-500 flex justify-between
                                 bg-light-grey items-center  cursor-pointer p-2 lg:p-5 w-full
                                  text-black heading5 font-secondary font-semibold leading-120">
                            <span>This is a Title</span>
                            <img src="<?= get_template_directory_uri() ?>/public/images/icons/mminus.svg"
                                alt="hha-f" class="block  icon-minus aspect-[24/24] ">
                            <img src="<?= get_template_directory_uri() ?>/public/images/icons/pplus.svg"
                                alt="hha-f" class="hidden icon-plus  aspect-[24/24] ">
                        </div>

                        <div class="content px-5  overflow-hidden max-h-0 transition-all duration-500 text-black-80
                            text-body-md font-normal leading-150 font-primary" style="max-height:200px;">
                            Lorem ipsum dolor sit amet consectetur. Pharetra quis nec vel nunc. Sit rhoncus metus duis vel ultricies sed quis. Sed nunc non sed ultrices. Magna rutrum ac sed consectetur scelerisque morbi nisi. Ultricies nunc suspendisse dolor facilisis nullam non morbi. Imperdiet nam sed convallis dolor. In aliquam nisl quam pellentesque quisque risus consequat sed augue. A ipsum arcu tortor euismod. Nunc eget feugiat tempus arcu mauris fermentum vitae sit urna. Eget purus rutrum pharetra interdum feugiat velit leo.
                            Sit pretium eget enim tempor volutpat enim. Praesent id at leo facilisis. Amet sagittis sagittis sagittis vitae. Mattis imperdiet bibendum erat nulla ut ac donec.
                        </div>
                    </div>
                </div>
            </div>
            <div class="pt-5 lg:pt-10 2xl:pt-20 6xl:pt-100">
                <div class="text-black heading3 font-secondary font-semibold mb-10 text-center leading-120">You Might Also Like</div>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-[60px]">
                    <div class="flex overflow-hidden group flex-col items-center gap-5 cursor-pointer">
                        <img src="<?= get_template_directory_uri() ?>/public/images/product-details.png"
                            alt="header-f" class="object-cover group-hover:scale-105 transition-all duration-300  aspect-[480/372] ">
                        <div class="line-clamp-2 text-black font-secondary heading5 font-semibold leading-120">Watch 04</div>
                    </div>
                    <div class="flex overflow-hidden group flex-col items-center gap-5 cursor-pointer">
                        <img src="<?= get_template_directory_uri() ?>/public/images/product-details.png"
                            alt="header-f" class="object-cover group-hover:scale-105 transition-all duration-300  aspect-[480/372] ">
                        <div class="line-clamp-2 text-black font-secondary heading5 font-semibold leading-120">Watch 04</div>
                    </div>
                    <div class="flex overflow-hidden group flex-col items-center gap-5 cursor-pointer">
                        <img src="<?= get_template_directory_uri() ?>/public/images/product-details.png"
                            alt="header-f" class="object-cover group-hover:scale-105 transition-all duration-300  aspect-[480/372] ">
                        <div class="line-clamp-2 text-black font-secondary heading5 font-semibold leading-120">Watch 04</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Initialize Swiper -->
<script>
    var swiper = new Swiper(".mySwiper-detail", {
        spaceBetween: 10,
        slidesPerView: 4,
        freeMode: true,
        watchSlidesProgress: true,
    });
    var swiper2 = new Swiper(".mySwiper2", {
        spaceBetween: 10,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        thumbs: {
            swiper: swiper,
        },
    });
</script>