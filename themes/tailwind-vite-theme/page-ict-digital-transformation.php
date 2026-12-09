<?php

/* Template Name: ICT & Digital Transformation Page */

get_header();

$theme_img = esc_url(get_template_directory_uri()) . '/assets/img/';

// Navy used for the intro copy and the specialist areas headings.
$heading_colour = 'text-[#1d1f5e]';

/*
 * Line icons (24×24, stroke = currentColor), drawn inside the blue icon tiles.
 * Paths follow the Lucide icon set (ISC licence).
 */
$icons = array(
    'radio-tower'  => '<path d="M4.9 16.1C1 12.2 1 5.8 4.9 1.9"/><path d="M7.8 4.7a6.14 6.14 0 0 0-.8 7.5"/><circle cx="12" cy="9" r="2"/><path d="M16.2 4.8c2 2 2.26 5.11.8 7.47"/><path d="M19.1 1.9a9.96 9.96 0 0 1 0 14.1"/><path d="M9.5 18h5"/><path d="m8 22 4-11 4 11"/>',
    'server'       => '<rect width="20" height="8" x="2" y="2" rx="2"/><rect width="20" height="8" x="2" y="14" rx="2"/><path d="M6 6h.01M6 18h.01"/>',
    'shield-check' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
    'sparkles'     => '<path d="M9.94 15.5A2 2 0 0 0 8.5 14.06l-6.13-1.58a.5.5 0 0 1 0-.96L8.5 9.94A2 2 0 0 0 9.94 8.5l1.58-6.13a.5.5 0 0 1 .96 0L14.06 8.5A2 2 0 0 0 15.5 9.94l6.13 1.58a.5.5 0 0 1 0 .96L15.5 14.06a2 2 0 0 0-1.44 1.44l-1.58 6.13a.5.5 0 0 1-.96 0z"/><path d="M20 3v4M22 5h-4M4 17v2M5 18H3"/>',
    'layers'       => '<path d="M12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>',
);

// Specialist areas shown as cards, in reading order (numbered 01–04).
$areas = array(
    array(
        'title' => 'Telecommunications Infrastructure',
        'icon'  => 'radio-tower',
        'tags'  => array('Training', 'Technical assistance', 'Managed services'),
    ),
    array(
        'title' => 'Data Centre &amp; Cloud',
        'icon'  => 'server',
        'tags'  => array('Consultancy', 'Managed services'),
    ),
    array(
        'title' => 'Cybersecurity',
        'icon'  => 'shield-check',
        'tags'  => array('Assessments', 'Training'),
    ),
    array(
        'title' => 'Emerging Technologies',
        'icon'  => 'sparkles',
        'tags'  => array('AI', 'Big data analytics', '5G', 'Cloud computing', 'Training', 'Consultancy', 'Gap studies & audits'),
    ),
);

// The fifth area spans both card columns as a single row (numbered 05).
$wide_area = array(
    'title' => 'ICT Projects &amp; Managed ICT Services',
    'icon'  => 'layers',
    'tags'  => array('ICT projects', 'Managed ICT services'),
);
?>

<?php get_template_part('template-parts/breadcrumb-bar'); ?>

<?php get_template_part('template-parts/circuit-hero'); ?>

<section class="mx-auto grid max-w-360 items-center gap-10 px-8 py-15 lg:grid-cols-[minmax(0,1fr)_618px] lg:pt-25 lg:pl-11.5">
    <div class="max-w-162 text-lg font-medium leading-[1.05] <?php echo $heading_colour; ?>">
        <p class="m-0"><strong>Mandate:</strong> To empower organisations and professionals to harness ICT and digital technologies as a driving force for innovative, inclusive and sustainable growth.</p>
        <p class="mt-11 mb-0"><strong>Value proposition</strong>: Viscar brings together telecommunications infrastructure, data centre and cloud expertise, cybersecurity and emerging technology capabilities to support interconnected ICT needs.</p>
    </div>
    <img class="aspect-618/406 w-full object-cover" src="<?php echo $theme_img; ?>ict-intro.jpg" alt="Trainees testing electrical control panels with a multimeter" loading="lazy">
</section>

<section class="border-t-4 border-viscar-blue bg-light-blue px-8 py-16 lg:pt-23 lg:pb-18">
    <div class="mx-auto max-w-7xl">
        <p class="m-0 text-sm font-bold uppercase tracking-[0.15em] text-viscar-blue">What we do</p>
        <h2 class="mt-3 font-extrabold leading-[1.1] md:text-5xl <?php echo $heading_colour; ?>">Specialist areas</h2>

        <?php /* Photo, then the cards. From lg the photo fills the first column across all three card rows. */ ?>
        <div class="mt-11 grid gap-6 md:grid-cols-2 lg:grid-cols-[450px_1fr_1fr]">
            <img class="h-80 w-full rounded-2xl object-cover md:col-span-2 lg:col-span-1 lg:row-span-3 lg:h-full" src="<?php echo $theme_img; ?>ict-telescope.jpg" alt="A large radio telescope dish" loading="lazy">

            <?php foreach ($areas as $i => $area) : ?>
                <article class="relative rounded-2xl border border-sky-blue/25 bg-white p-7">
                    <span class="absolute top-10 right-7 text-[2rem] font-extrabold leading-none text-sky-blue/30" aria-hidden="true"><?php printf('%02d', $i + 1); ?></span>
                    <span class="flex size-14 items-center justify-center rounded-xl bg-viscar-blue text-white">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $icons[$area['icon']]; ?></svg>
                    </span>
                    <h4 class="mt-5.5 font-bold leading-tight <?php echo $heading_colour; ?>"><?php echo $area['title']; ?></h4>
                    <ul class="mt-4 flex list-none flex-wrap gap-2">
                        <?php foreach ($area['tags'] as $tag) : ?>
                            <li class="rounded-full bg-sky-blue/20 px-3 py-1 text-[0.8125rem] font-semibold text-viscar-blue"><?php echo esc_html($tag); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            <?php endforeach; ?>

            <?php /* Wide card: icon, title and tags in one row; the tags sit at the right, clear of the number. */ ?>
            <article class="relative flex flex-wrap items-center gap-x-6 gap-y-4 rounded-2xl border border-sky-blue/25 bg-white p-7 md:col-span-2">
                <span class="absolute top-10 right-7 text-[2rem] font-extrabold leading-none text-sky-blue/30" aria-hidden="true">05</span>
                <span class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-viscar-blue text-white">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $icons[$wide_area['icon']]; ?></svg>
                </span>
                <h4 class="max-w-75 font-bold leading-tight <?php echo $heading_colour; ?>"><?php echo $wide_area['title']; ?></h4>
                <ul class="flex list-none flex-wrap gap-2 md:mr-16 md:ml-auto">
                    <?php foreach ($wide_area['tags'] as $tag) : ?>
                        <li class="rounded-full bg-sky-blue/20 px-3 py-1 text-[0.8rem] font-semibold text-viscar-blue"><?php echo esc_html($tag); ?></li>
                    <?php endforeach; ?>
                </ul>
            </article>
        </div>
    </div>
</section>

<?php get_footer(); ?>
