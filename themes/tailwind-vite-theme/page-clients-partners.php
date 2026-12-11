<?php

/* Template Name: Clients & Partners Page */

get_header();

$logo_dir = esc_url(get_template_directory_uri()) . '/assets/img/logos/';

/*
 * Logos are file name (in assets/img/logos/, minus ".webp") => company name (the alt text).
 * Each list is split into two rows on the page.
 */
$partners = array(
    'partner-siemens'                 => 'Siemens',
    'partner-schneider-electric'      => 'Schneider Electric',
    'partner-chint'                   => 'CHINT Uganda',
    'partner-mitsubishi'              => 'Mitsubishi',
    'partner-abb'                     => 'ABB',
    'partner-danfoss'                 => 'Danfoss',
    'partner-smc'                     => 'SMC',
    'partner-ehs'                     => 'Evolution Height Safety',
    'partner-kernal-automation'       => 'Kernal Automation',
    'partner-grace-instrument'        => 'Grace Instrument',
    'partner-dolang'                  => 'Dolang',
    'partner-imexolutions'            => 'Imexolutions',
    'partner-thames-ecomm'            => 'Thames E-Comm',
    'partner-nabico'                  => 'Nabico Enterprises',
    'partner-iet'                     => 'International Energy Technik',
    'partner-british-high-commission' => 'British High Commission Nairobi',
    'partner-british-council'         => 'British Council',
    'partner-afralti'                 => 'AFRALTI',
    'partner-kictanet'                => 'KICTANet',
    'partner-acwict'                  => 'ACWICT',
    'partner-monitor-systems'         => 'Monitor Systems',
    'partner-icopower-esco'           => 'ICOPOWER-ESCO',
    'partner-turbofluid'              => 'Turbofluid',
    'partner-borasoft'                => 'Borasoft',
    'partner-group-583'               => 'Group 583 Consulting',
    'partner-iek'                     => 'The Institution of Engineers of Kenya',
    'partner-kam'                     => 'Kenya Association of Manufacturers',
    'partner-tespok'                  => 'TESPOK',
    'partner-nca'                     => 'National Construction Authority',
    'partner-communications-authority' => 'Communications Authority of Kenya',
    'partner-epra'                    => 'Energy & Petroleum Regulatory Authority',
    'partner-doshs'                   => 'Directorate of Occupational Safety and Health Services',
);

$clients = array(
    'client-acme'                     => 'ACME',
    'client-ketraco'                  => 'KETRACO',
    'client-decko'                    => 'Decko',
    'client-jtl'                      => 'Jamii Telecom',
    'client-bulkstream'               => 'Bulkstream',
    'client-cip'                      => 'International Potato Center',
    'client-camusat'                  => 'Camusat',
    'client-soliton-telmec'           => 'Soliton Telmec',
    'client-konza'                    => 'Konza Technopolis',
    'client-atc-kenya'                => 'ATC Kenya',
    'client-techminds'                => 'Techminds Technologies',
    'client-pentacom'                 => 'Pentacom Consultancy',
    'client-tetranet'                 => 'Tetranet Services',
    'client-beiersdorf'               => 'Beiersdorf',
    'client-pz-cussons'               => 'PZ Cussons',
    'client-mrm'                      => 'Mabati Rolling Mills',
    'client-bidco'                    => 'Bidco Africa',
    'client-apex-steel'               => 'Apex Steel',
    'client-ict-authority'            => 'ICT Authority',
    'client-ellams'                   => 'Ellams',
    'client-lake-turkana-wind-power'  => 'Lake Turkana Wind Power',
    'client-thiwasco'                 => 'THIWASCO',
    'client-kinde'                    => 'KindE Engineering Works',
    'client-kenya-power'              => 'Kenya Power',
    'client-kengen'                   => 'KenGen',
    'client-egypro'                   => 'Egypro',
    'client-pavicon'                  => 'Pavicon Kenya',
    'client-communications-authority' => 'Communications Authority of Kenya',
    'client-unops'                    => 'UNOPS',
    'client-powergen'                 => 'Powergen Technologies',
    'client-isuzu'                    => 'Isuzu East Africa',
    'client-kpc'                      => 'Kenya Pipeline Company',
    'client-steelwool'                => 'Steelwool (Africa)',
    'client-eapcc'                    => 'East African Portland Cement',
    'client-uganda-baati'             => 'Uganda Baati',
    'client-roto-tanks'               => 'Roto Tanks',
);

$accreditations = array(
    array('ISO 9001:2015', 'Certified Quality Management System'),
    array('NITA / TRN / 735', 'Registered training provider'),
    array('DOSHS — OSH/BT 123', 'Training firm accreditation'),
    array('PECB Certification / partnership', ''),
    array('EPRA recognition', ''),
    array('EBK / NCA / CA', ''),
);

$section_title = 'mt-16 md:mt-20 text-center font-extrabold uppercase text-viscar-blue';

/*
 * Prints a list of logos as two endless rows.
 * Each row holds its logos twice and slides by one copy (keyframes: marquee in input.css), so the loop has no seam.
 * $reverse runs the rows left to right instead of right to left.
 * Reduced-motion visitors get the logos as still, wrapped rows.
 */
$logo_rows = function ($logos, $reverse = false) use ($logo_dir) {
    $rows = array_chunk($logos, (int) ceil(count($logos) / 2), true);
    $direction = $reverse ? '[animation-direction:reverse]' : '';
?>
    <div class="mt-10 space-y-8 overflow-hidden mask-x-from-90% md:mt-14 md:space-y-12">
        <?php foreach ($rows as $row) : ?>
            <div class="flex w-max animate-marquee hover:[animation-play-state:paused] motion-reduce:w-auto motion-reduce:animate-none <?php echo $direction; ?>">
                <?php foreach (array(false, true) as $copy) : ?>
                    <ul class="flex shrink-0 list-none items-center motion-reduce:shrink motion-reduce:flex-wrap motion-reduce:justify-center <?php echo $copy ? 'motion-reduce:hidden' : ''; ?>" <?php echo $copy ? 'aria-hidden="true"' : ''; ?>>
                        <?php foreach ($row as $file => $name) : ?>
                            <li class="px-6 md:px-10">
                                <img class="h-14 w-auto max-w-60 object-contain md:h-20" src="<?php echo $logo_dir . $file; ?>.webp" alt="<?php echo $copy ? '' : esc_attr($name); ?>" loading="lazy">
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php
};
?>

<?php get_template_part('template-parts/circuit-hero'); ?>

<section class="pt-12 pb-20 md:pt-24 md:pb-30">
    <p class="mx-auto max-w-240 px-8 text-center text-[1.1rem] font-semibold leading-[1.3] text-viscar-blue md:text-[1.25rem] md:leading-[1.1]">Co-creation is central to how Viscar works. We combine our engineering and technology expertise with local and international partners to give clients access to equipment, standards and specialist knowledge.</p>

    <h4 class="<?php echo $section_title; ?>">Our Partners</h4>
    <?php $logo_rows($partners); ?>

    <h4 class="<?php echo $section_title; ?>">Our Clients</h4>
    <?php $logo_rows($clients, true); ?>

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