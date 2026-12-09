<?php
/**
 * Full-width breadcrumb bar shown under the main nav: "Parent >> Current page".
 *
 * Optional $args:
 * - 'parent_slug'  — slug of the parent page to link to (default 'our-capabilities').
 * - 'parent_title' — link text (defaults to that page's title).
 */
$parent_slug = isset($args['parent_slug']) ? $args['parent_slug'] : 'our-capabilities';
$parent_page = get_page_by_path($parent_slug);
$parent_url  = $parent_page ? get_permalink($parent_page) : home_url('/' . $parent_slug . '/');
$parent_text = isset($args['parent_title']) ? $args['parent_title'] : ($parent_page ? get_the_title($parent_page) : 'Our Capabilities');
?>

<nav class="text-sm bg-viscar-blue px-8 py-3 text-center font-medium text-white" aria-label="Breadcrumb">
    <a class="text-white hover:underline" href="<?php echo esc_url($parent_url); ?>"><?php echo esc_html($parent_text); ?></a>
    <span aria-hidden="true">&gt;&gt;</span>
    <span aria-current="page"><?php the_title(); ?></span>
</nav>
