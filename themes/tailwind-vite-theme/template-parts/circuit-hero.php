<?php
/**
 * Page hero: title between two circuit lines, with the circuit graphic on the right.
 *
 * Optional $args: 'title' — heading text (defaults to the page title). May contain
 * <br> to control where the title wraps; all other HTML is stripped.
 */
$hero_img   = esc_url(get_template_directory_uri()) . '/assets/img/';
$hero_title = isset($args['title']) ? $args['title'] : get_the_title();
?>

<?php /* The hero's min height matches the circuit image's height at each size (500px wide at md, 802px at lg). */ ?>
<section class="relative overflow-hidden pb-16 md:min-h-75 md:pb-0 lg:min-h-98">
    <img class="absolute top-0 right-0 hidden max-w-none md:block md:w-125 md:opacity-60 lg:w-200.5 lg:opacity-100" src="<?php echo $hero_img; ?>circuit-hero.png" alt="">
    <div class="relative mx-auto max-w-360 px-8 pt-12 md:px-15 md:pt-22.5">
        <?php /* The circuit lines hug the title: one above its right end, one below its left end. */ ?>
        <div class="flex w-fit flex-col">
            <img class="mb-4 h-6 w-28 self-end md:-mr-2.5 md:w-44" src="<?php echo $hero_img; ?>circuit-line-right.svg" alt="">
            <?php /* Animated gradient text (keyframes: title-gradient in input.css); static for reduced-motion users. */ ?>
            <h1 class="animate-title-gradient bg-linear-to-r from-viscar-blue via-viscar-red to-viscar-blue bg-size-[200%_auto] bg-clip-text text-transparent motion-reduce:animate-none"><?php echo wp_kses($hero_title, array('br' => array())); ?></h1>
            <img class="mt-4 h-6 w-28 self-start md:w-44" src="<?php echo $hero_img; ?>circuit-line-left.svg" alt="">
        </div>
    </div>
</section>
