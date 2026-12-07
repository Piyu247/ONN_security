<?php
declare(strict_types=1);

/**
 * Careers & Recruitment Configuration
 * Sources:
 * - src/data/careerCategories.js
 * - src/data/careerGrowth.js
 * - src/data/careersFaqs.js
 */

return [
    'careerCategories' => [
        [
            'slug' => 'security-guarding',
            'title' => 'Security & Guarding',
            'teamFilter' => 'Guarding',
            'image' => 'guard-poster.jpg',
            'description' => 'Front-line access control, patrolling, and site vigilance.',
            'overview' => 'Front-line uniformed personnel protecting commercial, industrial, and residential premises.',
            'exampleRoles' => ['Security Officer', 'Access Control Guard', 'Patrol Guard']
        ],
        [
            'slug' => 'security-supervision',
            'title' => 'Security Supervision',
            'teamFilter' => 'Supervision',
            'image' => 'team.jpg',
            'description' => 'Shift coordination, guard briefings, and site reporting.',
            'overview' => 'Field and site supervisors overseeing guard deployment, handovers, and client communication.',
            'exampleRoles' => ['Security Supervisor', 'Field Supervisor', 'Shift Lead']
        ],
        [
            'slug' => 'facility-operations',
            'title' => 'Facility Operations',
            'teamFilter' => 'Site support',
            'image' => 'office-poster.jpg',
            'description' => 'Routine premises upkeep and day-to-day operational support.',
            'overview' => 'Supporting smooth daily operations across offices, plants, and commercial campuses.',
            'exampleRoles' => ['Facility Support Associate', 'Site Coordinator']
        ],
        [
            'slug' => 'housekeeping-site-support',
            'title' => 'Housekeeping & Site Support',
            'teamFilter' => 'Site support',
            'image' => 'tier1-worker.jpg',
            'description' => 'Cleanliness, workplace hygiene, and general helper duties.',
            'overview' => 'Dedicated housekeeping, cleaning, and helper teams maintaining safe, clean workplaces.',
            'exampleRoles' => ['Housekeeping Staff', 'Cleaner', 'Site Helper']
        ],
        [
            'slug' => 'electronic-security-cctv',
            'title' => 'Electronic Security & CCTV',
            'teamFilter' => 'Electronic',
            'image' => 'security-poster.jpg',
            'description' => 'Surveillance monitoring, access systems, and maintenance.',
            'overview' => 'Technical and monitoring roles supporting CCTV, biometric access, and alarm systems.',
            'exampleRoles' => ['CCTV Operator', 'Access Control Technician']
        ],
        [
            'slug' => 'event-security',
            'title' => 'Event Security',
            'teamFilter' => 'Events',
            'image' => 'guards-wide.jpg',
            'description' => 'Crowd management, entry screening, and venue safety.',
            'overview' => 'Short-term and scheduled security support for corporate gatherings and public events.',
            'exampleRoles' => ['Event Marshal', 'Venue Access Guard']
        ],
        [
            'slug' => 'personal-protection',
            'title' => 'Personal Protection',
            'teamFilter' => 'Protection',
            'image' => 'other.jpg',
            'description' => 'Dedicated escort and executive protection assignments.',
            'overview' => 'Specialized close-protection personnel for executives and VIP movements.',
            'exampleRoles' => ['Personal Security Officer', 'Escort Guard']
        ],
        [
            'slug' => 'operations-corporate-support',
            'title' => 'Operations & Corporate Support',
            'teamFilter' => 'Corporate',
            'image' => 'tier3-management.jpg',
            'description' => 'Branch management, client coordination, and administration.',
            'overview' => 'Management and office roles driving operations, compliance, and client service.',
            'exampleRoles' => ['Branch Manager', 'Operations Manager']
        ],
    ],

    'employeeStoryCards' => [
        [
            'id' => "security-operations",
            'track' => "Security Operations",
            'title' => "Front-Line Security Operations",
            'badge' => "Illustrative Career Journey",
            'image' => MEDIA_PATH . "/guard-poster.jpg",
            'imageAlt' => "Uniformed security officer on duty at access point",
            'perspective' => "Front-line security associates focus on perimeter vigilance, disciplined access logging and professional communication with visitors and employees.",
            'keyFocus' => "Vigilance · Access Procedures · Incident Reporting"
        ],
        [
            'id' => "site-supervision",
            'track' => "Site Supervision",
            'title' => "On-Site Team Leadership",
            'badge' => "Illustrative Career Journey",
            'image' => MEDIA_PATH . "/team.jpg",
            'imageAlt' => "Operations lead conducting morning briefing with security personnel",
            'perspective' => "Supervisors lead daily shift briefings, manage post rotations and coordinate smoothly between on-site guard personnel and premises managers.",
            'keyFocus' => "Briefings · Shift Handover · Site Coordination"
        ],
        [
            'id' => "facility-operations",
            'track' => "Facility & Operations Support",
            'title' => "Premises & Facility Support",
            'badge' => "Illustrative Career Journey",
            'image' => MEDIA_PATH . "/office-poster.jpg",
            'imageAlt' => "Facility associate overseeing routine premises readiness",
            'perspective' => "Facility associates ensure clean, well-maintained commercial environments, coordinating routine upkeep and responsive site-support tasks.",
            'keyFocus' => "Premises Readiness · Housekeeping · Teamwork"
        ]
    ],

    'careerProgressionTracks' => [
        [
            'id' => "security-track",
            'title' => "Security & Guarding Track",
            'steps' => [
                ['role' => "Security Associate", 'desc' => "Access control, post vigilance & visitor assistance"],
                ['role' => "Senior Security Associate", 'desc' => "Shift lead support, key point monitoring & log keeping"],
                ['role' => "Site Supervisor", 'desc' => "Daily briefings, guard rotations & client liaison"],
                ['role' => "Area Operations Manager", 'desc' => "Multi-site oversight, audit reviews & team readiness"]
            ]
        ],
        [
            'id' => "facility-track",
            'title' => "Facility Operations Track",
            'steps' => [
                ['role' => "Support Associate", 'desc' => "Housekeeping & day-to-day site requirements"],
                ['role' => "Facility Team Lead", 'desc' => "Task allocation, materials & floor coordination"],
                ['role' => "Facility Supervisor", 'desc' => "Premises maintenance checks & client coordination"],
                ['role' => "Operations Coordinator", 'desc' => "Service delivery, resource planning & quality audits"]
            ]
        ]
    ],

    'learningAreas' => [
        [
            'title' => "Professional Conduct & Discipline",
            'desc' => "Upholding turn-out standards, punctuality, courteous visitor engagement and company ethics on every duty shift."
        ],
        [
            'title' => "Site Operations & Coordination",
            'desc' => "Understanding entry protocols, gate-pass verification, vehicle tracking and handover logs."
        ],
        [
            'title' => "Communication & Teamwork",
            'desc' => "Clear radio communication, incident escalation pathways and effective collaboration across teams."
        ],
        [
            'title' => "Safety Awareness & Procedures",
            'desc' => "Emergency response awareness, basic evacuation protocols and routine hazard reporting."
        ]
    ],

    'hiringJourneySteps' => [
        [
            'step' => "01",
            'title' => "Explore Opportunities",
            'summary' => "Browse the featured career opportunities. Use the available search and category filters to explore roles across guarding, supervision and facility support.",
            'guidance' => "Review available positions and select an opportunity aligned with your profile."
        ],
        [
            'step' => "02",
            'title' => "Submit Your Application",
            'summary' => "Select a role and use the existing Apply Now action. Complete the application form with accurate personal and professional information.",
            'guidance' => "Provide accurate contact details and optional CV information."
        ],
        [
            'step' => "03",
            'title' => "Application Review",
            'summary' => "Submitted applications may be reviewed by the recruitment team against active site requirements and qualification criteria.",
            'guidance' => "Applications are assessed based on vacancy availability and operational fit."
        ],
        [
            'step' => "04",
            'title' => "Further Communication",
            'summary' => "Shortlisted applicants may be contacted for further steps, briefings or document verification through official channels.",
            'guidance' => "Official communication is initiated directly by the recruitment team."
        ]
    ],

    'careersFaqs' => [
        [
            'id' => "faq-1",
            'question' => "How can I apply for a position at ONN Security?",
            'answer' => "Explore the available opportunities on this page, select a suitable role, and use the Apply Now option to complete the application form."
        ],
        [
            'id' => "faq-2",
            'question' => "Can I apply for more than one position?",
            'answer' => "Applicants should review the requirements of each opportunity and submit accurate information for the roles they are interested in. Any specific multiple-application policy should be confirmed with ONN HR."
        ],
        [
            'id' => "faq-3",
            'question' => "What documents should I keep ready?",
            'answer' => "Keep your updated CV and relevant identification, education, and experience documents available. The exact documents required may vary by role and will be confirmed by ONN HR."
        ],
        [
            'id' => "faq-4",
            'question' => "Can freshers apply?",
            'answer' => "Eligibility depends on the individual position. Please review the requirements listed with each confirmed vacancy or contact ONN HR for clarification."
        ],
        [
            'id' => "faq-5",
            'question' => "Where are ONN Security job opportunities located?",
            'answer' => "Opportunities may depend on operational requirements and confirmed vacancies. Refer to the location mentioned in an official job listing. Contact ONN HR when location details are not available."
        ],
        [
            'id' => "faq-6",
            'question' => "Are training and career development opportunities available?",
            'answer' => "Role-related learning and development may depend on the position and company requirements. Contact ONN HR for details about current training arrangements."
        ],
        [
            'id' => "faq-7",
            'question' => "What are the salary, working hours, and benefits?",
            'answer' => "Compensation, duty schedules, and applicable benefits depend on the specific role and employment terms. These details should be confirmed by ONN HR during the recruitment process."
        ],
        [
            'id' => "faq-8",
            'question' => "How can I check my application status?",
            'answer' => "For updates regarding a submitted application, applicants should use the official contact details provided by ONN Security. Do not invent an HR email address or telephone number."
        ]
    ]
];

