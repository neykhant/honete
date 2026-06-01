<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$watch_id = get_the_ID();
$title = get_the_title();

$galleries = get_field('watch_gallery', $watch_id) ?? [];
$description = get_field('description', $watch_id) ?? '';
$watch_attributes = get_field('watch_attributes', $watch_id) ?? '';

$specifications = get_field('specifications', $watch_id) ?? '';
$features = get_field('features', $watch_id) ?? '';

$product_details = get_field('product_details', $watch_id) ?? [];

$liked_watches = get_field('you_might_also_like', $watch_id) ?? [];

// get latest 3 watches
$args = [
    'post_type' => 'watch',
    'post_status' => 'publish',
    'posts_per_page' => 3,
    'orderby' => 'date',
    'order' => 'DESC',
];

$watch_query = new WP_Query($args);

$url = $_SERVER['REQUEST_URI'];
$path = trim($url, '/');
$segments = explode('/', $path);

$product = $segments[0] ?? '';
$product_type = ucwords($segments[0] ?? '');

?>
<div class="py-5 w-full bg-light-grey">
    <div class="container-base">
        <div class="container-md">
            <nav class="breadcrumbs  event-breadcrumb font-primary text-black-80 font-normal leading-150 text-body-md flex items-center flex-wrap">
                <a class=" hover:text-black transition-all duration-300" href="<?= home_url() ?>"> <?php echo esc_html__('Home', 'your-text-domain') ?></a>
                <a class=" hover:text-black transition-all duration-300" href="/<?php echo esc_html($product) ?>">Our Product</a>
                <a class=" hover:text-black transition-all duration-300" href="/<?php echo esc_html($product) ?>"><?= esc_html($product_type) ?></a>
                <div class="text-primary-orange text-body-md font-normal leading-150 font-primary"><?= esc_html($product_type) ?> Detail</div>

            </nav>
        </div>
    </div>
</div>

<div block-name="product-detail-watch" class="py-5 lg:py-10 2xl:py-20 6xl:py-100">
    <div class="container-base">
        <div class="container-md">
            <button onclick="history.back()"
                class="text-black-80 hover:text-primary-orange group transition-all duration-300 flex justify-between items-center text-center text-button font-secondary font-semibold leading-100" onclick="history.back()">
                <svg class="group-hover:text-primary-orange transition-all duration-300 text-[#333333]" xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none">
                    <path d="M4.75526 5.13954e-05L-0.000571789 4.75589L4.75526 9.51172L5.93359 8.33339L2.35609 4.75589L5.93359 1.17839L4.75526 5.13954e-05Z"
                        fill="currentColor" />
                </svg>
                <span class="ml-[10px]">Back</span>
            </button>
            <div class="grid grid-cols-1 gap-5 lg:gap-10 3xl:gap-20 lg:grid-cols-2 mt-5 lg:mt-5 3xl:mt-10 6xl:mt-20">
                <div class="product-detail-swipper h-fit max-h-fit relative">
                    <div style="--swiper-navigation-color: #ED7D31; --swiper-pagination-color: #ED7D31" class="swiper mySwiper2">
                        <div class="swiper-wrapper slider1-wrapper">
                            <?php foreach ($galleries as $gallery): ?>
                                <div class="swiper-slide">
                                    <img src="<?= esc_url($gallery['url']); ?>" />
                                </div>
                            <?php endforeach; ?>
                            <!-- <div class="swiper-slide">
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
                            </div> -->
                        </div>
                    </div>
                    <div thumbsSlider="" class="swiper mySwiper-detail max-w-[70%]">
                        <div class="swiper-wrapper slider2-wrapper">
                            <?php foreach ($galleries as $gallery): ?>
                                <div class="swiper-slide">
                                    <img src="<?= esc_url($gallery['url']); ?>" />
                                </div>
                            <?php endforeach; ?>
                            <!-- <div class="swiper-slide">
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
                            </div> -->
                        </div>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                <div class="grid grid-cols-1 gap-5">
                    <div class="text-black heading1 font-secondary font-semibold leading-120"><?= esc_html($title); ?></div>
                    <div class="text-black-80 text-body-lg font-primary leading-150 font-normal"><?= esc_html($description); ?></div>
                    <div class="text-black-60 text-body-md font-primary leading-150 font-normal">
                        <?= $watch_attributes ?>
                    </div>
                    <?php foreach ($product_details as $index => $product_detail): ?>
                        <div class="accordion-item-product-detail <?php echo $index == 0 ? 'mt-5' : 'mt-0' ?> flex flex-col items-start justify-center ">
                            <div class="title-1 transition-all duration-500 flex justify-between
                                 bg-light-grey items-center  cursor-pointer p-2 lg:p-5 w-full
                                  text-black heading5 font-secondary font-semibold leading-120">
                                <span><?= $product_detail['title'] ?></span>
                                <img src="<?= get_template_directory_uri() ?>/public/images/icons/mminus.svg"
                                    alt="hha-f" class="block  icon-minus aspect-[24/24] ">
                                <img src="<?= get_template_directory_uri() ?>/public/images/icons/pplus.svg"
                                    alt="hha-f" class="hidden icon-plus  aspect-[24/24] ">
                            </div>

                            <div class="content px-5  overflow-hidden max-h-0 transition-all duration-500 text-black-80
                            text-body-md font-normal leading-150 font-primary" style="max-height:200px;">
                                <?= $product_detail['description'] ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <!-- <div class="accordion-item-product-detail mt-5 flex flex-col items-start justify-center ">
                        <div class="title-1 transition-all duration-500 flex justify-between
                                 bg-light-grey items-center  cursor-pointer p-2 lg:p-5 w-full
                                  text-black heading5 font-secondary font-semibold leading-120">
                            <span>Specifications</span>
                            <img src="<?= get_template_directory_uri() ?>/public/images/icons/mminus.svg"
                                alt="hha-f" class="block  icon-minus aspect-[24/24] ">
                            <img src="<?= get_template_directory_uri() ?>/public/images/icons/pplus.svg"
                                alt="hha-f" class="hidden icon-plus  aspect-[24/24] ">
                        </div>

                        <div class="content px-5  overflow-hidden max-h-0 transition-all duration-500 text-black-80
                            text-body-md font-normal leading-150 font-primary" style="max-height:200px;">
                            <?= esc_html($specifications); ?>
                        </div>
                    </div>

                    <div class="accordion-item-product-detail mt-5 flex flex-col items-start justify-center ">
                        <div class="title-1 transition-all duration-500 flex justify-between
                                 bg-light-grey items-center  cursor-pointer p-2 lg:p-5 w-full
                                  text-black heading5 font-secondary font-semibold leading-120">
                            <span>Specifications</span>
                            <img src="<?= get_template_directory_uri() ?>/public/images/icons/mminus.svg"
                                alt="hha-f" class="block  icon-minus aspect-[24/24] ">
                            <img src="<?= get_template_directory_uri() ?>/public/images/icons/pplus.svg"
                                alt="hha-f" class="hidden icon-plus  aspect-[24/24] ">
                        </div>

                        <div class="content px-5  overflow-hidden max-h-0 transition-all duration-500 text-black-80
                            text-body-md font-normal leading-150 font-primary" style="max-height:200px;">
                            <?= esc_html($specifications); ?>
                        </div>
                    </div> -->
                </div>
            </div>
            <div class="pt-10 lg:pt-10 2xl:pt-20 6xl:pt-100">
                <div class="text-black heading3 font-secondary font-semibold mb-10 text-center leading-120">You Might Also Like</div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-[60px]">
                    <?php if ($liked_watches == false || count($liked_watches) == 0): ?>
                        <?php foreach ($watch_query->get_posts() as $watch): ?>
                            <a href="<?= get_permalink($watch->ID); ?>" class="flex overflow-hidden group flex-col items-center gap-5 cursor-pointer">
                                <img src="<?= esc_url(get_the_post_thumbnail_url($watch->ID, 'medium')); ?>"
                                    alt="header-f" class="object-cover group-hover:scale-105 transition-all duration-300  aspect-[480/372] ">
                                <div class="line-clamp-2 text-black font-secondary heading5 font-semibold leading-120"><?= esc_html(get_the_title($watch->ID)); ?></div>
                            </a>
                        <?php endforeach; ?>
                        <?php wp_reset_postdata(); ?>

                    <?php else: ?>
                        <?php foreach ($liked_watches as $watch): ?>
                            <a href="<?= get_permalink($watch->ID); ?>" class="flex overflow-hidden group flex-col items-center gap-5 cursor-pointer">
                                <img src="<?= esc_url(get_the_post_thumbnail_url($watch->ID, 'medium')); ?>"
                                    alt="header-f" class="object-cover group-hover:scale-105 transition-all duration-300  aspect-[480/372] ">
                                <div class="line-clamp-2 text-black font-secondary heading5 font-semibold leading-120"><?= esc_html(get_the_title($watch->ID)); ?></div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>

<?php  get_template_part('blocks/connect-with-us/connect-with-us'); ?>