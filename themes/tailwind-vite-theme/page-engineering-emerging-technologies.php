<?php

/* Template Name: Engineering & Emerging Technologies Page */

get_header();

$theme_img = esc_url(get_template_directory_uri()) . '/assets/img/';
$home      = esc_url(home_url('/'));

// Brand blue used for the intro copy and the group headings.
$heading_colour = 'text-viscar-blue';

/*
 * Solution tabs. Each tab has a photo (sticky beside the content from lg) and
 * a list of groups. A group can have:
 * - 'text'    — a paragraph, or an array of paragraphs
 * - 'items'   — numbered entries (title, optional 'duration' shown on its own line under the title, optional text, optional 'link' for a "View Training" button)
 * - 'bullets' — a bulleted list */
$courses = $home . 'courses/';

$solutions = array(
    array(
        'id'     => 'industrial-automation',
        'label'  => 'Industrial Automation &amp; Emerging Technologies',
        'image'  => 'engineering-emerging-solutions.webp',
        'alt'    => 'A Viscar trainer demonstrating an automation training panel to a group of engineers',
        'groups' => array(
            array(
                'title' => 'Solution Overview',
                'text'  => 'End-to-end design, programming, integration, and lifecycle maintenance of industrial control, instrumentation, and Industry 4.0 systems that modernize manufacturing, energy, and pipeline operations.',
            ),
            array(
                'title' => 'Training Programmes',
                'items' => array(
                    array(
                        'title' => 'Programmable Logic Controllers (PLC)',
                        'text'  => 'Fundamentals to Advanced Level — Siemens S7-1500/1200 & TIA Portal, Ladder Logic, I/O Wiring & Fault Diagnostics',
                        'link'  => $courses,
                    ),
                    array(
                        'title' => 'Supervisory Control And Data Acquisition (SCADA)',
                        'text'  => 'System Architecture, HMI Graphic Interface Design, Alarm Management & Driver/Tag Configuration',
                        'link'  => $courses,
                    ),
                    array(
                        'title' => 'Variable Frequency Drives (VFDs)',
                        'text'  => 'Motor Drive Systems, Parameterization, Speed/Torque Control & PLC Integration',
                        'link'  => $courses,
                    ),
                    array(
                        'title' => 'Industry 4.0',
                        'text'  => 'IoT, AI, Robotics, Industrial Networking, Distributed Control Systems (DCS), Industrial IoT (IIoT), robotics, AI-driven predictive maintenance (PdM), and VR/AR technical simulation',
                    ),
                    array(
                        'title' => 'General Automation',
                        'text'  => 'Introduction to Automation & Control Systems, Sensors, Actuators & Instrumentation',
                    ),
                ),
            ),
            array(
                'title' => 'Technical Support Services (Repairs & Maintenance & Equipment Upgrade)',
                'items' => array(
                    array(
                        'title' => 'Repairs & Preventive Maintenance',
                        'text' => 'Field diagnostics, PLC/SCADA troubleshooting, loop calibration, and scheduled preventive/curative maintenance of control panels and process instruments',
                    ),
                    array(
                        'title' => 'Equipment & System Upgrades:',
                        'text'  => 'Legacy PLC/HMI migration, VFD and servo drive retrofits, control panel re-termination, and firmware/industrial network modernization',
                    ),
                ),
            ),
            array(
                'title'   => 'Advisory & Audit',
                'bullets' => array(
                    'Automation maturity assessments, control system architecture reviews, obsolescence audits, and Industry 4.0 / IIoT readiness roadmaps',
                    'Functional safety evaluations including HAZOP, Safety Integrity Level (SIL / IEC 61508 & 61511), LOPA, and ATEX/IECEx hazardous area classification',
                ),
            ),
            array(
                'title'   => 'Engineering Projects',
                'bullets' => array(
                    'Design, supply, installation, loop checking, testing, and commissioning of turnkey PLC/SCADA/DCS control systems, VFDs, industrial networking, fiscal custody transfer metering, pipeline leak/line-break detection, and drilling rig instrumentation systems',
                    'Design, assembly, and commissioning of custom didactic automation laboratories and process simulation rigs for universities, TVETs, and corporate technical academies',
                ),
            ),
        ),
    ),
    array(
        'id'     => 'electrical-power',
        'label'  => 'Electrical &amp; Power Systems',
        'image'  => 'engineering-emerging-electrical.webp',
        'alt'    => 'High-voltage insulators and line traps at an electrical substation',
        'groups' => array(
            array(
                'title' => 'Solution Overview',
                'text'  => 'Licensed High-Voltage (HV) and Low-Voltage (LV) electrical engineering works (<strong>EPRA Class A1</strong> & <strong>NCA 1</strong>) ensuring safe energization, captive power reliability, and power quality optimization.',
            ),
            array(
                'title' => 'Training Programmes',
                'items' => array(
                    array(
                        'title' => 'Electrical & Power Systems Operations and Maintenance',
                        'text'  => 'Competency-based practical courses in HV/LV switchgear operation, protection relays, transformer maintenance, motor control centres (MCCs), and industrial electronics troubleshooting',
                    ),
                    array(
                        'title' => 'Electrical Safety & Lockout/Tagout (LOTO)',
                        'text'  => 'Statutory safe-isolation, arc-flash awareness, and high-voltage switching governance',
                    ),
                    array(
                        'title' => 'Electrical Systems Design (ESD)',
                        'text'  => '40-hour hybrid course (AutoCAD Electrical & EPLAN) covering schematic design, load calculation, BOM generation, MCC/PFC panel design, earthing, and standards compliance (IEC, BS, KEBS, EPRA).',
                        'link'  => $courses,
                    ),
                ),
            ),
            array(
                'title' => 'Technical Support Services (Repairs & Maintenance & Equipment Upgrade)',
                'items' => array(
                    array(
                        'title' => 'Repairs & Preventive Maintenance',
                        'text'  => 'Substation testing, switchgear servicing, circuit breaker replacement, thermal imaging/condition assessment of busbars, and uninterruptible power supply (UPS) servicing',
                    ),
                    array(
                        'title' => 'Equipment & Infrastructure Upgrades',
                        'text'  => 'Main LV distribution board upgrades, outgoing-circuit rewiring and dressing, cable termination correction, surge protection retrofits, and working-clearance remediation',
                    ),
                ),
            ),
            array(
                'title' => 'Advisory & Audit',
                'text'  => 'Electrical infrastructure documentation, power quality and harmonic analysis, load-flow/short-circuit studies, statutory electrical safety audits, and captive power redundancy assessments',
            ),
            array(
                'title' => 'Engineering Projects',
                'text'  => 'Turnkey design, supply, installation, testing, and commissioning of HV/LV power distribution networks, substations, Power Factor Correction (PFC) banks to cut kVA peak demand charges, and centralized UPS backup systems for critical control panels',
            ),
        ),
    ),
    array(
        'id'     => 'process-energy',
        'label'  => 'Process, Energy &amp; Reliability Optimisation',
        'image'  => 'engineering-emerging-process.webp',
        'alt'    => 'A team reviewing performance charts and reports around a table',
        'groups' => array(
            array(
                'title' => 'Solution Overview',
                'text'  => 'Data-driven operational excellence, energy efficiency, and asset integrity programs engineered to eliminate unplanned downtime, cut energy costs, and uphold international engineering standards.',
            ),
            array(
                'title' => 'Training Programmes',
                'items' => array(
                    array(
                        'title' => 'Reliability & Maintenance Engineering',
                        'text'  => 'Practical courses in Condition-Based Monitoring (CBM), Reliability-Centred Maintenance (RCM), root-cause failure analysis (RCFA), and Air Conditioning & Refrigeration systems',
                    ),
                    array(
                        'title' => 'Operational Excellence & Energy Management',
                        'text'  => 'World Class Manufacturing (WCM), Lean manufacturing principles, and ISO 50001 energy management implementation',
                    ),
                ),
            ),
            array(
                'title' => 'Technical Support Services (Repairs & Maintenance & Equipment Upgrade)',
                'items' => array(
                    array(
                        'title' => 'Repairs & Preventive Maintenance',
                        'text'  => 'Predictive and condition-based maintenance support, vibration/thermal monitoring, valve and actuator overhauls, and turnaround maintenance execution',
                    ),
                    array(
                        'title' => 'Equipment & Process Upgrades',
                        'text'  => 'Energy-efficiency retrofits, power and energy sub-metering integration, and process control loop tuning',
                    ),
                ),
            ),
            array(
                'title' => 'Advisory & Audit',
                'text'  => array(
                    'Investment-grade energy audits, plant efficiency diagnostics, WCM/Lean process improvement audits, and maintenance strategy optimization',
                    'Asset integrity and compliance audits covering Non-Destructive Testing (NDT), Process Safety Management (PSM), and API 650/653/570 & ASME B31.3 standards',
                ),
            ),
            array(
                'title' => 'Engineering Projects',
                'text'  => 'Implementation of integrated power and energy monitoring platforms, industrial energy-saving retrofits, and reliability/condition-monitoring sensorization projects across manufacturing, utility, and oil & gas facilities',
            ),
        ),
    ),
    array(
        'id'     => 'fluid-power',
        'label'  => 'Fluid Power',
        'image'  => 'engineering-emerging-fluid-power.webp',
        'alt'    => 'Temperature gauges, valves and a circulation pump on a pipework manifold',
        'groups' => array(
            array(
                'title' => 'Solution Overview',
                'text'  => 'Specialized industrial hydraulics, electro-hydraulics, pneumatics, and electro-pneumatics engineering solutions supporting heavy manufacturing, marine/port handling, energy, and mobile machinery.',
            ),
            array(
                'title' => 'Training Programmes',
                'items' => array(
                    array(
                        'title'    => 'Hydraulics and Electro-Hydraulics Training',
                        'duration' => '4 weeks / 40 hours, Hybrid',
                        'text'     => 'Comprehensive training on pumps, directional/proportional valves, cylinders, accumulators, circuit schematic interpretation, and electro-hydraulic control design using Festo FluidSIM software and electro-hydraulic training rigs.',
                        'link'     => $courses,
                    ),
                    array(
                        'title' => 'Pneumatics and Electro-Pneumatics Training',
                        'text'  => 'Practical mastery of compressed-air preparation, pneumatic actuators, valve manifolds, electro-pneumatic sequencing, and PLC-integrated pneumatic circuits using didactic simulation benches',
                        'link'  => $courses,
                    ),
                ),
            ),
            array(
                'title' => 'Technical Support Services (Repairs & Maintenance & Equipment Upgrade)',
                'items' => array(
                    array(
                        'title' => 'Repairs & Preventive Maintenance',
                        'text'  => 'Fault diagnosis, hydraulic pump/valve/cylinder repair and replacement, pressure/flow testing, hose and seal management, and contamination control',
                    ),
                    array(
                        'title' => 'Equipment & System Upgrades',
                        'text'  => 'Conversion of manual hydraulic/pneumatic circuits to automated electro-hydraulic/electro-pneumatic control, power-pack refurbishment, and proportional control upgrades',
                    ),
                ),
            ),
            array(
                'title' => 'Advisory & Audit',
                'text'  => 'Hydraulic and pneumatic circuit audits, compressed-air leak and efficiency assessments, failure diagnostics, and spare-parts criticality profiling',
            ),
            array(
                'title' => 'Engineering Projects',
                'text'  => 'Design, assembly, installation, flushing, testing, and commissioning of industrial hydraulic power units (HPUs), pneumatic actuation systems, electro-hydraulic control skids, and custom fluid-power didactic training benches for TVETs and universities',
            ),
        ),
    ),
    array(
        'id'      => 'leap',
        'label'   => 'LEAP',
        'heading' => 'Leadership in Engineering Advancement Programme',
        'image'   => 'engineering-emerging-leap.webp',
        'alt'     => 'Trainees gathered around a workbench as one tests a circuit with a multimeter',
        'groups'  => array(
            array(
                'title' => 'Solution Overview',
                'text'  => 'Viscar’s structured capability-building and engineering leadership solution equipping technical supervisors, senior engineers, and engineering executives to bridge technical mastery with commercial acumen, project execution, and organizational leadership.',
            ),
            array(
                'title' => 'Training Programmes',
                'items' => array(
                    array(
                        'title' => 'Tiered Leadership Tracks',
                        'text'  => 'Executive Engineering Leadership Program, Engineering Leadership & Management Accelerator Program, Senior Engineer Leadership Program, and Women in Engineering Leadership / Masterclass',
                    ),
                    array(
                        'title' => 'Commercial & Supervisory Tracks:',
                        'text'  => 'Business Consulting Engineer, Competent Business Engineer, Competent Technical Supervisor, and Optimal Technician Empowerment—blending online/in-person workshops with structured mentorship from seasoned industry leaders.',
                    ),
                ),
            ),
        ),
    ),
);
?>

<?php get_template_part('template-parts/breadcrumb-bar'); ?>

<?php get_template_part('template-parts/circuit-hero'); ?>

<section class="mx-auto grid max-w-360 items-center gap-10 px-8 py-15 lg:grid-cols-[minmax(0,1fr)_618px] lg:pt-12">
    <div class="max-w-162 text-lg font-medium leading-[1.05] <?php echo $heading_colour; ?>">
        <p class="m-0"><strong>Mandate:</strong> To drive industrial competitiveness by designing, integrating, installing and optimizing engineering systems, from field-level automation to full engineering projects—while building industry capability through hands-on training and skills development using established and emerging technologies.</p>
        <p class="mt-11 mb-0"><strong>Value proposition</strong>: Clients work with a single, statutory-accredited engineering partner from diagnostic assessment and system design through installation, pre-commissioning loop checks, energisation, training, and ongoing lifecycle maintenance—eliminating multi-vendor integration risk, accelerating workforce readiness, and maximising plant uptime.</p>
    </div>
    <img class="aspect-618/406 w-full object-cover" src="<?php echo $theme_img; ?>engineering-emerging-intro.jpg" alt="An engineer connecting hydraulic hoses on a fluid power training rig" loading="lazy">
</section>

<section class="px-8 pt-10 pb-20 lg:pt-24 lg:pb-28">
    <div class="mx-auto max-w-7xl">
        <h2 class="text-center font-extrabold <?php echo $heading_colour; ?>">Our Solutions</h2>

        <?php /* Tab strip: scrolls sideways on small screens, spreads across the row from lg. Wired up in main.js ([data-solution-tabs]). */ ?>
        <div class="mt-8 flex lg:gap-8 gap-0 overflow-x-auto lg:mt-12 lg:justify-between" role="tablist" aria-label="Our solutions" data-solution-tabs>
            <?php foreach ($solutions as $i => $solution) : ?>
                <button type="button" id="tab-<?php echo $solution['id']; ?>" class="max-w-60 flex-none cursor-pointer border-0 border-b-2 border-transparent bg-transparent px-1 pb-3 font-sans text-base leading-tight font-medium text-[#1a47c7] transition-colors duration-300 hover:text-viscar-blue aria-selected:border-[#1a47c7]" role="tab" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-controls="panel-<?php echo $solution['id']; ?>" <?php echo $i === 0 ? '' : 'tabindex="-1"'; ?>><?php echo $solution['label']; ?></button>
            <?php endforeach; ?>
        </div>

        <?php foreach ($solutions as $i => $solution) : ?>
            <?php /* Panels are shown/hidden with the `hidden` class (main.js); the grid sits on an inner div so its display can't override that. */ ?>
            <div id="panel-<?php echo $solution['id']; ?>" class="mt-10 lg:mt-14<?php echo $i === 0 ? '' : ' hidden'; ?>" role="tabpanel" aria-labelledby="tab-<?php echo $solution['id']; ?>">
                <div class="grid items-start gap-10 lg:grid-cols-[450px_minmax(0,1fr)]">
                    <?php /* The photo stays in view while the content scrolls past (lg only). */ ?>
                    <img class="aspect-824/1000 w-full max-w-112.5 justify-self-center rounded-2xl object-cover lg:sticky lg:top-8" src="<?php echo $theme_img . $solution['image']; ?>" alt="<?php echo esc_attr($solution['alt']); ?>" loading="lazy">

                    <div class="max-w-170 text-body">
                        <?php if (!empty($solution['heading'])) : ?>
                            <h3 class="mb-8 text-center text-[1.4rem] font-bold leading-tight <?php echo $heading_colour; ?>"><?php echo esc_html($solution['heading']); ?></h3>
                        <?php endif; ?>
                        <?php foreach ($solution['groups'] as $g => $group) : ?>
                            <h4 class="text-center font-bold leading-tight <?php echo ($g ? 'mt-10 ' : '') . $heading_colour; ?>"><?php echo esc_html($group['title']); ?></h4>

                            <?php if (!empty($group['text'])) :
                                foreach ((array) $group['text'] as $p => $paragraph) : ?>
                                    <p class="<?php echo $p ? 'mt-4' : 'mt-5'; ?> mb-0"><?php echo wp_kses($paragraph, array('strong' => array())); ?></p>
                            <?php endforeach;
                            endif; ?>

                            <?php if (!empty($group['items'])) : ?>
                                <ol class="mt-6 list-none space-y-6 p-0">
                                    <?php foreach ($group['items'] as $n => $item) : ?>
                                        <li>
                                            <h5 class="font-bold leading-tight text-[#1a47c7]"><?php echo ($n + 1) . '. ' . esc_html($item['title']); ?><?php if (!empty($item['duration'])) : ?><span class="block">(<?php echo esc_html($item['duration']); ?>)</span><?php endif; ?></h5>
                                            <?php if (!empty($item['text'])) : ?>
                                                <p class="mt-2 mb-0"><?php echo esc_html($item['text']); ?></p>
                                            <?php endif; ?>
                                            <?php if (!empty($item['link'])) : ?>
                                                <a class="btn btn-outline btn-sm mt-4 [--btn-border-width:1px] [--btn-padding:0.2rem_0.75rem] [--btn-radius:20px]" href="<?php echo esc_url($item['link']); ?>">View Training</a>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            <?php endif; ?>

                            <?php if (!empty($group['bullets'])) : ?>
                                <ul class="mt-5 list-disc space-y-1 pl-5">
                                    <?php foreach ($group['bullets'] as $bullet) : ?>
                                        <li><?php echo esc_html($bullet); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <a class="btn btn-center mt-16 lg:mt-24" href="<?php echo $home; ?>contacts/">Request a Consultation</a>
    </div>
</section>

<?php get_footer(); ?>