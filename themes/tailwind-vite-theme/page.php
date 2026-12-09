<?php

/* Template Name: New Page */

?>

<?php get_header(); ?>

<?php get_template_part('template-parts/circuit-hero'); ?>

<div class="grow shrink basis-0 p-3">
    <?php the_content(); ?>
</div>

<?php get_footer(); ?>