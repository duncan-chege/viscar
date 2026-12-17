<?php

get_header();

$theme_img = esc_url(get_template_directory_uri()) . '/assets/img/';

/*
 * Course tabs. Each course has:
 * - 'title', 'duration', 'mode' (Physical, Virtual, Hybrid or a mix), 'image' and 'alt'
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
        'courses' => array(
            array(
                'title'      => 'Programmable Logic Controllers (PLC) Training',
                'duration'   => '5 days',
                'mode'       => 'Physical',
                'image'      => 'course-plc-scada.webp',
                'alt'        => 'A hand on a PLC wired into a training panel with indicator lights and a touch screen',
                'text'       => array(
                    'Gain hands-on mastery in industrial control automation, from foundational relay logic and hardware wiring to PLC programming, interfacing, and systematic fault diagnosis using industrial training kits.',
                    'Who should attend: Automation technicians, control engineers, industrial electricians and plant maintenance staff.',
                ),
                'highlights' => array(
                    'Key skills: Hardware wiring and architecture, Ladder Logic and Function Block Diagram (FBD) programming, analog/digital I/O interfacing, timer/counter sequencing and live fault troubleshooting.',
                ),
            ),
            array(
                'title'      => 'Supervisory Control and Data Acquisition (SCADA) Training',
                'duration'   => '5 days',
                'mode'       => 'Physical/Virtual',
                'image'      => 'course-plc-scada.webp',
                'alt'        => 'A touch screen showing a process diagram on an industrial control training panel',
                'text'       => array(
                    'Develop practical skills in designing, configuring, and integrating SCADA systems with field-level PLCs for real-time industrial process monitoring, alarm management, and data logging.',
                    'Who should attend: Control and instrumentation engineers, process engineers, industrial electricians and automation specialists.',
                ),
                'highlights' => array(
                    'Key skills: HMI/SCADA screen creation, tag database configuration, PLC-to-SCADA communication protocols, alarm and trend management and system fault diagnostics.',
                ),
            ),
            array(
                'title'      => 'Variable Frequency Drives (VFD) Training',
                'duration'   => '5 days',
                'mode'       => 'Physical',
                'image'      => 'course-vfd.webp',
                'alt'        => 'An electric motor wired to contactors and a variable frequency drive on a workbench',
                'text'       => array(
                    'Master the installation, parameter configuration, speed and torque control, and maintenance of AC motor drive systems to optimize industrial motor performance and energy efficiency.',
                    'Who should attend: Electrical engineers, automation engineers, maintenance technicians and plant operators.',
                ),
                'highlights' => array(
                    'Key skills: VFD sizing and wiring, motor parameter commissioning, V/f and vector control modes, PLC-VFD interfacing and drive fault diagnostics.',
                ),
            ),
            array(
                'title'      => 'Electrical Systems Design (ESD) Training',
                'duration'   => '4 weeks',
                'mode'       => 'Virtual/Hybrid',
                'image'      => 'course-electrical-systems-design.webp',
                'alt'        => 'Trainees watching a component being fitted inside an electrical panel',
                'text'       => array(
                    'Build practical competency in designing compliant, safe, and efficient commercial and industrial electrical installations, from load profiling and single-line diagrams to cable sizing and protection coordination.',
                    'Who should attend: Electrical engineers, MEP consultants, project engineers and electrical technologists.',
                ),
                'highlights' => array(
                    'Key skills: Load calculations, single-line diagram (SLD) drafting, cable and switchgear sizing, short-circuit and voltage-drop analysis, earthing/lightning protection and statutory compliance.',
                ),
            ),
            array(
                'title'      => 'Hydraulics & Electro-Hydraulics Control Training',
                'duration'   => '5 days',
                'mode'       => 'Physical/Virtual',
                'image'      => 'course-hydraulics.webp',
                'alt'        => 'Two people smiling as they connect hoses on a hydraulics training rig',
                'text'       => array(
                    'Master industrial fluid power systems from fundamental hydraulic principles and circuit diagram reading to automated electro-hydraulic control, assembly, and fault troubleshooting.',
                    'Who should attend: Mechanical engineers, heavy machinery technicians, maintenance staff, plant operators and automation professionals.',
                ),
                'highlights' => array(
                    'Key skills: Circuit schematic interpretation, installation and repair of pumps, directional/proportional valves, cylinders and accumulators, Festo FluidSIM simulation and electro-hydraulic control design.',
                ),
            ),
            array(
                'title'      => 'Pneumatics & Electro-Pneumatics Control Training',
                'duration'   => '5 days',
                'mode'       => 'Physical',
                'image'      => 'course-pneumatics.webp',
                'alt'        => 'A trainer in an orange vest showing pneumatic components to a group of trainees',
                'text'       => array(
                    'Gain hands-on expertise in compressed-air preparation, pneumatic actuation, sequential valve logic, and PLC-integrated electro-pneumatic control systems for modern automated production lines.',
                    'Who should attend: Automation engineers, plant maintenance technicians, manufacturing engineers and machine operators.',
                ),
                'highlights' => array(
                    'Key skills: Compressed-air treatment and distribution, pneumatic circuit design and Festo FluidSIM simulation, solenoid valve and sensor integration, electro-pneumatic sequencing and fault troubleshooting.',
                ),
            ),
            array(
                'title'      => 'Engineering Graduate Development Program (EGDP)',
                'duration'   => '13 weeks',
                'mode'       => 'Hybrid',
                'image'      => 'course-egdp.webp',
                'alt'        => 'Three trainees wiring an automation training panel together',
                'text'       => array(
                    'Viscar’s flagship career-launching program bridging the gap between academic engineering education and industry practice through intensive hands-on technical labs, industrial software mastery, and real-world engineering projects.',
                    'Who should attend: Recent engineering graduates and entry-level technical professionals across electrical, mechanical, mechatronics, instrumentation and ICT disciplines.',
                ),
                'highlights' => array(
                    'Key skills: Hands-on PLC and SCADA programming, hydraulics and pneumatics simulation and assembly, electrical and electronics troubleshooting, engineering design and workplace readiness.',
                ),
            ),
        ),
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