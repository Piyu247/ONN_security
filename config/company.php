<?php
declare(strict_types=1);

/**
 * Company Facts & Group Figures Configuration
 * Source: src/data/companyFacts.js
 */

return [
    'company' => [
        'name' => "ONN Security & Intelligence Solutions Pvt. Ltd.",
        'shortName' => "ONN Security",
        'tagline' => "People. Prepared. Protection.",
        'headline' => "Confidence. At every step.",
        'location' => "Talegaon Dabhade, Pune",
        'fullAddress' => [
            "Talegaon Dabhade",
            "Pune, Maharashtra 410507",
            "India"
        ],
        'whatsapp' => "+917073528438",
        'whatsappUrl' => "https://wa.me/917073528438",
        'email' => "onnsecure1@gmail.com",
        'officialWebsite' => "https://www.onnsecurity.com/",
        'mapUrl' => "https://www.onnsecurity.com/mapview/18-7480523/73-6909699",
        'cin' => "U74910PN2021PTC201246",
        'founded' => "2021",
        'primaryPhone' => "08048046850",
        'secondaryPhones' => ["+91 8109242974", "+91 8528375681"],
        'registeredAddress' => "Shop No-27, EcoShoppy, Amenity Building, Near DY Patil College, Varale Campus, Varale Road, Tal. Maval, Talegaon Dabhade, Pune, Maharashtra 410507",
        'hours' => "Sun–Fri: 08:30 AM – 09:00 PM · Sat: 08:30 AM – 08:30 PM",
        'social' => [
            'facebook' => "https://www.facebook.com/105057445604179",
            'x' => "https://x.com/onn_security"
        ]
    ],

    'groupFactsConfig' => [
        'showDemoFigures' => ONN_SHOW_DEMO_FACTS,
        'disclaimerText' => "Official group figures to be confirmed by ONN Security. Map dots provide an illustrative visual effect only and do not indicate confirmed branches or service coverage."
    ],

    'groupStatistics' => [
        [
            'id' => "revenue",
            'label' => "REVENUE",
            'targetValue' => 1250,
            'prefix' => "₹",
            'suffix' => " Cr.",
            'decimals' => 0,
            'isConfirmed' => false,
            'placeholder' => "Figures to be confirmed",
            'description' => "Annual group revenue footprint",
            'column' => "left"
        ],
        [
            'id' => "employees",
            'label' => "EMPLOYEES",
            'targetValue' => 15000,
            'suffix' => "+",
            'formatIndian' => true,
            'decimals' => 0,
            'isConfirmed' => false,
            'placeholder' => "Figures to be confirmed",
            'description' => "Trained security & facility personnel",
            'column' => "left"
        ],
        [
            'id' => "sites",
            'label' => "SITES",
            'targetValue' => 3200,
            'suffix' => "+",
            'formatIndian' => true,
            'decimals' => 0,
            'isConfirmed' => false,
            'placeholder' => "Figures to be confirmed",
            'description' => "Active deployment locations across India",
            'column' => "left"
        ],
        [
            'id' => "customers",
            'label' => "CUSTOMERS",
            'targetValue' => 850,
            'suffix' => "+",
            'formatIndian' => true,
            'decimals' => 0,
            'isConfirmed' => false,
            'placeholder' => "Figures to be confirmed",
            'description' => "Commercial, industrial & institutional clients",
            'column' => "right"
        ],
        [
            'id' => "offices",
            'label' => "OFFICES",
            'targetValue' => 48,
            'suffix' => "+",
            'decimals' => 0,
            'isConfirmed' => false,
            'placeholder' => "Figures to be confirmed",
            'description' => "Operational hubs & branch network",
            'column' => "right"
        ],
        [
            'id' => "districts",
            'label' => "DISTRICTS",
            'targetValue' => 120,
            'suffix' => "+",
            'decimals' => 0,
            'isConfirmed' => false,
            'placeholder' => "Figures to be confirmed",
            'description' => "Coverage across states & union territories",
            'column' => "right"
        ]
    ],

    // 33 Illustrative Markers across 6 Regions in India
    'illustrativeMarkers' => [
        ['id' => "m01", 'x' => 175, 'y' => 140, 'threshold' => 0.05], // Jammu & Kashmir
        ['id' => "m02", 'x' => 195, 'y' => 180, 'threshold' => 0.09], // Himachal Pradesh
        ['id' => "m03", 'x' => 180, 'y' => 205, 'threshold' => 0.12], // Punjab
        ['id' => "m04", 'x' => 195, 'y' => 220, 'threshold' => 0.15], // Haryana
        ['id' => "m05", 'x' => 210, 'y' => 235, 'threshold' => 0.18], // Delhi NCR
        ['id' => "m06", 'x' => 235, 'y' => 215, 'threshold' => 0.21], // Uttarakhand
        ['id' => "m07", 'x' => 165, 'y' => 260, 'threshold' => 0.24], // Rajasthan North
        ['id' => "m08", 'x' => 150, 'y' => 310, 'threshold' => 0.27], // Rajasthan South
        ['id' => "m09", 'x' => 115, 'y' => 355, 'threshold' => 0.30], // Gujarat West
        ['id' => "m10", 'x' => 145, 'y' => 365, 'threshold' => 0.33], // Gujarat East
        ['id' => "m11", 'x' => 135, 'y' => 425, 'threshold' => 0.36], // Maharashtra West
        ['id' => "m12", 'x' => 158, 'y' => 445, 'threshold' => 0.39], // Maharashtra Pune region
        ['id' => "m13", 'x' => 215, 'y' => 420, 'threshold' => 0.42], // Maharashtra Central
        ['id' => "m14", 'x' => 250, 'y' => 395, 'threshold' => 0.45], // Maharashtra East
        ['id' => "m15", 'x' => 122, 'y' => 512, 'threshold' => 0.48], // Goa
        ['id' => "m16", 'x' => 235, 'y' => 275, 'threshold' => 0.51], // Madhya Pradesh North
        ['id' => "m17", 'x' => 245, 'y' => 300, 'threshold' => 0.54], // Madhya Pradesh Central
        ['id' => "m18", 'x' => 285, 'y' => 365, 'threshold' => 0.57], // Chhattisgarh
        ['id' => "m19", 'x' => 260, 'y' => 255, 'threshold' => 0.60], // Uttar Pradesh Central
        ['id' => "m20", 'x' => 310, 'y' => 275, 'threshold' => 0.63], // Uttar Pradesh East
        ['id' => "m21", 'x' => 375, 'y' => 270, 'threshold' => 0.66], // Bihar
        ['id' => "m22", 'x' => 342, 'y' => 308, 'threshold' => 0.69], // Jharkhand
        ['id' => "m23", 'x' => 430, 'y' => 335, 'threshold' => 0.72], // West Bengal
        ['id' => "m24", 'x' => 330, 'y' => 405, 'threshold' => 0.75], // Odisha
        ['id' => "m25", 'x' => 230, 'y' => 460, 'threshold' => 0.78], // Telangana
        ['id' => "m26", 'x' => 255, 'y' => 520, 'threshold' => 0.81], // Andhra Pradesh
        ['id' => "m27", 'x' => 175, 'y' => 515, 'threshold' => 0.84], // Karnataka Central
        ['id' => "m28", 'x' => 210, 'y' => 600, 'threshold' => 0.86], // Tamil Nadu
        ['id' => "m29", 'x' => 172, 'y' => 615, 'threshold' => 0.88], // Kerala
        ['id' => "m30", 'x' => 424, 'y' => 236, 'threshold' => 0.90], // Sikkim
        ['id' => "m31", 'x' => 495, 'y' => 265, 'threshold' => 0.92], // Assam West
        ['id' => "m32", 'x' => 535, 'y' => 255, 'threshold' => 0.94], // Assam East
        ['id' => "m33", 'x' => 540, 'y' => 220, 'threshold' => 0.96]  // Arunachal Pradesh
    ],

    // Sample Roles for Careers & Recruitment
    'sampleRoles' => [
        [
            'id' => 0,
            'roleId' => 0,
            'slug' => 'security-officer',
            'areaSlug' => 'security-guarding',
            'tier' => 'worker',
            'shift' => 'Rotational shifts (day / night)',
            'team' => "Guarding",
            'teamLabel' => "Guarding · SAMPLE ROLE",
            'name' => "Security Officer",
            'title' => "Security Officer",
            'image' => MEDIA_PATH . "/guard-poster.jpg",
            'imageAlt' => "Uniformed security officer on duty",
            'location' => "Pune region (illustrative)",
            'employmentType' => "Full-time (illustrative)",
            'qualifications' => "Secondary education / Basic security training (details to be confirmed by ONN)",
            'description' => "Support access-point duties, visitor movement and site observation.",
            'overview' => "Front-line security officers support site procedures, observe entry points and provide a polite, watchful presence.",
            'duties' => [
                "Follow agreed entry and visitor procedures.",
                "Observe assigned areas and communicate concerns.",
                "Keep clear records and contribute to shift handovers."
            ]
        ],
        [
            'id' => 1,
            'roleId' => 1,
            'slug' => 'security-supervisor',
            'areaSlug' => 'security-supervision',
            'tier' => 'supervisor_sales',
            'shift' => 'Day / Rotational shift',
            'team' => "Supervision",
            'teamLabel' => "Supervision · SAMPLE ROLE",
            'name' => "Security Supervisor",
            'title' => "Security Supervisor",
            'image' => MEDIA_PATH . "/team.jpg",
            'imageAlt' => "Security operations team and supervisory lead",
            'location' => "Pune region (illustrative)",
            'employmentType' => "Full-time (illustrative)",
            'qualifications' => "Supervisory experience / Guard briefing certification (details to be confirmed by ONN)",
            'description' => "Coordinate site duties, communicate requirements and support the security team.",
            'overview' => "Supervisors balance guard briefings, daily reporting and smooth communication between the on-site team and client contacts.",
            'duties' => [
                "Coordinate daily duties and site communication.",
                "Support briefings, records and shift handovers.",
                "Raise operational concerns through agreed channels."
            ]
        ],
        [
            'id' => 2,
            'roleId' => 2,
            'slug' => 'facility-support-associate',
            'areaSlug' => 'facility-operations',
            'tier' => 'worker',
            'shift' => 'Day shift (standard site hours)',
            'team' => "Site support",
            'teamLabel' => "Site support · SAMPLE ROLE",
            'name' => "Facility Support Associate",
            'title' => "Facility Support Associate",
            'image' => MEDIA_PATH . "/office-poster.jpg",
            'imageAlt' => "Facility management and premises support specialist",
            'location' => "Pune region (illustrative)",
            'employmentType' => "Full-time (illustrative)",
            'qualifications' => "Housekeeping & basic equipment familiarity (details to be confirmed by ONN)",
            'description' => "Support housekeeping and day-to-day site requirements.",
            'overview' => "Facility support personnel maintain cleanliness, routine maintenance oversight and day-to-day operational assistance for client premises.",
            'duties' => [
                "Carry out assigned housekeeping or support tasks.",
                "Follow site instructions and use equipment responsibly.",
                "Report maintenance or service issues to the site contact."
            ]
        ]
    ],

    // 3 Core Business Lines (SIS India-inspired vertical cards)
    'businessLines' => [
        [
            'id' => 'security',
            'index' => '01',
            'title' => 'Security Solutions',
            'image' => MEDIA_PATH . '/guard-poster.jpg',
            'imageAlt' => 'Uniformed ONN security personnel on site duty',
            'anchor' => '#guarding',
            'bullets' => [
                'Unarmed & Armed Security Guards',
                'Site Supervisors & Security Marshals',
                'Housing Society & Bank/ATM Guarding',
                'Security & Fire Safety Audits'
            ]
        ],
        [
            'id' => 'facility',
            'index' => '02',
            'title' => 'Facility Management & Manpower',
            'image' => MEDIA_PATH . '/office-poster.jpg',
            'imageAlt' => 'Facility management and corporate premises support',
            'anchor' => '#facility',
            'bullets' => [
                'Housekeeping & Site Supervisors',
                'Office Attendants & Pantry Support',
                'Hospitality & Industrial Manpower',
                'Dedicated Facility Coordination'
            ]
        ],
        [
            'id' => 'electronic',
            'index' => '03',
            'title' => 'Electronic Security Systems',
            'image' => MEDIA_PATH . '/security-poster.jpg',
            'imageAlt' => 'Electronic surveillance and access control systems',
            'anchor' => '#electronic',
            'bullets' => [
                '24/7 CCTV Surveillance & Installation',
                'Biometric & Access Control Systems',
                'Fire & Intruder Alarm Monitoring',
                'Comprehensive & Non-Comprehensive AMC'
            ]
        ]
    ],

    // 12 Featured Live Services from onnsecurity.com (clean spelling, no prices)
    'featuredServices' => [
        [
            'id' => 'security-marshal-bouncer',
            'filter' => 'guarding',
            'category' => 'Guarding & Events',
            'title' => 'Security Marshal (Bouncer)',
            'summary' => 'Trained marshals for event entry management, crowd discipline and VIP movement.',
            'anchor' => '#events',
            'enquiryType' => 'Business / Security Services'
        ],
        [
            'id' => 'professional-security-supervisor',
            'filter' => 'guarding',
            'category' => 'Guarding & Supervision',
            'title' => 'Professional Security Supervisor Services',
            'summary' => 'On-site supervisory leads for guard briefings, shift handovers and client coordination.',
            'anchor' => '#guarding',
            'enquiryType' => 'Business / Security Services'
        ],
        [
            'id' => 'housing-society-guards',
            'filter' => 'guarding',
            'category' => 'Guarding & Residential',
            'title' => 'Co-operative Housing Society Security Guards',
            'summary' => 'Polite, disciplined gatekeeping, visitor verification and perimeter patrol for societies.',
            'anchor' => '#guarding',
            'enquiryType' => 'Business / Security Services'
        ],
        [
            'id' => 'armed-bank-atm-guards',
            'filter' => 'guarding',
            'category' => 'Guarding & Banking',
            'title' => 'Armed Bank & ATM Security Guards',
            'summary' => 'Vigilant armed protection for banking branches, cash counters and ATM locations.',
            'anchor' => '#guarding',
            'enquiryType' => 'Business / Security Services'
        ],
        [
            'id' => 'unarmed-bank-atm-guards',
            'filter' => 'guarding',
            'category' => 'Guarding & Banking',
            'title' => 'Unarmed Bank & ATM Security Guards',
            'summary' => 'Uniformed access-point security and customer queue support for financial premises.',
            'anchor' => '#guarding',
            'enquiryType' => 'Business / Security Services'
        ],
        [
            'id' => 'fire-safety-audit',
            'filter' => 'consulting',
            'category' => 'Audits & Consulting',
            'title' => 'Fire and Safety Audit',
            'summary' => 'Structured inspection of fire readiness, exit routes and site safety compliance.',
            'anchor' => '#guarding',
            'enquiryType' => 'Business / Security Services'
        ],
        [
            'id' => 'security-audit',
            'filter' => 'consulting',
            'category' => 'Audits & Consulting',
            'title' => 'Security Audit',
            'summary' => 'Comprehensive vulnerability assessment of access points, perimeter and guard deployment.',
            'anchor' => '#guarding',
            'enquiryType' => 'Business / Security Services'
        ],
        [
            'id' => 'private-security-consulting',
            'filter' => 'consulting',
            'category' => 'Audits & Consulting',
            'title' => 'Private Security Consulting',
            'summary' => 'Tailored security planning, SOP design and risk mitigation for commercial sites.',
            'anchor' => '#guarding',
            'enquiryType' => 'Business / Security Services'
        ],
        [
            'id' => 'cctv-installation-commissioning',
            'filter' => 'electronic',
            'category' => 'Electronic & AMC',
            'title' => 'CCTV Installation & Commissioning',
            'summary' => 'End-to-end camera layout planning, installation, cabling and system commissioning.',
            'anchor' => '#electronic',
            'enquiryType' => 'Business / Security Services'
        ],
        [
            'id' => 'amc-access-control-comprehensive',
            'filter' => 'electronic',
            'category' => 'Electronic & AMC',
            'title' => 'Access Control System AMC (Comprehensive)',
            'summary' => 'Preventive maintenance and full parts-and-service support for access control hardware.',
            'anchor' => '#electronic',
            'enquiryType' => 'Business / Security Services'
        ],
        [
            'id' => 'amc-cctv-comprehensive',
            'filter' => 'electronic',
            'category' => 'Electronic & AMC',
            'title' => 'CCTV AMC (Comprehensive)',
            'summary' => 'Scheduled health checks, camera upkeep and complete spares coverage for CCTV networks.',
            'anchor' => '#electronic',
            'enquiryType' => 'Business / Security Services'
        ],
        [
            'id' => 'amc-cctv-non-comprehensive',
            'filter' => 'electronic',
            'category' => 'Electronic & AMC',
            'title' => 'CCTV AMC (Non-Comprehensive)',
            'summary' => 'Routine inspection and technical servicing for existing surveillance installations.',
            'anchor' => '#electronic',
            'enquiryType' => 'Business / Security Services'
        ]
    ],

    // Leadership & Staff
    'leadership' => [
        [
            'name' => 'Vijay Kumar Choudhary',
            'initials' => 'VC',
            'roleLabel' => 'Leadership & Operations (Title pending ONN confirmation)',
            'experience' => '6+ years of security industry experience',
            'note' => 'Listed on ONN’s published staff profile. Official designation and portrait pending client approval.'
        ]
    ],

    // Mission, Vision & 4 Strategic Thrust Areas
    'aboutHighlights' => [
        'mission' => 'Identifying and serving our customers’ needs is at the forefront of our mission, with respectful service and a discrimination-free working environment for all ONN personnel.',
        'vision' => 'To ensure capability enhancement and working efficacy of ONN Security personnel to meet contemporary emerging challenges and diverse patterns of crime.',
        'thrustAreas' => [
            'Ensure the highest standard of working efficacy and preparedness.',
            'Maintain the highest level of security consciousness among all security officers.',
            'Improve the quality of life and working conditions of all employees.',
            'Deliver the highest level of service satisfaction and quality to clients.'
        ]
    ],

    // Verified Client Testimonials
    'clientTestimonials' => [
        [
            'author' => 'Vijay',
            'context' => 'Published ONN Review',
            'quote' => 'Excellent executives management.'
        ],
        [
            'author' => 'Shrikant',
            'context' => 'Pune · Published ONN Review',
            'quote' => 'One of the best security services in Pune.'
        ]
    ],

    // Company Updates
    'companyUpdates' => [
        [
            'tag' => 'Recruitment',
            'title' => 'We Are Hiring in Ahmedabad',
            'summary' => 'Exploring opportunities for security and site support roles. Apply online or via our quick mobile form.',
            'href' => '/careers.html',
            'newTab' => true
        ],
        [
            'tag' => 'Operations',
            'title' => 'Training & Standard Operating Procedures (SOP)',
            'summary' => 'Structured induction, site briefings and disciplined SOPs guiding every ONN deployment.',
            'href' => '/about.html',
            'newTab' => false
        ],
        [
            'tag' => 'Electronic Security',
            'title' => 'Comprehensive CCTV & Access Control AMC',
            'summary' => 'Scheduled maintenance and technical support for commercial and residential surveillance systems.',
            'href' => '/services.html#electronic',
            'newTab' => false
        ]
    ],

    // Gallery Preview (existing project assets)
    'galleryPreview' => [
        [
            'src' => MEDIA_PATH . '/other.jpg',
            'alt' => 'ONN Security team standing together',
            'caption' => 'ONN Security team — published website photo'
        ],
        [
            'src' => MEDIA_PATH . '/guard-poster.jpg',
            'alt' => 'Uniformed security guard on site',
            'caption' => 'Illustrative deployment scene'
        ],
        [
            'src' => MEDIA_PATH . '/team.jpg',
            'alt' => 'Security supervision and operations team',
            'caption' => 'Illustrative deployment scene'
        ],
        [
            'src' => MEDIA_PATH . '/office-poster.jpg',
            'alt' => 'Corporate facility support environment',
            'caption' => 'Illustrative deployment scene'
        ]
    ]
];

