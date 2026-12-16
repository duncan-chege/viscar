<?php

/* Template Name: ICT & Digital Transformation Page */

get_header();

$theme_img = esc_url(get_template_directory_uri()) . '/assets/img/';
$home      = esc_url(home_url('/'));

// Brand blue used for the intro copy and the headings.
$heading_colour = 'text-viscar-blue';

// Strategic Track Record figures.
$stats = array(
    array('value' => '40,000+ km', 'label' => 'National Digital Backbone Infrastructure Supervised'),
    array('value' => '750+ km', 'label' => 'Turnkey Fiber Architecture Designed for Tier-1 Telecom Operators'),
    array('value' => '670+', 'label' => 'Public Institutions (MDAs, Schools, Hospitals) Surveyed & Modeled'),
    array('value' => '9+', 'label' => 'African Countries of Direct Project Delivery'),
    array('value' => 'ISO 9001:2015', 'label' => 'Certified Quality Management for Engineering & ICT Consultancy'),
);

/*
 * Solution tabs. Each tab has a photo (sticky beside the content from lg) and
 * a list of groups. A group can have:
 * - 'text'    — a paragraph, or an array of paragraphs
 * - 'items'   — numbered entries (title, optional 'duration' shown on its own line under the title, optional text; <strong> is allowed in the text)
 * - 'bullets' — a bulleted list; <strong> is allowed for a bold lead-in
 */
$solutions = array(
    array(
        'id'     => 'telecommunications',
        'label'  => 'Telecommunications Infrastructure &amp; Networks',
        'image'  => 'ict-telecommunications.webp',
        'alt'    => 'A hand on the wired controller of a training panel with indicator lights and a touch screen',
        'groups' => array(
            array(
                'title' => 'Solution Overview',
                'text'  => 'End-to-end engineering, GIS-based route architecture, broadband feasibility modeling, deployment supervision, and workforce certification for carrier wireless networks, national fiber backbones, and last-mile connectivity.',
            ),
            array(
                'title' => 'Training Programmes',
                'items' => array(
                    array(
                        'title'    => 'Certified Fiber Optic Technician (CFOT)',
                        'duration' => '5 days, Physical',
                        'text'     => 'Hands-on experience in fiber optic installation, cable splicing, OTDR testing, troubleshooting, and maintenance for telecommunications infrastructure.',
                    ),
                    array(
                        'title'    => 'Fiber Optic Network Design',
                        'duration' => '4 days, Physical',
                        'text'     => 'Practical skills in planning and designing fiber optic networks, including Fiber-to-the-Home/Office (FTTx), network architecture, capacity planning, termination techniques, and documentation.',
                    ),
                    array(
                        'title' => 'Wireless & Core Network Academies',
                        'text'  => 'Competency-based training across 4G/5G wireless technologies, RAN, VAS, and CORE network operations.',
                    ),
                ),
            ),
            array(
                'title' => 'Technical Support Services',
                'items' => array(
                    array(
                        'title' => 'Network Maintenance & Fault Resolution',
                        'text'  => 'Preventive and curative fiber link maintenance, OTDR fault localization, splicing remediation, and active/passive site servicing.',
                    ),
                    array(
                        'title' => 'Network Upgrades & Modernization',
                        'text'  => 'Metro/long-haul fiber link upgrades, FTTx last-mile expansions, utility Optical Ground Wire (OPGW) retrofits, and 4G/5G site hardware and backhaul upgrades.',
                    ),
                ),
            ),
            array(
                'title'   => 'Advisory & Audit',
                'bullets' => array(
                    '<strong>Broadband Feasibility & GIS Network Architecture:</strong> High-resolution spatial mapping of voice/data gaps, route engineering, right-of-way planning, capacity forecasting, and environmental impact evaluations.',
                    '<strong>Universal Service & Rural Connectivity Modeling:</strong> Maximum Allowable Subsidy (MAS) algorithmic modeling, Universal Service Fund (USF) strategy manuals, and Community-Centred Connectivity Initiatives (CCCIs) for unserved populations.',
                    '<strong>Utility Fiber Commercialization & PPP Advisory:</strong> Structuring open-access and revenue-sharing frameworks to monetize dark fiber/OPGW on high-voltage power transmission lines, alongside Quality and Cost Based Selection (QCBS) tender packaging.',
                    '<strong>Infrastructure & SLA Audits:</strong> Passive/active telecom infrastructure audits, civil works quality compliance (ITU/ISO standards), and SLA quality-of-service assessments.',
                ),
            ),
            array(
                'title'   => 'ICT Projects & Managed Services',
                'bullets' => array(
                    'Turnkey route engineering, right-of-way alignment, and supervision of national backbone expansions (40,000+ km supervised), metropolitan fiber rollouts (750+ km designed), and linear corridor telecommunications/security systems.',
                    'Deployment of embedded 24/7 Network/Service Operations Centre (NOC/SOC) engineers and Fixed Network Dispatch engineers supporting carrier-grade and utility fiber operations.',
                ),
            ),
        ),
    ),
    array(
        'id'     => 'data-centre-cloud',
        'label'  => 'Data Centre &amp; Cloud Infrastructure',
        'image'  => 'ict-data-centre.webp',
        'alt'    => 'A data centre aisle lined with server racks under blue light',
        'groups' => array(
            array(
                'title' => 'Solution Overview',
                'text'  => 'Mission-critical Data Centre Infrastructure Management (DCIM), Tier-III/IV operationalization consultancy, MDA cloud-onboarding readiness, and concurrent maintainability support for public and enterprise facilities.',
            ),
            array(
                'title' => 'Training Programmes',
                'items' => array(
                    array(
                        'title' => 'Data Centre Operations & Infrastructure Management',
                        'text'  => 'Practical training in Tier-III/IV redundancy principles, critical power conditioning (UPS/generators), precision cooling/thermal management, and facility uptime governance.',
                    ),
                    array(
                        'title' => 'Cloud Computing & Hybrid Infrastructure',
                        'text'  => 'Enterprise cloud architecture, virtualization, migration planning, and cloud operations upskilling.',
                    ),
                ),
            ),
            array(
                'title' => 'Technical Support Services',
                'items' => array(
                    array(
                        'title' => 'Preventive & Curative Facility Maintenance',
                        'text'  => 'Scheduled servicing and emergency fault isolation for data centre power conditioning systems, precision cooling units, environmental sensors, and structured cabling.',
                    ),
                    array(
                        'title' => 'Infrastructure & Cloud Upgrades',
                        'text'  => 'DCIM telemetry integration, Power Usage Effectiveness (PUE) optimization retrofits, disaster recovery (DR) site enhancements, and on-premise to hybrid-cloud workload migrations.',
                    ),
                ),
            ),
            array(
                'title'   => 'Advisory & Audit',
                'bullets' => array(
                    '<strong>Data Centre Operationalization Consultancy:</strong> End-to-end technical advisory across design, construction, testing, commissioning, commercial SLA pricing, and multi-phase operationalization of Tier-III/IV national and enterprise data centers.',
                    '<strong>Cloud Readiness & Backbone Audits:</strong> Evaluating network maturity, core redundancy, and bandwidth readiness of Ministries, Departments, and Agencies (MDAs) and enterprises for cloud and data centre onboarding.',
                    '<strong>Uptime & Efficiency Audits:</strong> Tier-III/IV concurrent maintainability audits and energy efficiency (PUE) assessments.',
                ),
            ),
            array(
                'title'   => 'ICT Projects & Managed Services',
                'bullets' => array(
                    'Turnkey Data Centre Infrastructure Management (DCIM) integrating IT automation with environmental, thermal, and power monitoring to guarantee <strong>99.999% facility uptime</strong>.',
                    'SLA-backed managed data centre and disaster recovery operations, supported by deployed certified facility operators and smart-technology specialists.',
                ),
            ),
        ),
    ),
    array(
        'id'     => 'cybersecurity',
        'label'  => 'Cybersecurity, Data Protection &amp; ICT Governance',
        'image'  => 'ict-cybersecurity.webp',
        'alt'    => 'A glowing digital shield with a fingerprint and padlocks above a desk',
        'groups' => array(
            array(
                'title' => 'Solution Overview',
                'text'  => 'Comprehensive information security governance, regulatory privacy compliance, and national/enterprise ICT policy and statutory alignment protecting digital assets, critical infrastructure, and personal data.',
            ),
            array(
                'title' => 'Training Programmes',
                'items' => array(
                    array(
                        'title'    => 'Data Protection & Privacy Compliance',
                        'duration' => '4 days, Physical/Virtual',
                        'text'     => 'Practical mastery of responsible personal data handling, data mapping, Data Protection Impact Assessments (DPIAs), and privacy governance frameworks for Data Protection Officers (DPOs), legal, HR, and ICT teams.',
                    ),
                    array(
                        'title' => 'PECB ISO & Cybersecurity Certifications',
                        'text'  => 'Authorised international certification and technical training in <strong>ISO/IEC 27001</strong> (Information Security), <strong>ISO 31000</strong> (Risk Management), and enterprise cybersecurity defence.',
                    ),
                ),
            ),
            array(
                'title' => 'Technical Support Services',
                'items' => array(
                    array(
                        'title' => 'Security Monitoring & Remediation',
                        'text'  => 'Technical remediation of identified vulnerabilities, access-control hardening, security patch governance, and incident response support.',
                    ),
                    array(
                        'title' => 'Privacy & Compliance System Updates',
                        'text'  => 'Ongoing updates to data-processing inventories, consent workflows, and technical safeguards as organizational systems evolve.',
                    ),
                ),
            ),
            array(
                'title'   => 'Advisory & Audit',
                'bullets' => array(
                    '<strong>Cybersecurity & Privacy Audits:</strong> Vulnerability assessments, penetration testing coordination, enterprise cybersecurity posture audits, DPIA execution, and ISO 27001 / ISO 31000 implementation consultancy.',
                    '<strong>National ICT Governance & Legislative Alignment:</strong> Statutory and regulatory reform reviews aligning national ICT acts, sector statutes, cybersecurity frameworks, and technical standards with emerging digital economy imperatives.',
                ),
            ),
            array(
                'title'   => 'ICT Projects & Managed Services',
                'bullets' => array(
                    'Turnkey implementation of Information Security Management Systems (ISMS), enterprise data-governance architectures, sector-wide regulatory compliance frameworks, and ongoing compliance monitoring support.',
                ),
            ),
        ),
    ),
    array(
        'id'     => 'ai-big-data',
        'label'  => 'AI, Big Data Analytics &amp; Emerging Technologies',
        'image'  => 'ict-ai-analytics.webp',
        'alt'    => 'A laptop showing code beside a glowing illustration of an AI brain',
        'groups' => array(
            array(
                'title' => 'Solution Overview',
                'text'  => 'Practical adoption of Artificial Intelligence, predictive analytics, smart-city ecosystems, and Industry 4.0 digital technologies to drive smarter operational, policy, and business decisions.',
            ),
            array(
                'title' => 'Training Programmes',
                'items' => array(
                    array(
                        'title'    => 'AI, Data Analytics & Business Intelligence',
                        'duration' => '5 days, Physical/Virtual',
                        'text'     => 'Hands-on training in transforming raw operational data into executive insights using <strong>Power BI, Excel, Power Query, Python, and AI analytics tools</strong>—covering dashboard development, predictive analytics, and AI-enabled reporting.',
                    ),
                    array(
                        'title' => 'Emerging Technologies Academies',
                        'text'  => 'Practical upskilling across Artificial Intelligence/Machine Learning (AI/ML), Big Data, Internet of Things (IoT), and 5G digital ecosystems.',
                    ),
                ),
            ),
            array(
                'title' => 'Technical Support Services',
                'items' => array(
                    array(
                        'title' => 'Analytics & Telemetry Support',
                        'text'  => 'Ongoing maintenance, tuning, and troubleshooting of automated BI data pipelines, predictive maintenance models, and IoT edge data feeds.',
                    ),
                    array(
                        'title' => 'Platform & Dashboard Upgrades',
                        'text'  => 'Modernization of legacy reporting systems into automated, AI-assisted executive dashboards and cloud analytics workspaces.',
                    ),
                ),
            ),
            array(
                'title'   => 'Advisory & Audit',
                'bullets' => array(
                    'Emerging technology gap studies, digital maturity audits, data governance readiness assessments, AI policy advisory, and AI/analytics use-case prioritization following Viscar’s 3-phase consultancy framework.',
                ),
            ),
            array(
                'title'   => 'ICT Projects & Managed Services',
                'bullets' => array(
                    'Design and deployment of custom enterprise Business Intelligence (BI) platforms, AI-powered predictive maintenance and remote asset/drilling monitoring systems, IoT gateways, and smart-city central command integrations.',
                ),
            ),
        ),
    ),
    array(
        'id'     => 'ict-projects',
        'label'  => 'ICT Projects &amp; Managed Services',
        'image'  => 'ict-managed-services.webp',
        'alt'    => 'Two Viscar engineers in high-visibility vests looking at a laptop beside a training rig',
        'groups' => array(
            array(
                'title' => 'Solution Overview',
                'text'  => 'SLA-driven managed ICT operations, multi-country donor and enterprise system integration, and embedded technical teams that keep networks, data centres, and enterprise digital ecosystems running at peak performance.',
            ),
            array(
                'title' => 'Training Programmes',
                'items' => array(
                    array(
                        'title' => 'IT Service Management & NOC/SOC Readiness',
                        'text'  => 'Structured onboarding, Standard Operating Procedures (SOPs), SLA escalation management, and hands-on operational readiness training for technical support engineers, dispatchers, and ICT supervisors.',
                    ),
                ),
            ),
            array(
                'title' => 'Technical Support Services',
                'items' => array(
                    array(
                        'title' => 'L1–L3 Technical & Field Support',
                        'text'  => 'End-to-end fault handling, customer escalation resolution, remote diagnostics, and field technician coordination.',
                    ),
                    array(
                        'title' => 'Enterprise System Upgrades',
                        'text'  => 'Structured rollout of network, server, unified communications, and enterprise software upgrades with minimal operational disruption.',
                    ),
                ),
            ),
            array(
                'title'   => 'Advisory & Audit',
                'bullets' => array(
                    'ICT service desk optimization, SLA framework design, technical workforce competency gap profiling, and managed-services transition planning.',
                ),
            ),
            array(
                'title'   => 'ICT Projects & Managed Services',
                'bullets' => array(
                    'Turnkey ICT system integration and supervision projects (feasibility, design, supply, installation, testing, and commissioning) for public agencies, utilities, and Tier-1 operators.',
                    'Outsourced SLA-backed ICT teams—including NOC/SOC Engineers, Fixed Network Dispatch Engineers, Data Centre Operators, and ICT Support Specialists—deployed seamlessly into client operations.',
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
        <p class="m-0"><strong>Mandate:</strong> To empower enterprises, utilities, telecom operators, governments, and multilateral institutions across Africa to harness resilient ICT and emerging digital technologies—spanning carrier-grade telecommunications infrastructure, Tier-III/IV data centres, cybersecurity, national ICT policy, and enterprise AI—as a catalyst for inclusive, secure, and sustainable digital transformation.</p>
        <p class="mt-11 mb-0"><strong>Value proposition</strong>: Clients work with a single, ISO 9001:2015-certified technical and advisory partner that bridges physical digital infrastructure (40,000+ km of supervised national fiber backbone, wireless networks, and mission-critical data centres) with enterprise digital intelligence and regulatory governance—delivering accredited training, technical support, feasibility and policy advisory, turnkey deployment, and 24/7 managed operations under one accountable roof.</p>
    </div>
    <img class="aspect-618/406 w-full object-cover" src="<?php echo $theme_img; ?>ict-intro.jpg" alt="Trainees testing electrical control panels with a multimeter" loading="lazy">
</section>

<section class="px-8 pt-4 pb-10 lg:pt-8">
    <div class="mx-auto max-w-7xl">
        <h2 class="text-center font-extrabold <?php echo $heading_colour; ?>">Strategic Track Record</h2>
        <ul class="mt-10 grid list-none gap-10 text-center text-viscar-red sm:grid-cols-2 lg:mt-14 lg:grid-cols-4">
            <?php foreach ($stats as $stat) : ?>
                <li>
                    <strong class="block text-4xl leading-tight font-extrabold text-viscar-red"><?php echo esc_html($stat['value']); ?></strong>
                    <span class="mx-auto mt-1 block max-w-72 text-lg leading-[1.1] font-medium"><?php echo esc_html($stat['label']); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="px-8 pt-10 pb-20 lg:pt-24 lg:pb-28">
    <div class="mx-auto max-w-7xl">
        <h2 class="text-center font-extrabold <?php echo $heading_colour; ?>">Our Solutions</h2>

        <?php /* Tab strip: scrolls sideways on small screens, spreads across the row from lg. Wired up in main.js ([data-solution-tabs]). */ ?>
        <div class="mt-8 flex lg:gap-8 gap-2 overflow-x-auto lg:mt-12 lg:justify-between" role="tablist" aria-label="Our solutions" data-solution-tabs>
            <?php foreach ($solutions as $i => $solution) : ?>
                <button type="button" id="tab-<?php echo $solution['id']; ?>" class="max-w-60 flex-none lg:flex-1 cursor-pointer border-0 border-b-2 border-transparent bg-transparent px-1 pb-3 font-sans text-base leading-tight font-medium text-[#1a47c7] transition-colors duration-300 hover:text-viscar-blue aria-selected:border-[#1a47c7] aria-selected:font-bold" role="tab" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" aria-controls="panel-<?php echo $solution['id']; ?>" <?php echo $i === 0 ? '' : 'tabindex="-1"'; ?>><?php echo $solution['label']; ?></button>
            <?php endforeach; ?>
        </div>

        <?php foreach ($solutions as $i => $solution) : ?>
            <?php /* Panels are shown/hidden with the `hidden` class (main.js); the grid sits on an inner div so its display can't override that. */ ?>
            <div id="panel-<?php echo $solution['id']; ?>" class="mt-10 lg:mt-14<?php echo $i === 0 ? '' : ' hidden'; ?>" role="tabpanel" aria-labelledby="tab-<?php echo $solution['id']; ?>">
                <div class="grid items-start gap-10 lg:grid-cols-[450px_minmax(0,1fr)]">
                    <?php /* The photo stays in view while the content scrolls past (lg only). */ ?>
                    <img class="aspect-824/1000 w-full max-w-112.5 justify-self-center rounded-2xl object-cover lg:sticky lg:top-8" src="<?php echo $theme_img . $solution['image']; ?>" alt="<?php echo esc_attr($solution['alt']); ?>" loading="lazy">

                    <div class="max-w-170 text-body">
                        <?php foreach ($solution['groups'] as $g => $group) : ?>
                            <h4 class="text-center font-bold leading-tight <?php echo ($g ? 'mt-10 ' : '') . $heading_colour; ?>"><?php echo esc_html($group['title']); ?></h4>

                            <?php if (!empty($group['text'])) :
                                foreach ((array) $group['text'] as $p => $paragraph) : ?>
                                    <p class="<?php echo $p ? 'mt-4' : 'mt-5'; ?> mb-0"><?php echo esc_html($paragraph); ?></p>
                            <?php endforeach;
                            endif; ?>

                            <?php if (!empty($group['items'])) : ?>
                                <ol class="mt-6 list-none space-y-6 p-0">
                                    <?php foreach ($group['items'] as $n => $item) : ?>
                                        <li>
                                            <h5 class="font-bold leading-tight text-[#1a47c7]"><?php echo ($n + 1) . '. ' . esc_html($item['title']); ?><?php if (!empty($item['duration'])) : ?><span class="block">(<?php echo esc_html($item['duration']); ?>)</span><?php endif; ?></h5>
                                            <?php if (!empty($item['text'])) : ?>
                                                <p class="mt-2 mb-0"><?php echo wp_kses($item['text'], array('strong' => array())); ?></p>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            <?php endif; ?>

                            <?php if (!empty($group['bullets'])) : ?>
                                <ul class="mt-5 list-disc space-y-1 pl-5">
                                    <?php foreach ($group['bullets'] as $bullet) : ?>
                                        <li><?php echo wp_kses($bullet, array('strong' => array())); ?></li>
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
