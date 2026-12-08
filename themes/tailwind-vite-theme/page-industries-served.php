<?php
/* Template Name: Industries Served */

get_header();

$theme_img = esc_url(get_template_directory_uri()) . '/assets/img/';

// Card titles alternate red / navy in a checkerboard across the two rows.
$industries = array(
    array('title' => 'Energy &amp; Power', 'image' => 'industries-energy.jpg', 'red' => true, 'text' => 'Utilities, power generation and transmission—training, energy audits, automation and safety projects.'),
    array('title' => 'Oil &amp; Gas', 'image' => 'industries-oil-gas.jpg', 'red' => false, 'text' => 'Safety, process optimisation and technical support for upstream, midstream and downstream operations.'),
    array('title' => 'ICT &amp; Telecommunications', 'image' => 'industries-ict.jpg', 'red' => true, 'text' => 'Network infrastructure, cybersecurity, and digital transformation advisory and projects.'),
    array('title' => 'Manufacturing', 'image' => 'industries-manufacturing.jpg', 'red' => false, 'text' => 'Process optimisation, industrial automation, WCM/Lean implementation and technical training.'),
    array('title' => 'Water, Transport &amp; Infrastructure', 'image' => 'industries-water.jpg', 'red' => false, 'text' => 'Engineering training, technical support and safety compliance for public infrastructure bodies.'),
    array('title' => 'Financial Services &amp; Enterprise', 'image' => 'industries-financial.jpg', 'red' => true, 'text' => 'Digital transformation, cybersecurity and ICT managed services.'),
    array('title' => 'Government &amp; Development Partners', 'image' => 'industries-government.jpg', 'red' => false, 'text' => 'Capacity building, sector consultancy and program-based training.'),
    array('title' => 'Education (TVETs &amp; Universities)', 'image' => 'industries-education.jpg', 'red' => true, 'text' => 'Didactic equipment, laboratory design, and training-of-trainers programmes.'),
);
?>

<?php /* The hero's min height matches the circuit image's height at each size (500px wide at md, 802px at lg). */ ?>
<section class="relative overflow-hidden pb-16 md:min-h-75 md:pb-0 lg:min-h-98">
    <img class="absolute top-0 right-0 hidden max-w-none md:block md:w-125 md:opacity-60 lg:w-200.5 lg:opacity-100" src="<?php echo $theme_img; ?>industries-circuit.png" alt="">
    <div class="relative mx-auto max-w-360 px-8 pt-12 md:px-15 md:pt-22.5">
        <?php /* The circuit lines hug the title: one above its right end, one below its left end. */ ?>
        <div class="flex w-fit flex-col">
            <img class="h-6 w-28 self-end md:-mr-2.5 md:w-44" src="<?php echo $theme_img; ?>circuit-line-right.svg" alt="">
            <h1 class="text-hp-navy">Industries We Serve</h1>
            <img class="mt-4 h-6 w-28 self-start md:w-44" src="<?php echo $theme_img; ?>circuit-line-left.svg" alt="">
        </div>
    </div>
</section>

<section class="px-8 pt-4 pb-20 md:pt-12 md:pb-34 lg:pt-21">
    <p class="mx-auto mb-0 max-w-240 text-center text-[1.1rem] leading-[1.3] font-bold text-hp-navy md:text-[1.25rem] md:leading-[1.05]">Viscar has delivered training, consultancy, projects and managed services across a range of industry verticals for government, non-governmental and private-sector clients across Eastern and Central Africa.</p>

    <?php /* 1 card per row on mobile, 2 from sm, 3 from md, 4 from lg. */ ?>
    <div class="mx-auto mt-12 grid max-w-80 grid-cols-1 gap-x-8 gap-y-12 sm:max-w-150 sm:grid-cols-2 md:mt-20 md:max-w-326 md:grid-cols-3 lg:grid-cols-4 lg:gap-x-10">
        <?php foreach ($industries as $industry) : ?>
            <article class="rounded-lg bg-white p-2 pb-7 shadow-[0_2px_10px_rgba(0,0,0,0.14)] lg:pb-6">
                <img class="aspect-264/184 w-full rounded-md object-cover" src="<?php echo $theme_img . $industry['image']; ?>" alt="" loading="lazy">
                <?php /* The bar before the title takes the title's colour. */ ?>
                <?php /* Cards are narrowest from md to xl, so the title steps down there to keep "Telecommunications" inside; hyphens-auto is the fallback for anything still too long. */ ?>
                <h5 class="relative mt-4.5 ml-1 pl-4.25 font-bold hyphens-auto md:text-[1.05rem] xl:text-[1.2rem] before:absolute before:top-0.5 before:left-0 before:h-5.5 before:w-0.75 before:bg-current before:content-[''] <?php echo $industry['red'] ? 'text-hp-red' : 'text-hp-navy'; ?>"><?php echo $industry['title']; ?></h5>
                <p class="mt-3 mb-0 px-1 font-medium"><?php echo esc_html($industry['text']); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php get_footer(); ?>
