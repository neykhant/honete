<?php get_header(); ?>

<?php
$search_query = get_search_query();
$result_count = (int) $wp_query->found_posts;
$highlight_search_term = static function ($text, $term) {
    if (empty($term)) {
        return esc_html($text);
    }

    $safe_text = esc_html($text);
    $safe_term = preg_quote(esc_html($term), '/');

    return preg_replace(
        '/(' . $safe_term . ')/i',
        '<span class="bg-logo-orange opacity-100">$1</span>',
        $safe_text
    );
};
?>

<section block-name="search-result" class="py-[100px]">
    <div class="container-base">
        <div class="container-xs">
            <div class="flex justify-start items-center gap-[10px] mb-[10px]">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center gap-[10px]">
                    <img src="<?= get_template_directory_uri() ?>/public/images/icons/left-arrow.svg" alt="left-arrow" class="aspect-[20/20]">
                    <span class="text-black-80 text-center text-button font-secondary leading-100 font-semibold">Back</span>
                </a>
            </div>
            <div class="flex justify-start items-center mb-5">
                <div class="text-black text-body-md font-primary font-normal leading-150 opacity-50">Home</div>
                <div class="mx-[10px] text-black text-body-md font-primary font-normal leading-150 opacity-50">/</div>
                <div class="text-logo-orange text-body-md font-primary font-normal leading-150">Search Result</div>
            </div>

            <div class="mb-2 text-black heading4 font-secondary font-semibold leading-150">
                <?php echo esc_html(sprintf('Search Result about "%s"', $search_query)); ?>
            </div>
            <div class="text-black-60 text-body-md font-primary font-normal leading-150">
                <?php echo esc_html(sprintf(_n('%d Related Result', '%d Related Results', $result_count, 'honnete-wp'), $result_count)); ?>
            </div>
            <div class="w-full bg-black-20 h-[1px] my-[60px]"></div>

            <?php if (have_posts()): ?>
                <div class="flex flex-col justify-start items-center gap-10">
                    <?php while (have_posts()): the_post(); ?>
                        <article class="flex flex-col justify-start gap-2 w-full">
                            <h2 class="heading5 text-black font-semibold leading-120">
                                <a href="<?php the_permalink(); ?>" class="hover:text-logo-orange transition-colors duration-300">
                                    <?php echo wp_kses_post($highlight_search_term(get_the_title(), $search_query)); ?>
                                </a>
                            </h2>
                            <a href="<?php the_permalink(); ?>" class="text-black-60 text-body-md font-primary font-normal opacity-80 leading-160">
                                <?php echo esc_url(get_permalink()); ?>
                            </a>
                            <div class="text-black-80 text-body-md font-primary font-normal opacity-80 leading-150">
                                <?php echo wp_kses_post($highlight_search_term(wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 30, '...'), $search_query)); ?>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php
                $pagination_links = paginate_links(array(
                    'type'      => 'array',
                    'prev_text' => __('Prev', 'honnete-wp'),
                    'next_text' => __('Next', 'honnete-wp'),
                ));
                ?>
                <?php if (!empty($pagination_links)): ?>
                    <nav class="mt-10" aria-label="Search results pagination">
                        <ul class="flex flex-wrap items-center gap-2">
                            <?php foreach ($pagination_links as $link): ?>
                                <li class="text-body-md font-primary leading-150 text-black-80">
                                    <?php echo wp_kses_post($link); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-black-80 text-body-md font-primary font-normal leading-150">
                    No results found. Try a different keyword.
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
