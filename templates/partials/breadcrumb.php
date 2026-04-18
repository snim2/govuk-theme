<?php
if (is_front_page() || is_search()) {
    return;
}

$crumbs = [];

if (is_category() || is_tag() || is_tax()) {
    $term = get_queried_object();
    if ($term->parent) {
        $ancestors = array_reverse(get_ancestors($term->term_id, $term->taxonomy, 'taxonomy'));
        foreach ($ancestors as $ancestor_id) {
            $ancestor = get_term($ancestor_id, $term->taxonomy);
            $crumbs[] = ['url' => get_term_link($ancestor), 'label' => $ancestor->name];
        }
    }
    $crumbs[] = ['label' => $term->name];

} elseif (is_singular()) {
    global $post;
    if (is_null($post)) {
        return;
    }
    $ancestors = array_reverse(get_post_ancestors($post->ID));
    foreach ($ancestors as $ancestor) {
        $crumbs[] = ['url' => get_permalink($ancestor), 'label' => get_the_title($ancestor)];
    }
    if (is_single()) {
        $cats = get_the_category($post->ID);
        if ($cats) {
            $cat = $cats[0];
            $crumbs[] = ['url' => get_category_link($cat->term_id), 'label' => $cat->name];
        }
    }
    $crumbs[] = ['label' => get_the_title()];

} elseif (is_author()) {
    $crumbs[] = ['label' => get_the_author_meta('display_name', get_queried_object_id())];

} elseif (is_date()) {
    $crumbs[] = ['label' => get_the_date()];

} elseif (is_post_type_archive()) {
    $crumbs[] = ['label' => post_type_archive_title('', false)];

} elseif (is_404()) {
    $crumbs[] = ['label' => __('Page not found', 'govuk-theme')];
}

if (empty($crumbs)) {
    return;
}
?>
<nav class="govuk-breadcrumbs" aria-label="Breadcrumb">
    <ol class="govuk-breadcrumbs__list">
        <li class="govuk-breadcrumbs__list-item">
            <a class="govuk-breadcrumbs__link" href="<?php echo esc_url(get_site_url()); ?>"><?php _e('Home', 'govuk-theme'); ?></a>
        </li>
        <?php foreach ($crumbs as $i => $crumb) : ?>
            <li class="govuk-breadcrumbs__list-item">
                <?php if (isset($crumb['url']) && $i < count($crumbs) - 1) : ?>
                    <a class="govuk-breadcrumbs__link" href="<?php echo esc_url($crumb['url']); ?>"><?php echo esc_html($crumb['label']); ?></a>
                <?php else : ?>
                    <?php echo esc_html($crumb['label']); ?>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
