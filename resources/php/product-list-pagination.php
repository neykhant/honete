<?php

/**
 * Pagination helpers for product list blocks on static pages.
 *
 * WordPress maps /page-slug/page/N/ to the `page` query var (split post content),
 * not custom WP_Query pagination, which causes 404s on listing pages.
 */

/**
 * Page slugs that use custom product list pagination.
 *
 * @return string[]
 */
function honnete_product_list_page_slugs() {
    return apply_filters('honnete_product_list_page_slugs', ['jewelry', 'watch']);
}

/**
 * Map /jewelry/page/N/ (`page` query var) to `paged` before the main query runs.
 */
function honnete_product_list_map_request_query_vars(array $query_vars) {
    if (empty($query_vars['page']) || (int) $query_vars['page'] < 2) {
        return $query_vars;
    }

    $slug = $query_vars['pagename'] ?? $query_vars['name'] ?? '';
    $uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';
    $is_list_page = false;

    if ($slug !== '' && in_array($slug, honnete_product_list_page_slugs(), true)) {
        $is_list_page = true;
    } else {
        foreach (honnete_product_list_page_slugs() as $list_slug) {
            if (preg_match('#/' . preg_quote($list_slug, '#') . '/page/\d+#', $uri)) {
                $is_list_page = true;
                break;
            }
        }
    }

    if (!$is_list_page) {
        return $query_vars;
    }

    $query_vars['paged'] = (int) $query_vars['page'];
    unset($query_vars['page']);

    return $query_vars;
}

add_filter('request', 'honnete_product_list_map_request_query_vars');

/**
 * Current page for a custom product list query.
 */
function honnete_get_product_list_paged() {
    if (isset($_GET['paged'])) {
        return max(1, absint($_GET['paged']));
    }

    if (get_query_var('paged')) {
        return max(1, absint(get_query_var('paged')));
    }

    if (is_singular() && get_query_var('page')) {
        return max(1, absint(get_query_var('page')));
    }

    return 1;
}

/**
 * @param WP_Query $query
 * @param array<string, mixed> $add_args
 * @param int $paged
 * @return array<int, string>|string|null
 */
function honnete_get_product_list_paginate_links(WP_Query $query, array $add_args, int $paged) {
    if ($query->max_num_pages <= 1) {
        return null;
    }

    $base = esc_url_raw(
        add_query_arg(
            array_merge($add_args, ['paged' => '%#%']),
            get_permalink()
        )
    );

    return paginate_links([
        'base'      => $base,
        'format'    => '',
        'current'   => $paged,
        'total'     => $query->max_num_pages,
        'type'      => 'array',
        'prev_text' => __('Prev', 'honnete-wp'),
        'next_text' => __('Next', 'honnete-wp'),
    ]);
}

/**
 * Redirect legacy /page-slug/page/N/ URLs to ?paged=N when they still 404.
 */
function honnete_product_list_redirect_pretty_paged_url() {
    if (!is_404()) {
        return;
    }

    global $wp;

    $page_num = 0;

    if (!empty($wp->query_vars['page'])) {
        $page_num = (int) $wp->query_vars['page'];
    }

    $uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '';

    if ($page_num < 2 && preg_match('#/page/(\d+)/?#', $uri, $matches)) {
        $page_num = (int) $matches[1];
    }

    if ($page_num < 2) {
        return;
    }

    $slug = $wp->query_vars['pagename'] ?? $wp->query_vars['name'] ?? '';

    if ($slug === '' || !in_array($slug, honnete_product_list_page_slugs(), true)) {
        foreach (honnete_product_list_page_slugs() as $list_slug) {
            if (preg_match('#/' . preg_quote($list_slug, '#') . '/page/\d+#', $uri)) {
                $slug = $list_slug;
                break;
            }
        }
    }

    if ($slug === '') {
        return;
    }

    $page = get_page_by_path($slug);

    if (!$page instanceof WP_Post) {
        return;
    }

    $redirect_url = add_query_arg('paged', $page_num, get_permalink($page));

    wp_safe_redirect($redirect_url, 301);
    exit;
}

add_action('template_redirect', 'honnete_product_list_redirect_pretty_paged_url', 0);

/**
 * Stop canonical redirects from rewriting ?paged=N to /page/N/ (which 404s).
 */
function honnete_product_list_redirect_canonical($redirect_url, $requested_url) {
    $requested_path = wp_parse_url($requested_url, PHP_URL_PATH);

    if (!is_string($requested_path)) {
        return $redirect_url;
    }

    $is_list_page = false;

    foreach (honnete_product_list_page_slugs() as $slug) {
        if (preg_match('#/' . preg_quote($slug, '#') . '(/|$)#', $requested_path)) {
            $is_list_page = true;
            break;
        }
    }

    if (!$is_list_page) {
        return $redirect_url;
    }

    if (
        isset($_GET['paged'])
        || get_query_var('paged')
        || get_query_var('page') > 1
        || preg_match('#/page/\d+/?(\?|$)#', (string) $requested_url)
    ) {
        return false;
    }

    return $redirect_url;
}

add_filter('redirect_canonical', 'honnete_product_list_redirect_canonical', 10, 2);
