<?php
declare(strict_types=1);

/**
 * Policies & Demo Information Page
 */

$pageTitle = 'Policies & demo information';
$pageDescription = 'ONN Security and Intelligence Solutions Pvt. Ltd. brings security and site-support services together from Talegaon Dabhade, Pune.';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>

<main id="main">
    <section class="page-intro">
        <div class="wrap">
            <div class="eyebrow">POLICIES &amp; DEMO INFORMATION</div>
            <h1>A clear understanding.</h1>
            <p>How this demonstration works, and what needs approval before launch.</p>
        </div>
    </section>

    <section class="wrap section policy-copy">
        <h2>Demo enquiries &amp; applications</h2>
        <p>
            Forms on this demo do not send or store enquiries or applications. A CV selected in the recruitment journey
            stays on your device. Please use sample details.
        </p>
        <h2>External contact links</h2>
        <p>
            Phone, email and WhatsApp links open external services. Any information you choose to send there is handled by
            the destination service and the recipient.
        </p>
        <h2>Illustrative content</h2>
        <p>
            Jobs are sample roles, sector descriptions are potential use cases, and product categories are enquiry-only.
            Availability and specifications must be confirmed with ONN. Stock video does not show ONN staff or premises.
        </p>
        <h2>Before a production launch</h2>
        <p>
            ONN must approve its privacy notice, application consent, data retention and deletion process, service terms
            and any applicable product policies. This page explains the demo; it is not an approved ONN legal policy.
        </p>
        <a class="button dark" href="<?= BASE_URL ?>/contact.html">
            Contact ONN ↗
        </a>
    </section>
</main>

<?php 
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>

