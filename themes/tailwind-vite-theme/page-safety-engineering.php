<?php

/* Template Name: Safety In Engineering Page */

get_header();

$theme_img = esc_url(get_template_directory_uri()) . '/assets/img/';
$home      = esc_url(home_url('/'));

// Heading colour used in the specialist areas section.
$heading_colour = 'text-stone-900';

/*
 * Line icons (24×24, stroke = currentColor), drawn inside the red icon tiles.
 * Paths follow the Lucide icon set (ISC licence).
 */
$icons = array(
    'award'           => '<path d="m15.48 12.89 1.51 8.53a.5.5 0 0 1-.81.47l-3.58-2.69a1 1 0 0 0-1.2 0l-3.59 2.69a.5.5 0 0 1-.81-.47l1.51-8.53"/><circle cx="12" cy="8" r="6"/>',
    'clipboard-check' => '<rect width="8" height="4" x="8" y="2" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
    'hard-hat'        => '<path d="M10 10V5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5"/><path d="M14 6a6 6 0 0 1 6 6v3"/><path d="M4 15v-3a6 6 0 0 1 6-6"/><rect width="20" height="4" x="2" y="15" rx="1"/>',
    'sun'             => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>',
);

// Specialist areas, in reading order (numbered 01–04).
$areas = array(
    array(
        'title' => 'Safety Training &amp; Certification',
        'icon'  => 'award',
        'tags'  => array('Work at Height', 'Electrical safety', 'ISO 45001/14001 programs', 'Other approved courses'),
    ),
    array(
        'title' => 'Inspection, Testing &amp; Audit',
        'icon'  => 'clipboard-check',
        'tags'  => array('Electrical safety', 'OSH', 'Fire safety', 'Height safety', 'Construction safety'),
    ),
    array(
        'title' => 'PPE &amp; Safety Equipment',
        'icon'  => 'hard-hat',
        'text'  => 'Supply and installation for:',
        'tags'  => array('Work at height', 'Rigging & lifting', 'Fire', 'Electrical', 'Construction', 'Scaffolding'),
    ),
    array(
        'title' => 'Safety Consultancy &amp; Systems Design',
        'icon'  => 'sun',
        'text'  => 'Tailored to sectors including:',
        'tags'  => array('Energy', 'Telecommunications', 'Oil & gas', 'Building & construction'),
    ),
);
?>

<?php get_template_part('template-parts/breadcrumb-bar'); ?>

<?php get_template_part('template-parts/circuit-hero'); ?>

<section class="mx-auto grid max-w-360 items-center gap-10 px-8 py-15 lg:grid-cols-[minmax(0,1fr)_618px] lg:pt-25 lg:pt-12">
    <div class="max-w-162 text-lg font-medium leading-[1.05] text-viscar-red">
        <p class="m-0"><strong>Mandate</strong>: To champion a Zero Harm culture across engineering operations by building safety competence, verifying compliance, and supplying systems and equipment that protect people and assets.</p>
        <p class="mt-11 mb-0"><strong>Value proposition</strong>: Viscar supports clients through safety training, audits, and consultancy, and by supplying or installing relevant safety equipment to address identified gaps.</p>
    </div>
    <img class="aspect-618/406 w-full object-cover" src="<?php echo $theme_img; ?>safety-intro.jpg" alt="A trainer in a safety harness demonstrating work at height on a steel tower" loading="lazy">
</section>

<section class="border-t-4 border-viscar-red bg-light-red/8 px-8 py-16 lg:pt-23 lg:pb-18">
    <div class="mx-auto max-w-7xl">
        <p class="m-0 text-sm font-bold uppercase tracking-[0.15em] text-viscar-red">What we do</p>
        <h2 class="mt-3 font-extrabold leading-[1.1] md:text-5xl <?php echo $heading_colour; ?>">Specialist areas</h2>

        <?php /* Photo, then the four cards. From lg the photo fills the first column across both card rows. */ ?>
        <div class="mt-11 grid gap-6 md:grid-cols-2 lg:grid-cols-[450px_1fr_1fr]">
            <img class="h-80 w-full rounded-2xl object-cover md:col-span-2 lg:col-span-1 lg:row-span-2 lg:h-full" src="<?php echo $theme_img; ?>safety-ppe.jpg" alt="Safety gear laid out on a workbench: hard hat, gloves, goggles, ear defenders and boots" loading="lazy">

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
                            <li class="rounded-full bg-light-red/20 px-3 py-1 text-[0.8rem] font-semibold text-dark-red"><?php echo esc_html($tag); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <a class="btn btn-center mt-16" href="<?php echo $home; ?>contacts/">Request a Consultation</a>
</section>

<?php get_footer(); ?>