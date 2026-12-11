<?php get_header(); ?>

<?php while(have_posts()){ the_post(); ?>

<div class='single-block md:flex justify-center mb-3 last:-mb-3'>

    <div class='grow shrink basis-0 lg:flex-none lg:w-3/4 p-3'>

        <h1 class='single-title text-center my-6 pb-3'><?php the_title(); ?></h1>

        <div class="my-6"><?php the_post_thumbnail(); ?></div>

        <?php the_content(); ?>

        <a href="<?php echo esc_url(home_url('/')); ?>articles" class="previous-page"> Back to Articles </a>

    </div>
</div>

<?php } ?>



<?php wp_reset_postdata(); ?>



<?php get_footer(); ?>