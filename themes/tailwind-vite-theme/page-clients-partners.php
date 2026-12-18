<?php

/* Template Name: Clients & Partners Page */

get_header();

$partners = viscar_get_logos('partners');
$clients  = viscar_get_logos('clients');

$accreditations = array(
    array('ISO 9001:2015', 'Certified Quality Management System'),
    array('NITA / TRN / 735', 'Registered training provider'),
    array('DOSHS — OSH/BT 123', 'Training firm accreditation'),
    array('PECB Certification / partnership', ''),
    array('EPRA recognition', ''),
    array('EBK / NCA / CA', ''),
);

$section_title = 'mt-16 md:mt-20 text-center font-extrabold uppercase text-viscar-blue';
?>

<?php get_template_part('template-parts/circuit-hero'); ?>

<section class="pt-12 pb-20 md:pt-24 md:pb-30">
    <p class="mx-auto max-w-240 px-8 text-center text-[1.1rem] font-semibold leading-[1.3] text-viscar-blue md:text-[1.25rem] md:leading-[1.1]">Co-creation is central to how Viscar works. We combine our engineering and technology expertise with local and international partners to give clients access to equipment, standards and specialist knowledge.</p>

    <?php if ($partners) : ?>
        <h4 class="<?php echo $section_title; ?>">Our Partners</h4>
        <?php get_template_part('template-parts/logo-rows', null, array('logos' => $partners)); ?>
    <?php endif; ?>

    <?php if ($clients) : ?>
        <h4 class="<?php echo $section_title; ?>">Our Clients</h4>
        <?php get_template_part('template-parts/logo-rows', null, array('logos' => $clients, 'reverse' => true)); ?>
    <?php endif; ?>

    <div class="mx-auto mt-20 max-w-326 px-8 md:mt-30">
        <h4 class="font-bold text-viscar-red">Accreditations &amp; Certifications</h4>
            <ul class="mt-6 list-none space-y-1 text-base font-medium text-viscar-blue md:mt-8">
                <?php foreach ($accreditations as $accreditation) : ?>
                    <li>
                        <span><?php echo esc_html($accreditation[0]); ?></span><?php if ($accreditation[1]) echo ' — ' . esc_html($accreditation[1]); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
    </div>
</section>

<?php get_footer(); ?>
