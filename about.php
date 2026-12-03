<?php
declare(strict_types=1);

/**
 * About Us Page
 */

$pageTitle = 'About us';
$pageDescription = 'ONN Security and Intelligence Solutions Pvt. Ltd. brings security and site-support services together from Talegaon Dabhade, Pune.';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main id="main">
    <section class="page-intro">
        <div class="wrap">
            <div class="eyebrow">ABOUT ONN</div>
            <h1>
                People. Prepared.<br>
                <em>Protection.</em>
            </h1>
            <p>
                ONN Security and Intelligence Solutions Pvt. Ltd. brings security and site-support services together from
                Talegaon Dabhade, Pune.
            </p>
        </div>
    </section>

    <section class="wrap section about-grid">
        <figure>
            <img alt="Security personnel pictured on ONN’s published website" loading="lazy" src="<?= MEDIA_PATH ?>/other.jpg">
            <figcaption>From ONN’s published company gallery.</figcaption>
        </figure>
        <div>
            <div class="eyebrow">THE PEOPLE BEHIND THE NAME</div>
            <h2>
                A service built<br>
                around responsibility.
            </h2>
            <p>
                ONN’s published company story places integrity, professional conduct and understanding customer requirements
                at the centre of its approach.
            </p>
            <p>
                Its service listings span security personnel and supervision, electronic security, manpower support and
                event protection. The right starting point is a conversation about your people, premises and day-to-day
                operations.
            </p>
            <a class="inline-link" href="<?= BASE_URL ?>/services.html">
                Explore the service areas ↗
            </a>
        </div>
    </section>

    <section class="approach">
        <div class="wrap">
            <div class="eyebrow light">OPERATING PHILOSOPHY</div>
            <h2>
                Conduct matters.<br>
                Communication matters.
            </h2>
            <div class="three-cols">
                <div>
                    <h3>Integrity</h3>
                    <p>Responsible conduct and dependable service are central themes in ONN’s stated philosophy.</p>
                </div>
                <div>
                    <h3>Respect</h3>
                    <p>ONN describes a commitment to respectful customer relationships and a workplace free from discrimination.</p>
                </div>
                <div>
                    <h3>Understanding</h3>
                    <p>Customer needs and clearly defined responsibilities give a service engagement its direction.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="wrap section about-grid">
        <div>
            <div class="eyebrow">START WITH THE SITE</div>
            <h2>
                A brief that reflects<br>
                your working day.
            </h2>
        </div>
        <div>
            <p>
                A useful security conversation goes beyond a headcount. It covers how the site is used, when it is busiest,
                who needs access and how information should reach the right person.
            </p>
            <p>
                Bring your priorities and current arrangements. Confirm service availability, deployment details and
                commercial terms directly with ONN before making a commitment.
            </p>
            <a class="inline-link" href="<?= BASE_URL ?>/services.html#environments">
                Service environments
            </a>
        </div>
    </section>

    <section class="mini-cta">
        <div class="wrap">
            <h2>A clear brief is the first step.</h2>
            <a class="button" href="<?= BASE_URL ?>/contact.html">
                Discuss your requirements ↗
            </a>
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

