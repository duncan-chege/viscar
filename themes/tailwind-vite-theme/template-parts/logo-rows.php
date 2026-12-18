<?php
/**
 * Prints logos as endless scrolling rows. Prints nothing when there are no logos.
 *
 * Each row holds its logos twice and slides by one copy (keyframes: marquee in input.css), so the loop has no seam.
 * Reduced-motion visitors get the logos as still, wrapped rows.
 *
 * $args: 'logos'   — list from viscar_get_logos().
 *        'rows'    — number of rows to split the logos into (default 2).
 *        'reverse' — true to run left to right instead of right to left.
 *        'class'   — top margin classes.
 */
$logos = isset($args['logos']) ? $args['logos'] : array();
if (!$logos) {
    return;
}

$row_count = isset($args['rows']) ? $args['rows'] : 2;
$direction = !empty($args['reverse']) ? '[animation-direction:reverse]' : '';
$margin = isset($args['class']) ? $args['class'] : 'mt-10 md:mt-14';

// A row shorter than the screen would show a gap, so short rows repeat their logos up to this many.
$min_per_row = 12;
?>
<div class="<?php echo $margin; ?> space-y-8 overflow-hidden mask-x-from-90% md:space-y-12">
    <?php foreach (array_chunk($logos, (int) ceil(count($logos) / $row_count)) as $row) :
        $unique = count($row);
        $total = $unique * (int) ceil($min_per_row / $unique); ?>
        <div class="flex w-max animate-marquee hover:[animation-play-state:paused] motion-reduce:w-auto motion-reduce:animate-none <?php echo $direction; ?>">
            <?php foreach (array(false, true) as $copy) : ?>
                <ul class="flex shrink-0 list-none items-center motion-reduce:shrink motion-reduce:flex-wrap motion-reduce:justify-center <?php echo $copy ? 'motion-reduce:hidden' : ''; ?>" <?php echo $copy ? 'aria-hidden="true"' : ''; ?>>
                    <?php for ($i = 0; $i < $total; $i++) :
                        $logo = $row[$i % $unique];
                        $repeat = $i >= $unique; ?>
                        <li class="px-6 md:px-10 <?php echo $repeat ? 'motion-reduce:hidden' : ''; ?>" <?php echo $repeat ? 'aria-hidden="true"' : ''; ?>>
                            <img class="h-14 w-auto max-w-60 object-contain md:h-20" src="<?php echo esc_url(wp_get_attachment_image_url($logo['id'], 'medium_large')); ?>" alt="<?php echo ($copy || $repeat) ? '' : esc_attr($logo['name']); ?>" loading="lazy">
                        </li>
                    <?php endfor; ?>
                </ul>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</div>
