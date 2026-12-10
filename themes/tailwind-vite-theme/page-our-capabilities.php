<?php

/* Template Name: Our Capabilities Page */

get_header();

$theme_img = esc_url(get_template_directory_uri()) . '/assets/img/';

/*
 * Capability cards. Order is reading order; on desktop odd cards sit in the
 * left column and even cards in the (offset) right column.
 *
 * 'slug' is the capability page the card links to (via its title)
 * 'areas' lists what each capability covers. They are shown as static tags.
 */
$capabilities = array(
    array(
        'title'   => 'Engineering &amp; Emerging Technologies',
        'slug'    => 'engineering-emerging-technologies',
        'image'   => 'capabilities-engineering.jpg',
        'theme'   => 'blue',
        'text'    => 'We design, integrate, install and optimise engineering systems that improve industrial performance, reliability and efficiency. Through hands-on training and technical expertise, we also build the engineering capabilities needed for sustainable industrial growth.',
        'areas'   => array(
            'Industrial Automation',
            'Electrical &amp; Power Systems',
            'Process Optimization',
            'Didactic &amp; Laboratory Solutions',
            'Engineering Projects',
        ),
    ),
    array(
        'title'   => 'ICT &amp; Digital Transformation',
        'slug'    => 'ict-digital-transformation',
        'image'   => 'capabilities-ict.jpg',
        'theme'   => 'red',
        'text'    => 'We help organizations harness ICT and digital technologies through telecommunications infrastructure, data center and cloud capabilities, cybersecurity, and emerging technologies to support innovation and sustainable growth.',
        'areas'   => array(
            'Telecommunications',
            'Data Centers &amp; Cloud',
            'Cybersecurity',
            'AI &amp; Emerging Technologies',
            'ICT Projects &amp; Emerged Services',
        ),
    ),
    array(
        'title'   => 'Safety In Engineering',
        'slug'    => 'safety-in-engineering',
        'image'   => 'capabilities-safety.jpg',
        'theme'   => 'blue',
        'text'    => 'We help organisations strengthen workplace safety and protect people and assets through safety training, inspections, audits, consultancy, and the supply and installation of relevant safety equipment.',
        'areas'   => array(
            'Safety Training',
            'Inspection &amp; Audits',
            'PPE &amp; Safety Equipment',
            'Safety Consultancy &amp; Systems Design',
        ),
    ),
    array(
        'title'   => 'Engineering Talent &amp; Managed Services',
        'slug'    => 'engineering-talent-managed-services',
        'image'   => 'capabilities-talent.jpg',
        'theme'   => 'red',
        'text'    => 'We develop industry-ready engineering talent and provide technical personnel and managed services to support clients’ staffing needs, maintenance activities and ongoing operations.',
        'areas'   => array(
            'Engineering Graduate Development Programme (EGDP)',
            'Managed Services',
            'Leadership in Engineering Advancement Programme (LEAP)',
            'Technical Resourcing',
        ),
    ),
);

// Colour treatment per card theme: image overlay, border, body copy, "Key areas" label, tags.
$themes = array(
    'blue' => array(
        'overlay' => 'bg-[linear-gradient(180deg,rgba(23,77,199,0.6)_0%,rgba(23,77,199,0.85)_55%,rgba(23,77,199,1)_100%)]',
        'border'  => 'border-sky-blue/30',
        'hover'   => 'hover:outline-sky-blue has-focus-visible:outline-sky-blue',
        'text'    => 'text-viscar-blue',
        'label'   => 'text-viscar-blue',
        'tag'     => 'bg-sky-blue/15 text-viscar-blue',
    ),
    'red' => array(
        'overlay' => 'bg-[linear-gradient(180deg,rgba(235,39,43,0.3)_0%,rgba(235,39,43,0.75)_55%,rgba(225,30,35,1)_100%)]',
        'border'  => 'border-light-red/30',
        'hover'   => 'hover:outline-light-red has-focus-visible:outline-light-red',
        'text'    => 'text-viscar-red',
        'label'   => 'text-viscar-red',
        'tag'     => 'bg-light-red/15 text-dark-red',
    ),
);

$render_card = function ($card, $i) use ($theme_img, $themes) {
    $t = $themes[$card['theme']];
    // Below lg the columns flatten into one list, so each card restores its reading order.
    // At lg each column still holds its cards in ascending order, so no reset is needed.
    $order = array('order-1', 'order-2', 'order-3', 'order-4');
    $page  = get_page_by_path($card['slug']);
    $url   = $page ? get_permalink($page) : '';
?>
    <?php /* Hover/focus edge (linked cards only): a 2px outline drawn inside the card over its 1px border. Outlines take no layout space, so nothing shifts; its colour fades in from transparent. */ ?>
    <article class="relative w-full border bg-white outline-2 -outline-offset-2 outline-transparent transition-colors duration-300 <?php echo $t['border'] . ' ' . $order[$i] . ($url ? ' ' . $t['hover'] : ''); ?>">
        <?php /* Photo, tint and title stacked in one grid cell. The box is deliberately not positioned, so the title link's overlay (below) stretches over the whole card rather than just the photo. */ ?>
        <?php /* The row is locked to the box's height (minmax(0,1fr)) and the photo may shrink into it (min-h-0); otherwise the photo's natural height stretches the row past the box and the bottom-aligned title gets clipped. */ ?>
        <div class="grid aspect-603/464 grid-rows-[minmax(0,1fr)] overflow-hidden">
            <img class="col-start-1 row-start-1 h-full min-h-0 w-full object-cover" src="<?php echo $theme_img . $card['image']; ?>" alt="" loading="lazy">
            <span class="col-start-1 row-start-1 <?php echo $t['overlay']; ?>" aria-hidden="true"></span>
            <h3 class="col-start-1 row-start-1 self-end px-7 pb-5 font-bold text-white">
                <?php if ($url) : ?>
                    <?php /* Stretched link: the title is the link text, and its ::after covers the card so the whole card is clickable. */ ?>
                    <a class="text-white after:absolute after:inset-0 focus-visible:outline-none" href="<?php echo esc_url($url); ?>"><?php echo $card['title']; ?></a>
                <?php else : ?>
                    <?php echo $card['title']; ?>
                <?php endif; ?>
            </h3>
        </div>
        <div class="px-7 py-8">
            <p class="m-0 text-lg font-medium leading-[1.08] <?php echo $t['text']; ?>"><?php echo $card['text']; ?></p>
            <h5 class="mt-8 font-bold <?php echo $t['label']; ?>">Key areas</h5>
            <ul class="mt-3.5 flex list-none flex-wrap gap-2">
                <?php foreach ($card['areas'] as $area) : ?>
                    <li class="rounded-md px-2.5 py-1.5 text-sm font-medium leading-tight <?php echo $t['tag']; ?>"><?php echo $area; ?></li>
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
    <div class="contents lg:grid lg:gap-30 lg:pt-16">
        <?php foreach ($capabilities as $i => $card) {
            if ($i % 2 === 1) {
                $render_card($card, $i);
            }
        } ?>
    </div>
</section>

<?php get_footer(); ?>