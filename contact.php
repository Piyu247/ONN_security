<?php
declare(strict_types=1);

/**
 * Contact Us Page
 */

require_once __DIR__ . '/handlers/csrf.php';

$pageTitle = 'Contact us';
$pageDescription = 'For service enquiries, system requirements or careers, start a conversation with ONN.';

$choices = [
    'Security personnel',
    'Electronic security',
    'Manpower and facility support',
    'Personal and event security'
];

$industries = [
    'Corporate and commercial',
    'Industrial and logistics',
    'Residential communities',
    'Retail and hospitality',
    'Education and institutions',
    'Events and gatherings'
];

$validOptions = [
    'Security personnel',
    'Electronic security',
    'Manpower and facility support',
    'Personal and event security',
    'CCTV systems',
    'Fire alarm systems',
    'Career enquiry',
    'Access control systems',
    'System maintenance',
    'General enquiry'
];

$selectedInterest = 'General enquiry';
$topicParam = $_GET['topic'] ?? null;
$serviceParam = isset($_GET['service']) ? (int)$_GET['service'] : null;
$industryParam = isset($_GET['industry']) ? (int)$_GET['industry'] : null;

if ($topicParam && in_array($topicParam, $validOptions, true)) {
    $selectedInterest = $topicParam;
} elseif ($serviceParam !== null && isset($choices[$serviceParam])) {
    $selectedInterest = $choices[$serviceParam];
}

$initialMessage = '';
if ($industryParam !== null && isset($industries[$industryParam])) {
    $initialMessage = 'I would like to discuss ' . strtolower($industries[$industryParam]) . ' requirements.';
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main id="main">
    <section class="page-intro">
        <div class="wrap">
            <div class="eyebrow">CONTACT ONN</div>
            <h1>
                Let’s talk about<br>
                <em>what matters.</em>
            </h1>
            <p>For service enquiries, system requirements or careers, start a conversation with ONN.</p>
        </div>
    </section>

    <section class="contact section" id="contact">
        <div class="wrap contact-grid">
            <div>
                <div class="eyebrow light">LET’S START A CONVERSATION</div>
                <h2>
                    What matters to you<br>
                    matters to <em>us.</em>
                </h2>
                <p>
                    Tell us about your premises, people or project.<br>
                    Let’s explore the next step together.
                </p>
                <div class="contact-links">
                    <a href="tel:+918048046850">080 4804 6850 ↗</a>
                    <a href="mailto:onnsecure1@gmail.com">onnsecure1@gmail.com ↗</a>
                </div>
                <div class="contact-brief">
                    <h3>A helpful enquiry includes</h3>
                    <ul class="content-list">
                        <li>Your site location and type of premises</li>
                        <li>The service or system you want to discuss</li>
                        <li>Operating hours, approximate scope and preferred start date</li>
                        <li>Any existing arrangements that need to be considered</li>
                    </ul>
                </div>
            </div>

            <form id="enquiry" action="<?= BASE_URL ?>/handlers/contact_submit.php" method="POST">
                <?= renderCsrfInput() ?>
                <!-- Honeypot field for bot protection -->
                <input type="text" name="website_hp" style="display:none;" tabindex="-1" autocomplete="off">

                <label htmlFor="name">Your name</label>
                <input
                    autocomplete="name"
                    id="name"
                    name="name"
                    placeholder="Full name"
                    required
                >

                <div class="form-row">
                    <div>
                        <label htmlFor="email">Email address</label>
                        <input
                            autocomplete="email"
                            id="email"
                            name="email"
                            placeholder="you@company.com"
                            required
                            type="email"
                        >
                    </div>
                    <div>
                        <label htmlFor="interest">I’m interested in</label>
                        <select id="interest" name="interest">
                            <?php foreach ($validOptions as $opt): ?>
                                <option value="<?= e($opt) ?>" <?= $opt === $selectedInterest ? 'selected' : '' ?>>
                                    <?= e($opt) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <label htmlFor="message">Your requirements</label>
                <textarea
                    id="message"
                    name="message"
                    placeholder="Location, type of premises and the support you need"
                    rows="3"
                ><?= e($initialMessage) ?></textarea>

                <button class="button" type="submit">
                    Preview enquiry <span>↗</span>
                </button>
                <small>Demo form: entries are not sent or stored. Please use sample details.</small>
                
                <p id="form-status" role="status" style="display: none;"></p>
            </form>
        </div>
    </section>

    <section class="wrap section contact-address">
        <div>
            <div class="eyebrow">LOCATION</div>
            <h2>
                Talegaon Dabhade.<br>
                Pune, Maharashtra.
            </h2>
            <p>
                Shop No. 27, Ecoshoppy, Amenity Building, near DY Patil College, Varale Campus, Varale Road, Maval,
                Talegaon Dabhade, Maharashtra 410507.
            </p>
            <a
                class="inline-link"
                href="https://www.google.com/maps/search/?api=1&query=18.7480523%2C73.6909699"
                rel="noopener noreferrer"
                target="_blank"
            >
                View published location on Maps ↗
            </a>
        </div>
        <div>
            <div class="eyebrow">DIRECT CONTACT</div>
            <h3>Prefer a conversation?</h3>
            <p>
                Phone: <a href="tel:+918048046850">080 4804 6850</a>
                <br>
                Email: <a href="mailto:onnsecure1@gmail.com">onnsecure1@gmail.com</a>
            </p>
            <a
                class="button dark"
                href="https://wa.me/917073528438"
                rel="noopener noreferrer"
                target="_blank"
            >
                Open WhatsApp ↗
            </a>
        </div>
    </section>

    <section class="wrap section faq-section">
        <div>
            <div class="eyebrow">USEFUL TO KNOW</div>
            <h2>Choose the right route.</h2>
        </div>
        <div class="faq-list">
            <details>
                <summary>
                    I am looking for a role. Where should I start?
                    <span aria-hidden="true" class="plus">+</span>
                </summary>
                <div class="faq-answer">
                    <p>
                        Visit Careers to explore sample roles and try the recruitment demo. Contact ONN directly to ask whether
                        suitable vacancies are currently available.
                    </p>
                </div>
            </details>

            <details>
                <summary>
                    Can I request a quotation here?
                    <span aria-hidden="true" class="plus">+</span>
                </summary>
                <div class="faq-answer">
                    <p>
                        The enquiry form demonstrates the intended experience only. Use the verified phone, email or WhatsApp
                        links on this page to contact ONN directly.
                    </p>
                </div>
            </details>

            <details>
                <summary>
                    What happens after a real service enquiry?
                    <span aria-hidden="true" class="plus">+</span>
                </summary>
                <div class="faq-answer">
                    <p>
                        ONN will need to clarify your requirement and confirm the scope. A quotation or deployment should follow
                        that discussion; this demo does not promise response times or availability.
                    </p>
                </div>
            </details>
        </div>
    </section>

    <div class="source-note wrap">
        Company information checked against​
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

