export const companyFacts = {
  name: "ONN Security & Intelligence Solutions Pvt. Ltd.",
  shortName: "ONN Security",
  tagline: "People. Prepared. Protection.",
  headline: "Confidence. At every step.",
  location: "Talegaon Dabhade, Pune",
  fullAddress: [
    "Talegaon Dabhade",
    "Pune, Maharashtra 410507",
    "India"
  ],
  whatsapp: "+917073528438",
  whatsappUrl: "https://wa.me/917073528438",
  email: "onnsecure1@gmail.com",
  officialWebsite: "https://www.onnsecurity.com/",
  mapUrl: "https://www.onnsecurity.com/mapview/18-7480523/73-6909699"
};

/**
 * Preview Mode Configuration (Phase 2):
 * Allows previewing the smooth counting animation and numbers during design/development review.
 * In a production build, `isConfirmed` governs whether the figure or the placeholder is shown.
 * When `showDemoFigures` is true (development review), sample numbers animate with scroll progress.
 * In production or when false, "Figures to be confirmed" is shown in place of numeric values.
 */
/**
 * Group Facts and Figures Configuration:
 * Allows previewing the smooth counting animation and numbers during design/development review,
 * or when VITE_SHOW_DEMO_FACTS=true is explicitly set in .env / build flags.
 * In a production build, `isConfirmed` governs whether individual approved figures are shown.
 * When demo figures are enabled, an explicit disclosure badge is rendered.
 */
const isDev = typeof import.meta !== 'undefined' && import.meta.env && Boolean(import.meta.env.DEV);
const envShowDemo = typeof import.meta !== 'undefined' && import.meta.env && (import.meta.env.VITE_SHOW_DEMO_FACTS === 'true' || import.meta.env.VITE_SHOW_DEMO_FACTS === true);

export const groupFactsConfig = {
  // Enabled in dev mode or with explicit VITE_SHOW_DEMO_FACTS=true flag
  showDemoFigures: isDev || envShowDemo,
  disclaimerText: "Official group figures to be confirmed by ONN Security. Map dots provide an illustrative visual effect only and do not indicate confirmed branches or service coverage."
};

/**
 * Group Facts and Figures
 * 
 * 6 Metrics:
 * 1. REVENUE
 * 2. EMPLOYEES
 * 3. SITES
 * 4. CUSTOMERS
 * 5. OFFICES
 * 6. DISTRICTS
 */
export const groupStatistics = [
  {
    id: "revenue",
    label: "REVENUE",
    targetValue: 1250,
    prefix: "₹",
    suffix: " Cr.",
    decimals: 0,
    isConfirmed: false,
    placeholder: "Figures to be confirmed",
    description: "Annual group revenue footprint",
    column: "left"
  },
  {
    id: "employees",
    label: "EMPLOYEES",
    targetValue: 15000,
    suffix: "+",
    formatIndian: true,
    decimals: 0,
    isConfirmed: false,
    placeholder: "Figures to be confirmed",
    description: "Trained security & facility personnel",
    column: "left"
  },
  {
    id: "sites",
    label: "SITES",
    targetValue: 3200,
    suffix: "+",
    formatIndian: true,
    decimals: 0,
    isConfirmed: false,
    placeholder: "Figures to be confirmed",
    description: "Active deployment locations across India",
    column: "left"
  },
  {
    id: "customers",
    label: "CUSTOMERS",
    targetValue: 850,
    suffix: "+",
    formatIndian: true,
    decimals: 0,
    isConfirmed: false,
    placeholder: "Figures to be confirmed",
    description: "Commercial, industrial & institutional clients",
    column: "right"
  },
  {
    id: "offices",
    label: "OFFICES",
    targetValue: 48,
    suffix: "+",
    decimals: 0,
    isConfirmed: false,
    placeholder: "Figures to be confirmed",
    description: "Regional branches & supervisory hubs",
    column: "right"
  },
  {
    id: "districts",
    label: "DISTRICTS",
    targetValue: 120,
    suffix: "+",
    decimals: 0,
    isConfirmed: false,
    placeholder: "Figures to be confirmed",
    description: "District operational presence",
    column: "right"
  }
];

/**
 * Illustrative India Map Markers (Phase 2.3 Refinement)
 * 
 * Coordinates in SVG viewBox units (0 0 612 696).
 * Approximately 30 markers carefully verified to fall strictly within India's displayed mainland
 * and Northeast land boundaries across Northern, Western, Central, Eastern, Southern, and Northeast regions.
 * 
 * Threshold specifies at what scroll progress (0.05 to 0.92) the dot reveals.
 * Purely decorative/illustrative visual effect - no real branch or city claims attached.
 */
export const mapMarkers = [
  // Northern Region
  { id: "m01", x: 165, y: 75, threshold: 0.06 },   // Jammu & Kashmir
  { id: "m02", x: 190, y: 135, threshold: 0.09 },  // Himachal Pradesh
  { id: "m03", x: 155, y: 155, threshold: 0.12 },  // Punjab
  { id: "m04", x: 228, y: 175, threshold: 0.15 },  // Uttarakhand
  { id: "m05", x: 168, y: 190, threshold: 0.18 },  // Haryana
  { id: "m06", x: 186, y: 210, threshold: 0.21 },  // Delhi NCR area
  
  // Western Region
  { id: "m07", x: 155, y: 240, threshold: 0.24 },  // Rajasthan West
  { id: "m08", x: 182, y: 275, threshold: 0.27 },  // Rajasthan East
  { id: "m09", x: 70, y: 350, threshold: 0.30 },   // Gujarat Saurashtra
  { id: "m10", x: 105, y: 355, threshold: 0.33 },  // Gujarat Central
  { id: "m11", x: 135, y: 425, threshold: 0.36 },  // Maharashtra West
  { id: "m12", x: 158, y: 445, threshold: 0.39 },  // Maharashtra Pune region
  { id: "m13", x: 215, y: 420, threshold: 0.42 },  // Maharashtra Central
  { id: "m14", x: 250, y: 395, threshold: 0.45 },  // Maharashtra East
  { id: "m15", x: 122, y: 512, threshold: 0.48 },  // Goa
  
  // Central Region
  { id: "m16", x: 235, y: 275, threshold: 0.51 },  // Madhya Pradesh North
  { id: "m17", x: 245, y: 300, threshold: 0.54 },  // Madhya Pradesh Central
  { id: "m18", x: 285, y: 365, threshold: 0.57 },  // Chhattisgarh
  
  // Eastern Region
  { id: "m19", x: 260, y: 255, threshold: 0.60 },  // Uttar Pradesh Central
  { id: "m20", x: 310, y: 275, threshold: 0.63 },  // Uttar Pradesh East
  { id: "m21", x: 375, y: 270, threshold: 0.66 },  // Bihar
  { id: "m22", x: 342, y: 308, threshold: 0.69 },  // Jharkhand
  { id: "m23", x: 430, y: 335, threshold: 0.72 },  // West Bengal
  { id: "m24", x: 330, y: 405, threshold: 0.75 },  // Odisha
  
  // Southern Region
  { id: "m25", x: 230, y: 460, threshold: 0.78 },  // Telangana
  { id: "m26", x: 255, y: 520, threshold: 0.81 },  // Andhra Pradesh
  { id: "m27", x: 175, y: 515, threshold: 0.84 },  // Karnataka Central
  { id: "m28", x: 210, y: 600, threshold: 0.86 },  // Tamil Nadu
  { id: "m29", x: 172, y: 615, threshold: 0.88 },  // Kerala
  
  // Northeast Region (carefully placed on land)
  { id: "m30", x: 424, y: 236, threshold: 0.90 },  // Sikkim
  { id: "m31", x: 495, y: 265, threshold: 0.92 },  // Assam West
  { id: "m32", x: 535, y: 255, threshold: 0.94 },  // Assam East
  { id: "m33", x: 540, y: 220, threshold: 0.96 }   // Arunachal Pradesh
];

/**
 * Sample Roles for Careers & Recruitment
 * Includes configurable image path and alt text for Phase 3 role photos.
 */
export const sampleRoles = [
  {
    id: 0,
    roleId: 0,
    team: "Guarding",
    teamLabel: "Guarding · SAMPLE ROLE",
    name: "Security Officer",
    title: "Security Officer",
    image: "/assets/guard-poster.jpg",
    imageAlt: "Uniformed security officer on duty",
    location: "Pune region (illustrative)",
    description: "Support access-point duties, visitor movement and site observation.",
    overview: "Front-line security officers support site procedures, observe entry points and provide a polite, watchful presence.",
    duties: [
      "Follow agreed entry and visitor procedures.",
      "Observe assigned areas and communicate concerns.",
      "Keep clear records and contribute to shift handovers."
    ]
  },
  {
    id: 1,
    roleId: 1,
    team: "Supervision",
    teamLabel: "Supervision · SAMPLE ROLE",
    name: "Security Supervisor",
    title: "Security Supervisor",
    image: "/assets/team.jpg",
    imageAlt: "Security operations team and supervisory lead",
    location: "Pune region (illustrative)",
    description: "Coordinate site duties, communicate requirements and support the security team.",
    overview: "Supervisors balance guard briefings, daily reporting and smooth communication between the on-site team and client contacts.",
    duties: [
      "Coordinate daily duties and site communication.",
      "Support briefings, records and shift handovers.",
      "Raise operational concerns through agreed channels."
    ]
  },
  {
    id: 2,
    roleId: 2,
    team: "Site support",
    teamLabel: "Site support · SAMPLE ROLE",
    name: "Facility Support Associate",
    title: "Facility Support Associate",
    image: "/assets/office-poster.jpg",
    imageAlt: "Facility management and premises support specialist",
    location: "Pune region (illustrative)",
    description: "Support housekeeping and day-to-day site requirements.",
    overview: "Facility support personnel maintain cleanliness, routine maintenance oversight and day-to-day operational assistance for client premises.",
    duties: [
      "Carry out assigned housekeeping or support tasks.",
      "Follow site instructions and use equipment responsibly.",
      "Report maintenance or service issues to the site contact."
    ]
  }
];
