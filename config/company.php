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
        'mapUrl' => "https://www.onnsecurity.com/mapview/18-7480523/73-6909699"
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
    ]
];

