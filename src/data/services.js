export const serviceCategories = [
  {
    id: "guarding",
    name: "Security personnel",
    summary: "A visible presence for people and premises.",
    links: [
      { label: "Security guarding ↗", anchor: "guarding" },
      { label: "Site supervision ↗", anchor: "guarding" },
      { label: "Visitor & access support ↗", anchor: "guarding" }
    ],
    settings: "Offices · Residential · Industrial sites",
    hash: "#guarding"
  },
  {
    id: "electronic",
    name: "Electronic security",
    summary: "Systems that support observation and controlled access.",
    links: [
      { label: "CCTV & monitoring ↗", anchor: "electronic" },
      { label: "Access control ↗", anchor: "electronic" },
      { label: "Alarms & maintenance ↗", anchor: "electronic" }
    ],
    settings: "Offices · Retail · Shared buildings",
    hash: "#electronic"
  },
  {
    id: "facility",
    name: "Manpower & facility support",
    summary: "Practical support for the working day.",
    links: [
      { label: "Housekeeping ↗", anchor: "facility" },
      { label: "Attendants & site support ↗", anchor: "facility" },
      { label: "Task coordination ↗", anchor: "facility" }
    ],
    settings: "Offices · Hospitality · Institutions",
    hash: "#facility"
  },
  {
    id: "events",
    name: "Personal & event security",
    summary: "Plan for arrivals, guest movement and protection.",
    links: [
      { label: "Security marshals ↗", anchor: "events" },
      { label: "Event entry support ↗", anchor: "events" },
      { label: "Personal protection enquiries ↗", anchor: "events" }
    ],
    settings: "Events · Individual requirements",
    hash: "#events"
  }
];

export const serviceEnvironments = [
  {
    index: 0,
    number: "01",
    name: "Commercial & corporate",
    tagline: "A balanced front-of-house presence.",
    description: "Corporate offices and multi-tenant commercial buildings balance open access for employees and visitors with clear floor-level security.",
    priorities: "Visitor welcome, staff badge entry, deliveries and routine floor checks.",
    support: "Front-desk attendants, lobby observation, access-gate management and out-of-hours coverage.",
    enquiryHint: "Shift coverage hours, reception requirements and expected visitor volume."
  },
  {
    index: 1,
    number: "02",
    name: "Industrial & logistics",
    tagline: "Perimeter awareness and vehicle control.",
    description: "Warehouses, manufacturing plants and logistical hubs require clear vehicle controls, material gate passes and wide-perimeter observation.",
    priorities: "Gate control, truck weighbridge coordination, visitor vehicle logs and compound monitoring.",
    support: "Dedicated gate guards, yard marshals, vehicle registration checks and night patrols.",
    enquiryHint: "Perimeter size, gate locations, vehicle types and shift patterns."
  },
  {
    index: 2,
    number: "03",
    name: "Residential communities",
    tagline: "A safe, respectful neighbourhood environment.",
    description: "Gated residential estates and apartment societies need polite, reliable security that welcomes residents while managing delivery riders and guests.",
    priorities: "Visitor verification, delivery-partner logging, parking discipline and clubhouse oversight.",
    support: "Main-gate guards, intercom/app logging support, perimeter patrol and polite resident interaction.",
    enquiryHint: "Access points, resident arrangements, visitor process and required hours."
  },
  {
    index: 3,
    number: "04",
    name: "Retail & hospitality",
    tagline: "A reassuring presence in busy public spaces.",
    description: "Shops, commercial complexes and hospitality premises need support that respects the customer experience.",
    priorities: "Variable footfall, deliveries and the separation of public and staff-only spaces.",
    support: "Entry assistance, observation, reporting and coordination with venue staff.",
    enquiryHint: "Peak periods, venue layout, delivery access and event activity."
  },
  {
    index: 4,
    number: "05",
    name: "Education & institutions",
    tagline: "Support for a structured campus day.",
    description: "Campuses bring together students, staff, parents, visitors and service teams.",
    priorities: "Arrival and departure peaks, visitor identification and access to designated areas.",
    support: "Gate support, visitor checks against campus instructions and communication with administration.",
    enquiryHint: "Campus entry rules, daily timings and the designated safeguarding or site contact."
  },
  {
    index: 5,
    number: "06",
    name: "Events & gatherings",
    tagline: "Plan for people before the doors open.",
    description: "Events concentrate arrivals, departures and guest movement into a short period.",
    priorities: "Queues, restricted areas and coordination between the organiser and venue.",
    support: "Marshal support, controlled entry, guest guidance and agreed reporting arrangements.",
    enquiryHint: "Event date, venue, expected attendance, schedule and organiser contact."
  }
];

/**
 * Service Filter Options (Phase 4)
 * Client-requested 12 normalised options mapped to corresponding sections/chapters.
 */
export const serviceFilterOptions = [
  {
    id: "all",
    label: "All services",
    targetChapterId: null,
    targetElementId: null,
    statusNote: null
  },
  {
    id: "industry-services",
    label: "Industry Services",
    targetChapterId: null,
    targetElementId: "environments",
    statusNote: "Mapped to Service Applications & Environments across corporate, industrial, residential, retail, institutions, and events."
  },
  {
    id: "electronic-security-solutions",
    label: "Electronic Security Solutions",
    targetChapterId: "electronic",
    targetElementId: "electronic",
    statusNote: "Mapped to Chapter 02: Electronic Security (CCTV, access control, and fire alarms)."
  },
  {
    id: "cash-valuables-transit",
    label: "Cash & Valuables Transit",
    targetChapterId: null,
    targetElementId: null,
    requiresConfirmation: true,
    statusNote: "Specialised service capability — detailed operational specifications, routes, and transit coverage require confirmation from ONN Security."
  },
  {
    id: "top-management-coordination",
    label: "Top Management Coordination",
    targetChapterId: "events",
    targetElementId: "events",
    statusNote: "Mapped to Chapter 04: Personal Protection & Executive Protocol Enquiries."
  },
  {
    id: "supervisory-skilled-roles",
    label: "Supervisory & Skilled Roles",
    targetChapterId: "guarding",
    targetElementId: "guarding",
    statusNote: "Mapped to Chapter 01: Site Supervision, Briefings, and Shift Coordination."
  },
  {
    id: "hospitality-facility-management",
    label: "Hospitality & Facility Management",
    targetChapterId: "facility",
    targetElementId: "facility",
    statusNote: "Mapped to Chapter 03: Manpower & Facility Support (Housekeeping, attendants, and site coordination)."
  },
  {
    id: "manpower-solutions",
    label: "Manpower Solutions",
    targetChapterId: "facility",
    targetElementId: "facility",
    statusNote: "Mapped to Chapter 03: Manpower & Facility Support."
  },
  {
    id: "security-access-control-watchmen",
    label: "Security & Access Control / Watchmen",
    targetChapterId: "guarding",
    targetElementId: "guarding",
    statusNote: "Mapped to Chapter 01: Access & Visitor Support and Perimeter Observation."
  },
  {
    id: "security-guard-service",
    label: "Security Guard Service",
    targetChapterId: "guarding",
    targetElementId: "guarding",
    statusNote: "Mapped to Chapter 01: Security Personnel (Guarding & Reception Presence)."
  },
  {
    id: "annual-maintenance-contract",
    label: "Annual Maintenance Contract (AMC)",
    targetChapterId: "electronic",
    targetElementId: "electronic",
    statusNote: "Mapped to Chapter 02: Systems Maintenance, Preventive Checks, and Fault Reporting."
  },
  {
    id: "cctv-solutions",
    label: "CCTV Solutions",
    targetChapterId: "electronic",
    targetElementId: "electronic",
    statusNote: "Mapped to Chapter 02: CCTV & Continuous Monitoring Systems."
  },
  {
    id: "security-service",
    label: "Security Service",
    targetChapterId: "guarding",
    targetElementId: "guarding",
    statusNote: "Mapped to Chapter 01: Physical Security Services."
  }
];
