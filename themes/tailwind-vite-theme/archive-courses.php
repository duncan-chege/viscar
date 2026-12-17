<?php

get_header();

$theme_img = esc_url(get_template_directory_uri()) . '/assets/img/';

/*
 * Course tabs. Each course has:
 * - 'title', 'duration', 'mode' (Physical, Virtual or both), 'image' and 'alt'
 * - 'text'       — an array of paragraphs
 * - 'highlights' — the closing bold lines, one per row
 * A tab with no courses shows a "coming soon" message.
 */
$course_tabs = array(
    array(
        'id'      => 'ict-courses',
        'label'   => 'ICT and Digital Transformation Courses',
        'courses' => array(
            array(
                'title'      => 'Certified Fiber Optic Technician (CFOT)',
                'duration'   => '5 days',
                'mode'       => 'Physical',
                'image'      => 'course-cfot.webp',
                'alt'        => 'Trainees splicing fiber optic cable around a table of tools',
                'text'       => array(
                    'Gain hands-on experience in fiber optic installation, cable splicing, testing, troubleshooting and maintenance for telecommunications infrastructure.',
                    'Who should attend: Engineers, technicians and telecom infrastructure teams.',
                    'Key skills: Fiber installation, splicing, testing, maintenance and fault diagnosis.',
                ),
                'highlights' => array(
                    'Award: CFOT certification / Certificate of Participation, subject to the applicable certification requirements.',
                ),
            ),
            array(
                'title'      => 'Fiber Optic Network Design',
                'duration'   => '4 days',
                'mode'       => 'Physical',
                'image'      => 'course-fiber-network-design.webp',
                'alt'        => 'A trainer at a flip chart beside a projected graph of fiber operating wavelengths',
                'text'       => array(
                    'Develop practical skills in designing and planning fiber optic networks, including Fiber-to-the-Home/Office (FTTx), network architecture, capacity planning and design interpretation.',
                    'Who should attend: Telecom planners, engineers and ICT infrastructure teams.',
                ),
                'highlights' => array(
                    'Key skills: Route design, design integration, termination techniques and network documentation.',
                ),
            ),
            array(
                'title'      => 'AI, Data Analytics & Business Intelligence',
                'duration'   => '5 days',
                'mode'       => 'Physical/Virtual',
                'image'      => 'course-ai-data-analytics.webp',
                'alt'        => 'A monitor showing an analytics dashboard with two colleagues talking behind it',
                'text'       => array(
                    'Learn to transform data into actionable insights using analytics, visualisation, predictive techniques and AI-assisted analysis.',
                    'Who should attend: Analysts, monitoring and evaluation teams, project managers and ICT professionals.',
                    'Key skills: Dashboard development, predictive analytics, AI-enabled analysis and report interpretation.',
                ),
                'highlights' => array(
                    'Tools: Power BI, Excel, Power Query, Python and AI analytics tools.',
                    'Award: Certificate of Participation.',
                ),
            ),
            array(
                'title'      => 'Data Protection & Privacy Compliance',
                'duration'   => '4 days',
                'mode'       => 'Physical/Virtual',
                'image'      => 'course-data-protection.webp',
                'alt'        => 'A person in a dark hoodie working on a laptop showing lines of code',
                'text'       => array(
                    'Build practical knowledge of responsible personal data handling and privacy compliance, helping organisations strengthen data governance and prepare for compliance obligations.',
                    'Who should attend: Data Protection Officers, legal teams, HR professionals, ICT teams and compliance personnel.',
                    'Key skills: Data mapping, Data Protection Impact Assessments (DPIAs), privacy governance and compliance readiness.',
                ),
                'highlights' => array(
                    'Resources: Privacy frameworks, DPIA templates and compliance tools.',
                    'Award: Certificate of Participation.',
                ),
            ),
        ),
    ),
    array(
        'id'      => 'engineering-courses',
        'label'   => 'Engineering and Emerging Technologies Courses',
        'courses' => array(), // Placeholder: content to follow.
    ),
);
?>

<?php get_template_part('template-parts/circuit-hero', null, array('title' => 'Our Courses')); ?>

<section class="mx-auto max-w-360 px-8 py-15 md:px-15 lg:pb-28">
    <?php /* Wired up in main.js ([data-solution-tabs]). The selected tab's red bar sits over the grey line. */ ?>
    <div class="grid max-w-292 grid-cols-2 items-start gap-x-4 border-t border-neutral-500 lg:gap-x-32"
        role="tablist" aria-label="Course categories" data-solution-tabs>
        <?php foreach ($course_tabs as $i => $tab) : ?>
            <button type="button" id="tab-<?php echo $tab['id']; ?>"
                class="-mt-0.5 cursor-pointer border-0 border-t-3 border-transparent bg-transparent px-0 pt-4
                text-left text-base font-bold text-neutral-500 hover:text-viscar-red
                aria-selected:border-viscar-red aria-selected:text-viscar-red md:text-xl"
                role="tab"
                aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                aria-controls="panel-<?php echo $tab['id']; ?>"
                <?php echo $i === 0 ? '' : 'tabindex="-1"'; ?>>
                <?php echo esc_html($tab['label']); ?>
            </button>
        <?php endforeach; ?>
    </div>

    <?php foreach ($course_tabs as $i => $tab) : ?>
        <div id="panel-<?php echo $tab['id']; ?>" class="max-w-277<?php echo $i === 0 ? '' : ' hidden'; ?>" role="tabpanel" aria-labelledby="tab-<?php echo $tab['id']; ?>">
            <?php if (empty($tab['courses'])) : ?>
                <p class="mt-10 mb-0 text-lg">Courses are coming soon.</p>
            <?php endif; ?>

            <?php foreach ($tab['courses'] as $course) : ?>
                <article class="border-b border-neutral-500 py-10 last:border-b-0">
                    <h4 class="leading-tight font-bold text-viscar-blue"><?php echo esc_html($course['title']); ?></h4>
                    <p class="mt-4 mb-0 flex items-center gap-4 leading-tight font-medium text-[#1a47c7]">
                        <?php echo esc_html($course['duration']); ?>
                        <span class="size-2 rounded-full bg-current" aria-hidden="true"></span>
                        <?php echo esc_html($course['mode']); ?>
                    </p>

                    <div class="mt-6 grid items-center gap-6 md:grid-cols-[328px_minmax(0,1fr)] md:gap-13">
                        <img class="aspect-4/3 w-full object-cover" src="<?php echo $theme_img . $course['image']; ?>" alt="<?php echo esc_attr($course['alt']); ?>" loading="lazy">

                        <div class="grid max-w-156 gap-4 leading-tight">
                            <?php foreach ($course['text'] as $paragraph) : ?>
                                <p class="m-0"><?php echo esc_html($paragraph); ?></p>
                            <?php endforeach; ?>
                            <p class="m-0 font-bold">
                                <?php foreach ($course['highlights'] as $line) : ?>
                                    <span class="block"><?php echo esc_html($line); ?></span>
                                <?php endforeach; ?>
                            </p>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</section>

<?php get_footer(); ?>