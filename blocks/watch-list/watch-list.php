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
    'post_type' => 'watch',
    'post_status'    => 'publish',
    'posts_per_page' => 10,
    'paged' => $paged,
    's' => $search_keyword,
    'tax_query' => [
        'relation' => 'AND',
    ]
];

if (!empty($selected_materials)) {

    $args['tax_query'][] = [
        'taxonomy' => 'watch-material',
        'field'    => 'slug',
        'terms'    => $selected_materials,
        'operator' => 'IN',
    ];
}

if (!empty($selected_types)) {

    $args['tax_query'][] = [
        'taxonomy' => 'watch-type',
        'field'    => 'slug',
        'terms'    => $selected_types,
        'operator' => 'IN',
    ];
}

if (!empty($selected_genders)) {

    $args['tax_query'][] = [
        'taxonomy' => 'watch-gender',
        'field'    => 'slug',
        'terms'    => $selected_genders,
        'operator' => 'IN',
    ];
}

$watch_query = new WP_Query($args);

$materials = get_terms([
    'taxonomy' => 'watch-material',
    'hide_empty' => false,
]);

$types = get_terms([
    'taxonomy' => 'watch-type',
    'hide_empty' => false,
]);

$genders = get_terms([
    'taxonomy' => 'watch-gender',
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


<div block-name="watch-list" class="py-5 lg:py-10 2xl:py-20 6xl:py-100">
    <div class="container-base">
        <div class="container-md">
            <div class="flex justify-between items-start gap-[60px]">
                <div class="w-[25%] grid grid-cols-1 gap-10">
                    <div class="flex gap-2">
                        <p class="underline cursor-pointer" id="clear-all">Clear All</p>
                        <img src="<?= get_template_directory_uri() ?>/public/images/icons/system-uicons_reset.svg" alt="">
                    </div>
                    <input
                        type="text"
                        id="watch-search"
                        value="<?= esc_attr($search_keyword); ?>"
                        class="w-full focus:outline-none border border-black-20 p-6 text-black-80 font-primary text-body-md font-normal leading-150"
                        placeholder="Search by keyword...">
                    <div class="grid grid-cols-1 gap-3">
                        <div class="text-primary-dark-grey text-eyebrow flex justify-between  items-center font-secondary uppercase font-semibold leading-100">Watch Materials
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
                                <path d="M6 7.4L0 1.4L1.4 0L6 4.6L10.6 0L12 1.4L6 7.4Z" fill="#3E3C3C" />
                            </svg>
                        </div>
                        <div class="w-full h-[1px] bg-black-20 mb-[2px]"></div>
                        <div class="filter-content overflow-hidden transition-all duration-300">
                            <div class=" justify-self-start inline-block text-body-md font-primary 
                         underline hover:underline-offset-2 text-logo-orange  transition-all duration-300 cursor-pointer font-normal leading-150">View All </div>

                            <?php foreach ($materials as $material): ?>
                                <label class="text-black cursor-pointer block">
                                    <input
                                        type="checkbox"
                                        class="watch-material-filter"
                                        value="<?= esc_attr($material->slug); ?>"

                                        <?= (
                                            isset($_GET['materials']) &&
                                            in_array($material->slug, (array) $_GET['materials'])
                                        ) ? 'checked' : ''; ?>>

                                    <?= esc_html($material->name); ?>
                                </label>

                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-3 filter-item">
                        <div class="text-primary-dark-grey cursor-pointer filter-toggle  flex justify-between items-center text-eyebrow font-secondary uppercase font-semibold leading-100">Types
                            <svg
                                class="filter-svg transition-transform duration-300"
                                xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
                                <path d="M6 7.4L0 1.4L1.4 0L6 4.6L10.6 0L12 1.4L6 7.4Z" fill="#3E3C3C" />
                            </svg>
                        </div>
                        <div class="w-full h-[1px] bg-black-20 mb-[2px]"></div>
                        <div class="filter-content overflow-hidden transition-all duration-300">
                            <?php foreach ($types as $type): ?>

                                <label class="text-black cursor-pointer block">

                                    <input
                                        type="checkbox"
                                        class="watch-type-filter"
                                        value="<?= esc_attr($type->slug); ?>"

                                        <?= (
                                            isset($_GET['types']) &&
                                            in_array($type->slug, (array) $_GET['types'])
                                        ) ? 'checked' : ''; ?>>

                                    <?= esc_html($type->name); ?>

                                </label>

                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-3 filter-item">
                        <div class="text-primary-dark-grey filter-toggle cursor-pointer flex justify-between items-center text-eyebrow font-secondary uppercase font-semibold leading-100">Genders
                            <svg
                                class="filter-svg transition-transform duration-300"
                                xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
                                <path d="M6 7.4L0 1.4L1.4 0L6 4.6L10.6 0L12 1.4L6 7.4Z" fill="#3E3C3C" />
                            </svg>
                        </div>
                        <div class="w-full h-[1px] bg-black-20 mb-[2px]"></div>
                        <div class="filter-content overflow-hidden transition-all duration-300">
                            <?php foreach ($genders as $gender): ?>

                                <label class="text-black cursor-pointer block">

                                    <input
                                        type="checkbox"
                                        class="watch-gender-filter"
                                        value="<?= esc_attr($gender->slug); ?>"

                                        <?= (
                                            isset($_GET['genders']) &&
                                            in_array($gender->slug, (array) $_GET['genders'])
                                        ) ? 'checked' : ''; ?>>

                                    <?= esc_html($gender->name); ?>

                                </label>

                            <?php endforeach; ?>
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
                                    <div class="line-clamp-2 text-black font-secondary heading5 font-semibold leading-120"><?= the_title() ?></div>
                                </a>
                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($pagination_links)) : ?>
                        <nav class="mt-[60px]" aria-label="<?php esc_attr_e('Jewelry list pagination', 'honnete-wp'); ?>">
                            <ul class="flex flex-wrap justify-center text-center items-center">
                                <?php foreach ($pagination_links as $link) : ?>
                                    <li class="text-body-md flex jusctify-center items-center pagination-text  mr-[10px] last:mr-0 font-primary leading-150 text-black-80">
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