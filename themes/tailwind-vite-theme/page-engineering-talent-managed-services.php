<?php

/* Template Name: Engineering Talent Page */

get_header();

$theme_img = esc_url(get_template_directory_uri()) . '/assets/img/';

// Heading colour used in the specialist areas section.
$heading_colour = 'text-[#2a1416]';

/*
 * Line icons (24×24, stroke = currentColor), drawn inside the red icon tiles.
 * Paths follow the Lucide icon set (ISC licence).
 */
$icons = array(
    'graduation-cap' => '<path d="M21.42 10.92a1 1 0 0 0-.02-1.84L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.83l8.57 3.91a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>',
    'user-check'     => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m16 11 2 2 4-4"/>',
    'wrench'         => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
    'sun'            => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>',
);

// Specialist areas, in reading order (numbered 01–04).
$areas = array(
    array(
        'title' => 'Engineering Graduate Development Program (EGDP)',
        'icon'  => 'graduation-cap',
        'text'  => 'Flagship program bridging graduates into industry',
        'tags'  => array('Fresh graduates', 'Industry-ready engineers'),
    ),
    array(
        'title' => 'Leadership in Engineering Advancement Program (LEAP)',
        'icon'  => 'user-check',
        'tags'  => array('Structured training', 'Mentorship', 'All career levels', 'Women in Engineering tracks'),
    ),
    array(
        'title' => 'Industrial Technical Support &amp; Resourcing',
        'icon'  => 'wrench',
        'tags'  => array('Skilled engineering personnel', 'Deployed to client sites'),
    ),
    array(
        'title' => 'Managed Services',
        'icon'  => 'sun',
        'tags'  => array('Outsourced technical teams', 'Maintenance teams', 'Ongoing operational support'),
    ),
);
?>

<?php get_template_part('template-parts/breadcrumb-bar'); ?>

<?php get_template_part('template-parts/circuit-hero'); ?>

<section class="mx-auto grid max-w-360 items-center gap-10 px-8 py-15 lg:grid-cols-[minmax(0,1fr)_618px] lg:pt-25 lg:pl-11.5">
    <div class="max-w-162 text-lg font-medium leading-[1.05] text-viscar-red">
        <p class="m-0"><strong>Mandate:</strong> To build a pipeline of industry-ready engineering and emerging technologies talent and provide managed technical support and resourcing that keeps client operations running.</p>
        <p class="mt-11 mb-0"><strong>Value proposition</strong>: Viscar supports the talent lifecycle—from developing graduate engineers and specialized emerging-technology skills to providing outsourced technical teams—helping address engineering skills and staffing needs.</p>
    </div>
    <img class="aspect-618/406 w-full object-cover" src="<?php echo $theme_img; ?>engineering-talent-intro.jpg" alt="Viscar engineers working together on an electrical circuit" loading="lazy">
</section>

<section class="border-t-4 border-viscar-red bg-light-red/8 px-8 py-16 lg:pt-23 lg:pb-18">
    <div class="mx-auto max-w-7xl">
        <p class="m-0 text-sm font-bold uppercase tracking-[0.15em] text-viscar-red">What we do</p>
        <h2 class="mt-3 font-extrabold leading-[1.1] md:text-5xl <?php echo $heading_colour; ?>">Specialist areas</h2>

        <?php /* Photo, then the four cards. From lg the photo fills the first column across both card rows. */ ?>
        <div class="mt-11 grid gap-6 md:grid-cols-2 lg:grid-cols-[450px_1fr_1fr]">
            <img class="h-80 w-full rounded-2xl object-cover md:col-span-2 lg:col-span-1 lg:row-span-2 lg:h-full" src="<?php echo $theme_img; ?>engineering-talent-leap.jpg" alt="A LEAP graduate receiving her certificate" loading="lazy">

            <?php foreach ($areas as $i => $area) : ?>
                <article class="relative rounded-2xl border border-light-red/25 bg-white p-7">
                    <span class="absolute top-10 right-7 text-[2rem] font-extrabold leading-none text-light-red/40" aria-hidden="true"><?php printf('%02d', $i + 1); ?></span>
                    <span class="flex size-14 items-center justify-center rounded-xl bg-viscar-red text-white">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $icons[$area['icon']]; ?></svg>
                    </span>
                    <h4 class="mt-5.5 font-bold leading-tight <?php echo $heading_colour; ?>"><?php echo $area['title']; ?></h4>
                    <?php if (!empty($area['text'])) : ?>
                        <p class="mt-4 mb-0"><?php echo esc_html($area['text']); ?></p>
                    <?php endif; ?>
                    <ul class="mt-4 flex list-none flex-wrap gap-2">
                        <?php foreach ($area['tags'] as $tag) : ?>
                            <li class="rounded-full bg-light-red/20 px-3 py-1 text-[0.8125rem] font-semibold text-dark-red"><?php echo esc_html($tag); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>