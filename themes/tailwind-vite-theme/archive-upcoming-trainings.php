<?php

/* Template Name: Upcoming Trainings Page */

?>

<?php get_header(); ?>

<?php get_template_part('template-parts/circuit-hero', null, array('title' => 'Upcoming Trainings')); ?>

<?php
$args = array(
    'post_type' => 'upcoming-trainings',
);
$upcoming = new WP_Query($args);
?>

<div class="m-6 lg:mx-40 lg:my-12">
    <?php if ($upcoming->have_posts()) : ?>

        <div class="grid md:gap-10 gap-6 md:grid-cols-2 lg:grid-cols-3">
            <?php while ($upcoming->have_posts()) : $upcoming->the_post(); ?>
                <a class="group flex flex-col" href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) {
                        the_post_thumbnail('post-thumbnail', array('class' => 'block h-62.5 w-full object-cover'));
                    } else { ?>
                        <img class="block h-62.5 w-full object-cover" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/training-placeholder.png" alt="">
                    <?php } ?>

                    <?php
                    $start_date = viscar_format_date(viscar_field('start_date'));
                    $end_date = viscar_format_date(viscar_field('end_date'));
                    ?>

                    <div class="flex min-h-32 grow flex-col shadow-[0_2px_5px_#d2d2d2]">
                        <h5 class="py-2.5 pl-4 font-bold capitalize text-viscar-blue transition-colors duration-500 group-hover:text-viscar-red"><?php the_title(); ?></h5>
                        <div class="mt-auto flex items-end justify-between pl-4">
                            <p class="m-0 pb-4 text-sm">
                                <?php echo esc_html($start_date); ?>
                                <?php if ($end_date) {
                                    echo '- ' . esc_html($end_date);
                                } ?>
                            </p>
                            <div class="bg-viscar-blue px-2.5 py-1.25 text-white">
                                <i class="bi bi-arrow-right text-[1.2rem]"></i>
                            </div>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>

    <?php else : ?>

        <h3 class="mt-[3em] mb-[1em] text-center font-black text-viscar-blue"><?php _e('New trainings are coming soon'); ?></h3>

        <div class="loader-line trainings"></div>
    <?php
    endif;
    wp_reset_postdata();
    ?>
</div>

<?php get_footer(); ?>