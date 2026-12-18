<?php
get_header();

$has_ended = viscar_training_has_ended(get_queried_object_id());
?>

<div class="relative">
    <?php while (have_posts()) : the_post(); ?>

        <h1 class="lg:m-12 m-4 lg:text-[2.4rem] text-center capitalize text-viscar-blue after:mx-auto after:mt-5 after:block after:h-2 after:w-1/2 after:bg-(image:--gradient-brand-line) after:content-['']"><?php the_title(); ?></h1>

        <div class="lg:m-12 m-4 md:flex md:p-5 ">

            <?php /* The poster and buttons stay in view while the content scrolls past (lg only). */ ?>
            <div class="flex-1 p-3 lg:sticky lg:top-0 lg:w-2/5 lg:flex-none lg:self-start">
                <?php the_post_thumbnail('post-thumbnail', array('class' => 'block h-auto w-full')); ?>

                <div class="mt-6 mb-4 flex items-center justify-around gap-4">
                    <a href="<?php echo esc_url(home_url('/')); ?>upcoming-trainings" class="btn btn-sm btn-blue btn-invert"> Back to Trainings </a>
                    <?php if ($has_ended) : ?>
                        <p class="m-0 font-bold text-viscar-red">This training has ended</p>
                    <?php else : ?>
                        <button type="button" class="btn btn-sm btn-invert register" data-toggle="modal" data-target="#"> Register </button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex-1 px-6 py-3 lg:w-3/5 lg:flex-none">
                <?php /* The content comes from the editor, so its headings, links and images are styled from this wrapper. */ ?>
                <div class="[&_:is(h3,h4,h5)]:my-[1em] [&_:is(h3,h4,h5)]:font-bold [&_a]:border-0 [&_a]:border-b-2 [&_a]:border-dashed [&_a]:text-viscar-blue [&_h2]:text-[2em] [&_h2]:font-bold [&_img]:w-full">
                    <?php the_content(); ?>
                </div>

                <?php
                $start_date = viscar_format_date(viscar_field('start_date'));
                $end_date = viscar_format_date(viscar_field('end_date'));
                $fees = viscar_field('fees');
                ?>

                <div class="mt-8 flex flex-col border-0 border-t-2 border-dashed font-bold md:flex-row md:justify-evenly">
                    <p> Begin on: <?php echo esc_html($start_date); ?> - <?php echo esc_html($end_date); ?></p>
                    <p> Fees: Ksh <?php echo $fees ? esc_html($fees) : ''; ?></p>
                </div>
            </div>
        </div>

    <?php endwhile; ?>

    <?php if (!$has_ended) : ?>
    <?php /* Registration popup. Keep the "popup", "close-btn" and "register" classes: main.js opens and closes it with them, and the Zoho form styles in input.css need "popup".
             The Zoho form's "Training" field (LEADCF8) is filled with this training's name and hidden. */ ?>
    <div class="popup fixed inset-0 z-1000 hidden justify-end overflow-hidden bg-[#333]/40" data-prefill-field="LEADCF8" data-prefill-value="<?php echo esc_attr(get_post_field('post_title', get_queried_object_id())); ?>">
        <div class="relative h-full w-4/5 overflow-y-scroll bg-white px-4 py-20 lg:static lg:w-1/2 lg:px-32 lg:py-16">
            <span class="close-btn absolute top-8 right-4 cursor-pointer border border-black p-1.25 text-[2rem] leading-none transition-all duration-500 hover:bg-viscar-blue hover:text-white lg:top-6 lg:right-8">&times;</span>

            <h4 class="mb-4 border-b-2 border-[#727070] pb-2.5 font-semibold"> Training Registration Form </h4>

            <script id='formScript6877946000006311667' src='https://crm.zoho.com/crm/WebFormServeServlet?rid=aa75b6169647cc7fcf783117e0c6d43d2f4ac7cc04c5232b1f2dcacc98021a8fcd3df694d33b9fe9cbe834c02e962603gid6f9041ef4c3f312291d0d969a156004e3201d268b04a9133bbbdcfcf326e9e2e&script=$sYG'>
            </script>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php get_footer(); ?>