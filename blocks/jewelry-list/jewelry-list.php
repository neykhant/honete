<?php

/**
 * Base Block template.
 *
 * @param array $block The block settings and attributes.
 */

$selected_materials = isset($_GET['materials'])
    ? (array) $_GET['materials']
    : [];

$selected_types = isset($_GET['types'])
    ? (array) $_GET['types']
    : [];

$selected_genders = isset($_GET['genders'])
    ? (array) $_GET['genders']
    : [];

$search_keyword = isset($_GET['search'])
    ? sanitize_text_field($_GET['search'])
    : '';

$paged = honnete_get_product_list_paged();

$args = [
    'post_type' => 'jewelry',
    'post_status'    => 'publish',
    'posts_per_page' => 9,
    'paged' => $paged,
    's' => $search_keyword,
    'tax_query' => [
        'relation' => 'AND',
    ]
];

if (!empty($selected_materials)) {

    $args['tax_query'][] = [
        'taxonomy' => 'jewelry-material',
        'field'    => 'slug',
        'terms'    => $selected_materials,
        'operator' => 'IN',
    ];
}

if (!empty($selected_types)) {

    $args['tax_query'][] = [
        'taxonomy' => 'jewelry-type',
        'field'    => 'slug',
        'terms'    => $selected_types,
        'operator' => 'IN',
    ];
}

if (!empty($selected_genders)) {

    $args['tax_query'][] = [
        'taxonomy' => 'jewelry-gender',
        'field'    => 'slug',
        'terms'    => $selected_genders,
        'operator' => 'IN',
    ];
}

$watch_query = new WP_Query($args);

$materials = get_terms([
    'taxonomy' => 'jewelry-material',
    'hide_empty' => false,
]);

$types = get_terms([
    'taxonomy' => 'jewelry-type',
    'hide_empty' => false,
]);

$genders = get_terms([
    'taxonomy' => 'jewelry-gender',
    'hide_empty' => false,
]);

$pagination_add_args = [];

if ($search_keyword !== '') {
    $pagination_add_args['search'] = $search_keyword;
}

if (!empty($selected_materials)) {
    $pagination_add_args['materials'] = $selected_materials;
}

if (!empty($selected_types)) {
    $pagination_add_args['types'] = $selected_types;
}

if (!empty($selected_genders)) {
    $pagination_add_args['genders'] = $selected_genders;
}

$pagination_links = honnete_get_product_list_paginate_links(
    $watch_query,
    $pagination_add_args,
    $paged
);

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
                <div class="text-primary-orange text-body-md font-normal leading-150 font-primary"><?= esc_html($product_type) ?></div>
            </nav>
        </div>
    </div>
</div>

<div block-name="jewelry-list" class="py-20 lg:py-20 2xl:py-24 6xl:py-100">
    <div class="container-base">
        <div class="container-md">
            <div class="flex  flex-col lg:flex-row justify-between items-start gap-[60px]">
                <div class="w-full lg:w-[25%] grid grid-cols-1">
                    <div class="flex gap-2 mb-5 w-fit group justify-center items-center">
                        <p class="group-hover:text-primary-orange duration-300 inline-block mr-[10px] transition-colors underline cursor-pointer text-black-80 text-body-md leading-160 font-semibold font-primary" id="clear-all">Clear All</p>
                        <img class="block group-hover:hidden aspect-[15/15] max-h-[15px]" src="<?= get_template_directory_uri() ?>/public/images/icons/system-uicons_reset.svg" alt="">
                        <img class="hidden group-hover:block aspect-[15/15] max-h-[15px]" src="<?= get_template_directory_uri() ?>/public/images/icons/system-uicons_reset2.svg" alt="">
                    </div>
                    <div class="w-full grid grid-cols-1 gap-10">
                        <div class="relative">
                            <input
                                type="text"
                                id="watch-search"
                                value="<?= esc_attr($search_keyword); ?>"
                                class="w-full focus:outline-none border border-black-20 px-2 xl:px-6 placeholder:text-black-80 py-2 xl:py-4 text-black-80 font-primary text-body-md font-normal leading-150"
                                placeholder="Search by keyword...">
                            <svg class="block absolute right-3 xl:right-6 top-1/2 -translate-y-1/2" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                <path d="M16.6 18L10.3 11.7C9.8 12.1 9.225 12.4167 8.575 12.65C7.925 12.8833 7.23333 13 6.5 13C4.68333 13 3.14583 12.3708 1.8875 11.1125C0.629167 9.85417 0 8.31667 0 6.5C0 4.68333 0.629167 3.14583 1.8875 1.8875C3.14583 0.629167 4.68333 0 6.5 0C8.31667 0 9.85417 0.629167 11.1125 1.8875C12.3708 3.14583 13 4.68333 13 6.5C13 7.23333 12.8833 7.925 12.65 8.575C12.4167 9.225 12.1 9.8 11.7 10.3L18 16.6L16.6 18ZM6.5 11C7.75 11 8.8125 10.5625 9.6875 9.6875C10.5625 8.8125 11 7.75 11 6.5C11 5.25 10.5625 4.1875 9.6875 3.3125C8.8125 2.4375 7.75 2 6.5 2C5.25 2 4.1875 2.4375 3.3125 3.3125C2.4375 4.1875 2 5.25 2 6.5C2 7.75 2.4375 8.8125 3.3125 9.6875C4.1875 10.5625 5.25 11 6.5 11Z" fill="black" />
                            </svg>
                        </div>
                        <div class="grid grid-cols-1 gap-3 filter-item">
                            <div class="text-primary-dark-grey text-eyebrow cursor-pointer filter-toggle  flex justify-between  items-center font-secondary uppercase font-semibold leading-100">Jewelry Materials
                                <svg
                                    class="filter-svg transition-transform duration-300 rotate-180"
                                    xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
                                    <path d="M6 7.4L0 1.4L1.4 0L6 4.6L10.6 0L12 1.4L6 7.4Z" fill="#3E3C3C" />
                                </svg>
                            </div>
                            <div class="w-full h-[1px] bg-black-20 mb-[2px]"></div>
                            <div class="filter-content overflow-hidden transition-all duration-300 flex flex-col justify-between items-start">
                                <!-- <div class=" justify-self-start inline-block text-body-md font-primary 
                                        underline hover:underline-offset-2 text-logo-orange  
                                        transition-all duration-300 cursor-pointer font-normal leading-150">View All </div> -->

                                <?php foreach ($materials as $material): ?>
                                    <label class="text-black cursor-pointer mb-3 last:mb-0 inline-flex items-center justify-center">
                                        <div class="inline-flex items-center cursor-pointer relative mr-2">
                                            <input type="checkbox" name="remember"
                                                value="<?= esc_attr($material->slug); ?>"
                                                <?= (
                                                    isset($_GET['materials']) &&
                                                    in_array($material->slug, (array) $_GET['materials'])
                                                ) ? 'checked' : ''; ?>
                                                class="peer h-6 w-6 watch-material-filter cursor-pointer transition-all 
                                                appearance-none rounded-[4px] border border-black-40 checked:bg-primary-orange
                                            checked:border-primary-orange hover:shadow-inpust" id="remember">
                                            <span class="absolute text-white opacity-0 peer-checked:opacity-100 
                                        top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 pointer-events-none">
                                                <img src="<?php echo get_template_directory_uri(); ?>/public/images/icons/check.svg">
                                            </span>
                                        </div>
                                      <span class="hover:text-black-40 duration-300 transition-colors"><?= esc_html($material->name); ?></span>
                                    </label>

                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-3 filter-item">
                            <div class="text-primary-dark-grey cursor-pointer filter-toggle  flex justify-between items-center text-eyebrow font-secondary uppercase font-semibold leading-100">Types
                                <svg
                                    class="filter-svg transition-transform duration-300 rotate-180"
                                    xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
                                    <path d="M6 7.4L0 1.4L1.4 0L6 4.6L10.6 0L12 1.4L6 7.4Z" fill="#3E3C3C" />
                                </svg>
                            </div>
                            <div class="w-full h-[1px] bg-black-20 mb-[2px]"></div>
                            <div class="filter-content overflow-hidden transition-all duration-300 flex flex-col justify-between items-start">
                                <?php foreach ($types as $type): ?>
                                    <label class="text-black cursor-pointer mb-3 last:mb-0 inline-flex items-center justify-center">
                                        <div class="inline-flex items-center cursor-pointer relative mr-2">
                                            <input type="checkbox" name="remember"
                                                value="<?= esc_attr($type->slug); ?>"
                                                <?= (
                                                    isset($_GET['types']) &&
                                                    in_array($type->slug, (array) $_GET['types'])
                                                ) ? 'checked' : ''; ?>
                                                class="peer h-6 w-6 watch-type-filter cursor-pointer transition-all 
                                                appearance-none rounded-[4px] border border-black-40 checked:bg-primary-orange
                                            checked:border-primary-orange hover:shadow-inpust" id="remember">
                                            <span class="absolute text-white opacity-0 peer-checked:opacity-100 
                                        top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 pointer-events-none">
                                                <img src="<?php echo get_template_directory_uri(); ?>/public/images/icons/check.svg">
                                            </span>
                                        </div>
                                        <span class="hover:text-black-40 duration-300 transition-colors"><?= esc_html($type->name); ?></span>
                                    </label>

                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 gap-3 filter-item">
                            <div class="text-primary-dark-grey filter-toggle cursor-pointer flex justify-between items-center text-eyebrow font-secondary uppercase font-semibold leading-100">Genders
                                <svg
                                    class="filter-svg transition-transform duration-300 rotate-180"
                                    xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
                                    <path d="M6 7.4L0 1.4L1.4 0L6 4.6L10.6 0L12 1.4L6 7.4Z" fill="#3E3C3C" />
                                </svg>
                            </div>
                            <div class="w-full h-[1px] bg-black-20 mb-[2px]"></div>
                            <div class="filter-content overflow-hidden transition-all duration-300 flex flex-col justify-between items-start">
                                <?php foreach ($genders as $gender): ?>

                                    <label class="text-black cursor-pointer mb-3 last:mb-0 inline-flex items-center justify-center">
                                        <div class="inline-flex items-center cursor-pointer relative mr-2">
                                            <input type="checkbox" name="remember"
                                                value="<?= esc_attr($gender->slug); ?>"

                                                <?= (
                                                    isset($_GET['genders']) &&
                                                    in_array($gender->slug, (array) $_GET['genders'])
                                                ) ? 'checked' : ''; ?>

                                                class="peer h-6 w-6 watch-gender-filter cursor-pointer transition-all 
                                                appearance-none rounded-[4px] border border-black-40 checked:bg-primary-orange
                                            checked:border-primary-orange hover:shadow-inpust" id="remember">
                                            <span class="absolute text-white opacity-0 peer-checked:opacity-100 
                                        top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 pointer-events-none">
                                                <img src="<?php echo get_template_directory_uri(); ?>/public/images/icons/check.svg">
                                            </span>
                                        </div>
                                        <span class="hover:text-black-40 duration-300 transition-colors"><?= esc_html($gender->name); ?></span>

                                    </label>

                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full lg:w-[70%]">
                    <div class="grid grid-cols-1 sm:grid-cols-3 justify-between gap-y-10 gap-x-5">
                        <?php if ($watch_query->have_posts()) : ?>
                            <?php while ($watch_query->have_posts()) : $watch_query->the_post(); ?>
                                <a href="<?= get_permalink(); ?>" class="flex overflow-hidden group flex-col items-center gap-5 cursor-pointer">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <img src="<?php the_post_thumbnail_url('medium'); ?>"
                                            alt="header-f" class="object-cover group-hover:scale-105 transition-all duration-300  aspect-[373/372] ">
                                    <?php else : ?>
                                        <img src="<?= get_template_directory_uri() ?>/public/images/clocks.png"
                                            alt="header-f" class="object-cover group-hover:scale-105 transition-all duration-300  aspect-[373/372] ">
                                    <?php endif; ?>
                                    <div class="line-clamp-2 text-black font-secondary heading5 font-semibold leading-120 group-hover:text-logo-green duration-300 transition-colors"><?= the_title() ?></div>
                                </a>
                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        <?php else : ?>
                            <div class="col-span-3 text-center text-black-80 font-primary text-body-md font-normal leading-150">No jewelry found.</div>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($pagination_links)) : ?>
                        <nav class="mt-[60px]" aria-label="<?php esc_attr_e('Jewelry list pagination', 'honnete-wp'); ?>">
                            <ul class="flex flex-wrap justify-center text-center items-center">
                                <?php foreach ($pagination_links as $link) : ?>
                                    <li class="text-body-md flex jusctify-center  items-center pagination-text  mr-[10px] last:mr-0 font-primary leading-150 text-black-80">
                                        <?php echo wp_kses_post($link); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        document.getElementById('clear-all').addEventListener('click', function() {
            // Remove all query parameters and reload page
            window.location.href = window.location.pathname;
        });

        const allCheckboxes = document.querySelectorAll(
            '.watch-material-filter, .watch-type-filter, .watch-gender-filter'
        );

        const searchInput = document.getElementById('watch-search');

        function applyFilters() {

            let materials = [];
            let types = [];
            let genders = [];

            // materials
            document.querySelectorAll('.watch-material-filter:checked')
                .forEach((item) => {
                    materials.push(item.value);
                });

            // types
            document.querySelectorAll('.watch-type-filter:checked')
                .forEach((item) => {
                    types.push(item.value);
                });

            // genders
            document.querySelectorAll('.watch-gender-filter:checked')
                .forEach((item) => {
                    genders.push(item.value);
                });

            // ALWAYS go back to first page
            let baseUrl = window.location.origin + window.location.pathname
                .replace(/\/page\/\d+\//, '/');

            let url = new URL(baseUrl);

            // search
            if (searchInput.value.trim() !== '') {
                url.searchParams.set('search', searchInput.value.trim());
            }

            // materials
            materials.forEach((value) => {
                url.searchParams.append('materials[]', value);
            });

            // types
            types.forEach((value) => {
                url.searchParams.append('types[]', value);
            });

            // genders
            genders.forEach((value) => {
                url.searchParams.append('genders[]', value);
            });

            window.location.href = url.toString();
        }

        // checkbox change
        allCheckboxes.forEach((checkbox) => {

            checkbox.addEventListener('change', function() {
                applyFilters();
            });

        });

        // enter key search
        searchInput.addEventListener('keydown', function(e) {

            if (e.key === 'Enter') {
                e.preventDefault();
                applyFilters();
            }

        });

    });


    document.addEventListener('DOMContentLoaded', function() {

        const filterItems = document.querySelectorAll('.filter-item');

        filterItems.forEach((item) => {

            const toggle = item.querySelector('.filter-toggle');
            const content = item.querySelector('.filter-content');
            const icon = item.querySelector('.filter-svg');

            toggle.addEventListener('click', () => {
                console.log("sdf", content);
                content.classList.toggle('max-h-0');
                // content.classList.toggle('max-h-[500px]');

                icon.classList.toggle('rotate-180');
            });

        });
    });
</script>