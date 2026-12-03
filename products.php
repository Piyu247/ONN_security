<?php
declare(strict_types=1);

/**
 * Products / Security Systems Page
 */

$pageTitle = 'Security systems';
$pageDescription = 'Understand the system categories before choosing equipment. Final models, compatibility, specifications and pricing are subject to ONN’s assessment and quotation.';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main id="main">
    <section class="page-intro">
        <div class="wrap">
            <div class="eyebrow">PRODUCT CATALOGUE</div>
            <h1>
                Technology that<br>
                <em>supports protection.</em>
            </h1>
            <p>
                Understand the system categories before choosing equipment. Final models, compatibility, specifications
                and pricing are subject to ONN’s assessment and quotation.
            </p>
        </div>
    </section>

    <section class="section wrap" id="products">
        <div class="section-heading reveal">
            <div>
                <div class="eyebrow">03 / ELECTRONIC SECURITY</div>
                <h2>
                    Another layer.<br>
                    <span>A clearer picture.</span>
                </h2>
            </div>
            <div>
                <p>Explore system categories and ask ONN about solutions for your premises.</p>
                <small>Illustrative categories. Models and availability to be confirmed.</small>
            </div>
        </div>

        <div class="product-grid reveal">
            <article>
                <div class="product-art">
                    <svg aria-hidden="true" viewBox="0 0 300 190">
                        <defs>
                            <linearGradient id="cam" x2="1" y2="1">
                                <stop stop-color="#fff" />
                                <stop offset="1" stop-color="#a4b1bb" />
                            </linearGradient>
                        </defs>
                        <ellipse cx="160" cy="165" fill="#c8d1d8" rx="85" ry="9" />
                        <path d="M110 83h50v55h-16v-37h-34" fill="#81909c" />
                        <rect fill="#dce1e5" height="15" rx="5" width="65" x="120" y="130" />
                        <path d="M73 63l104-23 57 26-101 26z" fill="#fff" />
                        <path d="M73 63v45l60 27V92z" fill="#a7b4bf" />
                        <path d="M133 92l101-26v45l-101 24z" fill="url(#cam)" />
                        <ellipse cx="93" cy="96" fill="#263c50" rx="16" ry="20" />
                        <ellipse cx="93" cy="96" fill="#0a1725" rx="8" ry="11" />
                        <circle cx="90" cy="91" fill="#83b7cc" r="3" />
                    </svg>
                    <span>01 / SURVEILLANCE</span>
                </div>
                <div class="product-copy">
                    <h3>CCTV systems</h3>
                    <p>
                        Cameras and recording systems support observation and incident review. Discuss the viewing areas,
                        lighting, recording needs and who may access footage.
                    </p>
                    <a
                        class="inline-link"
                        href="<?= BASE_URL ?>/contact.html?topic=CCTV%20systems"
                    >
                        Enquire about CCTV <span>↗</span>
                    </a>
                </div>
            </article>

            <article>
                <div class="product-art">
                    <svg aria-hidden="true" viewBox="0 0 300 190">
                        <ellipse cx="150" cy="165" fill="#c8d1d8" rx="70" ry="9" />
                        <rect fill="#b6c2cb" height="124" rx="8" width="88" x="108" y="27" />
                        <rect fill="#203446" height="124" rx="8" width="88" x="100" y="22" />
                        <rect fill="#9bbbc3" height="46" rx="3" width="64" x="112" y="35" />
                        <path d="M126 63h37M126 53h26" stroke="#35505d" stroke-width="3" />
                        <g fill="#c9d5da">
                            <circle cx="121" cy="98" r="4" />
                            <circle cx="144" cy="98" r="4" />
                            <circle cx="167" cy="98" r="4" />
                            <circle cx="121" cy="116" r="4" />
                            <circle cx="144" cy="116" r="4" />
                            <circle cx="167" cy="116" r="4" />
                        </g>
                        <rect fill="#c72432" height="3" width="24" x="132" y="131" />
                    </svg>
                    <span>02 / CONTROLLED ENTRY</span>
                </div>
                <div class="product-copy">
                    <h3>Access control</h3>
                    <p>
                        Control entry to designated areas using an agreed permissions process. Discuss doors, user numbers, entry
                        methods and how access is changed when people leave.
                    </p>
                    <a
                        class="inline-link"
                        href="<?= BASE_URL ?>/contact.html?topic=Access%20control%20systems"
                    >
                        Enquire about access control ↗
                    </a>
                </div>
            </article>

            <article>
                <div class="product-art">
                    <svg aria-hidden="true" viewBox="0 0 300 190">
                        <ellipse cx="150" cy="165" fill="#c8d1d8" rx="70" ry="9" />
                        <rect fill="#922b35" height="118" rx="8" width="94" x="108" y="30" />
                        <rect fill="#d33744" height="118" rx="8" width="94" x="98" y="24" />
                        <rect fill="#f2ece5" height="56" rx="4" width="66" x="112" y="53" />
                        <circle cx="145" cy="81" fill="#cc3440" r="16" />
                        <path d="M139 81h12m-6-6v12" stroke="white" stroke-width="3" />
                        <path d="M121 39h48M119 123h51" stroke="#fff" stroke-width="3" />
                    </svg>
                    <span>03 / FIRE SAFETY</span>
                </div>
                <div class="product-copy">
                    <h3>Fire alarm systems</h3>
                    <p>
                        Detection and alarm equipment helps signal a potential fire so the responsible team can act. Discuss
                        the premises, existing equipment and alert arrangements.
                    </p>
                    <a
                        class="inline-link"
                        href="<?= BASE_URL ?>/contact.html?topic=Fire%20alarm%20systems"
                    >
                        Enquire about fire alarms <span>↗</span>
                    </a>
                </div>
            </article>
        </div>
    </section>

    <section class="wrap section faq-section">
        <div>
            <div class="eyebrow">USEFUL TO KNOW</div>
            <h2>
                Plan the system.<br>
                Then choose the equipment.
            </h2>
        </div>
        <div class="faq-list">
            <details>
                <summary>
                    CCTV: what should a brief cover?
                    <span aria-hidden="true" class="plus">+</span>
                </summary>
                <div class="faq-answer">
                    <p>
                        Identify the locations to be observed and the level of detail required. Discuss indoor or outdoor use,
                        lighting, existing cabling, recording retention and authorised access. Do not assume every camera suits
                        every location.
                    </p>
                </div>
            </details>

            <details>
                <summary>
                    Access control: what needs to be agreed?
                    <span aria-hidden="true" class="plus">+</span>
                </summary>
                <div class="faq-answer">
                    <p>
                        List controlled entrances, user groups, visitor arrangements and the person responsible for permissions.
                        Compatibility with existing systems and power arrangements must be assessed.
                    </p>
                </div>
            </details>

            <details>
                <summary>
                    Fire alarms: what needs site review?
                    <span aria-hidden="true" class="plus">+</span>
                </summary>
                <div class="faq-answer">
                    <p>
                        Share the building use, layout and any existing alarm equipment. Equipment selection, installation and
                        testing require a qualified site assessment; the catalogue is not a system design.
                    </p>
                </div>
            </details>

            <details>
                <summary>
                    What is included in maintenance?
                    <span aria-hidden="true" class="plus">+</span>
                </summary>
                <div class="faq-answer">
                    <p>
                        Confirm preventive checks, fault reporting, visits, spare parts and exclusions in writing. ONN lists
                        CCTV-related maintenance services; coverage and terms need a specific quotation.
                    </p>
                </div>
            </details>
        </div>
    </section>

    <section class="mini-cta">
        <div class="wrap">
            <h2>Let’s find your next step.</h2>
            <a class="button" href="<?= BASE_URL ?>/contact.html">
                Talk to ONN ↗
            </a>
        </div>
    </section>

    <div class="source-note wrap">
        Company information checked against 
        <a href="https://www.onnsecurity.com/" rel="noopener noreferrer" target="_blank">
            ONN’s published website ↗
        </a>
        . Final service and product scope is confirmed directly with ONN.
    </div>
</main>

<?php 
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>

