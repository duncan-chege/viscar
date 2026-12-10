<?php

/* Template Name: Our Capabilities Page */

get_header();

$theme_img = esc_url(get_template_directory_uri()) . '/assets/img/';

/*
 * Capability cards. Order is reading order; on desktop odd cards sit in the
 * left column and even cards in the (offset) right column.
 *
 * Each "explore" link is label => page slug. The link points to the page with
 * that slug if it exists, otherwise to '#' until the page is created.
 */
$capabilities = array(
    array(
        'title'   => 'Engineering &amp; Emerging Technologies',
        'image'   => 'capabilities-engineering.jpg',
        'theme'   => 'blue',
        'text'    => 'We design, integrate, install and optimise engineering systems that improve industrial performance, reliability and efficiency. Through hands-on training and technical expertise, we also build the engineering capabilities needed for sustainable industrial growth.',
        'explore' => array(
            'Industrial Automation'              => 'industrial-automation',
            'Electrical &amp; Power Systems'     => 'electrical-power-systems',
            'Process Optimization'               => 'process-optimization',
            'Didactic &amp; Laboratory Solutions' => 'didactic-laboratory-solutions',
            'Engineering Projects'               => 'engineering-projects',
        ),
    ),
    array(
        'title'   => 'ICT &amp; Digital Transformation',
        'image'   => 'capabilities-ict.jpg',
        'theme'   => 'red',
        'text'    => 'We help organizations harness ICT and digital technologies through telecommunications infrastructure, data center and cloud capabilities, cybersecurity, and emerging technologies to support innovation and sustainable growth.',
        'explore' => array(
            'Telecommunications'                 => 'telecommunications',
            'Data Centers &amp; Cloud'           => 'cloud-solutions',
            'Cybersecurity'                      => 'cyber-security-solutions',
            'AI &amp; Emerging Technologies'     => 'ai-emerging-technologies',
            'ICT Projects &amp; Emerged Services' => 'ict-projects',
        ),
    ),
    array(
        'title'   => 'Safety In Engineering',
        'image'   => 'capabilities-safety.jpg',
        'theme'   => 'blue',
        'text'    => 'We help organisations strengthen workplace safety and protect people and assets through safety training, inspections, audits, consultancy, and the supply and installation of relevant safety equipment.',
        'explore' => array(
            'Safety Training'                         => 'safety-training',
            'Inspection &amp; Audits'                 => 'inspection-audits',
            'PPE &amp; Safety Equipment'              => 'ppe-safety-equipment',
            'Safety Consultancy &amp; Systems Design' => 'safety-consultancy',
        ),
    ),
    array(
        'title'   => 'Engineering Talent &amp; Managed Services',
        'image'   => 'capabilities-talent.jpg',
        'theme'   => 'red',
        'text'    => 'We develop industry-ready engineering talent and provide technical personnel and managed services to support clients’ staffing needs, maintenance activities and ongoing operations.',
        'explore' => array(
            'Engineering Graduate Development Programme (EGDP)'    => 'egdp',
            'Managed Services'                                     => 'managed-services',
            'Leadership in Engineering Advancement Programme (LEAP)' => 'leadership-in-engineering',
            'Technical Resourcing'                                 => 'technical-resourcing',
        ),
    ),
);

// Colour treatment per card theme: image overlay, border, body copy, "Explore" label, pills.
$themes = array(
    'blue' => array(
        'overlay' => 'bg-[linear-gradient(180deg,rgba(23,77,199,0.6)_0%,rgba(23,77,199,0.85)_55%,rgba(23,77,199,1)_100%)]',
        'border'  => 'border-sky-blue/30 hover:outline-sky-blue',
        'text'    => 'text-viscar-blue',
        'label'   => 'text-viscar-blue',
        'pill'    => 'border-viscar-blue text-viscar-blue hover:bg-viscar-blue hover:text-white',
    ),
    'red' => array(
        'overlay' => 'bg-[linear-gradient(180deg,rgba(235,39,43,0.3)_0%,rgba(235,39,43,0.75)_55%,rgba(225,30,35,1)_100%)]',
        'border'  => 'border-light-red/30 hover:outline-light-red',
        'text'    => 'text-viscar-red',
        'label'   => 'text-viscar-red',
        'pill'    => 'border-viscar-red text-viscar-red hover:bg-viscar-red hover:text-white',
    ),
);

$capability_url = function ($slug) {
    $page = get_page_by_path($slug);
    return $page ? get_permalink($page) : '#';
};

$render_card = function ($card, $i) use ($theme_img, $themes, $capability_url) {
    $t = $themes[$card['theme']];
    // Below lg the columns flatten into one list, so each card restores its reading order.
    // At lg each column still holds its cards in ascending order, so no reset is needed.
    $order = array('order-1', 'order-2', 'order-3', 'order-4');
    ?>
    <?php /* Hover edge: a 2px outline drawn inside the card over its 1px border. Outlines take no layout space, so nothing shifts; its colour fades in from transparent. */ ?>
    <article class="w-full cursor-pointer border bg-white outline-2 -outline-offset-2 outline-transparent transition-colors duration-300 <?php echo $t['border'] . ' ' . $order[$i]; ?>">
        <div class="relative aspect-603/464 overflow-hidden">
            <img class="absolute inset-0 h-full w-full object-cover" src="<?php echo $theme_img . $card['image']; ?>" alt="" loading="lazy">
            <span class="absolute inset-0 <?php echo $t['overlay']; ?>" aria-hidden="true"></span>
            <h3 class="absolute inset-x-7 bottom-5 font-bold text-white"><?php echo $card['title']; ?></h3>
        </div>
        <div class="px-7 py-8">
            <p class="m-0 text-lg font-medium leading-[1.08] <?php echo $t['text']; ?>"><?php echo $card['text']; ?></p>
            <h5 class="mt-8 font-bold <?php echo $t['label']; ?>">Explore</h5>
            <ul class="mt-3.5 grid gap-4 sm:grid-cols-2">
                <?php foreach ($card['explore'] as $label => $slug) : ?>
                    <li class="list-none">
                        <a class="inline-block rounded-full border px-4 py-2 text-sm font-medium leading-none transition-colors <?php echo $t['pill']; ?>" href="<?php echo esc_url($capability_url($slug)); ?>"><?php echo $label; ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </article>
    <?php
};
?>

<?php get_template_part('template-parts/circuit-hero'); ?>

<?php /* Two staggered columns: the right column starts lower than the left. Single column below lg (columns use display: contents so cards can be reordered). */ ?>
<section class="grid grid-cols-[minmax(0,500px)] justify-center gap-x-24 gap-y-12 px-8 py-16 lg:grid-cols-[repeat(2,minmax(0,500px))] lg:py-25">
    <div class="contents lg:grid lg:gap-30">
        <?php foreach ($capabilities as $i => $card) {
            if ($i % 2 === 0) {
                $render_card($card, $i);
            }
        } ?>
    </div>
    <div class="contents lg:grid lg:gap-30 lg:pt-34">
        <?php foreach ($capabilities as $i => $card) {
            if ($i % 2 === 1) {
                $render_card($card, $i);
            }
        } ?>
    </div>
</section>

<?php get_footer(); ?>
